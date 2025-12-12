<?php
require_once('../includes/load.php');
require_once('../includes/device_tracker.php');

header('Content-Type: application/json');

// Check if user is logged in and is admin
if (!$session->isUserLoggedIn() || current_user()['user_level'] != '1') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$devices = get_active_devices();
echo json_encode(['success' => true, 'devices' => $devices]);
?>
