<?php
$page_title = 'Add Delivery History';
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

// Handle form submission
if (isset($_POST['add_delivery'])) {
  $order_date = $_POST['order_date'];
  $expected_date = isset($_POST['expected_delivery_date']) ? $_POST['expected_delivery_date'] : null;
  $actual_date = isset($_POST['actual_delivery_date']) ? $_POST['actual_delivery_date'] : null;
  $product_id = isset($_POST['product_id']) && $_POST['product_id'] ? (int)$_POST['product_id'] : null;
  $quantity_ordered = isset($_POST['quantity_ordered']) ? (int)$_POST['quantity_ordered'] : null;
  $quantity_received = isset($_POST['quantity_received']) ? (int)$_POST['quantity_received'] : null;
  $quality_rating = isset($_POST['quality_rating']) ? (int)$_POST['quality_rating'] : 5;
  $notes = isset($_POST['notes']) ? $_POST['notes'] : null;
  
  if (add_vendor_delivery($vendor_id, $order_date, $expected_date, $actual_date,
                          $product_id, $quantity_ordered, $quantity_received,
                          $quality_rating, $notes)) {
    $session->msg("s", "Delivery history added successfully!");
    redirect('view_vendor.php?id=' . $vendor_id, false);
  } else {
    $session->msg("d", "Failed to add delivery history.");
  }
}

// Get vendor products for dropdown
$vendor_products = get_vendor_products($vendor_id);
$all_products = find_all('products');
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .delivery-form-section {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  
  .form-section-title {
    font-size: 18px;
    font-weight: 600;
    color: #667eea;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e2e8f0;
  }
  
  .form-group {
    margin-bottom: 20px;
  }
  
  .form-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
    display: block;
  }
  
  .form-control {
    width: 100%;
    padding: 10px 15px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
  }
  
  .form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .star-rating-select {
    display: flex;
    gap: 10px;
    align-items: center;
  }
  
  .star-rating-select select {
    flex: 1;
  }
  
  .star-preview {
    font-size: 20px;
    color: #fbbf24;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-time"></span>
          <span>Add Delivery History for: <?php echo htmlspecialchars($vendor['name']); ?></span>
        </strong>
        <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-default btn-sm pull-right" style="margin-top:-5px;">
          <span class="glyphicon glyphicon-arrow-left"></span> Back
        </a>
      </div>
      <div class="panel-body">
        <form method="post" action="add_delivery_history.php?vendor_id=<?php echo $vendor_id; ?>">
          
          <!-- Order Information -->
          <div class="delivery-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-calendar"></i> Order Information
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Order Date <span style="color: #e53e3e;">*</span></label>
                  <input type="datetime-local" class="form-control" name="order_date" required 
                         value="<?php echo date('Y-m-d\TH:i'); ?>">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Product (Optional)</label>
                  <select class="form-control" name="product_id">
                    <option value="">Select Product</option>
                    <?php foreach ($all_products as $product): ?>
                      <option value="<?php echo (int)$product['id']; ?>">
                        <?php echo htmlspecialchars($product['name']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Quantity Ordered</label>
                  <input type="number" class="form-control" name="quantity_ordered" min="0" 
                         placeholder="0">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Quantity Received</label>
                  <input type="number" class="form-control" name="quantity_received" min="0" 
                         placeholder="0">
                </div>
              </div>
            </div>
          </div>

          <!-- Delivery Dates -->
          <div class="delivery-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-send"></i> Delivery Dates
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Expected Delivery Date</label>
                  <input type="date" class="form-control" name="expected_delivery_date">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Actual Delivery Date</label>
                  <input type="date" class="form-control" name="actual_delivery_date">
                </div>
              </div>
            </div>
          </div>

          <!-- Quality Rating -->
          <div class="delivery-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-star"></i> Quality Rating
            </div>
            
            <div class="form-group">
              <label class="form-label">Quality Rating</label>
              <div class="star-rating-select">
                <select class="form-control" name="quality_rating" id="quality_rating">
                  <option value="5" selected>5 - Excellent</option>
                  <option value="4">4 - Very Good</option>
                  <option value="3">3 - Good</option>
                  <option value="2">2 - Fair</option>
                  <option value="1">1 - Poor</option>
                </select>
                <span class="star-preview" id="quality_preview">★★★★★</span>
              </div>
            </div>
          </div>

          <!-- Notes -->
          <div class="delivery-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-comment"></i> Additional Notes
            </div>
            
            <div class="form-group">
              <label class="form-label">Notes</label>
              <textarea class="form-control" name="notes" rows="4" 
                        placeholder="Any additional notes about this delivery..."></textarea>
            </div>
          </div>

          <div class="form-group" style="margin-top: 30px;">
            <button type="submit" name="add_delivery" class="btn btn-primary btn-lg">
              <i class="glyphicon glyphicon-ok"></i> Add Delivery History
            </button>
            <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-default btn-lg" style="margin-left: 10px;">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('quality_rating').addEventListener('change', function() {
  const rating = parseInt(this.value);
  const preview = document.getElementById('quality_preview');
  preview.textContent = '★'.repeat(rating) + '☆'.repeat(5 - rating);
});
</script>

<?php include_once('layouts/footer.php'); ?>
