<?php
$page_title = 'Audit Log';
require_once('includes/load.php');
page_require_level(1);

// Fetch audit logs with username
$result = $db->query("
    SELECT audit_log.*, users.name AS username
    FROM audit_log
    LEFT JOIN users ON users.id = audit_log.user_id
    ORDER BY audit_log.id DESC
");
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel panel-default">
  <div class="panel-heading">
    <strong><span class="glyphicon glyphicon-list-alt"></span> Audit Log</strong>
  </div>

  <div class="panel-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
            <th>User ID</th>
            <th>User</th>
            <th>Action</th>
            <th>Entity</th>
            <th>Entity ID</th>
            <th>Product/Order Name</th>
            <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $db->fetch_assoc($result)): ?>
        <?php
          // Parse details JSON to extract product/order name
          $details = json_decode($row['details'], true);
          $display_name = '';
          
          if ($details) {
            // Priority 1: product_name (for products and orders)
            if (isset($details['product_name'])) {
              $display_name = htmlspecialchars($details['product_name']);
            }
            // Priority 2: name field (for deleted products)
            elseif (isset($details['name'])) {
              $display_name = htmlspecialchars($details['name']);
            }
            // Priority 3: product-title (for old format product adds)
            elseif (isset($details['product-title'])) {
              $display_name = htmlspecialchars($details['product-title']);
            }
            // Priority 4: For orders - get product name from product_id if available
            elseif (isset($details['product_id']) && $row['entity_type'] == 'order') {
              $product = find_by_id('products', $details['product_id']);
              if ($product) {
                $display_name = htmlspecialchars($product['name']);
              }
            }
          }
          
          // If still no name, show entity ID
          if (empty($display_name)) {
            $display_name = '<span class="text-muted">ID: ' . $row['entity_id'] . '</span>';
          }
        ?>
        <tr>
            <td><?= remove_junk($row['user_id']); ?></td>
            <td><?= remove_junk($row['username'] ?: 'System'); ?></td>
            <td><?= remove_junk($row['action']); ?></td>
            <td><?= remove_junk($row['entity_type']); ?></td>
            <td><?= remove_junk($row['entity_id']); ?></td>
            <td><strong><?= $display_name; ?></strong></td>
            <td><?= remove_junk($row['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
