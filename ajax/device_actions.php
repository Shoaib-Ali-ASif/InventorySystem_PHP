<?php
require_once('../includes/load.php');
require_once('../includes/device_tracker.php');

header('Content-Type: application/json');

// Check if user is logged in and is admin
if (!$session->isUserLoggedIn() || current_user()['user_level'] != '1') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = isset($_POST['action']) ? $_POST['action'] : '';
$user = current_user();

switch ($action) {
    case 'block':
        $device_id = isset($_POST['device_id']) ? (int)$_POST['device_id'] : 0;
        $reason = isset($_POST['reason']) ? $_POST['reason'] : 'No reason provided';
        
        if ($device_id > 0) {
            $device = find_by_id('device_tracking', $device_id);
            if ($device) {
                $result = block_device_or_ip($device_id, null, $reason, $user['id']);
                echo json_encode(['success' => $result, 'message' => $result ? 'Device blocked successfully' : 'Failed to block device']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Device not found']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid device ID']);
        }
        break;
        
    case 'unblock':
        $device_id = isset($_POST['device_id']) ? (int)$_POST['device_id'] : 0;
        
        if ($device_id > 0) {
            global $db;
            // Update device_tracking
            $sql = "UPDATE device_tracking SET is_blocked = 0, status = 'active' WHERE id = '{$db->escape($device_id)}'";
            $db->query($sql);
            
            // Deactivate block records
            $sql = "UPDATE blocked_devices SET is_active = 0 WHERE device_id = '{$db->escape($device_id)}'";
            $db->query($sql);
            
            echo json_encode(['success' => true, 'message' => 'Device unblocked successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid device ID']);
        }
        break;
        
    case 'disconnect':
        $device_id = isset($_POST['device_id']) ? (int)$_POST['device_id'] : 0;
        
        if ($device_id > 0) {
            disconnect_device($device_id);
            echo json_encode(['success' => true, 'message' => 'Device disconnected successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid device ID']);
        }
        break;
        
    case 'trust':
        $device_id = isset($_POST['device_id']) ? (int)$_POST['device_id'] : 0;
        
        if ($device_id > 0) {
            global $db;
            $sql = "UPDATE device_tracking SET is_trusted = 1 WHERE id = '{$db->escape($device_id)}'";
            $db->query($sql);
            echo json_encode(['success' => true, 'message' => 'Device marked as trusted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid device ID']);
        }
        break;
        
    case 'unblock_item':
        $blocked_id = isset($_POST['blocked_id']) ? (int)$_POST['blocked_id'] : 0;
        $block_type = isset($_POST['block_type']) ? $_POST['block_type'] : '';
        
        if ($blocked_id > 0) {
            global $db;
            // Get blocked item info
            $sql = "SELECT * FROM blocked_devices WHERE id = '{$db->escape($blocked_id)}'";
            $result = $db->query($sql);
            $blocked = $db->fetch_assoc($result);
            
            if ($blocked) {
                // Deactivate block
                $sql = "UPDATE blocked_devices SET is_active = 0 WHERE id = '{$db->escape($blocked_id)}'";
                $db->query($sql);
                
                // If device block, update device_tracking
                if ($blocked['device_id']) {
                    $sql = "UPDATE device_tracking SET is_blocked = 0, status = 'active' WHERE id = '{$db->escape($blocked['device_id'])}'";
                    $db->query($sql);
                }
                
                echo json_encode(['success' => true, 'message' => 'Item unblocked successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Blocked item not found']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid blocked item ID']);
        }
        break;
        
    case 'mark_alert_read':
        $alert_id = isset($_POST['alert_id']) ? (int)$_POST['alert_id'] : 0;
        
        if ($alert_id > 0) {
            global $db;
            $sql = "UPDATE device_alerts SET is_read = 1 WHERE id = '{$db->escape($alert_id)}'";
            $db->query($sql);
            echo json_encode(['success' => true, 'message' => 'Alert marked as read']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid alert ID']);
        }
        break;
        
    case 'block_ip':
        $ip_address = isset($_POST['ip_address']) ? $_POST['ip_address'] : '';
        $reason = isset($_POST['reason']) ? $_POST['reason'] : 'No reason provided';
        
        if ($ip_address && filter_var($ip_address, FILTER_VALIDATE_IP)) {
            $result = block_device_or_ip(null, $ip_address, $reason, $user['id']);
            echo json_encode(['success' => $result, 'message' => $result ? 'IP address blocked successfully' : 'Failed to block IP address']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid IP address']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
