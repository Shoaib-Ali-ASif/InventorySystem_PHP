<?php
  require_once('includes/load.php');
  require_once('includes/device_tracker.php');
  
  // Log logout activity
  if ($session->isUserLoggedIn()) {
    $user = current_user();
    if ($user) {
      // Get device ID from active session
      global $db;
      $session_id = session_id();
      $sql = "SELECT device_id FROM active_sessions WHERE session_id = '{$db->escape($session_id)}' AND is_active = 1 LIMIT 1";
      $result = $db->query($sql);
      $device_id = null;
      if ($db->num_rows($result) > 0) {
        $session_data = $db->fetch_assoc($result);
        $device_id = $session_data['device_id'];
      }
      
      // Update login activity with logout time
      $update_sql = "UPDATE login_activities SET logout_time = '" . make_date() . "' 
                     WHERE user_id = '{$user['id']}' 
                     AND logout_time IS NULL 
                     ORDER BY login_time DESC LIMIT 1";
      $db->query($update_sql);
      
      // Disconnect device session
      if ($device_id) {
        disconnect_device($device_id, $session_id);
      } else {
        disconnect_device(null, $session_id);
      }
    }
  }
  
  if(!$session->logout()) {redirect("index.php");}
?>
