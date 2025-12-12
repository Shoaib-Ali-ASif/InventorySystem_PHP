<?php
$page_title = 'Device & IP Tracking Dashboard';
require_once('includes/load.php');
require_once('includes/device_tracker.php');

// Check user permission (admin only)
page_require_level(1);

// Get active devices
$active_devices = get_active_devices();
$total_devices = count($active_devices);

// Get recent login activities
$recent_logins = get_login_activities(20);

// Get unread alerts
$unread_alerts = get_device_alerts(10, true);
$alert_count = count($unread_alerts);

// Get statistics
global $db;
$stats = [];

// Total unique devices
$sql = "SELECT COUNT(DISTINCT device_fingerprint) as total FROM device_tracking";
$result = $db->query($sql);
$stats['total_devices'] = $db->fetch_assoc($result)['total'];

// Active sessions
$sql = "SELECT COUNT(*) as total FROM active_sessions WHERE is_active = 1";
$result = $db->query($sql);
$stats['active_sessions'] = $db->fetch_assoc($result)['total'];

// Blocked devices/IPs
$sql = "SELECT COUNT(*) as total FROM blocked_devices WHERE is_active = 1";
$result = $db->query($sql);
$stats['blocked'] = $db->fetch_assoc($result)['total'];

// Failed login attempts (last 24 hours)
$sql = "SELECT COUNT(*) as total FROM login_activities 
        WHERE login_status = 'failed' 
        AND login_time >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
$result = $db->query($sql);
$stats['failed_logins_24h'] = $db->fetch_assoc($result)['total'];

// Get unique countries
$sql = "SELECT COUNT(DISTINCT country) as total FROM device_tracking WHERE country IS NOT NULL AND country != 'Unknown' AND country != 'Local'";
$result = $db->query($sql);
$stats['unique_countries'] = $db->fetch_assoc($result)['total'];
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .dashboard-stats {
    margin-bottom: 30px;
  }
  
  .stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 25px;
    color: white;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
  }
  
  .stat-card:hover {
    transform: translateY(-5px);
  }
  
  .stat-card.devices {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
  }
  
  .stat-card.sessions {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
  }
  
  .stat-card.blocked {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
  }
  
  .stat-card.failed {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
  }
  
  .stat-card.countries {
    background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);
  }
  
  .stat-value {
    font-size: 36px;
    font-weight: bold;
    margin: 10px 0;
  }
  
  .stat-label {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.9;
  }
  
  .device-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
  }
  
  .device-card:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    transform: translateY(-2px);
  }
  
  .device-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
  }
  
  .device-name {
    font-size: 18px;
    font-weight: 600;
    color: #333;
  }
  
  .device-status {
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
  }
  
  .status-active {
    background: #28a745;
    color: white;
  }
  
  .status-blocked {
    background: #dc3545;
    color: white;
  }
  
  .status-trusted {
    background: #007bff;
    color: white;
  }
  
  .device-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 15px;
  }
  
  .info-item {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  
  .info-item i {
    color: #667eea;
    width: 20px;
  }
  
  .info-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
  }
  
  .info-value {
    font-size: 14px;
    font-weight: 600;
    color: #333;
  }
  
  .device-actions {
    margin-top: 15px;
    display: flex;
    gap: 10px;
  }
  
  .btn-action {
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
  }
  
  .btn-block {
    background: #dc3545;
    color: white;
  }
  
  .btn-block:hover {
    background: #c82333;
  }
  
  .btn-disconnect {
    background: #ffc107;
    color: #333;
  }
  
  .btn-disconnect:hover {
    background: #e0a800;
  }
  
  .btn-trust {
    background: #28a745;
    color: white;
  }
  
  .btn-trust:hover {
    background: #218838;
  }
  
  .table-modern {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
  }
  
  .table-modern thead th {
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    padding: 15px;
    border: none;
  }
  
  .table-modern tbody tr {
    transition: background 0.2s ease;
  }
  
  .table-modern tbody tr:hover {
    background: #f8f9fa;
  }
  
  .table-modern tbody td {
    padding: 15px;
    border-top: 1px solid #e9ecef;
  }
  
  .badge-success {
    background: #28a745;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 11px;
  }
  
  .badge-danger {
    background: #dc3545;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 11px;
  }
  
  .alert-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: bold;
  }
  
  .refresh-indicator {
    display: inline-block;
    animation: spin 1s linear infinite;
  }
  
  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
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
          <span class="glyphicon glyphicon-th"></span>
          <span>Device & IP Tracking Dashboard</span>
        </strong>
        <div class="pull-right">
          <button class="btn btn-primary" onclick="refreshDashboard()">
            <i class="glyphicon glyphicon-refresh" id="refresh-icon"></i> Refresh
          </button>
          <a href="device_management.php" class="btn btn-success">
            <i class="glyphicon glyphicon-cog"></i> Manage Devices
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Statistics Cards -->
<div class="row dashboard-stats">
  <div class="col-md-2 col-sm-6">
    <div class="stat-card devices">
      <div class="stat-value"><?php echo $stats['total_devices']; ?></div>
      <div class="stat-label">Total Devices</div>
    </div>
  </div>
  <div class="col-md-2 col-sm-6">
    <div class="stat-card sessions">
      <div class="stat-value"><?php echo $stats['active_sessions']; ?></div>
      <div class="stat-label">Active Sessions</div>
    </div>
  </div>
  <div class="col-md-2 col-sm-6">
    <div class="stat-card blocked">
      <div class="stat-value"><?php echo $stats['blocked']; ?></div>
      <div class="stat-label">Blocked</div>
    </div>
  </div>
  <div class="col-md-2 col-sm-6">
    <div class="stat-card failed">
      <div class="stat-value"><?php echo $stats['failed_logins_24h']; ?></div>
      <div class="stat-label">Failed Logins (24h)</div>
    </div>
  </div>
  <div class="col-md-2 col-sm-6">
    <div class="stat-card countries">
      <div class="stat-value"><?php echo $stats['unique_countries']; ?></div>
      <div class="stat-label">Countries</div>
    </div>
  </div>
  <div class="col-md-2 col-sm-6">
    <div class="stat-card" style="position: relative;">
      <?php if ($alert_count > 0): ?>
        <span class="alert-badge"><?php echo $alert_count; ?></span>
      <?php endif; ?>
      <div class="stat-value"><?php echo $alert_count; ?></div>
      <div class="stat-label">Unread Alerts</div>
    </div>
  </div>
</div>

<!-- Active Devices -->
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-phone"></span>
          <span>Currently Active Devices</span>
        </strong>
      </div>
      <div class="panel-body">
        <div id="devices-container">
          <?php if (count($active_devices) > 0): ?>
            <?php foreach ($active_devices as $device): ?>
              <div class="device-card" data-device-id="<?php echo $device['id']; ?>">
                <div class="device-header">
                  <div>
                    <div class="device-name"><?php echo htmlspecialchars($device['device_name']); ?></div>
                    <small style="color: #6c757d;">
                      User: <?php echo htmlspecialchars($device['user_name'] ?? 'Unknown'); ?> 
                      (<?php echo htmlspecialchars($device['username'] ?? 'N/A'); ?>)
                    </small>
                  </div>
                  <div>
                    <?php if ($device['is_blocked'] == 1): ?>
                      <span class="device-status status-blocked">Blocked</span>
                    <?php elseif ($device['is_trusted'] == 1): ?>
                      <span class="device-status status-trusted">Trusted</span>
                    <?php else: ?>
                      <span class="device-status status-active">Active</span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="device-info">
                  <div class="info-item">
                    <i class="glyphicon glyphicon-phone"></i>
                    <div>
                      <div class="info-label">Device Type</div>
                      <div class="info-value"><?php echo htmlspecialchars($device['device_type']); ?></div>
                    </div>
                  </div>
                  <div class="info-item">
                    <i class="glyphicon glyphicon-tag"></i>
                    <div>
                      <div class="info-label">OS</div>
                      <div class="info-value"><?php echo htmlspecialchars($device['operating_system']); ?></div>
                    </div>
                  </div>
                  <div class="info-item">
                    <i class="glyphicon glyphicon-globe"></i>
                    <div>
                      <div class="info-label">Browser</div>
                      <div class="info-value"><?php echo htmlspecialchars($device['browser'] . ' ' . $device['browser_version']); ?></div>
                    </div>
                  </div>
                  <div class="info-item">
                    <i class="glyphicon glyphicon-map-marker"></i>
                    <div>
                      <div class="info-label">Location</div>
                      <div class="info-value">
                        <?php 
                          $location = [];
                          if ($device['city'] && $device['city'] != 'Unknown') $location[] = $device['city'];
                          if ($device['region'] && $device['region'] != 'Unknown') $location[] = $device['region'];
                          if ($device['country'] && $device['country'] != 'Unknown') $location[] = $device['country'];
                          echo htmlspecialchars(implode(', ', $location) ?: 'Unknown');
                        ?>
                      </div>
                    </div>
                  </div>
                  <div class="info-item">
                    <i class="glyphicon glyphicon-signal"></i>
                    <div>
                      <div class="info-label">IP Address</div>
                      <div class="info-value"><?php echo htmlspecialchars($device['public_ip']); ?></div>
                    </div>
                  </div>
                  <div class="info-item">
                    <i class="glyphicon glyphicon-time"></i>
                    <div>
                      <div class="info-label">Last Activity</div>
                      <div class="info-value"><?php echo read_date($device['last_activity']); ?></div>
                    </div>
                  </div>
                </div>
                <div class="device-actions">
                  <?php if ($device['is_blocked'] != 1): ?>
                    <button class="btn-action btn-block" onclick="blockDevice(<?php echo $device['id']; ?>)">
                      <i class="glyphicon glyphicon-ban-circle"></i> Block
                    </button>
                    <button class="btn-action btn-disconnect" onclick="disconnectDevice(<?php echo $device['id']; ?>)">
                      <i class="glyphicon glyphicon-off"></i> Disconnect
                    </button>
                  <?php endif; ?>
                  <?php if ($device['is_trusted'] != 1 && $device['is_blocked'] != 1): ?>
                    <button class="btn-action btn-trust" onclick="trustDevice(<?php echo $device['id']; ?>)">
                      <i class="glyphicon glyphicon-ok"></i> Trust
                    </button>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="alert alert-info">No active devices found.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Login Activities -->
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-list"></span>
          <span>Recent Login Activities</span>
        </strong>
      </div>
      <div class="panel-body">
        <table class="table table-modern">
          <thead>
            <tr>
              <th>User</th>
              <th>Device</th>
              <th>IP Address</th>
              <th>Status</th>
              <th>Time</th>
              <th>Location</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent_logins as $login): ?>
              <tr>
                <td><?php echo htmlspecialchars($login['user_name'] ?? $login['username']); ?></td>
                <td><?php echo htmlspecialchars($login['device_name'] ?? 'Unknown'); ?></td>
                <td><?php echo htmlspecialchars($login['ip_address']); ?></td>
                <td>
                  <?php if ($login['login_status'] == 'success'): ?>
                    <span class="badge-success">Success</span>
                  <?php else: ?>
                    <span class="badge-danger">Failed</span>
                  <?php endif; ?>
                </td>
                <td><?php echo read_date($login['login_time']); ?></td>
                <td>
                  <?php
                    // Get location from device_tracking if device_id exists
                    if ($login['device_id']) {
                      $device = find_by_id('device_tracking', $login['device_id']);
                      if ($device) {
                        $loc = [];
                        if ($device['city'] && $device['city'] != 'Unknown') $loc[] = $device['city'];
                        if ($device['country'] && $device['country'] != 'Unknown') $loc[] = $device['country'];
                        echo htmlspecialchars(implode(', ', $loc) ?: 'Unknown');
                      } else {
                        echo 'Unknown';
                      }
                    } else {
                      echo 'Unknown';
                    }
                  ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
function refreshDashboard() {
  const icon = document.getElementById('refresh-icon');
  icon.classList.add('refresh-indicator');
  
  setTimeout(() => {
    location.reload();
  }, 500);
}

function blockDevice(deviceId) {
  if (confirm('Are you sure you want to block this device?')) {
    const reason = prompt('Enter reason for blocking:');
    if (reason !== null) {
      fetch('ajax/device_actions.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=block&device_id=' + deviceId + '&reason=' + encodeURIComponent(reason)
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Device blocked successfully');
          location.reload();
        } else {
          alert('Error: ' + (data.message || 'Failed to block device'));
        }
      })
      .catch(error => {
        alert('Error: ' + error.message);
      });
    }
  }
}

function disconnectDevice(deviceId) {
  if (confirm('Are you sure you want to disconnect this device?')) {
    fetch('ajax/device_actions.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'action=disconnect&device_id=' + deviceId
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Device disconnected successfully');
        location.reload();
      } else {
        alert('Error: ' + (data.message || 'Failed to disconnect device'));
      }
    })
    .catch(error => {
      alert('Error: ' + error.message);
    });
  }
}

function trustDevice(deviceId) {
  fetch('ajax/device_actions.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'action=trust&device_id=' + deviceId
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Device marked as trusted');
      location.reload();
    } else {
      alert('Error: ' + (data.message || 'Failed to trust device'));
    }
  })
  .catch(error => {
    alert('Error: ' + error.message);
  });
}

// Auto-refresh every 30 seconds
setInterval(function() {
  // Silently refresh device list
  fetch('ajax/get_devices.php')
    .then(response => response.json())
    .then(data => {
      if (data.success && data.devices) {
        // Update device cards (simplified - full reload for now)
        // In production, you'd update DOM elements
      }
    });
}, 30000);
</script>

<?php include_once('layouts/footer.php'); ?>
