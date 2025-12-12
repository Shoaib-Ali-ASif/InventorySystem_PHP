<?php
$page_title = 'Edit product';
require_once('includes/load.php');
page_require_level(3);

$product = find_by_id('products', (int) $_GET['id']);
$all_categories = find_all('categories');
$all_photo = find_all('media');
$all_vendors = find_all('vendors');

if (!$product) {
  $session->msg("d", "Missing product id.");
  redirect('product.php');
}

if (isset($_POST['product'])) {
  $req_fields = array('product-title', 'product-categorie', 'product-quantity', 'buying-price', 'saleing-price');
  validate_fields($req_fields);

  if (empty($errors)) {
    $p_name = remove_junk($db->escape($_POST['product-title']));
    $p_cat  = (int) $_POST['product-categorie'];
    $p_qty  = remove_junk($db->escape($_POST['product-quantity']));
    $p_buy  = remove_junk($db->escape($_POST['buying-price']));
    $p_sale = remove_junk($db->escape($_POST['saleing-price']));

    // Photo
    if (is_null($_POST['product-photo']) || $_POST['product-photo'] === "") {
      $media_id = '0';
    } else {
      $media_id = remove_junk($db->escape($_POST['product-photo']));
    }

    // Expiry date
    if (!empty($_POST['expiry-date'])) {
      $expiry_date = remove_junk($db->escape($_POST['expiry-date']));
    } else {
      $expiry_date = null;
    }

    $vendor_id = isset($_POST['vendor_id']) && $_POST['vendor_id'] ? (int)$_POST['vendor_id'] : null;
    
    // UPDATE QUERY
    $query  = "UPDATE products SET";
    $query .= " name ='{$p_name}', quantity ='{$p_qty}',";
    $query .= " buy_price ='{$p_buy}', sale_price ='{$p_sale}',";
    $query .= " categorie_id ='{$p_cat}', media_id='{$media_id}',";
    $query .= " vendor_id = " . ($vendor_id ? "'{$vendor_id}'" : "NULL") . ",";
    $query .= " expiry_date = " . ($expiry_date ? "'{$expiry_date}'" : "NULL");
    $query .= " WHERE id ='{$product['id']}'";

    $result = $db->query($query);

    if ($result && $db->affected_rows() >= 0) {

      // Update vendor-product relationship if vendor changed
      if ($vendor_id) {
        require_once('includes/vendor_functions.php');
        $supply_price = $p_buy;
        add_product_to_vendor($vendor_id, $product['id'], $supply_price, true);
      }

      /* --------------------------------------------------------------------
         🔥 AUDIT LOG — PRODUCT UPDATED
      -------------------------------------------------------------------- */
      $user = current_user();
      $audit_details = json_encode([
        'product_id' => $product['id'],
        'product_name' => $p_name,
        'old_name' => $product['name'],
        'category_id' => $p_cat,
        'quantity' => $p_qty,
        'buy_price' => $p_buy,
        'sale_price' => $p_sale,
        'vendor_id' => $vendor_id,
        'media_id' => $media_id,
        'expiry_date' => $expiry_date
      ]);
      
      audit_log(
        $db,
        $user['id'],
        "Edited Product",
        "product",
        $product['id'],
        $audit_details
      );
      /* -------------------------------------------------------------------- */

      /* LOW STOCK EMAIL ALERT */
      $threshold = 10;
      if ($p_qty <= $threshold) {
        $to = "eagleshebi@gmail.com";
        $subject = "Low Stock Alert: {$p_name}";
        $message = "Product '{$p_name}' is running low.\n\nCurrent Quantity: {$p_qty}\nThreshold: {$threshold}";
        $headers = "From: noreply@inventory-system.com";
        @mail($to, $subject, $message, $headers);
      }

      $session->msg('s', "Product updated");
      redirect('product.php', false);

    } else {
      $session->msg('d', 'Sorry failed to update!');
      redirect('edit_product.php?id=' . $product['id'], false);
    }

  } else {
    $session->msg("d", $errors);
    redirect('edit_product.php?id=' . $product['id'], false);
  }
}
?>


<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="panel panel-default">
    <div class="panel-heading">
      <strong>
        <span class="glyphicon glyphicon-th"></span>
        <span>Edit Product</span>
      </strong>
      <a href="product.php" class="btn btn-default btn-sm pull-right" style="margin-top:-5px;">
        <span class="glyphicon glyphicon-arrow-left"></span> Back
      </a>
    </div>
    <div class="panel-body">
      <div class="col-md-7">
        <form method="post" action="edit_product.php?id=<?php echo (int) $product['id'] ?>">

          <!-- Product Title -->
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon">
                <i class="glyphicon glyphicon-th-large"></i>
              </span>
              <input type="text" class="form-control" name="product-title"
                value="<?php echo remove_junk($product['name']); ?>">
            </div>
          </div>

          <!-- Category & Photo -->
          <div class="form-group">
            <div class="row">
              <div class="col-md-6">
                <select class="form-control" name="product-categorie">
                  <option value="">Select a category</option>
                  <?php foreach ($all_categories as $cat): ?>
                    <option value="<?php echo (int) $cat['id']; ?>" <?php if ($product['categorie_id'] === $cat['id'])
                         echo "selected"; ?>>
                      <?php echo remove_junk($cat['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <select class="form-control" name="product-photo">
                  <option value="">No image</option>
                  <?php foreach ($all_photo as $photo): ?>
                    <option value="<?php echo (int) $photo['id']; ?>" <?php if ($product['media_id'] === $photo['id'])
                        echo "selected"; ?>>
                      <?php echo $photo['file_name'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>

          <!-- Vendor -->
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon">
                <i class="glyphicon glyphicon-briefcase"></i>
              </span>
              <select class="form-control" name="vendor_id">
                <option value="">No Vendor</option>
                <?php foreach ($all_vendors as $vendor): ?>
                  <option value="<?php echo (int) $vendor['id']; ?>" 
                    <?php if (isset($product['vendor_id']) && $product['vendor_id'] == $vendor['id']) echo "selected"; ?>>
                    <?php echo remove_junk($vendor['name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <!-- Quantity, Buying, Selling Price -->
          <div class="form-group">
            <div class="row">
              <div class="col-md-4">
                <div class="input-group">
                  <span class="input-group-addon">
                    <i class="glyphicon glyphicon-shopping-cart"></i>
                  </span>
                  <input type="number" class="form-control" name="product-quantity"
                    value="<?php echo remove_junk($product['quantity']); ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group">
                  <span class="input-group-addon">
                    <i class="glyphicon glyphicon-usd"></i>
                  </span>
                  <input type="number" class="form-control" name="buying-price"
                    value="<?php echo remove_junk($product['buy_price']); ?>">
                  <span class="input-group-addon">.00</span>
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group">
                  <span class="input-group-addon">
                    <i class="glyphicon glyphicon-usd"></i>
                  </span>
                  <input type="number" class="form-control" name="saleing-price"
                    value="<?php echo remove_junk($product['sale_price']); ?>">
                  <span class="input-group-addon">.00</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Expiry Date -->
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon">
                <i class="glyphicon glyphicon-calendar"></i>
              </span>
              <input type="date" class="form-control" name="expiry-date"
                value="<?php echo $product['expiry_date'] ?? ''; ?>">
            </div>
          </div>

          <button type="submit" name="product" class="btn btn-danger">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>