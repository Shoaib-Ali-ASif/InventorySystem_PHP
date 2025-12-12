<?php
$page_title = 'Add To-Do';
require_once('includes/load.php');
page_require_level(1);

$user = current_user();

if (isset($_POST['add_todo'])) {
  $req_fields = array('title', 'priority', 'status');
  validate_fields($req_fields);

  if (empty($errors)) {
    $title = remove_junk($db->escape($_POST['title']));
    $description = isset($_POST['description']) ? remove_junk($db->escape($_POST['description'])) : null;
    $priority = remove_junk($db->escape($_POST['priority']));
    $status = remove_junk($db->escape($_POST['status']));
    $due_date = !empty($_POST['due_date']) ? remove_junk($db->escape($_POST['due_date'])) : null;
    $user_id = (int)$user['id'];

    $query = "INSERT INTO todos (user_id, title, description, priority, status, due_date) 
              VALUES ('{$user_id}', '{$title}', ";
    $query .= $description ? "'{$description}'" : "NULL";
    $query .= ", '{$priority}', '{$status}', ";
    $query .= $due_date ? "'{$due_date}'" : "NULL";
    $query .= ")";

    if ($db->query($query)) {
      $todo_id = $db->insert_id();
      
      // Log audit trail
      audit_log(
        $db,
        $user['id'],
        'todo_created',
        'todo',
        $todo_id,
        json_encode([
          'title' => $title,
          'priority' => $priority,
          'status' => $status,
          'due_date' => $due_date
        ])
      );
      
      $session->msg("s", "To-do task created successfully.");
      redirect('todos.php', false);
    } else {
      $session->msg("d", "Sorry, failed to create to-do task.");
      redirect('add_todo.php', false);
    }
  } else {
    $session->msg("d", $errors);
    redirect('add_todo.php', false);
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
          <span class="glyphicon glyphicon-plus"></span>
          <span>Add New To-Do Task</span>
        </strong>
      </div>
      <div class="panel-body">
        <div class="col-md-12">
          <form method="post" action="add_todo.php">
            <div class="form-group">
              <label for="title">Title <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="title" id="title" placeholder="Enter task title" required>
            </div>
            
            <div class="form-group">
              <label for="description">Description</label>
              <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter task description (optional)"></textarea>
            </div>
            
            <div class="form-group">
              <label for="priority">Priority <span class="text-danger">*</span></label>
              <select class="form-control" name="priority" id="priority" required>
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
              </select>
            </div>
            
            <div class="form-group">
              <label for="status">Status <span class="text-danger">*</span></label>
              <select class="form-control" name="status" id="status" required>
                <option value="pending" selected>Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </div>
            
            <div class="form-group">
              <label for="due_date">Due Date</label>
              <input type="date" class="form-control" name="due_date" id="due_date">
            </div>
            
            <div class="form-group">
              <button type="submit" name="add_todo" class="btn btn-primary">
                <span class="glyphicon glyphicon-ok"></span> Create Task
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

