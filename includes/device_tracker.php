<?php
/**
 * Device and IP Tracking Module
 * Handles device detection, fingerprinting, IP tracking, and geolocation
 */

require_once(__DIR__ . '/load.php');

/**
 * Get client's IP address (both public and local if available)
 */
function get_client_ip() {
    $ipaddress = '';
    
    // Check for shared internet/ISP IP
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    }
    // Check for IP passed from proxy
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    // Check for IP from remote address
    elseif (!empty($_SERVER['REMOTE_ADDR'])) {
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    }
    
    // Handle multiple IPs (from proxy)
    if (strpos($ipaddress, ',') !== false) {
        $ips = explode(',', $ipaddress);
        $ipaddress = trim($ips[0]);
    }
    
    return $ipaddress;
}

/**
 * Get local IP address (if available)
 */
function get_local_ip() {
    // Try to get local IP from server variables
    if (!empty($_SERVER['SERVER_ADDR'])) {
        return $_SERVER['SERVER_ADDR'];
    }
    return null;
}

/**
 * Get geolocation data from IP address
 */
function get_ip_geolocation($ip) {
    // Skip private/local IPs
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        return [
            'country' => 'Local',
            'region' => 'Local Network',
            'city' => 'Local',
            'latitude' => null,
            'longitude' => null
        ];
    }
    
    // Try ip-api.com (free, no API key required)
    $url = "http://ip-api.com/json/{$ip}?fields=status,message,country,regionName,city,lat,lon";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        $data = json_decode($response, true);
        if ($data && $data['status'] === 'success') {
            return [
                'country' => $data['country'] ?? 'Unknown',
                'region' => $data['regionName'] ?? 'Unknown',
                'city' => $data['city'] ?? 'Unknown',
                'latitude' => $data['lat'] ?? null,
                'longitude' => $data['lon'] ?? null
            ];
        }
    }
    
    // Fallback: return unknown
    return [
        'country' => 'Unknown',
        'region' => 'Unknown',
        'city' => 'Unknown',
        'latitude' => null,
        'longitude' => null
    ];
}

/**
 * Detect device information from user agent
 */
function detect_device_info($user_agent = null) {
    if (!$user_agent) {
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    }
    
    $device_info = [
        'device_type' => 'Unknown',
        'operating_system' => 'Unknown',
        'browser' => 'Unknown',
        'browser_version' => 'Unknown',
        'device_name' => 'Unknown Device'
    ];
    
    // Detect OS
    if (preg_match('/windows/i', $user_agent)) {
        $device_info['operating_system'] = 'Windows';
        if (preg_match('/Windows NT 10.0/i', $user_agent)) {
            $device_info['operating_system'] = 'Windows 10/11';
        } elseif (preg_match('/Windows NT 6.3/i', $user_agent)) {
            $device_info['operating_system'] = 'Windows 8.1';
        } elseif (preg_match('/Windows NT 6.2/i', $user_agent)) {
            $device_info['operating_system'] = 'Windows 8';
        } elseif (preg_match('/Windows NT 6.1/i', $user_agent)) {
            $device_info['operating_system'] = 'Windows 7';
        }
    } elseif (preg_match('/macintosh|mac os x/i', $user_agent)) {
        $device_info['operating_system'] = 'macOS';
    } elseif (preg_match('/linux/i', $user_agent)) {
        $device_info['operating_system'] = 'Linux';
    } elseif (preg_match('/android/i', $user_agent)) {
        $device_info['operating_system'] = 'Android';
        $device_info['device_type'] = 'Mobile';
    } elseif (preg_match('/iphone|ipad|ipod/i', $user_agent)) {
        $device_info['operating_system'] = 'iOS';
        $device_info['device_type'] = 'Mobile';
    }
    
    // Detect Browser
    if (preg_match('/chrome/i', $user_agent) && !preg_match('/edg|opr/i', $user_agent)) {
        $device_info['browser'] = 'Chrome';
        if (preg_match('/Chrome\/([0-9.]+)/i', $user_agent, $matches)) {
            $device_info['browser_version'] = $matches[1];
        }
    } elseif (preg_match('/firefox/i', $user_agent)) {
        $device_info['browser'] = 'Firefox';
        if (preg_match('/Firefox\/([0-9.]+)/i', $user_agent, $matches)) {
            $device_info['browser_version'] = $matches[1];
        }
    } elseif (preg_match('/safari/i', $user_agent) && !preg_match('/chrome/i', $user_agent)) {
        $device_info['browser'] = 'Safari';
        if (preg_match('/Version\/([0-9.]+)/i', $user_agent, $matches)) {
            $device_info['browser_version'] = $matches[1];
        }
    } elseif (preg_match('/edg/i', $user_agent)) {
        $device_info['browser'] = 'Edge';
        if (preg_match('/Edg\/([0-9.]+)/i', $user_agent, $matches)) {
            $device_info['browser_version'] = $matches[1];
        }
    } elseif (preg_match('/opr/i', $user_agent)) {
        $device_info['browser'] = 'Opera';
        if (preg_match('/OPR\/([0-9.]+)/i', $user_agent, $matches)) {
            $device_info['browser_version'] = $matches[1];
        }
    }
    
    // Detect device type
    if ($device_info['device_type'] === 'Unknown') {
        if (preg_match('/mobile|tablet/i', $user_agent)) {
            $device_info['device_type'] = 'Mobile';
        } else {
            $device_info['device_type'] = 'Desktop';
        }
    }
    
    // Generate device name
    $device_info['device_name'] = $device_info['device_type'] . ' - ' . $device_info['operating_system'] . ' (' . $device_info['browser'] . ')';
    
    return $device_info;
}

/**
 * Generate device fingerprint from browser/system parameters
 */
function generate_device_fingerprint() {
    // This will be called from JavaScript, but we'll create a server-side version too
    // The actual fingerprinting is done client-side via JavaScript
    $components = [
        $_SERVER['HTTP_USER_AGENT'] ?? '',
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '',
        $_SERVER['HTTP_ACCEPT_ENCODING'] ?? '',
    ];
    
    return sha1(implode('|', $components));
}

/**
 * Track or update device information
 */
function track_device($user_id = null, $device_fingerprint = null, $device_data = []) {
    global $db;
    
    if (!$device_fingerprint) {
        return false;
    }
    
    $public_ip = get_client_ip();
    $local_ip = get_local_ip();
    $geolocation = get_ip_geolocation($public_ip);
    $device_info = detect_device_info();
    
    // Merge device data
    $device_name = $device_data['device_name'] ?? $device_info['device_name'];
    $device_type = $device_data['device_type'] ?? $device_info['device_type'];
    $os = $device_data['operating_system'] ?? $device_info['operating_system'];
    $browser = $device_data['browser'] ?? $device_info['browser'];
    $browser_version = $device_data['browser_version'] ?? $device_info['browser_version'];
    $session_id = session_id();
    $current_time = make_date();
    
    // Check if device already exists
    $sql = "SELECT id, user_id, is_blocked FROM device_tracking WHERE device_fingerprint = '{$db->escape($device_fingerprint)}' LIMIT 1";
    $existing = $db->query($sql);
    
    if ($db->num_rows($existing) > 0) {
        $device = $db->fetch_assoc($existing);
        
        // Check if device is blocked
        if ($device['is_blocked'] == 1) {
            return ['error' => 'Device is blocked'];
        }
        
        // Update existing device
        $update_sql = "UPDATE device_tracking SET 
            user_id = " . ($user_id ? "'{$db->escape($user_id)}'" : "user_id") . ",
            device_name = '{$db->escape($device_name)}',
            device_type = '{$db->escape($device_type)}',
            operating_system = '{$db->escape($os)}',
            browser = '{$db->escape($browser)}',
            browser_version = '{$db->escape($browser_version)}',
            public_ip = '{$db->escape($public_ip)}',
            local_ip = " . ($local_ip ? "'{$db->escape($local_ip)}'" : "NULL") . ",
            country = '{$db->escape($geolocation['country'])}',
            region = '{$db->escape($geolocation['region'])}',
            city = '{$db->escape($geolocation['city'])}',
            latitude = " . ($geolocation['latitude'] ? "'{$geolocation['latitude']}'" : "NULL") . ",
            longitude = " . ($geolocation['longitude'] ? "'{$geolocation['longitude']}'" : "NULL") . ",
            last_activity = '{$current_time}',
            session_id = '{$db->escape($session_id)}',
            status = 'active'
            WHERE id = '{$device['id']}'";
        
        $db->query($update_sql);
        return ['device_id' => $device['id'], 'action' => 'updated'];
    } else {
        // Insert new device
        $insert_sql = "INSERT INTO device_tracking (
            user_id, device_fingerprint, device_name, device_type, operating_system,
            browser, browser_version, public_ip, local_ip, country, region, city,
            latitude, longitude, first_seen, last_activity, session_id, status
        ) VALUES (
            " . ($user_id ? "'{$db->escape($user_id)}'" : "NULL") . ",
            '{$db->escape($device_fingerprint)}',
            '{$db->escape($device_name)}',
            '{$db->escape($device_type)}',
            '{$db->escape($os)}',
            '{$db->escape($browser)}',
            '{$db->escape($browser_version)}',
            '{$db->escape($public_ip)}',
            " . ($local_ip ? "'{$db->escape($local_ip)}'" : "NULL") . ",
            '{$db->escape($geolocation['country'])}',
            '{$db->escape($geolocation['region'])}',
            '{$db->escape($geolocation['city'])}',
            " . ($geolocation['latitude'] ? "'{$geolocation['latitude']}'" : "NULL") . ",
            " . ($geolocation['longitude'] ? "'{$geolocation['longitude']}'" : "NULL") . ",
            '{$current_time}',
            '{$current_time}',
            '{$db->escape($session_id)}',
            'active'
        )";
        
        $db->query($insert_sql);
        $device_id = $db->insert_id();
        
        // Check if this is an unrecognized device for the user
        if ($user_id) {
            check_unrecognized_device($user_id, $device_id, $public_ip);
        }
        
        return ['device_id' => $device_id, 'action' => 'created'];
    }
}

/**
 * Log login activity
 */
function log_login_activity($user_id, $username, $status, $device_id = null, $failure_reason = null) {
    global $db;
    
    $ip_address = get_client_ip();
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $login_time = make_date();
    
    $sql = "INSERT INTO login_activities (
        user_id, username, device_id, ip_address, login_status, 
        failure_reason, login_time, user_agent
    ) VALUES (
        " . ($user_id ? "'{$db->escape($user_id)}'" : "NULL") . ",
        '{$db->escape($username)}',
        " . ($device_id ? "'{$db->escape($device_id)}'" : "NULL") . ",
        '{$db->escape($ip_address)}',
        '{$db->escape($status)}',
        " . ($failure_reason ? "'{$db->escape($failure_reason)}'" : "NULL") . ",
        '{$login_time}',
        '{$db->escape($user_agent)}'
    )";
    
    $db->query($sql);
    
    // Check for multiple failed login attempts
    if ($status === 'failed') {
        check_failed_login_attempts($ip_address, $username);
    }
    
    return $db->insert_id();
}

/**
 * Check for multiple failed login attempts
 */
function check_failed_login_attempts($ip_address, $username = null) {
    global $db;
    
    $time_window = date('Y-m-d H:i:s', strtotime('-15 minutes'));
    
    $sql = "SELECT COUNT(*) as count FROM login_activities 
            WHERE ip_address = '{$db->escape($ip_address)}' 
            AND login_status = 'failed' 
            AND login_time >= '{$time_window}'";
    
    if ($username) {
        $sql .= " AND username = '{$db->escape($username)}'";
    }
    
    $result = $db->query($sql);
    $data = $db->fetch_assoc($result);
    
    if ($data['count'] >= 5) {
        // Create alert for multiple failed logins
        create_device_alert('multiple_failed_logins', null, null, $ip_address, 
            "Multiple failed login attempts detected from IP: {$ip_address}", 'high');
    }
}

/**
 * Check if device is unrecognized for user
 */
function check_unrecognized_device($user_id, $device_id, $ip_address) {
    global $db;
    
    // Check if user has other trusted devices
    $sql = "SELECT COUNT(*) as count FROM device_tracking 
            WHERE user_id = '{$db->escape($user_id)}' 
            AND is_trusted = 1 
            AND id != '{$db->escape($device_id)}'";
    
    $result = $db->query($sql);
    $data = $db->fetch_assoc($result);
    
    if ($data['count'] > 0) {
        // User has trusted devices, this is new
        create_device_alert('unrecognized_device', $user_id, $device_id, $ip_address,
            "Unrecognized device detected for user", 'medium');
    }
}

/**
 * Create device alert
 */
function create_device_alert($alert_type, $user_id, $device_id, $ip_address, $message, $severity = 'medium') {
    global $db;
    
    $sql = "INSERT INTO device_alerts (
        alert_type, user_id, device_id, ip_address, message, severity, created_at
    ) VALUES (
        '{$db->escape($alert_type)}',
        " . ($user_id ? "'{$db->escape($user_id)}'" : "NULL") . ",
        " . ($device_id ? "'{$db->escape($device_id)}'" : "NULL") . ",
        " . ($ip_address ? "'{$db->escape($ip_address)}'" : "NULL") . ",
        '{$db->escape($message)}',
        '{$db->escape($severity)}',
        '" . make_date() . "'
    )";
    
    $db->query($sql);
    return $db->insert_id();
}

/**
 * Get all active devices
 */
function get_active_devices($user_id = null) {
    global $db;
    
    $sql = "SELECT dt.*, u.name as user_name, u.username 
            FROM device_tracking dt
            LEFT JOIN users u ON dt.user_id = u.id
            WHERE dt.status = 'active'";
    
    if ($user_id) {
        $sql .= " AND dt.user_id = '{$db->escape($user_id)}'";
    }
    
    $sql .= " ORDER BY dt.last_activity DESC";
    
    return find_by_sql($sql);
}

/**
 * Block device or IP
 */
function block_device_or_ip($device_id = null, $ip_address = null, $reason = '', $blocked_by = null) {
    global $db;
    
    if (!$device_id && !$ip_address) {
        return false;
    }
    
    $block_type = 'both';
    if ($device_id && !$ip_address) {
        $block_type = 'device';
    } elseif (!$device_id && $ip_address) {
        $block_type = 'ip';
    }
    
    // Insert into blocked_devices table
    $sql = "INSERT INTO blocked_devices (
        device_id, ip_address, block_type, reason, blocked_by, blocked_at, is_active
    ) VALUES (
        " . ($device_id ? "'{$db->escape($device_id)}'" : "NULL") . ",
        " . ($ip_address ? "'{$db->escape($ip_address)}'" : "NULL") . ",
        '{$db->escape($block_type)}',
        '{$db->escape($reason)}',
        " . ($blocked_by ? "'{$db->escape($blocked_by)}'" : "NULL") . ",
        '" . make_date() . "',
        1
    )";
    
    $db->query($sql);
    
    // Update device_tracking if device_id provided
    if ($device_id) {
        $update_sql = "UPDATE device_tracking SET is_blocked = 1, status = 'disconnected' WHERE id = '{$db->escape($device_id)}'";
        $db->query($update_sql);
        
        // Get device info for alert
        $device = find_by_id('device_tracking', $device_id);
        if ($device) {
            create_device_alert('device_blocked', $device['user_id'], $device_id, $device['public_ip'],
                "Device blocked: {$reason}", 'high');
        }
    }
    
    // Create alert for IP block
    if ($ip_address) {
        create_device_alert('ip_blocked', null, null, $ip_address,
            "IP address blocked: {$reason}", 'high');
    }
    
    return true;
}

/**
 * Check if IP or device is blocked
 */
function is_blocked($device_fingerprint = null, $ip_address = null) {
    global $db;
    
    // Check IP
    if ($ip_address) {
        $sql = "SELECT id FROM blocked_devices 
                WHERE ip_address = '{$db->escape($ip_address)}' 
                AND is_active = 1 
                AND (block_type = 'ip' OR block_type = 'both')";
        $result = $db->query($sql);
        if ($db->num_rows($result) > 0) {
            return true;
        }
    }
    
    // Check device
    if ($device_fingerprint) {
        $sql = "SELECT dt.id FROM device_tracking dt
                INNER JOIN blocked_devices bd ON dt.id = bd.device_id
                WHERE dt.device_fingerprint = '{$db->escape($device_fingerprint)}'
                AND bd.is_active = 1
                AND (bd.block_type = 'device' OR bd.block_type = 'both')";
        $result = $db->query($sql);
        if ($db->num_rows($result) > 0) {
            return true;
        }
        
        // Also check device_tracking.is_blocked
        $sql = "SELECT id FROM device_tracking 
                WHERE device_fingerprint = '{$db->escape($device_fingerprint)}' 
                AND is_blocked = 1";
        $result = $db->query($sql);
        if ($db->num_rows($result) > 0) {
            return true;
        }
    }
    
    return false;
}

/**
 * Update session activity
 */
function update_session_activity($user_id, $device_id = null) {
    global $db;
    
    $session_id = session_id();
    $ip_address = get_client_ip();
    $current_time = make_date();
    
    // Check if session exists
    $sql = "SELECT id FROM active_sessions WHERE session_id = '{$db->escape($session_id)}' LIMIT 1";
    $result = $db->query($sql);
    
    if ($db->num_rows($result) > 0) {
        // Update existing session
        $update_sql = "UPDATE active_sessions SET 
            last_activity = '{$current_time}'
            WHERE session_id = '{$db->escape($session_id)}'";
        $db->query($update_sql);
    } else {
        // Create new session record
        $insert_sql = "INSERT INTO active_sessions (
            user_id, device_id, session_id, ip_address, login_time, last_activity, is_active
        ) VALUES (
            '{$db->escape($user_id)}',
            " . ($device_id ? "'{$db->escape($device_id)}'" : "NULL") . ",
            '{$db->escape($session_id)}',
            '{$db->escape($ip_address)}',
            '{$current_time}',
            '{$current_time}',
            1
        )";
        $db->query($insert_sql);
    }
    
    // Update device last activity
    if ($device_id) {
        $device_sql = "UPDATE device_tracking SET last_activity = '{$current_time}' WHERE id = '{$db->escape($device_id)}'";
        $db->query($device_sql);
    }
}

/**
 * Disconnect device/session
 */
function disconnect_device($device_id = null, $session_id = null) {
    global $db;
    
    if ($device_id) {
        $sql = "UPDATE device_tracking SET status = 'disconnected', last_activity = '" . make_date() . "' WHERE id = '{$db->escape($device_id)}'";
        $db->query($sql);
        
        // Also deactivate sessions for this device
        $session_sql = "UPDATE active_sessions SET is_active = 0 WHERE device_id = '{$db->escape($device_id)}'";
        $db->query($session_sql);
    }
    
    if ($session_id) {
        $sql = "UPDATE active_sessions SET is_active = 0 WHERE session_id = '{$db->escape($session_id)}'";
        $db->query($sql);
    }
}

/**
 * Get login activities
 */
function get_login_activities($limit = 50, $user_id = null) {
    global $db;
    
    $sql = "SELECT la.*, u.name as user_name, dt.device_name, dt.device_type
            FROM login_activities la
            LEFT JOIN users u ON la.user_id = u.id
            LEFT JOIN device_tracking dt ON la.device_id = dt.id";
    
    if ($user_id) {
        $sql .= " WHERE la.user_id = '{$db->escape($user_id)}'";
    }
    
    $sql .= " ORDER BY la.login_time DESC LIMIT " . (int)$limit;
    
    return find_by_sql($sql);
}

/**
 * Get device alerts
 */
function get_device_alerts($limit = 50, $unread_only = false) {
    global $db;
    
    $sql = "SELECT da.*, u.name as user_name, dt.device_name
            FROM device_alerts da
            LEFT JOIN users u ON da.user_id = u.id
            LEFT JOIN device_tracking dt ON da.device_id = dt.id";
    
    if ($unread_only) {
        $sql .= " WHERE da.is_read = 0";
    }
    
    $sql .= " ORDER BY da.created_at DESC LIMIT " . (int)$limit;
    
    return find_by_sql($sql);
}
