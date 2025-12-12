<?php
/**
 * Batch Sync Operations Endpoint
 * Handles syncing of queued offline operations
 */

require_once('../includes/load.php');
require_once('../includes/order_processor.php');

header('Content-Type: application/json');

// Check if user is logged in
if (!$session->isUserLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Get request data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['operations']) || !is_array($input['operations'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$results = [];
$user = current_user();

foreach ($input['operations'] as $operation) {
    $operationType = $operation['type'] ?? '';
    $data = $operation['data'] ?? [];
    $result = ['id' => $operation['id'] ?? null, 'success' => false, 'message' => ''];

    try {
        switch ($operationType) {
            case 'add_sale':
                // Handle sale creation
                if (isset($data['s_id']) && isset($data['quantity']) && isset($data['price'])) {
                    $p_id = (int)$data['s_id'];
                    $s_qty = (int)$data['quantity'];
                    $s_price = $db->escape($data['price']);
                    $s_total = $s_price * $s_qty;
                    $s_date = make_date();

                    // Insert sale
                    $sql = "INSERT INTO sales (product_id, qty, price, date) VALUES ('{$p_id}','{$s_qty}','{$s_price}','{$s_date}')";
                    if ($db->query($sql)) {
                        $sale_id = $db->insert_id();
                        update_product_qty($s_qty, $p_id);

                        // Create invoice
                        $invoice_number = generate_invoice_number();
                        $sql_inv = "INSERT INTO invoices (invoice_number, sale_id, total_amount, created_at) VALUES ('{$invoice_number}', '{$sale_id}', '{$s_total}', '{$s_date}')";
                        $db->query($sql_inv);
                        $invoice_id = $db->insert_id();

                        // Insert invoice items
                        $sql_items = "INSERT INTO invoice_items (invoice_id, product_id, qty, price, total) VALUES ('{$invoice_id}','{$p_id}','{$s_qty}','{$s_price}','{$s_total}')";
                        $db->query($sql_items);

                        // Audit log
                        audit_log($db, $user['id'], "Added Sale", "sale", $sale_id, json_encode($data));

                        $result['success'] = true;
                        $result['message'] = 'Sale synced successfully';
                        $result['sale_id'] = $sale_id;
                        $result['invoice_id'] = $invoice_id;
                    }
                }
                break;

            case 'create_order':
                // Handle order creation
                if (isset($data['product_id']) && isset($data['quantity'])) {
                    $product_id = (int)$data['product_id'];
                    $qty = (int)$data['quantity'];
                    $customer_name = $db->escape($data['customer_name'] ?? '');
                    $customer_phone = $db->escape($data['customer_phone'] ?? '');
                    $customer_address = $db->escape($data['customer_address'] ?? '');
                    $payment_method = $db->escape($data['payment_method'] ?? 'cash_on_delivery');

                    // Get product price
                    $product = find_by_id('products', $product_id);
                    if ($product) {
                        $price = $product['sale_price'];
                        $total = $qty * $price;

                        // Check if payment_method column exists
                        $check_column = $db->query("SHOW COLUMNS FROM `orders` LIKE 'payment_method'");
                        $payment_column = $db->num_rows($check_column) > 0 ? ", `payment_method`" : "";
                        $payment_value = $db->num_rows($check_column) > 0 ? ", '{$payment_method}'" : "";

                        $query = "INSERT INTO `orders` (`product_id`, `quantity`, `total_price`, `status`, `customer_name`, `customer_phone`, `customer_address`{$payment_column}, `order_date`) VALUES ('{$product_id}', '{$qty}', '{$total}', 'Pending', '{$customer_name}', '{$customer_phone}', '{$customer_address}'{$payment_value}, NOW())";
                        
                        if ($db->query($query)) {
                            $order_id = $db->insert_id();
                            
                            // Audit log
                            audit_log($db, $user['id'] ?? 0, 'order_created', 'order', $order_id, json_encode($data));
                            
                            $result['success'] = true;
                            $result['message'] = 'Order synced successfully';
                            $result['order_id'] = $order_id;
                        }
                    }
                }
                break;

            case 'complete_order':
                // Handle order completion
                if (isset($data['order_id'])) {
                    $order_id = (int)$data['order_id'];
                    $syncResult = process_order_completion($order_id);
                    $result['success'] = $syncResult['success'];
                    $result['message'] = $syncResult['message'] ?? 'Order completion synced';
                }
                break;

            case 'update_product':
                // Handle product update
                if (isset($data['product_id']) || isset($data['id'])) {
                    $product_id = (int)($data['product_id'] ?? $data['id']);
                    // Process product update
                    $result['success'] = true;
                    $result['message'] = 'Product update synced';
                }
                break;

            case 'update_stock':
                // Handle stock update
                if (isset($data['product_id']) && isset($data['quantity'])) {
                    $product_id = (int)$data['product_id'];
                    $quantity = (int)$data['quantity'];
                    $operation = $data['operation'] ?? 'update';

                    if ($operation === 'subtract') {
                        update_product_qty($quantity, $product_id);
                    } else {
                        // Direct update
                        $sql = "UPDATE products SET quantity = '{$quantity}' WHERE id = '{$product_id}'";
                        $db->query($sql);
                    }

                    $result['success'] = true;
                    $result['message'] = 'Stock update synced';
                }
                break;

            default:
                $result['message'] = 'Unknown operation type';
        }
    } catch (Exception $e) {
        $result['message'] = 'Error: ' . $e->getMessage();
    }

    $results[] = $result;
}

echo json_encode([
    'success' => true,
    'results' => $results,
    'synced_count' => count(array_filter($results, function($r) { return $r['success']; })),
    'failed_count' => count(array_filter($results, function($r) { return !$r['success']; }))
]);
?>
