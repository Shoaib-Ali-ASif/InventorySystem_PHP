<?php
require_once('../includes/load.php');
page_require_level(1);

header('Content-Type: application/json');

$user = current_user();
$user_id = $user['id'];

if (!isset($_POST['id'])) {
  echo json_encode(['success' => false, 'message' => 'Missing todo ID']);
  exit;
}

$todo_id = (int)$_POST['id'];

// Get todo
$todo = find_by_id('todos', $todo_id);

if (!$todo) {
  echo json_encode(['success' => false, 'message' => 'Todo not found']);
  exit;
}

// Check if user owns this todo
if ($todo['user_id'] != $user_id && $user['user_level'] != 1) {
  echo json_encode(['success' => false, 'message' => 'Permission denied']);
  exit;
}

// Toggle status
$new_status = $todo['status'] === 'completed' ? 'pending' : 'completed';
$completed_at = $new_status === 'completed' ? make_date() : null;

$query = "UPDATE todos SET 
          status = '{$new_status}', 
          completed_at = " . ($completed_at ? "'{$completed_at}'" : "NULL") . " 
          WHERE id = '{$todo_id}'";

if ($db->query($query)) {
  // Log audit trail
  audit_log(
    $db,
    $user['id'],
    'todo_status_toggled',
    'todo',
    $todo_id,
    json_encode([
      'old_status' => $todo['status'],
      'new_status' => $new_status
    ])
  );
  
  echo json_encode([
    'success' => true, 
    'message' => 'Status updated successfully',
    'new_status' => $new_status
  ]);
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to update status']);
}

