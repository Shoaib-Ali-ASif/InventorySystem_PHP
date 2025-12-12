<?php
$page_title = 'Manage Vendor Products';
require_once('includes/load.php');
require_once('includes/vendor_functions.php');
page_require_level(3);

$vendor_id = isset($_GET['vendor_id']) ? (int)$_GET['vendor_id'] : 0;

if (!$vendor_id) {
  $session->msg("d", "Vendor ID required.");
  redirect('vendors.php');
}

$vendor = find_by_id('vendors', $vendor_id);
if (!$vendor) {
  $session->msg("d", "Vendor not found.");
  redirect('vendors.php');
}

// Handle add product to vendor
if (isset($_POST['add_product'])) {
  $product_id = (int)$_POST['product_id'];
  $supply_price = isset($_POST['supply_price']) ? $_POST['supply_price'] : null;
  $is_primary = isset($_POST['is_primary']) ? 1 : 0;
  
  if (add_product_to_vendor($vendor_id, $product_id, $supply_price, $is_primary)) {
    $session->msg("s", "Product added to vendor successfully.");
    redirect('manage_vendor_products.php?vendor_id=' . $vendor_id, false);
  } else {
    $session->msg("d", "Failed to add product to vendor.");
  }
}

// Handle remove product from vendor
if (isset($_GET['remove_product'])) {
  $product_id = (int)$_GET['remove_product'];
  if (remove_product_from_vendor($vendor_id, $product_id)) {
    $session->msg("s", "Product removed from vendor.");
    redirect('manage_vendor_products.php?vendor_id=' . $vendor_id, false);
  }
}

// Get vendor products
$vendor_products = get_vendor_products($vendor_id);

// Get all products not yet assigned
$assigned_product_ids = array_column($vendor_products, 'product_id');
$assigned_ids_sql = !empty($assigned_product_ids) ? implode(',', $assigned_product_ids) : '0';
$available_products = find_by_sql("SELECT * FROM products WHERE id NOT IN ({$assigned_ids_sql}) ORDER BY name ASC");
?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-th-large"></span>
          <span>Manage Products for: <?php echo htmlspecialchars($vendor['name']); ?></span>
        </strong>
        <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-default btn-sm pull-right" style="margin-top:-5px;">
          <span class="glyphicon glyphicon-arrow-left"></span> Back to Vendor
        </a>
      </div>
      <div class="panel-body">
        
        <!-- Add Product Form -->
        <div class="panel panel-info" style="margin-bottom: 20px;">
          <div class="panel-heading">
            <strong><i class="glyphicon glyphicon-plus"></i> Add Product to Vendor</strong>
          </div>
          <div class="panel-body">
            <form method="post" action="manage_vendor_products.php?vendor_id=<?php echo $vendor_id; ?>">
              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Select Product</label>
                    <select class="form-control" name="product_id" required>
                      <option value="">Choose Product...</option>
                      <?php foreach ($available_products as $product): ?>
                        <option value="<?php echo (int)$product['id']; ?>">
                          <?php echo htmlspecialchars($product['name']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Supply Price (Optional)</label>
                    <input type="number" class="form-control" name="supply_price" 
                           step="0.01" placeholder="0.00">
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Primary Supplier</label>
                    <select class="form-control" name="is_primary">
                      <option value="0">No</option>
                      <option value="1">Yes</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" name="add_product" class="btn btn-primary btn-block">
                      <i class="glyphicon glyphicon-plus"></i> Add
                    </button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Vendor Products List -->
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Product Name</th>
              <th>Category</th>
              <th>Supply Price</th>
              <th>Sale Price</th>
              <th>Stock</th>
              <th>Type</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($vendor_products) > 0): ?>
              <?php foreach ($vendor_products as $vp): ?>
                <tr>
                  <td><?php echo count_id(); ?></td>
                  <td>
                    <a href="edit_product.php?id=<?php echo $vp['product_id']; ?>" style="color: #667eea; font-weight: 600;">
                      <?php echo htmlspecialchars($vp['product_name'] ?? 'N/A'); ?>
                    </a>
                  </td>
                  <td><?php echo htmlspecialchars($vp['category_name'] ?? 'N/A'); ?></td>
                  <td>
                    <?php if ($vp['supply_price']): ?>
                      $<?php echo number_format($vp['supply_price'], 2); ?>
                    <?php else: ?>
                      <span style="color: #a0aec0;">Not set</span>
                    <?php endif; ?>
                  </td>
                  <td>$<?php echo number_format($vp['sale_price'], 2); ?></td>
                  <td><?php echo htmlspecialchars($vp['stock_quantity'] ?? '0'); ?></td>
                  <td>
                    <?php if ($vp['is_primary_supplier'] == 1): ?>
                      <span class="label label-primary">Primary</span>
                    <?php else: ?>
                      <span class="label label-default">Secondary</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="manage_vendor_products.php?vendor_id=<?php echo $vendor_id; ?>&remove_product=<?php echo $vp['product_id']; ?>" 
                       class="btn btn-danger btn-xs"
                       onclick="return confirm('Remove this product from vendor?');">
                      <i class="glyphicon glyphicon-remove"></i> Remove
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center" style="padding: 40px;">
                  <i class="glyphicon glyphicon-inbox" style="font-size: 48px; color: #cbd5e0; margin-bottom: 15px;"></i>
                  <div style="color: #718096;">No products assigned to this vendor</div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
