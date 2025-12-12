<?php
$page_title = 'All Invoices';
require_once('includes/load.php');
page_require_level(3);

// Load all invoices with sale + product info
$invoices = find_all_invoices();
?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
    <div class="col-md-6">
        <?php echo display_msg($msg); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading clearfix">
                <strong>
                    <span class="glyphicon glyphicon-file"></span>
                    <span>All Invoices</span>
                </strong>

            </div>

            <div class="panel-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:50px;">#</th>
                            <th>Invoice Number</th>
                            <th>Product</th>
                            <th class="text-center">Qty</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Date</th>
                            <th class="text-center" style="width:150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoices as $inv): ?>
                            <tr>
                                <td class="text-center"><?php echo count_id(); ?></td>
                                <td><?php echo $inv['invoice_number']; ?></td>
                                <td><?php echo $inv['name']; ?></td>
                                <td class="text-center"><?php echo $inv['qty']; ?></td>
                                <td class="text-center"><?php echo $inv['total_amount']; ?></td>
                                <td class="text-center"><?php echo $inv['created_at']; ?></td>

                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="show_invoice.php?id=<?php echo (int) $inv['id']; ?>"
                                            class="btn btn-info btn-xs" target="_blank" title="View Invoice">
                                            <span class="glyphicon glyphicon-eye-open"></span>
                                        </a>

                                        <!-- View Invoice PDF -->
                                        <a href="invoice.php?id=<?php echo (int) $inv['id']; ?>"
                                            class="btn btn-success btn-xs" target="_blank" title="download PDF">
                                            <span class="glyphicon glyphicon-download-alt"></span>
                                        </a>

                                        <!-- Optional: Delete Invoice -->
                                        <a href="delete_invoice.php?id=<?php echo (int) $inv['id']; ?>"
                                            class="btn btn-danger btn-xs" title="Delete Invoice"
                                            onclick="return confirm('Are you sure you want to delete this invoice?');">
                                            <span class="glyphicon glyphicon-trash"></span>
                                        </a>





                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>