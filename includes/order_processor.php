<?php
/**
 * Automated Order Processing Module
 * Handles complete automation: Order → Sale → Invoice → Inventory Update
 * Includes transaction handling for concurrent orders
 */

require_once(__DIR__ . '/load.php');

/**
 * Process order completion with full automation
 * This function handles:
 * 1. Mark order as completed
 * 2. Create sale record
 * 3. Generate invoice
 * 4. Update inventory
 * 5. Handle concurrent orders safely
 * 
 * @param int $order_id Order ID to process
 * @return array Result with success status and details
 */
function process_order_completion($order_id) {
    global $db;
    
    $order_id = (int)$order_id;
    
    // Start transaction for atomicity
    $db->query("START TRANSACTION");
    
    try {
        // Lock the order row for update to prevent concurrent processing
        $order_query = $db->query("
            SELECT * FROM orders 
            WHERE id = {$order_id} 
            AND status = 'Pending'
            FOR UPDATE
        ");
        
        if ($db->num_rows($order_query) == 0) {
            $db->query("ROLLBACK");
            return [
                'success' => false,
                'message' => 'Order not found or already processed'
            ];
        }
        
        $order = $db->fetch_assoc($order_query);
        
        $product_id = (int)$order['product_id'];
        $qty = (int)$order['quantity'];
        $total_price = $order['total_price'];
        
        // Validate product exists and has sufficient stock
        $product_query = $db->query("
            SELECT id, name, quantity, sale_price 
            FROM products 
            WHERE id = {$product_id} 
            FOR UPDATE
        ");
        
        if ($db->num_rows($product_query) == 0) {
            $db->query("ROLLBACK");
            return [
                'success' => false,
                'message' => 'Product not found'
            ];
        }
        
        $product = $db->fetch_assoc($product_query);
        
        // Check stock availability
        $current_stock = (int)$product['quantity'];
        if ($current_stock < $qty) {
            $db->query("ROLLBACK");
            return [
                'success' => false,
                'message' => "Insufficient stock. Available: {$current_stock}, Required: {$qty}"
            ];
        }
        
        // 1. Mark order as completed
        $update_order = $db->query("
            UPDATE orders 
            SET status = 'Completed' 
            WHERE id = {$order_id}
        ");
        
        if (!$update_order) {
            throw new Exception("Failed to update order status");
        }
        
        // 2. Create sale record
        $sale_date = make_date();
        $sale_price = $product['sale_price']; // Use current sale price
        
        $insert_sale = $db->query("
            INSERT INTO sales (product_id, qty, price, date) 
            VALUES ({$product_id}, {$qty}, '{$sale_price}', '{$sale_date}')
        ");
        
        if (!$insert_sale) {
            throw new Exception("Failed to create sale record: " . $db->con->error);
        }
        
        $sale_id = $db->insert_id();
        
        if ($sale_id == 0) {
            throw new Exception("Sale ID not generated");
        }
        
        // 3. Generate invoice
        $invoice_number = generate_invoice_number();
        $invoice_total = $total_price;
        
        $insert_invoice = $db->query("
            INSERT INTO invoices (invoice_number, sale_id, total_amount, created_at) 
            VALUES ('{$invoice_number}', {$sale_id}, '{$invoice_total}', '{$sale_date}')
        ");
        
        if (!$insert_invoice) {
            throw new Exception("Failed to create invoice: " . $db->con->error);
        }
        
        $invoice_id = $db->insert_id();
        
        // 4. Insert invoice items
        $insert_invoice_item = $db->query("
            INSERT INTO invoice_items (invoice_id, product_id, qty, price, total) 
            VALUES ({$invoice_id}, {$product_id}, {$qty}, '{$sale_price}', '{$invoice_total}')
        ");
        
        if (!$insert_invoice_item) {
            throw new Exception("Failed to create invoice item: " . $db->con->error);
        }
        
        // 5. Update inventory (deduct quantity)
        $update_inventory = $db->query("
            UPDATE products 
            SET quantity = quantity - {$qty} 
            WHERE id = {$product_id}
        ");
        
        if (!$update_inventory) {
            throw new Exception("Failed to update inventory: " . $db->con->error);
        }
        
        // Verify inventory was updated correctly
        $verify_product = $db->query("
            SELECT quantity FROM products WHERE id = {$product_id}
        ");
        $updated_product = $db->fetch_assoc($verify_product);
        
        if ((int)$updated_product['quantity'] < 0) {
            throw new Exception("Inventory cannot go negative");
        }
        
        // Commit transaction
        $db->query("COMMIT");
        
        // Log audit trail - track who completed the order
        $user = current_user();
        if ($user) {
            // Get order details for audit log
            $order_details = get_order_details($order_id);
            $product_name = $order_details ? $order_details['product_name'] : 'Unknown';
            
            // Get payment method from order
            $payment_method = isset($order['payment_method']) ? $order['payment_method'] : 'cash_on_delivery';
            
            $audit_details = json_encode([
                'order_id' => $order_id,
                'sale_id' => $sale_id,
                'invoice_id' => $invoice_id,
                'invoice_number' => $invoice_number,
                'product_id' => $product_id,
                'product_name' => $product_name,
                'quantity' => $qty,
                'total_price' => $invoice_total,
                'payment_method' => $payment_method,
                'completed_by_user' => $user['name'],
                'completed_by_username' => $user['username']
            ]);
            
            audit_log(
                $db,
                $user['id'],
                'order_completed',
                'order',
                $order_id,
                $audit_details
            );
        } else {
            // Log even if no user (system process)
            $order_details = get_order_details($order_id);
            $product_name = $order_details ? $order_details['product_name'] : 'Unknown';
            
            // Get payment method from order (use $order from earlier in function)
            $payment_method = isset($order['payment_method']) ? $order['payment_method'] : 'cash_on_delivery';
            
            $audit_details = json_encode([
                'order_id' => $order_id,
                'sale_id' => $sale_id,
                'invoice_id' => $invoice_id,
                'invoice_number' => $invoice_number,
                'product_id' => $product_id,
                'product_name' => $product_name,
                'quantity' => $qty,
                'total_price' => $invoice_total,
                'payment_method' => $payment_method,
                'completed_by' => 'system_automation'
            ]);
            
            audit_log(
                $db,
                0, // System user
                'order_completed',
                'order',
                $order_id,
                $audit_details
            );
        }
        
        return [
            'success' => true,
            'message' => 'Order processed successfully',
            'order_id' => $order_id,
            'sale_id' => $sale_id,
            'invoice_id' => $invoice_id,
            'invoice_number' => $invoice_number,
            'product_id' => $product_id,
            'quantity' => $qty,
            'total_price' => $invoice_total
        ];
        
    } catch (Exception $e) {
        // Rollback on any error
        $db->query("ROLLBACK");
        
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

/**
 * Process multiple orders (batch processing)
 * Handles multiple orders with proper transaction management
 * 
 * @param array $order_ids Array of order IDs to process
 * @return array Results for each order
 */
function process_multiple_orders($order_ids) {
    $results = [];
    
    foreach ($order_ids as $order_id) {
        $result = process_order_completion($order_id);
        $results[] = [
            'order_id' => $order_id,
            'result' => $result
        ];
    }
    
    return $results;
}

/**
 * Get order details with product information
 */
function get_order_details($order_id) {
    global $db;
    
    $order_id = (int)$order_id;
    
    $sql = "SELECT o.*, p.name as product_name, p.sale_price, p.quantity as stock_available
            FROM orders o
            LEFT JOIN products p ON o.product_id = p.id
            WHERE o.id = {$order_id}
            LIMIT 1";
    
    $result = $db->query($sql);
    
    if ($db->num_rows($result) > 0) {
        return $db->fetch_assoc($result);
    }
    
    return null;
}

/**
 * Check if order can be completed (stock availability)
 */
function can_complete_order($order_id) {
    global $db;
    
    $order_id = (int)$order_id;
    
    $sql = "SELECT o.quantity as order_qty, p.quantity as stock_qty, p.id as product_id
            FROM orders o
            LEFT JOIN products p ON o.product_id = p.id
            WHERE o.id = {$order_id} AND o.status = 'Pending'
            LIMIT 1";
    
    $result = $db->query($sql);
    
    if ($db->num_rows($result) == 0) {
        return [
            'can_complete' => false,
            'message' => 'Order not found or already completed'
        ];
    }
    
    $data = $db->fetch_assoc($result);
    
    $order_qty = (int)$data['order_qty'];
    $stock_qty = (int)$data['stock_qty'];
    
    if ($stock_qty < $order_qty) {
        return [
            'can_complete' => false,
            'message' => "Insufficient stock. Available: {$stock_qty}, Required: {$order_qty}"
        ];
    }
    
    return [
        'can_complete' => true,
        'message' => 'Order can be completed'
    ];
}
