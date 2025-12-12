<?php
$page_title = 'Add Product';
require_once('includes/load.php');
page_require_level(3);

$all_categories = find_all('categories');
$all_photo = find_all('media');
$all_vendors = find_all('vendors');

if (isset($_POST['add_product'])) {
  $req_fields = array('product-title', 'product-categorie', 'product-quantity', 'buying-price', 'saleing-price');
  validate_fields($req_fields);

  if (empty($errors)) {
    $p_name = remove_junk($db->escape($_POST['product-title']));
    $p_cat = remove_junk($db->escape($_POST['product-categorie']));
    $p_qty = remove_junk($db->escape($_POST['product-quantity']));
    $p_buy = remove_junk($db->escape($_POST['buying-price']));
    $p_sale = remove_junk($db->escape($_POST['saleing-price']));

    $media_id = empty($_POST['product-photo']) ? '0' : remove_junk($db->escape($_POST['product-photo']));

    // Expiry date
    $expiry_date = (!empty($_POST['expiry-date']))
      ? remove_junk($db->escape($_POST['expiry-date']))
      : null;

    $date = make_date();

    $vendor_id = isset($_POST['vendor_id']) && $_POST['vendor_id'] ? (int)$_POST['vendor_id'] : null;
    
    $query = "INSERT INTO products (";
    $query .= "name, quantity, buy_price, sale_price, categorie_id, media_id, vendor_id, date, expiry_date";
    $query .= ") VALUES (";
    $query .= "'{$p_name}', '{$p_qty}', '{$p_buy}', '{$p_sale}', '{$p_cat}', '{$media_id}', ";
    $query .= $vendor_id ? "'{$vendor_id}'" : "NULL";
    $query .= ", '{$date}', ";
    $query .= $expiry_date ? "'{$expiry_date}'" : "NULL";
    $query .= ")";
    $query .= " ON DUPLICATE KEY UPDATE name='{$p_name}'";

    if ($db->query($query)) {

      // Get inserted product ID
      $product_id = $db->insert_id();

      // Link product to vendor if vendor selected
      if ($vendor_id) {
        require_once('includes/vendor_functions.php');
        $supply_price = $p_buy; // Use buy price as supply price
        add_product_to_vendor($vendor_id, $product_id, $supply_price, true);
      }

      // 🔥🔥 AUDIT LOG – PRODUCT ADDED
      $user = current_user();
      $audit_details = json_encode([
        'product_id' => $product_id,
        'product_name' => $p_name,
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
        $user['id'],             // user ID
        "Added Product",         // action
        "product",               // entity type
        $product_id,             // new product ID
        $audit_details           // details with product name
      );
      // 🔥🔥 END AUDIT LOG

      $session->msg('s', "Product added");
      redirect('add_product.php', false);
    } else {
      $session->msg('d', 'Sorry failed to add product!');
      redirect('product.php', false);
    }

  } else {
    $session->msg("d", $errors);
    redirect('add_product.php', false);
  }
}
?>


<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Modern Page Header -->
<div class="page-header-modern">
  <h1>
    <i class="fa fa-plus-circle"></i>
    <span>Add New Product</span>
  </h1>
  <p>Fill in the product details below</p>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="panel-modern">
      <div class="panel-heading-modern">
        <h2>
          <i class="fa fa-th-large"></i>
          <span>Product Information</span>
        </h2>
        <a href="product.php" class="add-btn-modern" style="background: linear-gradient(135deg, #718096, #4a5568);">
          <i class="fa fa-arrow-left"></i>
          <span>Back</span>
        </a>
      </div>
      <div class="panel-body-modern">
        <form method="post" action="add_product.php" class="clearfix">

          <!-- Product Title -->
          <div class="form-group">
            <label for="product-title" class="form-label">
              <i class="fa fa-th-large"></i> Product Title <span class="required">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-th-large"></i>
              </span>
              <input type="text" class="form-control" id="product-title" name="product-title" placeholder="Product Title" required>
            </div>
          </div>

          <!-- Category -->
          <div class="form-group">
            <label for="product-categorie" class="form-label">
              <i class="fa fa-folder"></i> Product Category <span class="required">*</span>
            </label>
            <select class="form-control" id="product-categorie" name="product-categorie" required>
              <option value="">Select Product Category</option>
              <?php foreach ($all_categories as $cat): ?>
                <option value="<?php echo (int) $cat['id'] ?>">
                  <?php echo $cat['name'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Photo -->
          <div class="form-group">
            <label for="product-photo" class="form-label">
              <i class="fa fa-image"></i> Product Photo
            </label>
            <select class="form-control" id="product-photo" name="product-photo">
              <option value="">Select Product Photo</option>
              <?php foreach ($all_photo as $photo): ?>
                <option value="<?php echo (int) $photo['id'] ?>">
                  <?php echo $photo['file_name'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Vendor -->
          <div class="form-group">
            <label for="vendor_id" class="form-label">
              <i class="fa fa-briefcase"></i> Primary Vendor (Optional)
            </label>
            <select class="form-control" id="vendor_id" name="vendor_id">
              <option value="">Select Vendor</option>
              <?php foreach ($all_vendors as $vendor): ?>
                <option value="<?php echo (int) $vendor['id'] ?>">
                  <?php echo htmlspecialchars($vendor['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small style="color: #718096; font-size: 12px;">
              Select the primary vendor/supplier for this product
            </small>
          </div>

          <!-- Quantity -->
          <div class="form-group">
            <label for="product-quantity" class="form-label">
              <i class="fa fa-shopping-cart"></i> Product Quantity <span class="required">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-shopping-cart"></i>
              </span>
              <input type="number" class="form-control" id="product-quantity" name="product-quantity" placeholder="Product Quantity" min="0" required>
            </div>
          </div>

          <!-- Buying Price -->
          <div class="form-group">
            <label for="buying-price" class="form-label">
              <i class="fa fa-dollar-sign"></i> Buying Price <span class="required">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-dollar-sign"></i>
              </span>
              <input type="number" class="form-control" id="buying-price" name="buying-price" placeholder="Buying Price" step="0.01" min="0" required>
              <span class="input-group-addon">.00</span>
            </div>
          </div>

          <!-- Selling Price -->
          <div class="form-group">
            <label for="saleing-price" class="form-label">
              <i class="fa fa-dollar-sign"></i> Selling Price <span class="required">*</span>
            </label>
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-dollar-sign"></i>
              </span>
              <input type="number" class="form-control" id="saleing-price" name="saleing-price" placeholder="Selling Price" step="0.01" min="0" required>
              <span class="input-group-addon">.00</span>
            </div>
          </div>

          <!-- Expiry Date -->
          <div class="form-group">
            <label for="expiry-date" class="form-label">
              <i class="fa fa-calendar"></i> Expiry Date (Optional)
            </label>
            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-calendar"></i>
              </span>
              <input type="date" class="form-control" id="expiry-date" name="expiry-date" placeholder="Expiry Date">
            </div>
          </div>

          <div class="form-group" style="margin-top: 2rem;">
            <button type="submit" name="add_product" class="btn btn-danger btn-lg" style="width: 100%; padding: 1rem;">
              <i class="fa fa-plus-circle"></i> Add Product
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>