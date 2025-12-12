<?php
require_once('../includes/load.php');
require_once('../includes/device_tracker.php');

header('Content-Type: application/json');

// Check if user is logged in
if (!$session->isUserLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user = current_user();
if (!$user) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

// Get device fingerprint from session storage (sent via POST)
$device_fingerprint = isset($_POST['device_fingerprint']) ? $_POST['device_fingerprint'] : null;

// Get device ID
$device_id = null;
if ($device_fingerprint) {
    global $db;
    $sql = "SELECT id FROM device_tracking WHERE device_fingerprint = '{$db->escape($device_fingerprint)}' LIMIT 1";
    $result = $db->query($sql);
    if ($db->num_rows($result) > 0) {
        $device = $db->fetch_assoc($result);
        $device_id = $device['id'];
    }
}

// Update session activity
update_session_activity($user['id'], $device_id);

echo json_encode(['success' => true, 'message' => 'Activity updated']);
?>
