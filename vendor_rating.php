<?php
$page_title = 'Rate Vendor';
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

// Handle rating submission
if (isset($_POST['submit_rating'])) {
  $overall_rating = (float)$_POST['overall_rating'];
  $price_rating = (int)$_POST['price_rating'];
  $quality_rating = (int)$_POST['quality_rating'];
  $delivery_rating = (int)$_POST['delivery_rating'];
  $service_rating = (int)$_POST['service_rating'];
  $communication_rating = (int)$_POST['communication_rating'];
  $comments = isset($_POST['comments']) ? $_POST['comments'] : null;
  
  $user = current_user();
  $rated_by = $user ? $user['id'] : null;
  
  if (add_vendor_rating($vendor_id, $overall_rating, $price_rating, $quality_rating,
                       $delivery_rating, $service_rating, $communication_rating,
                       $comments, $rated_by)) {
    $session->msg("s", "Rating submitted successfully!");
    redirect('view_vendor.php?id=' . $vendor_id, false);
  } else {
    $session->msg("d", "Failed to submit rating.");
  }
}

// Get existing ratings
$ratings = get_vendor_ratings($vendor_id, 20);
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .rating-form-section {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  
  .rating-input-group {
    margin-bottom: 25px;
  }
  
  .rating-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 10px;
    display: block;
  }
  
  .star-rating {
    display: flex;
    gap: 5px;
    font-size: 28px;
    color: #cbd5e0;
  }
  
  .star-rating input[type="radio"] {
    display: none;
  }
  
  .star-rating label {
    cursor: pointer;
    transition: color 0.2s;
  }
  
  .star-rating label:hover,
  .star-rating input[type="radio"]:checked ~ label,
  .star-rating label:hover ~ label {
    color: #fbbf24;
  }
  
  .rating-value-display {
    margin-left: 15px;
    font-weight: 600;
    color: #667eea;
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
          <span class="glyphicon glyphicon-star"></span>
          <span>Rate Vendor: <?php echo htmlspecialchars($vendor['name']); ?></span>
        </strong>
        <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-default btn-sm pull-right" style="margin-top:-5px;">
          <span class="glyphicon glyphicon-arrow-left"></span> Back
        </a>
      </div>
      <div class="panel-body">
        <form method="post" action="vendor_rating.php?vendor_id=<?php echo $vendor_id; ?>">
          
          <!-- Overall Rating -->
          <div class="rating-form-section">
            <div class="rating-input-group">
              <label class="rating-label">Overall Rating <span style="color: #e53e3e;">*</span></label>
              <div class="star-rating">
                <input type="radio" name="overall_rating" id="overall_5" value="5" required>
                <label for="overall_5">★</label>
                <input type="radio" name="overall_rating" id="overall_4" value="4">
                <label for="overall_4">★</label>
                <input type="radio" name="overall_rating" id="overall_3" value="3">
                <label for="overall_3">★</label>
                <input type="radio" name="overall_rating" id="overall_2" value="2">
                <label for="overall_2">★</label>
                <input type="radio" name="overall_rating" id="overall_1" value="1">
                <label for="overall_1">★</label>
                <span class="rating-value-display" id="overall_display">Select rating</span>
              </div>
            </div>
          </div>

          <!-- Detailed Ratings -->
          <div class="rating-form-section">
            <h4 style="margin-bottom: 20px; color: #667eea;">Detailed Ratings</h4>
            
            <div class="rating-input-group">
              <label class="rating-label">Price Competitiveness</label>
              <div class="star-rating">
                <input type="radio" name="price_rating" id="price_5" value="5" checked>
                <label for="price_5">★</label>
                <input type="radio" name="price_rating" id="price_4" value="4">
                <label for="price_4">★</label>
                <input type="radio" name="price_rating" id="price_3" value="3">
                <label for="price_3">★</label>
                <input type="radio" name="price_rating" id="price_2" value="2">
                <label for="price_2">★</label>
                <input type="radio" name="price_rating" id="price_1" value="1">
                <label for="price_1">★</label>
              </div>
            </div>

            <div class="rating-input-group">
              <label class="rating-label">Product Quality</label>
              <div class="star-rating">
                <input type="radio" name="quality_rating" id="quality_5" value="5" checked>
                <label for="quality_5">★</label>
                <input type="radio" name="quality_rating" id="quality_4" value="4">
                <label for="quality_4">★</label>
                <input type="radio" name="quality_rating" id="quality_3" value="3">
                <label for="quality_3">★</label>
                <input type="radio" name="quality_rating" id="quality_2" value="2">
                <label for="quality_2">★</label>
                <input type="radio" name="quality_rating" id="quality_1" value="1">
                <label for="quality_1">★</label>
              </div>
            </div>

            <div class="rating-input-group">
              <label class="rating-label">Delivery Performance</label>
              <div class="star-rating">
                <input type="radio" name="delivery_rating" id="delivery_5" value="5" checked>
                <label for="delivery_5">★</label>
                <input type="radio" name="delivery_rating" id="delivery_4" value="4">
                <label for="delivery_4">★</label>
                <input type="radio" name="delivery_rating" id="delivery_3" value="3">
                <label for="delivery_3">★</label>
                <input type="radio" name="delivery_rating" id="delivery_2" value="2">
                <label for="delivery_2">★</label>
                <input type="radio" name="delivery_rating" id="delivery_1" value="1">
                <label for="delivery_1">★</label>
              </div>
            </div>

            <div class="rating-input-group">
              <label class="rating-label">Service Quality</label>
              <div class="star-rating">
                <input type="radio" name="service_rating" id="service_5" value="5" checked>
                <label for="service_5">★</label>
                <input type="radio" name="service_rating" id="service_4" value="4">
                <label for="service_4">★</label>
                <input type="radio" name="service_rating" id="service_3" value="3">
                <label for="service_3">★</label>
                <input type="radio" name="service_rating" id="service_2" value="2">
                <label for="service_2">★</label>
                <input type="radio" name="service_rating" id="service_1" value="1">
                <label for="service_1">★</label>
              </div>
            </div>

            <div class="rating-input-group">
              <label class="rating-label">Communication</label>
              <div class="star-rating">
                <input type="radio" name="communication_rating" id="communication_5" value="5" checked>
                <label for="communication_5">★</label>
                <input type="radio" name="communication_rating" id="communication_4" value="4">
                <label for="communication_4">★</label>
                <input type="radio" name="communication_rating" id="communication_3" value="3">
                <label for="communication_3">★</label>
                <input type="radio" name="communication_rating" id="communication_2" value="2">
                <label for="communication_2">★</label>
                <input type="radio" name="communication_rating" id="communication_1" value="1">
                <label for="communication_1">★</label>
              </div>
            </div>
          </div>

          <!-- Comments -->
          <div class="rating-form-section">
            <div class="form-group">
              <label class="rating-label">Comments (Optional)</label>
              <textarea class="form-control" name="comments" rows="5" 
                        placeholder="Share your experience with this vendor..."></textarea>
            </div>
          </div>

          <div class="form-group" style="margin-top: 30px;">
            <button type="submit" name="submit_rating" class="btn btn-primary btn-lg">
              <i class="glyphicon glyphicon-star"></i> Submit Rating
            </button>
            <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-default btn-lg" style="margin-left: 10px;">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Recent Ratings -->
  <div class="col-md-4">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong><i class="glyphicon glyphicon-list"></i> Recent Ratings</strong>
      </div>
      <div class="panel-body">
        <?php if (count($ratings) > 0): ?>
          <?php foreach ($ratings as $rating): ?>
            <div style="padding: 15px; border-bottom: 1px solid #e2e8f0; margin-bottom: 10px;">
              <div style="font-size: 18px; color: #fbbf24; margin-bottom: 5px;">
                <?php 
                  $stars = (int)$rating['overall_rating'];
                  for ($i = 0; $i < $stars; $i++) {
                    echo '★';
                  }
                ?>
                <span style="color: #2d3748; font-size: 14px; margin-left: 5px;">
                  <?php echo number_format($rating['overall_rating'], 1); ?>
                </span>
              </div>
              <div style="font-size: 12px; color: #718096; margin-bottom: 5px;">
                By: <?php echo htmlspecialchars($rating['rated_by_name'] ?? 'Anonymous'); ?>
                on <?php echo read_date($rating['created_at']); ?>
              </div>
              <?php if ($rating['comments']): ?>
                <div style="font-size: 13px; color: #4a5568; margin-top: 5px;">
                  "<?php echo htmlspecialchars(substr($rating['comments'], 0, 100)); ?>"
                  <?php if (strlen($rating['comments']) > 100) echo '...'; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div style="text-align: center; padding: 40px; color: #a0aec0;">
            <i class="glyphicon glyphicon-star-empty" style="font-size: 48px; margin-bottom: 15px;"></i>
            <div>No ratings yet</div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
// Update overall rating display
document.querySelectorAll('input[name="overall_rating"]').forEach(radio => {
  radio.addEventListener('change', function() {
    const value = this.value;
    const display = document.getElementById('overall_display');
    display.textContent = value + ' / 5.0';
  });
});
</script>

<?php include_once('layouts/footer.php'); ?>
