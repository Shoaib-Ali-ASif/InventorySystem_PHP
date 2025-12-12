<?php
$page_title = 'Completed Orders';
require_once('includes/load.php');
page_require_level(1);  

// Fetch completed orders along with product info and customer details
$orders = $db->query("
    SELECT o.*, p.name AS product_name, o.customer_name, o.customer_phone
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.status = 'Completed'
    ORDER BY o.id DESC
");

include_once('layouts/header.php');
include_once('layouts/admin_menu.php');
?>
<div class="container">
    <h2 class="page-header">Completed Orders</h2>

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Customer Phone</th>
            <th>Customer Address</th>
            <th>Order</th>
            <th>Qty</th>
            <th>Total Price</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Order Date</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $orders->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['customer_name']); ?></td>
            <td><?= htmlspecialchars($row['customer_phone']); ?></td>
            <td><?= htmlspecialchars($row['customer_address']); ?></td>
            <td><?= $row['product_name']; ?></td>
            <td><?= $row['quantity']; ?></td>
            <td><?= number_format($row['total_price'], 2); ?></td>
            <td>
                <?php 
                $payment_method = isset($row['payment_method']) ? $row['payment_method'] : 'cash_on_delivery';
                $payment_display = ucwords(str_replace('_', ' ', $payment_method));
                ?>
                <span class="label label-info">
                    <i class="glyphicon glyphicon-credit-card"></i> <?= $payment_display; ?>
                </span>
            </td>
            <td><span class="label label-success"><?= $row['status']; ?></span></td>
            <td><?= $row['order_date']; ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include_once('layouts/footer.php'); ?>
