<?php
$page_title = 'Edit Vendor';
require_once('includes/load.php');
require_once('includes/vendor_functions.php');
page_require_level(3);

$vendor = find_by_id('vendors', (int)$_GET['id']);
if (!$vendor) {
  $session->msg("d", "Missing vendor ID.");
  redirect('vendors.php');
}

if (isset($_POST['update_vendor'])) {
  $req_fields = array('name', 'contact_person', 'phone', 'email', 'address');
  validate_fields($req_fields);

  if (empty($errors)) {
    $name = remove_junk($db->escape($_POST['name']));
    $contact_person = remove_junk($db->escape($_POST['contact_person']));
    $phone = remove_junk($db->escape($_POST['phone']));
    $email = remove_junk($db->escape($_POST['email']));
    $address = remove_junk($db->escape($_POST['address']));
    $payment_terms = isset($_POST['payment_terms']) ? remove_junk($db->escape($_POST['payment_terms'])) : null;
    $notes = isset($_POST['notes']) ? remove_junk($db->escape($_POST['notes'])) : null;
    $status = isset($_POST['status']) ? remove_junk($db->escape($_POST['status'])) : 'active';

    $query = "UPDATE vendors SET 
              name = '{$name}',
              contact_person = '{$contact_person}',
              phone = '{$phone}',
              email = '{$email}',
              address = '{$address}',
              payment_terms = " . ($payment_terms ? "'{$payment_terms}'" : "NULL") . ",
              notes = " . ($notes ? "'{$notes}'" : "NULL") . ",
              status = '{$status}',
              updated_at = NOW()
              WHERE id = '{$vendor['id']}'";

    if ($db->query($query)) {
      // Log audit trail
      $user = current_user();
      if ($user) {
        $audit_details = json_encode([
          'vendor_id' => $vendor['id'],
          'vendor_name' => $name,
          'old_name' => $vendor['name'],
          'contact_person' => $contact_person,
          'phone' => $phone,
          'email' => $email
        ]);
        
        audit_log(
          $db,
          $user['id'],
          'Edited Vendor',
          'vendor',
          $vendor['id'],
          $audit_details
        );
      }
      
      $session->msg("s", "Vendor updated successfully!");
      redirect('vendors.php', false);
    } else {
      $session->msg("d", "Failed to update vendor.");
      redirect('edit_vendor.php?id='.$vendor['id'], false);
    }
  } else {
    $session->msg("d", $errors);
    redirect('edit_vendor.php?id='.$vendor['id'], false);
  }
}
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .vendor-form-section {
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
  
  .required {
    color: #e53e3e;
  }
  
  .form-control {
    width: 100%;
    padding: 10px 15px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
  }
  
  .form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .btn-submit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }
</style>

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
          <span class="glyphicon glyphicon-edit"></span>
          <span>Edit Vendor</span>
        </strong>
        <a href="vendors.php" class="btn btn-default btn-sm pull-right" style="margin-top:-5px;">
          <span class="glyphicon glyphicon-arrow-left"></span> Back
        </a>
      </div>
      <div class="panel-body">
        <form method="post" action="edit_vendor.php?id=<?php echo (int)$vendor['id']; ?>">
          
          <!-- Basic Information -->
          <div class="vendor-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-info-sign"></i> Basic Information
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">
                    Vendor Name <span class="required">*</span>
                  </label>
                  <input type="text" class="form-control" name="name" required 
                         value="<?php echo htmlspecialchars($vendor['name']); ?>">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">
                    Contact Person <span class="required">*</span>
                  </label>
                  <input type="text" class="form-control" name="contact_person" required 
                         value="<?php echo htmlspecialchars($vendor['contact_person'] ?? ''); ?>">
                </div>
              </div>
            </div>
          </div>

          <!-- Contact Information -->
          <div class="vendor-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-phone"></i> Contact Information
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">
                    Phone Number <span class="required">*</span>
                  </label>
                  <input type="tel" class="form-control" name="phone" required 
                         value="<?php echo htmlspecialchars($vendor['phone'] ?? $vendor['contact'] ?? ''); ?>">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">
                    Email Address <span class="required">*</span>
                  </label>
                  <input type="email" class="form-control" name="email" required 
                         value="<?php echo htmlspecialchars($vendor['email'] ?? ''); ?>">
                </div>
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">
                Address <span class="required">*</span>
              </label>
              <textarea class="form-control" name="address" rows="3" required><?php echo htmlspecialchars($vendor['address'] ?? ''); ?></textarea>
            </div>
          </div>

          <!-- Business Terms -->
          <div class="vendor-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-file"></i> Business Terms
            </div>
            
            <div class="form-group">
              <label class="form-label">Payment Terms</label>
              <textarea class="form-control" name="payment_terms" rows="3"><?php echo htmlspecialchars($vendor['payment_terms'] ?? ''); ?></textarea>
            </div>
          </div>

          <!-- Additional Information -->
          <div class="vendor-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-comment"></i> Additional Information
            </div>
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">Status</label>
                  <select class="form-control" name="status">
                    <option value="active" <?php echo ($vendor['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo ($vendor['status'] ?? 'active') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                  </select>
                </div>
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Notes / Remarks</label>
              <textarea class="form-control" name="notes" rows="4"><?php echo htmlspecialchars($vendor['notes'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="form-group" style="margin-top: 30px;">
            <button type="submit" name="update_vendor" class="btn-submit">
              <i class="glyphicon glyphicon-ok"></i> Update Vendor
            </button>
            <a href="vendors.php" class="btn btn-default" style="margin-left: 10px;">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
