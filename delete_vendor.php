<?php
require_once('includes/load.php');
page_require_level(3);

$vendor = find_by_id('vendors', (int)$_GET['id']);
if (!$vendor) {
  $session->msg("d", "Vendor not found.");
  redirect('vendors.php');
}

// Check if vendor has products assigned
$check_products = $db->query("SELECT COUNT(*) as count FROM vendor_products WHERE vendor_id = {$vendor['id']}");
$product_count = $db->fetch_assoc($check_products)['count'] ?? 0;

if ($product_count > 0) {
  $session->msg("d", "Cannot delete vendor. {$product_count} product(s) are assigned to this vendor. Please remove products first.");
  redirect('vendors.php');
}

$query = "DELETE FROM vendors WHERE id='{$vendor['id']}'";

if ($db->query($query)) {
  // Log audit trail
  $user = current_user();
  if ($user) {
    $audit_details = json_encode([
      'vendor_id' => $vendor['id'],
      'vendor_name' => $vendor['name']
    ]);
    
    audit_log(
      $db,
      $user['id'],
      'Deleted Vendor',
      'vendor',
      $vendor['id'],
      $audit_details
    );
  }
  
  $session->msg("s", "Vendor deleted successfully.");
} else {
  $session->msg("d", "Failed to delete vendor.");
}

redirect('vendors.php');
