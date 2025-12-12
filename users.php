<?php
$page_title = 'All User';
require_once('includes/load.php');
?>
<?php
// Checkin What level user has permission to view this page
page_require_level(1);
//pull out all user form database
$all_users = find_all_user();
?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Modern Page Header -->
<div class="page-header-modern">
  <h1>
    <i class="fa fa-users"></i>
    <span>User Management</span>
  </h1>
  <p>Manage system users and their permissions</p>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel-modern">
      <div class="panel-heading-modern">
        <h2>
          <i class="fa fa-list"></i>
          <span>All Users</span>
        </h2>
        <a href="add_user.php" class="add-btn-modern">
          <i class="fa fa-plus"></i>
          <span>Add New User</span>
        </a>
      </div>
      <div class="panel-body-modern">
        <div class="table-container">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th>Name </th>
              <th>Username</th>
              <th class="text-center" style="width: 15%;">User Role</th>
              <th class="text-center" style="width: 10%;">Status</th>
              <th style="width: 20%;">Last Login</th>
              <th class="text-center" style="width: 100px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($all_users as $a_user): ?>
              <tr>
                <td class="text-center"><?php echo count_id(); ?></td>
                <td><?php echo remove_junk(ucwords($a_user['name'])); ?></td>
                <td><?php echo remove_junk(ucwords($a_user['username'])); ?></td>
                <td class="text-center"><?php echo remove_junk(ucwords($a_user['group_name'])); ?></td>
                <td class="text-center">
                  <?php if ($a_user['status'] === '1'): ?>
                    <span class="label label-success">Active</span>
                  <?php else: ?>
                    <span class="label label-danger">Deactive</span>
                  <?php endif; ?>
                </td>
                <td><?php echo read_date($a_user['last_login']); ?></td>
                <td class="text-center">
                  <div class="btn-group">
                    <a href="edit_user.php?id=<?php echo (int) $a_user['id']; ?>" class="btn btn-xs btn-warning"
                      data-toggle="tooltip" title="Edit">
                      <i class="glyphicon glyphicon-pencil"></i>
                    </a>
                    <a href="delete_user.php?id=<?php echo (int) $a_user['id']; ?>" class="btn btn-xs btn-danger"
                      data-toggle="tooltip" title="Remove"
                      onclick="return confirm('Are you sure you want to delete this user?');">
                      <i class="glyphicon glyphicon-remove"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include_once('layouts/footer.php'); ?>