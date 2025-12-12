<?php
require_once('includes/load.php');
// Check what level user has permission to view this page
page_require_level(3);

// Fetch product before deleting (so we have its data for logging)
$product = find_by_id('products', (int) $_GET['id']);
if (!$product) {
  $session->msg("d", "Missing Product id.");
  redirect('product.php');
}

// Delete product
$delete_id = delete_by_id('products', (int) $product['id']);

if ($delete_id) {

  /* ---------------------------------------------------------
     🔥 AUDIT LOG — PRODUCT DELETED
  ---------------------------------------------------------- */
  $user = current_user();
  $audit_details = json_encode([
    'product_id' => $product['id'],
    'product_name' => $product['name'],
    'quantity' => $product['quantity'],
    'buy_price' => $product['buy_price'],
    'sale_price' => $product['sale_price'],
    'category_id' => $product['categorie_id'],
    'deleted_at' => make_date()
  ]);
  
  audit_log(
    $db,
    $user['id'],               // user ID
    "Deleted Product",         // action
    "product",                 // entity type
    $product['id'],            // deleted product ID
    $audit_details             // store deleted product data with name
  );
  /* --------------------------------------------------------- */

  $session->msg("s", "Product deleted.");
  redirect('product.php');

} else {
  $session->msg("d", "Product deletion failed.");
  redirect('product.php');
}
?>