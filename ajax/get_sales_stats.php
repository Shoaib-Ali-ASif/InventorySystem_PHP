<?php
require_once('../includes/load.php');
require_once('../includes/sql.php');

header('Content-Type: application/json');

// Check if user is logged in
if (!$session->isUserLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Get sales statistics
$stats = [];

// Total revenue
$stats['total_revenue'] = get_total_revenue();

// Total profit
$stats['total_profit'] = get_total_profit();

// Today's revenue
$stats['today_revenue'] = get_today_revenue();

// Total sales count
global $db;
$sql = "SELECT COUNT(*) as total FROM sales";
$result = $db->query($sql);
$data = $db->fetch_assoc($result);
$stats['total_sales'] = $data['total'] ?? 0;

// Recent sales (last 5)
$recent_sales = find_recent_sale_added('5');
$stats['recent_sales'] = [];

foreach ($recent_sales as $sale) {
    $stats['recent_sales'][] = [
        'id' => $sale['id'],
        'product_name' => $sale['name'] ?? 'Unknown',
        'qty' => $sale['qty'],
        'price' => $sale['price'],
        'date' => $sale['date']
    ];
}

// Highest selling products
$products_sold = find_higest_saleing_product('10');
$stats['top_products'] = [];

while ($product = $db->fetch_assoc($products_sold)) {
    $stats['top_products'][] = [
        'name' => $product['name'] ?? 'Unknown',
        'total_sold' => $product['totalSold'] ?? 0,
        'total_qty' => $product['totalQty'] ?? 0
    ];
}

// Monthly revenue data
$monthly_data = get_monthly_revenue_data();
$stats['monthly_data'] = $monthly_data;

// Recent orders completed today
$today = date('Y-m-d');
$sql = "SELECT COUNT(*) as total FROM orders WHERE status = 'Completed' AND DATE(order_date) = '{$today}'";
$result = $db->query($sql);
$data = $db->fetch_assoc($result);
$stats['orders_completed_today'] = $data['total'] ?? 0;

echo json_encode([
    'success' => true,
    'stats' => $stats,
    'timestamp' => time()
]);
?>
