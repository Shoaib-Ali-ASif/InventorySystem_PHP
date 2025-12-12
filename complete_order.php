<?php
require_once('includes/load.php');
require_once('includes/order_processor.php');
page_require_level(1);

if (!isset($_GET['id'])) {
    $session->msg("d", "No order ID provided.");
    redirect('pending_orders.php', false);
}

$order_id = (int)$_GET['id'];

// Process order completion with full automation
$result = process_order_completion($order_id);

if ($result['success']) {
    $session->msg("s", "Order completed successfully! Sale record, invoice, and inventory updated automatically.");
    
    // Optional: Show invoice number in message
    if (isset($result['invoice_number'])) {
        $session->msg("s", "Order completed! Invoice #{$result['invoice_number']} generated. Sale record created and inventory updated.");
    }
} else {
    $session->msg("d", "Error: " . $result['message']);
}

redirect('pending_orders.php', false);
?>
