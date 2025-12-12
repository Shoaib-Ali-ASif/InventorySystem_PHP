<?php
require_once('includes/load.php');
// Check what level user has permission to view this page
page_require_level(3);

// Fetch sale before deleting so we can log its details
$d_sale = find_by_id('sales', (int)$_GET['id']);
if (!$d_sale) {
  $session->msg("d", "Missing sale id.");
  redirect('sales.php');
}

// Delete sale
$delete_id = delete_by_id('sales', (int)$d_sale['id']);

if ($delete_id) {

    /* ---------------------------------------------------------
       🔥 AUDIT LOG — SALE DELETED
    ---------------------------------------------------------- */
    $user = current_user();
    audit_log(
      $db,
      $user['id'],                 // user ID
      "Deleted Sale",              // action
      "sale",                      // entity type
      $d_sale['id'],               // sale ID
      json_encode($d_sale)         // store deleted sale data
    );
    /* --------------------------------------------------------- */

    $session->msg("s", "Sale deleted.");
    redirect('sales.php');

} else {
    $session->msg("d", "Sale deletion failed.");
    redirect('sales.php');
}
?>

