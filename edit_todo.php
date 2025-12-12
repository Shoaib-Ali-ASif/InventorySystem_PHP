<?php
$page_title = 'Edit To-Do';
require_once('includes/load.php');
page_require_level(1);

$user = current_user();
$user_id = $user['id'];

$todo = find_by_id('todos', (int)$_GET['id']);

if (!$todo) {
  $session->msg("d", "Missing to-do id.");
  redirect('todos.php');
}

// Check if user owns this todo
if ($todo['user_id'] != $user_id && $user['user_level'] != 1) {
  $session->msg("d", "You don't have permission to edit this task.");
  redirect('todos.php');
}

if (isset($_POST['edit_todo'])) {
  $req_fields = array('title', 'priority', 'status');
  validate_fields($req_fields);

  if (empty($errors)) {
    $title = remove_junk($db->escape($_POST['title']));
    $description = isset($_POST['description']) ? remove_junk($db->escape($_POST['description'])) : null;
    $priority = remove_junk($db->escape($_POST['priority']));
    $status = remove_junk($db->escape($_POST['status']));
    $due_date = !empty($_POST['due_date']) ? remove_junk($db->escape($_POST['due_date'])) : null;
    
    // If status changed to completed, set completed_at
    $completed_at = null;
    if ($status === 'completed' && $todo['status'] !== 'completed') {
      $completed_at = make_date();
    } elseif ($status !== 'completed' && $todo['status'] === 'completed') {
      $completed_at = null;
    } else {
      $completed_at = $todo['completed_at'];
    }

    $query = "UPDATE todos SET ";
    $query .= "title = '{$title}', ";
    $query .= "description = " . ($description ? "'{$description}'" : "NULL") . ", ";
    $query .= "priority = '{$priority}', ";
    $query .= "status = '{$status}', ";
    $query .= "due_date = " . ($due_date ? "'{$due_date}'" : "NULL") . ", ";
    $query .= "completed_at = " . ($completed_at ? "'{$completed_at}'" : "NULL") . " ";
    $query .= "WHERE id = '{$todo['id']}'";

    if ($db->query($query)) {
      // Log audit trail
      audit_log(
        $db,
        $user['id'],
        'todo_updated',
        'todo',
        $todo['id'],
        json_encode([
          'title' => $title,
          'priority' => $priority,
          'status' => $status,
          'due_date' => $due_date,
          'old_status' => $todo['status']
        ])
      );
      
      $session->msg("s", "To-do task updated successfully.");
      redirect('todos.php', false);
    } else {
      $session->msg("d", "Sorry, failed to update to-do task.");
      redirect('edit_todo.php?id=' . $todo['id'], false);
    }
  } else {
    $session->msg("d", $errors);
    redirect('edit_todo.php?id=' . $todo['id'], false);
  }
}
?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-edit"></span>
          <span>Edit To-Do Task</span>
        </strong>
      </div>
      <div class="panel-body">
        <div class="col-md-12">
          <form method="post" action="edit_todo.php?id=<?php echo $todo['id']; ?>">
            <div class="form-group">
              <label for="title">Title <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="title" id="title" value="<?php echo htmlspecialchars($todo['title']); ?>" required>
            </div>
            
            <div class="form-group">
              <label for="description">Description</label>
              <textarea class="form-control" name="description" id="description" rows="4"><?php echo htmlspecialchars($todo['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
              <label for="priority">Priority <span class="text-danger">*</span></label>
              <select class="form-control" name="priority" id="priority" required>
                <option value="low" <?php echo $todo['priority'] === 'low' ? 'selected' : ''; ?>>Low</option>
                <option value="medium" <?php echo $todo['priority'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
                <option value="high" <?php echo $todo['priority'] === 'high' ? 'selected' : ''; ?>>High</option>
                <option value="urgent" <?php echo $todo['priority'] === 'urgent' ? 'selected' : ''; ?>>Urgent</option>
              </select>
            </div>
            
            <div class="form-group">
              <label for="status">Status <span class="text-danger">*</span></label>
              <select class="form-control" name="status" id="status" required>
                <option value="pending" <?php echo $todo['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="in_progress" <?php echo $todo['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                <option value="completed" <?php echo $todo['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                <option value="cancelled" <?php echo $todo['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
              </select>
            </div>
            
            <div class="form-group">
              <label for="due_date">Due Date</label>
              <input type="date" class="form-control" name="due_date" id="due_date" value="<?php echo $todo['due_date'] ? date('Y-m-d', strtotime($todo['due_date'])) : ''; ?>">
            </div>
            
            <div class="form-group">
              <button type="submit" name="edit_todo" class="btn btn-primary">
                <span class="glyphicon glyphicon-ok"></span> Update Task
              </button>
              <a href="todos.php" class="btn btn-default">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>

