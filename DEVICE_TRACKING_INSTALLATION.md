# Device and IP Tracking Module - Installation Guide

## Overview
This comprehensive Device and IP Tracking Module provides real-time monitoring of all devices connected to the Inventory Management System. It captures device details, IP addresses, geolocation data, login activities, and provides security features like device blocking and alerts.

## Features
- ✅ Automatic device detection and logging (device type, OS, browser, device name/model)
- ✅ IP address capture (both public and local)
- ✅ Basic geolocation lookup (city, region, country)
- ✅ Detailed login activity logging (timestamp, session duration, failed attempts)
- ✅ Unique device fingerprinting using browser and system parameters
- ✅ Real-time dashboard displaying connected devices
- ✅ Admin device management (disconnect, block IP, restrict access)
- ✅ Automated alerts for unrecognized devices and suspicious activity

## Installation Steps

### 1. Database Setup
Run the SQL file to create the necessary database tables:

```sql
-- Execute the SQL file
SOURCE DATABASE FILE/device_tracking_tables.sql;
```

Or import it through phpMyAdmin:
1. Open phpMyAdmin
2. Select your `inventory_system` database
3. Go to the "Import" tab
4. Choose the file: `DATABASE FILE/device_tracking_tables.sql`
5. Click "Go"

This will create the following tables:
- `device_tracking` - Stores device information
- `login_activities` - Logs all login attempts
- `blocked_devices` - Manages blocked devices and IPs
- `device_alerts` - Security alerts and notifications
- `active_sessions` - Tracks active user sessions

### 2. File Structure
All necessary files have been created:
- `includes/device_tracker.php` - Core device tracking functions
- `device_tracking.php` - Real-time dashboard
- `device_management.php` - Device management interface
- `ajax/device_actions.php` - AJAX handlers for device actions
- `ajax/get_devices.php` - API endpoint for device data
- `ajax/update_activity.php` - Session activity updater
- `libs/js/device_fingerprint.js` - Client-side fingerprinting

### 3. Integration
The module has been integrated into:
- ✅ `auth.php` - Main authentication handler
- ✅ `auth_v2.php` - Alternative authentication handler
- ✅ `logout.php` - Logout handler with session tracking
- ✅ `layouts/header.php` - Includes fingerprinting script
- ✅ `layouts/admin_menu.php` - Added menu items

### 4. Access the Module
1. Log in as an administrator (user_level = 1)
2. Navigate to **Device Tracking** in the admin menu
3. You'll see two options:
   - **Device Dashboard** - Real-time view of connected devices
   - **Manage Devices** - Full device management interface

## Usage

### Viewing Active Devices
1. Go to **Device Tracking > Device Dashboard**
2. View all currently active devices with:
   - Device information (type, OS, browser)
   - IP address and geolocation
   - User information
   - Last activity time
   - Status (Active, Trusted, Blocked)

### Managing Devices
1. Go to **Device Tracking > Manage Devices**
2. Use the tabs to:
   - **All Devices**: View and manage all registered devices
   - **Blocked Devices/IPs**: View and unblock blocked items
   - **Security Alerts**: Review security alerts and notifications

### Device Actions
- **Block Device**: Prevents a device from accessing the system
- **Disconnect**: Forces a device to disconnect (ends session)
- **Trust Device**: Marks a device as trusted (reduces alerts)
- **Unblock**: Removes block from a device or IP

### Security Alerts
The system automatically creates alerts for:
- Unrecognized devices accessing user accounts
- Unrecognized IP addresses
- Multiple failed login attempts (5+ in 15 minutes)
- Suspicious activity patterns
- Device/IP blocking events

## Configuration

### Geolocation API
The module uses `ip-api.com` for geolocation (free, no API key required). For production, you may want to:
1. Use a paid service for better accuracy
2. Add rate limiting
3. Cache results to reduce API calls

To change the geolocation provider, edit `includes/device_tracker.php` in the `get_ip_geolocation()` function.

### Alert Thresholds
Failed login attempt threshold is set to 5 attempts in 15 minutes. To modify:
- Edit `includes/device_tracker.php`
- Find the `check_failed_login_attempts()` function
- Adjust the count and time window

### Session Activity Updates
The dashboard auto-refreshes every 30 seconds. To change:
- Edit `device_tracking.php`
- Find the `setInterval` function
- Adjust the interval (in milliseconds)

## Security Considerations

1. **IP Blocking**: Be careful when blocking IP addresses, especially if users are behind NAT/proxies
2. **Device Fingerprinting**: The fingerprinting uses browser APIs that may be blocked by privacy extensions
3. **Geolocation**: IP-based geolocation is approximate and may not be accurate
4. **Session Management**: Sessions are tracked server-side; ensure proper session security

## Troubleshooting

### Devices Not Being Tracked
- Check if JavaScript is enabled
- Verify `libs/js/device_fingerprint.js` is loading
- Check browser console for errors
- Ensure the fingerprinting script is included in login pages

### Geolocation Not Working
- Check if `ip-api.com` is accessible from your server
- Verify firewall allows outbound HTTP requests
- Check server logs for curl errors
- Private/local IPs will show "Local" location

### Alerts Not Appearing
- Verify alerts are being created in the database
- Check `device_alerts` table
- Ensure user has admin permissions to view alerts

### Performance Issues
- Consider adding indexes to frequently queried columns
- Implement caching for geolocation data
- Limit the number of devices shown in dashboard
- Archive old login activities periodically

## Database Maintenance

### Cleanup Old Data
Periodically clean up old data:

```sql
-- Remove login activities older than 90 days
DELETE FROM login_activities WHERE login_time < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- Remove inactive devices older than 180 days
DELETE FROM device_tracking WHERE status = 'inactive' AND last_activity < DATE_SUB(NOW(), INTERVAL 180 DAY);

-- Remove old alerts (keep last 30 days)
DELETE FROM device_alerts WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
```

### Optimize Tables
```sql
OPTIMIZE TABLE device_tracking;
OPTIMIZE TABLE login_activities;
OPTIMIZE TABLE device_alerts;
```

## Support
For issues or questions:
1. Check the database tables are created correctly
2. Verify file permissions
3. Check PHP error logs
4. Ensure all includes are working properly

## Version
- Version: 1.0
- Created: 2025
- Compatible with: Inventory Management System PHP
