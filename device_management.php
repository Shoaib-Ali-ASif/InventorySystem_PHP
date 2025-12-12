<?php
$page_title = 'Device Management';
require_once('includes/load.php');
require_once('includes/device_tracker.php');

// Check user permission (admin only)
page_require_level(1);

// Get all devices
global $db;
$all_devices = find_by_sql("SELECT dt.*, u.name as user_name, u.username 
                            FROM device_tracking dt
                            LEFT JOIN users u ON dt.user_id = u.id
                            ORDER BY dt.last_activity DESC");

// Get blocked devices/IPs
$blocked_items = find_by_sql("SELECT bd.*, dt.device_name, dt.public_ip, u.name as blocked_by_name
                              FROM blocked_devices bd
                              LEFT JOIN device_tracking dt ON bd.device_id = dt.id
                              LEFT JOIN users u ON bd.blocked_by = u.id
                              WHERE bd.is_active = 1
                              ORDER BY bd.blocked_at DESC");

// Get all alerts
$all_alerts = get_device_alerts(100);
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .management-tabs {
    margin-bottom: 20px;
  }
  
  .tab-content {
    margin-top: 20px;
  }
  
  .device-table {
    width: 100%;
  }
  
  .action-buttons {
    display: flex;
    gap: 5px;
  }
  
  .btn-sm {
    padding: 5px 10px;
    font-size: 12px;
  }
  
  .alert-item {
    padding: 15px;
    margin-bottom: 10px;
    border-radius: 5px;
    border-left: 4px solid;
  }
  
  .alert-low {
    background: #d1ecf1;
    border-color: #17a2b8;
  }
  
  .alert-medium {
    background: #fff3cd;
    border-color: #ffc107;
  }
  
  .alert-high {
    background: #f8d7da;
    border-color: #dc3545;
  }
  
  .alert-critical {
    background: #f5c6cb;
    border-color: #c82333;
  }
  
  .search-box {
    margin-bottom: 20px;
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
          <span class="glyphicon glyphicon-cog"></span>
          <span>Device Management</span>
        </strong>
      </div>
      <div class="panel-body">
        <!-- Tabs -->
        <ul class="nav nav-tabs management-tabs" role="tablist">
          <li role="presentation" class="active">
            <a href="#all-devices" aria-controls="all-devices" role="tab" data-toggle="tab">
              All Devices
            </a>
          </li>
          <li role="presentation">
            <a href="#blocked" aria-controls="blocked" role="tab" data-toggle="tab">
              Blocked Devices/IPs
            </a>
          </li>
          <li role="presentation">
            <a href="#alerts" aria-controls="alerts" role="tab" data-toggle="tab">
              Security Alerts
              <?php if (count(array_filter($all_alerts, function($a) { return $a['is_read'] == 0; })) > 0): ?>
                <span class="badge" style="background: #dc3545;"><?php echo count(array_filter($all_alerts, function($a) { return $a['is_read'] == 0; })); ?></span>
              <?php endif; ?>
            </a>
          </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
          <!-- All Devices Tab -->
          <div role="tabpanel" class="tab-pane active" id="all-devices">
            <div class="search-box">
              <input type="text" id="device-search" class="form-control" placeholder="Search devices by name, IP, user, or location...">
            </div>
            <table class="table table-bordered table-striped device-table">
              <thead>
                <tr>
                  <th>Device Name</th>
                  <th>User</th>
                  <th>Type/OS</th>
                  <th>IP Address</th>
                  <th>Location</th>
                  <th>Status</th>
                  <th>Last Activity</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="devices-tbody">
                <?php foreach ($all_devices as $device): ?>
                  <tr data-device-id="<?php echo $device['id']; ?>">
                    <td><?php echo htmlspecialchars($device['device_name']); ?></td>
                    <td><?php echo htmlspecialchars($device['user_name'] ?? 'N/A'); ?></td>
                    <td>
                      <small><?php echo htmlspecialchars($device['device_type']); ?></small><br>
                      <small style="color: #6c757d;"><?php echo htmlspecialchars($device['operating_system']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($device['public_ip']); ?></td>
                    <td>
                      <?php 
                        $loc = [];
                        if ($device['city'] && $device['city'] != 'Unknown') $loc[] = $device['city'];
                        if ($device['country'] && $device['country'] != 'Unknown') $loc[] = $device['country'];
                        echo htmlspecialchars(implode(', ', $loc) ?: 'Unknown');
                      ?>
                    </td>
                    <td>
                      <?php if ($device['is_blocked'] == 1): ?>
                        <span class="label label-danger">Blocked</span>
                      <?php elseif ($device['is_trusted'] == 1): ?>
                        <span class="label label-primary">Trusted</span>
                      <?php elseif ($device['status'] == 'active'): ?>
                        <span class="label label-success">Active</span>
                      <?php else: ?>
                        <span class="label label-default"><?php echo htmlspecialchars($device['status']); ?></span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo read_date($device['last_activity']); ?></td>
                    <td>
                      <div class="action-buttons">
                        <?php if ($device['is_blocked'] != 1): ?>
                          <button class="btn btn-danger btn-sm" onclick="blockDevice(<?php echo $device['id']; ?>)">
                            <i class="glyphicon glyphicon-ban-circle"></i>
                          </button>
                          <button class="btn btn-warning btn-sm" onclick="disconnectDevice(<?php echo $device['id']; ?>)">
                            <i class="glyphicon glyphicon-off"></i>
                          </button>
                        <?php else: ?>
                          <button class="btn btn-success btn-sm" onclick="unblockDevice(<?php echo $device['id']; ?>)">
                            <i class="glyphicon glyphicon-ok"></i> Unblock
                          </button>
                        <?php endif; ?>
                        <?php if ($device['is_trusted'] != 1 && $device['is_blocked'] != 1): ?>
                          <button class="btn btn-primary btn-sm" onclick="trustDevice(<?php echo $device['id']; ?>)">
                            <i class="glyphicon glyphicon-star"></i>
                          </button>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <!-- Blocked Devices Tab -->
          <div role="tabpanel" class="tab-pane" id="blocked">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>Type</th>
                  <th>Device/IP</th>
                  <th>Reason</th>
                  <th>Blocked By</th>
                  <th>Blocked At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($blocked_items as $blocked): ?>
                  <tr>
                    <td>
                      <?php if ($blocked['block_type'] == 'device'): ?>
                        <span class="label label-info">Device</span>
                      <?php elseif ($blocked['block_type'] == 'ip'): ?>
                        <span class="label label-warning">IP Address</span>
                      <?php else: ?>
                        <span class="label label-danger">Both</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($blocked['device_id']): ?>
                        <?php echo htmlspecialchars($blocked['device_name'] ?? 'Device #' . $blocked['device_id']); ?>
                      <?php else: ?>
                        <?php echo htmlspecialchars($blocked['ip_address']); ?>
                      <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($blocked['reason'] ?? 'No reason provided'); ?></td>
                    <td><?php echo htmlspecialchars($blocked['blocked_by_name'] ?? 'System'); ?></td>
                    <td><?php echo read_date($blocked['blocked_at']); ?></td>
                    <td>
                      <button class="btn btn-success btn-sm" onclick="unblockItem(<?php echo $blocked['id']; ?>, '<?php echo $blocked['block_type']; ?>')">
                        <i class="glyphicon glyphicon-ok"></i> Unblock
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <!-- Alerts Tab -->
          <div role="tabpanel" class="tab-pane" id="alerts">
            <?php foreach ($all_alerts as $alert): ?>
              <div class="alert-item alert-<?php echo strtolower($alert['severity']); ?> <?php echo $alert['is_read'] == 0 ? 'unread' : ''; ?>" data-alert-id="<?php echo $alert['id']; ?>">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                  <div style="flex: 1;">
                    <strong><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $alert['alert_type']))); ?></strong>
                    <span class="label label-<?php echo $alert['severity'] == 'critical' ? 'danger' : ($alert['severity'] == 'high' ? 'warning' : 'info'); ?>">
                      <?php echo htmlspecialchars(ucfirst($alert['severity'])); ?>
                    </span>
                    <p style="margin: 10px 0 0 0;"><?php echo htmlspecialchars($alert['message']); ?></p>
                    <small style="color: #6c757d;">
                      <?php if ($alert['user_name']): ?>
                        User: <?php echo htmlspecialchars($alert['user_name']); ?> | 
                      <?php endif; ?>
                      <?php if ($alert['ip_address']): ?>
                        IP: <?php echo htmlspecialchars($alert['ip_address']); ?> | 
                      <?php endif; ?>
                      <?php echo read_date($alert['created_at']); ?>
                    </small>
                  </div>
                  <div>
                    <?php if ($alert['is_read'] == 0): ?>
                      <button class="btn btn-sm btn-default" onclick="markAlertRead(<?php echo $alert['id']; ?>)">
                        Mark as Read
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Device search
document.getElementById('device-search').addEventListener('input', function(e) {
  const searchTerm = e.target.value.toLowerCase();
  const rows = document.querySelectorAll('#devices-tbody tr');
  
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(searchTerm) ? '' : 'none';
  });
});

function blockDevice(deviceId) {
  const reason = prompt('Enter reason for blocking this device:');
  if (reason !== null) {
    performAction('block', deviceId, reason);
  }
}

function disconnectDevice(deviceId) {
  if (confirm('Are you sure you want to disconnect this device?')) {
    performAction('disconnect', deviceId);
  }
}

function trustDevice(deviceId) {
  performAction('trust', deviceId);
}

function unblockDevice(deviceId) {
  if (confirm('Are you sure you want to unblock this device?')) {
    performAction('unblock', deviceId);
  }
}

function unblockItem(blockedId, blockType) {
  if (confirm('Are you sure you want to unblock this item?')) {
    fetch('ajax/device_actions.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'action=unblock_item&blocked_id=' + blockedId + '&block_type=' + blockType
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('Item unblocked successfully');
        location.reload();
      } else {
        alert('Error: ' + (data.message || 'Failed to unblock item'));
      }
    });
  }
}

function markAlertRead(alertId) {
  fetch('ajax/device_actions.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'action=mark_alert_read&alert_id=' + alertId
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      const alertEl = document.querySelector('[data-alert-id="' + alertId + '"]');
      if (alertEl) {
        alertEl.classList.remove('unread');
        alertEl.querySelector('button').remove();
      }
    }
  });
}

function performAction(action, deviceId, reason = '') {
  const body = 'action=' + action + '&device_id=' + deviceId;
  if (reason) {
    body += '&reason=' + encodeURIComponent(reason);
  }
  
  fetch('ajax/device_actions.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: body
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Action completed successfully');
      location.reload();
    } else {
      alert('Error: ' + (data.message || 'Action failed'));
    }
  })
  .catch(error => {
    alert('Error: ' + error.message);
  });
}
</script>

<?php include_once('layouts/footer.php'); ?>
