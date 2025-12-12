<?php
$page_title = 'Orders';
require_once('includes/load.php');
page_require_level(1);  // Only admin

$orders = $db->query("
    SELECT o.*, p.name AS product_name
    FROM orders o
    JOIN products p ON o.product_id = p.id
    ORDER BY o.id DESC
");
include_once('layouts/header.php');
include_once('layouts/admin_menu.php');
?>
<div class="container">
    <h2 class="page-header">Customer Orders</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $orders->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['product_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo number_format($row['total_price'], 2); ?></td>
                <td>
                    <span class="label label-info"><?php echo $row['status']; ?></span>
                </td>
                <td><?php echo $row['order_date']; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include_once('layouts/footer.php'); ?>
