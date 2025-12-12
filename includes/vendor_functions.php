<?php
/**
 * Vendor Management Functions
 * Provides helper functions for vendor operations
 */

require_once(__DIR__ . '/load.php');

/**
 * Get vendor with all details including statistics
 */
function get_vendor_details($vendor_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    
    $sql = "SELECT * FROM vendors WHERE id = {$vendor_id} LIMIT 1";
    $result = $db->query($sql);
    
    if ($db->num_rows($result) == 0) {
        return null;
    }
    
    $vendor = $db->fetch_assoc($result);
    
    // Get additional statistics
    $vendor['products_count'] = get_vendor_products_count($vendor_id);
    $vendor['delivery_performance'] = get_vendor_delivery_performance($vendor_id);
    $vendor['average_rating'] = get_vendor_average_rating($vendor_id);
    $vendor['total_orders'] = get_vendor_total_orders($vendor_id);
    
    return $vendor;
}

/**
 * Get products supplied by vendor
 */
function get_vendor_products($vendor_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    
    $sql = "SELECT vp.*, p.name as product_name, p.sale_price, p.quantity as stock_quantity,
            c.name as category_name
            FROM vendor_products vp
            LEFT JOIN products p ON vp.product_id = p.id
            LEFT JOIN categories c ON p.categorie_id = c.id
            WHERE vp.vendor_id = {$vendor_id}
            ORDER BY vp.is_primary_supplier DESC, p.name ASC";
    
    return find_by_sql($sql);
}

/**
 * Get count of products supplied by vendor
 */
function get_vendor_products_count($vendor_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    
    $sql = "SELECT COUNT(*) as count FROM vendor_products WHERE vendor_id = {$vendor_id}";
    $result = $db->query($sql);
    $data = $db->fetch_assoc($result);
    
    return $data['count'] ?? 0;
}

/**
 * Get vendor delivery performance statistics
 */
function get_vendor_delivery_performance($vendor_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    
    $sql = "SELECT 
                COUNT(*) as total_deliveries,
                SUM(CASE WHEN on_time = 1 THEN 1 ELSE 0 END) as on_time_deliveries,
                AVG(quality_rating) as avg_quality_rating,
                AVG(DATEDIFF(actual_delivery_date, expected_delivery_date)) as avg_delay_days
            FROM vendor_delivery_history
            WHERE vendor_id = {$vendor_id}";
    
    $result = $db->query($sql);
    $data = $db->fetch_assoc($result);
    
    $performance = [
        'total_deliveries' => (int)($data['total_deliveries'] ?? 0),
        'on_time_deliveries' => (int)($data['on_time_deliveries'] ?? 0),
        'on_time_percentage' => 0,
        'avg_quality_rating' => round((float)($data['avg_quality_rating'] ?? 0), 2),
        'avg_delay_days' => round((float)($data['avg_delay_days'] ?? 0), 2)
    ];
    
    if ($performance['total_deliveries'] > 0) {
        $performance['on_time_percentage'] = round(
            ($performance['on_time_deliveries'] / $performance['total_deliveries']) * 100, 
            2
        );
    }
    
    return $performance;
}

/**
 * Get vendor average rating
 */
function get_vendor_average_rating($vendor_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    
    $sql = "SELECT AVG(overall_rating) as avg_rating, COUNT(*) as rating_count
            FROM vendor_ratings
            WHERE vendor_id = {$vendor_id}";
    
    $result = $db->query($sql);
    $data = $db->fetch_assoc($result);
    
    return [
        'average' => round((float)($data['avg_rating'] ?? 0), 2),
        'count' => (int)($data['rating_count'] ?? 0)
    ];
}

/**
 * Get total orders from vendor
 */
function get_vendor_total_orders($vendor_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    
    // Count delivery history entries as orders
    $sql = "SELECT COUNT(*) as count FROM vendor_delivery_history WHERE vendor_id = {$vendor_id}";
    $result = $db->query($sql);
    $data = $db->fetch_assoc($result);
    
    return (int)($data['count'] ?? 0);
}

/**
 * Get vendor delivery history
 */
function get_vendor_delivery_history($vendor_id, $limit = 50) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    $limit = (int)$limit;
    
    $sql = "SELECT vdh.*, p.name as product_name
            FROM vendor_delivery_history vdh
            LEFT JOIN products p ON vdh.product_id = p.id
            WHERE vdh.vendor_id = {$vendor_id}
            ORDER BY vdh.order_date DESC
            LIMIT {$limit}";
    
    return find_by_sql($sql);
}

/**
 * Get vendor ratings
 */
function get_vendor_ratings($vendor_id, $limit = 20) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    $limit = (int)$limit;
    
    $sql = "SELECT vr.*, u.name as rated_by_name
            FROM vendor_ratings vr
            LEFT JOIN users u ON vr.rated_by = u.id
            WHERE vr.vendor_id = {$vendor_id}
            ORDER BY vr.created_at DESC
            LIMIT {$limit}";
    
    return find_by_sql($sql);
}

/**
 * Add product to vendor
 */
function add_product_to_vendor($vendor_id, $product_id, $supply_price = null, $is_primary = false) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    $product_id = (int)$product_id;
    $supply_price = $supply_price ? $db->escape($supply_price) : 'NULL';
    $is_primary = $is_primary ? 1 : 0;
    
    // Check if relationship already exists
    $check_sql = "SELECT id FROM vendor_products 
                  WHERE vendor_id = {$vendor_id} AND product_id = {$product_id}";
    $check_result = $db->query($check_sql);
    
    if ($db->num_rows($check_result) > 0) {
        // Update existing
        $update_sql = "UPDATE vendor_products SET 
                       supply_price = {$supply_price},
                       is_primary_supplier = {$is_primary}
                       WHERE vendor_id = {$vendor_id} AND product_id = {$product_id}";
        $db->query($update_sql);
        return true;
    } else {
        // Insert new
        $insert_sql = "INSERT INTO vendor_products 
                       (vendor_id, product_id, supply_price, is_primary_supplier) 
                       VALUES ({$vendor_id}, {$product_id}, {$supply_price}, {$is_primary})";
        if ($db->query($insert_sql)) {
            return $db->insert_id();
        }
    }
    
    return false;
}

/**
 * Remove product from vendor
 */
function remove_product_from_vendor($vendor_id, $product_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    $product_id = (int)$product_id;
    
    $sql = "DELETE FROM vendor_products 
            WHERE vendor_id = {$vendor_id} AND product_id = {$product_id}";
    
    $db->query($sql);
    return $db->affected_rows() > 0;
}

/**
 * Add delivery history record
 */
function add_vendor_delivery($vendor_id, $order_date, $expected_date, $actual_date, 
                           $product_id = null, $quantity_ordered = null, $quantity_received = null,
                           $quality_rating = 5, $notes = null) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    $product_id = $product_id ? (int)$product_id : 'NULL';
    $quantity_ordered = $quantity_ordered ? (int)$quantity_ordered : 'NULL';
    $quantity_received = $quantity_received ? (int)$quantity_received : 'NULL';
    $quality_rating = (int)$quality_rating;
    $notes = $notes ? "'" . $db->escape($notes) . "'" : 'NULL';
    
    // Calculate if on time
    $on_time = 1;
    if ($expected_date && $actual_date) {
        $expected = strtotime($expected_date);
        $actual = strtotime($actual_date);
        $on_time = ($actual <= $expected) ? 1 : 0;
    }
    
    $sql = "INSERT INTO vendor_delivery_history 
            (vendor_id, order_date, expected_delivery_date, actual_delivery_date,
             product_id, quantity_ordered, quantity_received, on_time, quality_rating, notes)
            VALUES 
            ({$vendor_id}, '{$db->escape($order_date)}', 
             " . ($expected_date ? "'{$db->escape($expected_date)}'" : "NULL") . ",
             " . ($actual_date ? "'{$db->escape($actual_date)}'" : "NULL") . ",
             {$product_id}, {$quantity_ordered}, {$quantity_received}, {$on_time}, 
             {$quality_rating}, {$notes})";
    
    if ($db->query($sql)) {
        // Update vendor rating based on delivery performance
        update_vendor_rating($vendor_id);
        return $db->insert_id();
    }
    
    return false;
}

/**
 * Add vendor rating
 */
function add_vendor_rating($vendor_id, $overall_rating, $price_rating = 5, $quality_rating = 5,
                         $delivery_rating = 5, $service_rating = 5, $communication_rating = 5,
                         $comments = null, $rated_by = null) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    $overall_rating = (float)$db->escape($overall_rating);
    $price_rating = (int)$price_rating;
    $quality_rating = (int)$quality_rating;
    $delivery_rating = (int)$delivery_rating;
    $service_rating = (int)$service_rating;
    $communication_rating = (int)$communication_rating;
    $comments = $comments ? "'" . $db->escape($comments) . "'" : 'NULL';
    $rated_by = $rated_by ? (int)$rated_by : 'NULL';
    
    $sql = "INSERT INTO vendor_ratings 
            (vendor_id, rated_by, overall_rating, price_rating, quality_rating,
             delivery_rating, service_rating, communication_rating, comments)
            VALUES 
            ({$vendor_id}, {$rated_by}, {$overall_rating}, {$price_rating}, {$quality_rating},
             {$delivery_rating}, {$service_rating}, {$communication_rating}, {$comments})";
    
    if ($db->query($sql)) {
        // Update vendor's overall rating
        update_vendor_rating($vendor_id);
        return $db->insert_id();
    }
    
    return false;
}

/**
 * Update vendor overall rating based on all ratings
 */
function update_vendor_rating($vendor_id) {
    global $db;
    
    $vendor_id = (int)$vendor_id;
    
    $sql = "SELECT AVG(overall_rating) as avg_rating 
            FROM vendor_ratings 
            WHERE vendor_id = {$vendor_id}";
    
    $result = $db->query($sql);
    $data = $db->fetch_assoc($result);
    
    $avg_rating = round((float)($data['avg_rating'] ?? 0), 2);
    
    $update_sql = "UPDATE vendors SET rating = {$avg_rating} WHERE id = {$vendor_id}";
    $db->query($update_sql);
    
    return $avg_rating;
}

/**
 * Search vendors with filters
 */
function search_vendors($search_term = '', $status = null, $min_rating = null, $sort_by = 'name', $sort_order = 'ASC') {
    global $db;
    
    $search_term = $db->escape($search_term);
    $sort_by = $db->escape($sort_by);
    $sort_order = strtoupper($sort_order) == 'DESC' ? 'DESC' : 'ASC';
    
    $sql = "SELECT v.*, 
            (SELECT COUNT(*) FROM vendor_products WHERE vendor_id = v.id) as products_count,
            (SELECT AVG(overall_rating) FROM vendor_ratings WHERE vendor_id = v.id) as calculated_rating
            FROM vendors v
            WHERE 1=1";
    
    if (!empty($search_term)) {
        $sql .= " AND (v.name LIKE '%{$search_term}%' 
                OR v.contact_person LIKE '%{$search_term}%'
                OR v.phone LIKE '%{$search_term}%'
                OR v.email LIKE '%{$search_term}%'
                OR v.address LIKE '%{$search_term}%')";
    }
    
    if ($status) {
        $status = $db->escape($status);
        $sql .= " AND v.status = '{$status}'";
    }
    
    if ($min_rating !== null) {
        $min_rating = (float)$min_rating;
        $sql .= " AND v.rating >= {$min_rating}";
    }
    
    // Valid sort columns
    $valid_sorts = ['name', 'rating', 'created_at', 'products_count'];
    if (!in_array($sort_by, $valid_sorts)) {
        $sort_by = 'name';
    }
    
    $sql .= " ORDER BY {$sort_by} {$sort_order}";
    
    return find_by_sql($sql);
}
