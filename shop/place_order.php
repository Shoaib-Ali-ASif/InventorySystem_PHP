<?php
session_start();
include '../includes/load.php';

// If cart is empty, stop the process
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Cart is empty");
}

// Escape user inputs
$customer_name    = $db->escape($_POST['customer_name']);
$customer_phone   = $db->escape($_POST['customer_phone']);
$customer_address = $db->escape($_POST['customer_address']);
$payment_method   = isset($_POST['payment_method']) ? $db->escape($_POST['payment_method']) : 'cash_on_delivery';

// Get logged-in user (if any) for audit logging
$logged_in_user = null;
if ($session->isUserLoggedIn()) {
    $logged_in_user = current_user();
}

// Track order IDs for audit logging
$created_order_ids = [];

foreach ($_SESSION['cart'] as $item) {

    $id  = intval($item['product_id']);
    $qty = intval($item['qty']);

    // Fetch product price
    $sql_product = "SELECT sale_price, name FROM products WHERE id = '{$id}' LIMIT 1";
    $result = $db->query($sql_product);
    $row    = $result->fetch_assoc();

    if (!$row) {
        die("Product not found for ID: " . $id);
    }

    $price = $row['sale_price'];
    $product_name = $row['name'];

    // Calculate total price
    $total = $qty * $price;

    // Build insert query (match your table structure)
    // Check if payment_method column exists, if not, use default
    $payment_column = '';
    $payment_value = '';
    
    // Try to check if column exists (for backward compatibility)
    $check_column = $db->query("SHOW COLUMNS FROM `orders` LIKE 'payment_method'");
    if ($db->num_rows($check_column) > 0) {
        $payment_column = ', `payment_method`';
        $payment_value = ", '{$payment_method}'";
    }
    
    $query = "
        INSERT INTO `orders` 
        (`product_id`, `quantity`, `total_price`, `status`, `customer_name`, `customer_phone`, `customer_address`{$payment_column}, `order_date`)
        VALUES 
        ('{$id}', '{$qty}', '{$total}', 'Pending', '{$customer_name}', '{$customer_phone}', '{$customer_address}'{$payment_value}, NOW())
    ";

    if (!$db->query($query)) {
        die("MySQL ERROR: " . $db->con->error . "<br><br>Query:<br><pre>$query</pre>");
    }

    $order_id = $db->insert_id();
    $created_order_ids[] = $order_id;

    // Add audit log for order creation
    $user_id_for_audit = $logged_in_user ? $logged_in_user['id'] : 0; // 0 = customer/guest order
    $audit_details = json_encode([
        'product_id' => $id,
        'product_name' => $product_name,
        'quantity' => $qty,
        'total_price' => $total,
        'customer_name' => $customer_name,
        'customer_phone' => $customer_phone,
        'customer_address' => $customer_address,
        'payment_method' => $payment_method,
        'order_source' => $logged_in_user ? 'admin_user' : 'customer_shop'
    ]);

    audit_log(
        $db,
        $user_id_for_audit,
        'order_created',
        'order',
        $order_id,
        $audit_details
    );

    // NOTE: Inventory is NOT deducted here - it will be deducted automatically
    // when the order is marked as complete. This prevents inventory issues
    // if orders are cancelled or not completed.
}

// Clear cart
unset($_SESSION['cart']);

echo "<script>alert('Order placed successfully!'); window.location='index.php';</script>";
?>
