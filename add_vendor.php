<?php
$page_title = 'Add Vendor';
require_once('includes/load.php');
page_require_level(3);

if (isset($_POST['add_vendor'])) {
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

    $query = "INSERT INTO vendors 
              (name, contact_person, phone, email, address, payment_terms, notes, status, created_at) 
              VALUES 
              ('{$name}', '{$contact_person}', '{$phone}', '{$email}', '{$address}', 
               " . ($payment_terms ? "'{$payment_terms}'" : "NULL") . ",
               " . ($notes ? "'{$notes}'" : "NULL") . ",
               '{$status}', NOW())";
    
    if ($db->query($query)) {
      $vendor_id = $db->insert_id();
      
      // Log audit trail
      $user = current_user();
      if ($user) {
        $audit_details = json_encode([
          'vendor_id' => $vendor_id,
          'vendor_name' => $name,
          'contact_person' => $contact_person,
          'phone' => $phone,
          'email' => $email
        ]);
        
        audit_log(
          $db,
          $user['id'],
          'Added Vendor',
          'vendor',
          $vendor_id,
          $audit_details
        );
      }
      
      $session->msg("s", "Vendor added successfully!");
      redirect('vendors.php', false);
    } else {
      $session->msg("d", "Failed to add Vendor.");
      redirect('add_vendor.php', false);
    }
  } else {
    $session->msg("d", $errors);
    redirect('add_vendor.php', false);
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
          <span class="glyphicon glyphicon-plus"></span>
          <span>Add New Vendor</span>
        </strong>
        <a href="vendors.php" class="btn btn-default btn-sm pull-right" style="margin-top:-5px;">
          <span class="glyphicon glyphicon-arrow-left"></span> Back
        </a>
      </div>
      <div class="panel-body">
        <form method="post" action="add_vendor.php">
          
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
                         placeholder="Enter vendor company name">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">
                    Contact Person <span class="required">*</span>
                  </label>
                  <input type="text" class="form-control" name="contact_person" required 
                         placeholder="Primary contact person name">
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
                         placeholder="+1 (555) 123-4567">
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label class="form-label">
                    Email Address <span class="required">*</span>
                  </label>
                  <input type="email" class="form-control" name="email" required 
                         placeholder="vendor@example.com">
                </div>
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">
                Address <span class="required">*</span>
              </label>
              <textarea class="form-control" name="address" rows="3" required 
                        placeholder="Complete vendor address"></textarea>
            </div>
          </div>

          <!-- Business Terms -->
          <div class="vendor-form-section">
            <div class="form-section-title">
              <i class="glyphicon glyphicon-file"></i> Business Terms
            </div>
            
            <div class="form-group">
              <label class="form-label">Payment Terms</label>
              <textarea class="form-control" name="payment_terms" rows="3" 
                        placeholder="e.g., Net 30, COD, 50% advance, etc."></textarea>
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
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                  </select>
                </div>
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Notes / Remarks</label>
              <textarea class="form-control" name="notes" rows="4" 
                        placeholder="Any additional notes or remarks about this vendor"></textarea>
            </div>
          </div>

          <div class="form-group" style="margin-top: 30px;">
            <button type="submit" name="add_vendor" class="btn-submit">
              <i class="glyphicon glyphicon-ok"></i> Add Vendor
            </button>
            <a href="vendors.php" class="btn btn-default" style="margin-left: 10px;">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
