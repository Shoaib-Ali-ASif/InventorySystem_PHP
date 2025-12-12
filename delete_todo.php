<?php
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
  $session->msg("d", "You don't have permission to delete this task.");
  redirect('todos.php');
}

$query = "DELETE FROM todos WHERE id = '{$todo['id']}'";

if ($db->query($query)) {
  // Log audit trail
  audit_log(
    $db,
    $user['id'],
    'todo_deleted',
    'todo',
    $todo['id'],
    json_encode([
      'title' => $todo['title'],
      'priority' => $todo['priority'],
      'status' => $todo['status']
    ])
  );
  
  $session->msg("s", "To-do task deleted successfully.");
} else {
  $session->msg("d", "Sorry, failed to delete to-do task.");
}

redirect('todos.php');

