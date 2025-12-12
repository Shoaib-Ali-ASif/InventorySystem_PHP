<?php include_once('includes/load.php'); ?>
<?php
require_once('includes/device_tracker.php');

$req_fields = array('username','password' );
validate_fields($req_fields);
$username = remove_junk($_POST['username']);
$password = remove_junk($_POST['password']);

// Get device fingerprint from POST (set by JavaScript)
$device_fingerprint = isset($_POST['device_fingerprint']) ? remove_junk($_POST['device_fingerprint']) : null;

  if(empty($errors)){

    $user = authenticate_v2($username, $password);

        if($user):
           // Check if device/IP is blocked
           $ip_address = get_client_ip();
           if (is_blocked($device_fingerprint, $ip_address)) {
             log_login_activity($user['id'], $username, 'failed', null, 'Device or IP is blocked');
             $session->msg("d", "Access denied. Your device or IP address has been blocked.");
             redirect('index.php',false);
             exit;
           }
           
           // Track device
           if ($device_fingerprint) {
             $device_result = track_device($user['id'], $device_fingerprint);
             $device_id = isset($device_result['device_id']) ? $device_result['device_id'] : null;
           } else {
             $device_id = null;
           }
           
           //create session with id
           $session->login($user['id']);
           //Update Sign in time
           updateLastLogIn($user['id']);
           
           // Log successful login
           log_login_activity($user['id'], $username, 'success', $device_id);
           
           // Update session activity
           if ($device_id) {
             update_session_activity($user['id'], $device_id);
           }
           
           // redirect user to group home page by user level
           if($user['user_level'] === '1'):
             $session->msg("s", "Hello ".$user['username'].", Welcome to OSWA-INV.");
             redirect('admin.php',false);
           elseif ($user['user_level'] === '2'):
              $session->msg("s", "Hello ".$user['username'].", Welcome to OSWA-INV.");
             redirect('special.php',false);
           else:
              $session->msg("s", "Hello ".$user['username'].", Welcome to OSWA-INV.");
             redirect('home.php',false);
           endif;

        else:
          // Log failed login attempt
          log_login_activity(null, $username, 'failed', null, 'Invalid username or password');
          $session->msg("d", "Sorry Username/Password incorrect.");
          redirect('index.php',false);
        endif;

  } else {

     $session->msg("d", $errors);
     redirect('login_v2.php',false);
  }

?>
