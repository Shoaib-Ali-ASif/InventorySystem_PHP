<?php
$page_title = 'Vendor Details';
require_once('includes/load.php');
require_once('includes/vendor_functions.php');
page_require_level(3);

$vendor_id = (int)$_GET['id'];
$vendor = get_vendor_details($vendor_id);

if (!$vendor) {
  $session->msg("d", "Vendor not found.");
  redirect('vendors.php');
}

// Get vendor products
$vendor_products = get_vendor_products($vendor_id);

// Get delivery history
$delivery_history = get_vendor_delivery_history($vendor_id, 10);

// Get ratings
$ratings = get_vendor_ratings($vendor_id, 10);

// Get performance stats
$performance = $vendor['delivery_performance'];
$rating_info = $vendor['average_rating'];
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .vendor-detail-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 25px;
  }
  
  .vendor-detail-header h1 {
    margin: 0 0 10px 0;
    font-size: 28px;
    font-weight: 700;
  }
  
  .info-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  
  .info-card-title {
    font-size: 18px;
    font-weight: 600;
    color: #667eea;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e2e8f0;
  }
  
  .info-row {
    display: flex;
    padding: 10px 0;
    border-bottom: 1px solid #e2e8f0;
  }
  
  .info-row:last-child {
    border-bottom: none;
  }
  
  .info-label {
    font-weight: 600;
    color: #4a5568;
    width: 200px;
    flex-shrink: 0;
  }
  
  .info-value {
    color: #2d3748;
    flex: 1;
  }
  
  .stat-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 15px;
  }
  
  .stat-value {
    font-size: 32px;
    font-weight: 700;
    margin: 10px 0;
  }
  
  .stat-label {
    font-size: 14px;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 1px;
  }
  
  .rating-display {
    font-size: 24px;
    color: #fbbf24;
    margin: 10px 0;
  }
  
  .table-modern {
    width: 100%;
  }
  
  .table-modern thead th {
    background: #f7fafc;
    font-weight: 600;
    color: #2d3748;
    padding: 12px;
    text-transform: uppercase;
    font-size: 12px;
  }
  
  .table-modern tbody td {
    padding: 12px;
    border-top: 1px solid #e2e8f0;
  }
  
  .badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 600;
  }
  
  .badge-primary {
    background: #4299e1;
    color: white;
  }
  
  .badge-success {
    background: #48bb78;
    color: white;
  }
  
  .badge-warning {
    background: #ed8936;
    color: white;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Header -->
<div class="vendor-detail-header">
  <div class="row">
    <div class="col-md-8">
      <h1><i class="glyphicon glyphicon-briefcase"></i> <?php echo htmlspecialchars($vendor['name']); ?></h1>
      <p style="margin: 0; opacity: 0.9;">
        <?php if ($vendor['status'] == 'active'): ?>
          <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 12px;">Active</span>
        <?php else: ?>
          <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 12px;">Inactive</span>
        <?php endif; ?>
      </p>
    </div>
    <div class="col-md-4 text-right">
      <a href="edit_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-lg" style="background: white; color: #667eea; font-weight: 600; margin-top: 10px;">
        <i class="glyphicon glyphicon-edit"></i> Edit Vendor
      </a>
    </div>
  </div>
</div>

<div class="row">
  <!-- Left Column -->
  <div class="col-md-8">
    <!-- Contact Information -->
    <div class="info-card">
      <div class="info-card-title">
        <i class="glyphicon glyphicon-phone"></i> Contact Information
      </div>
      <div class="info-row">
        <div class="info-label">Contact Person:</div>
        <div class="info-value"><?php echo htmlspecialchars($vendor['contact_person'] ?? 'N/A'); ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Phone Number:</div>
        <div class="info-value">
          <i class="glyphicon glyphicon-phone"></i> <?php echo htmlspecialchars($vendor['phone'] ?? $vendor['contact'] ?? 'N/A'); ?>
        </div>
      </div>
      <div class="info-row">
        <div class="info-label">Email Address:</div>
        <div class="info-value">
          <i class="glyphicon glyphicon-envelope"></i> 
          <a href="mailto:<?php echo htmlspecialchars($vendor['email'] ?? ''); ?>">
            <?php echo htmlspecialchars($vendor['email'] ?? 'N/A'); ?>
          </a>
        </div>
      </div>
      <div class="info-row">
        <div class="info-label">Address:</div>
        <div class="info-value"><?php echo nl2br(htmlspecialchars($vendor['address'] ?? 'N/A')); ?></div>
      </div>
    </div>

    <!-- Business Terms -->
    <div class="info-card">
      <div class="info-card-title">
        <i class="glyphicon glyphicon-file"></i> Business Terms
      </div>
      <div class="info-row">
        <div class="info-label">Payment Terms:</div>
        <div class="info-value">
          <?php if ($vendor['payment_terms']): ?>
            <?php echo nl2br(htmlspecialchars($vendor['payment_terms'])); ?>
          <?php else: ?>
            <span style="color: #a0aec0;">Not specified</span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Notes -->
    <?php if ($vendor['notes']): ?>
    <div class="info-card">
      <div class="info-card-title">
        <i class="glyphicon glyphicon-comment"></i> Notes / Remarks
      </div>
      <div style="color: #2d3748;">
        <?php echo nl2br(htmlspecialchars($vendor['notes'])); ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Products Supplied -->
    <div class="info-card">
      <div class="info-card-title" style="display: flex; justify-content: space-between; align-items: center;">
        <span>
          <i class="glyphicon glyphicon-th-large"></i> Products Supplied (<?php echo count($vendor_products); ?>)
        </span>
        <a href="manage_vendor_products.php?vendor_id=<?php echo $vendor_id; ?>" class="btn btn-sm btn-primary">
          <i class="glyphicon glyphicon-plus"></i> Manage Products
        </a>
      </div>
      <?php if (count($vendor_products) > 0): ?>
        <table class="table table-modern">
          <thead>
            <tr>
              <th>Product Name</th>
              <th>Category</th>
              <th>Supply Price</th>
              <th>Stock</th>
              <th>Type</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($vendor_products as $vp): ?>
              <tr>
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
                <td><?php echo htmlspecialchars($vp['stock_quantity'] ?? '0'); ?></td>
                <td>
                  <?php if ($vp['is_primary_supplier'] == 1): ?>
                    <span class="badge badge-primary">Primary</span>
                  <?php else: ?>
                    <span class="badge" style="background: #cbd5e0; color: #4a5568;">Secondary</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #a0aec0;">
          <i class="glyphicon glyphicon-inbox" style="font-size: 48px; margin-bottom: 15px;"></i>
          <div>No products assigned to this vendor</div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Delivery Performance History -->
    <div class="info-card">
      <div class="info-card-title" style="display: flex; justify-content: space-between; align-items: center;">
        <span>
          <i class="glyphicon glyphicon-time"></i> Recent Delivery History
        </span>
        <a href="add_delivery_history.php?vendor_id=<?php echo $vendor_id; ?>" class="btn btn-sm btn-success">
          <i class="glyphicon glyphicon-plus"></i> Add Delivery
        </a>
      </div>
      <?php if (count($delivery_history) > 0): ?>
        <table class="table table-modern">
          <thead>
            <tr>
              <th>Order Date</th>
              <th>Product</th>
              <th>Expected</th>
              <th>Actual</th>
              <th>Status</th>
              <th>Quality</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($delivery_history as $delivery): ?>
              <tr>
                <td><?php echo read_date($delivery['order_date']); ?></td>
                <td><?php echo htmlspecialchars($delivery['product_name'] ?? 'N/A'); ?></td>
                <td><?php echo $delivery['expected_delivery_date'] ? date('M d, Y', strtotime($delivery['expected_delivery_date'])) : 'N/A'; ?></td>
                <td><?php echo $delivery['actual_delivery_date'] ? date('M d, Y', strtotime($delivery['actual_delivery_date'])) : 'Pending'; ?></td>
                <td>
                  <?php if ($delivery['on_time'] == 1): ?>
                    <span class="badge badge-success">On Time</span>
                  <?php else: ?>
                    <span class="badge badge-warning">Delayed</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php 
                    $quality = (int)$delivery['quality_rating'];
                    for ($i = 0; $i < $quality; $i++) {
                      echo '<span style="color: #fbbf24;">★</span>';
                    }
                  ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #a0aec0;">
          <i class="glyphicon glyphicon-time" style="font-size: 48px; margin-bottom: 15px;"></i>
          <div>No delivery history recorded</div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Right Column - Statistics -->
  <div class="col-md-4">
    <!-- Rating -->
    <div class="info-card">
      <div class="info-card-title" style="display: flex; justify-content: space-between; align-items: center;">
        <span>
          <i class="glyphicon glyphicon-star"></i> Vendor Rating
        </span>
        <a href="vendor_rating.php?vendor_id=<?php echo $vendor_id; ?>" class="btn btn-sm btn-warning">
          <i class="glyphicon glyphicon-star"></i> Rate Vendor
        </a>
      </div>
      <div style="text-align: center; padding: 20px;">
        <?php if ($rating_info['count'] > 0): ?>
          <div class="rating-display">
            <?php 
              $rating = $rating_info['average'];
              $full_stars = floor($rating);
              $half_star = ($rating - $full_stars) >= 0.5;
              for ($i = 0; $i < $full_stars; $i++) {
                echo '★';
              }
              if ($half_star) {
                echo '☆';
              }
            ?>
          </div>
          <div style="font-size: 24px; font-weight: 700; color: #2d3748;">
            <?php echo number_format($rating, 1); ?> / 5.0
          </div>
          <div style="color: #718096; margin-top: 5px;">
            Based on <?php echo $rating_info['count']; ?> rating(s)
          </div>
        <?php else: ?>
          <div style="color: #a0aec0; font-size: 18px;">No ratings yet</div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Statistics -->
    <div class="info-card">
      <div class="info-card-title">
        <i class="glyphicon glyphicon-stats"></i> Performance Statistics
      </div>
      <div class="stat-box" style="background: linear-gradient(135deg, #4299e1 0%, #2b6cb0 100%);">
        <div class="stat-value"><?php echo $performance['total_deliveries']; ?></div>
        <div class="stat-label">Total Deliveries</div>
      </div>
      <div class="stat-box" style="background: linear-gradient(135deg, #48bb78 0%, #2f855a 100%);">
        <div class="stat-value"><?php echo $performance['on_time_percentage']; ?>%</div>
        <div class="stat-label">On-Time Delivery</div>
      </div>
      <div class="stat-box" style="background: linear-gradient(135deg, #ed8936 0%, #c05621 100%);">
        <div class="stat-value"><?php echo number_format($performance['avg_quality_rating'], 1); ?></div>
        <div class="stat-label">Avg Quality Rating</div>
      </div>
      <?php if ($performance['avg_delay_days'] > 0): ?>
      <div class="stat-box" style="background: linear-gradient(135deg, #f56565 0%, #c53030 100%);">
        <div class="stat-value"><?php echo number_format($performance['avg_delay_days'], 1); ?></div>
        <div class="stat-label">Avg Delay (Days)</div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Quick Info -->
    <div class="info-card">
      <div class="info-card-title">
        <i class="glyphicon glyphicon-info-sign"></i> Quick Information
      </div>
      <div class="info-row">
        <div class="info-label">Products:</div>
        <div class="info-value">
          <span class="badge badge-primary"><?php echo $vendor['products_count']; ?></span>
        </div>
      </div>
      <div class="info-row">
        <div class="info-label">Total Orders:</div>
        <div class="info-value"><?php echo $vendor['total_orders']; ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Created:</div>
        <div class="info-value">
          <?php echo $vendor['created_at'] ? read_date($vendor['created_at']) : 'N/A'; ?>
        </div>
      </div>
      <div class="info-row">
        <div class="info-label">Last Updated:</div>
        <div class="info-value">
          <?php echo $vendor['updated_at'] ? read_date($vendor['updated_at']) : 'N/A'; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
