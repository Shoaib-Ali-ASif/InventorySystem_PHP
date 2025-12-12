<?php
$page_title = 'Order Summary';
require_once('includes/load.php');
page_require_level(1);

// Count total orders
$total   = $db->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];

// Count pending
$pending = $db->query("SELECT COUNT(*) AS total FROM orders WHERE status='Pending'")->fetch_assoc()['total'];

// Count completed
$completed = $db->query("SELECT COUNT(*) AS total FROM orders WHERE status='Completed'")->fetch_assoc()['total'];

include_once('layouts/header.php');
include_once('layouts/admin_menu.php');
?>
<div class="container">
    <h2 class="page-header">Orders Summary</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="alert alert-info text-center">
                <h3><?= $total; ?></h3>
                <h3> Total Orders</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="alert alert-warning text-center">
                <h3><?= $pending; ?></h3>
                <h3><a href="pending_orders.php">Pending Orders</a></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="alert alert-success text-center">
                <h3><?= $completed; ?></h3>
                <h3><a href="completed_orders.php">Completed Orders</a></h3>
            </div>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>
