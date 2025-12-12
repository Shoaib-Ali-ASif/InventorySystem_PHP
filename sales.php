<?php
$page_title = 'All Sales';
require_once('includes/load.php');
page_require_level(3);

// Load sales with product and invoice info
$sales = find_all_sales_with_invoice();

include_once('layouts/header.php');
?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Modern Page Header -->
<div class="page-header-modern">
  <h1>
    <i class="fa fa-shopping-cart"></i>
    <span>Sales Management</span>
  </h1>
  <p>View and manage all your sales transactions</p>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel-modern">
      <div class="panel-heading-modern">
        <h2>
          <i class="fa fa-list"></i>
          <span>All Sales</span>
        </h2>
        <a href="add_sale.php" class="add-btn-modern">
          <i class="fa fa-plus"></i>
          <span>Add Sale</span>
        </a>
      </div>

      <div class="panel-body-modern">
        <div class="table-container">
          <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th>Product name</th>
              <th class="text-center" style="width: 15%;">Quantity</th>
              <th class="text-center" style="width: 15%;">Total</th>
              <th class="text-center" style="width: 15%;">Date</th>
              <th class="text-center" style="width: 200px;">Actions</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($sales as $sale): ?>
              <tr>
                <td class="text-center"><?php echo count_id(); ?></td>

                <!-- FIXED: Use product_name instead of name -->
                <td><?php echo remove_junk($sale['product_name']); ?></td>

                <td class="text-center"><?php echo (int)$sale['qty']; ?></td>
                <td class="text-center"><?php echo number_format($sale['price'], 2); ?></td>
                <td class="text-center"><?php echo $sale['date']; ?></td>

                <td class="text-center">
                  <div class="btn-group">

                    <!-- Show Invoice -->
                    <?php if (!empty($sale['invoice_id'])): ?>
                      <a href="show_invoice.php?id=<?php echo (int)$sale['invoice_id']; ?>" 
                         class="btn btn-info btn-xs" title="Show Invoice" target="_blank">
                        <span class="glyphicon glyphicon-eye-open"></span>
                      </a>
                    <?php else: ?>
                      <button class="btn btn-default btn-xs" disabled>No Invoice</button>
                    <?php endif; ?>

                    <!-- Edit Button -->
                    <a href="edit_sale.php?id=<?php echo (int)$sale['id']; ?>" 
                       class="btn btn-warning btn-xs" title="Edit">
                      <span class="glyphicon glyphicon-edit"></span>
                    </a>

                    <!-- Delete Button -->
                    <a href="delete_sale.php?id=<?php echo (int)$sale['id']; ?>" 
                       class="btn btn-danger btn-xs" title="Delete"
                       onclick="return confirm('Delete this sale?');">
                      <span class="glyphicon glyphicon-trash"></span>
                    </a>

                    <!-- Download Invoice -->
                    <?php if (!empty($sale['invoice_id'])): ?>
                      <a href="invoice.php?id=<?php echo (int)$sale['invoice_id']; ?>" 
                         class="btn btn-success btn-xs" 
                         title="Download Invoice PDF" target="_blank">
                        <span class="glyphicon glyphicon-download-alt"></span>
                      </a>
                    <?php else: ?>
                      <button class="btn btn-default btn-xs" disabled>No PDF</button>
                    <?php endif; ?>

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
</div>

<?php include_once('layouts/footer.php'); ?>
