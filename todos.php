<?php
$page_title = 'To-Do List';
require_once('includes/load.php');
page_require_level(1); // All users can access

$user = current_user();
$user_id = $user['id'];

// Get filter parameters
$status_filter = $_GET['status'] ?? 'all';
$priority_filter = $_GET['priority'] ?? 'all';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT t.*, u.name as user_name 
          FROM todos t 
          LEFT JOIN users u ON t.user_id = u.id 
          WHERE t.user_id = {$user_id}";

if ($status_filter !== 'all') {
  $status_filter = $db->escape($status_filter);
  $query .= " AND t.status = '{$status_filter}'";
}

if ($priority_filter !== 'all') {
  $priority_filter = $db->escape($priority_filter);
  $query .= " AND t.priority = '{$priority_filter}'";
}

if (!empty($search)) {
  $search_term = $db->escape($search);
  $query .= " AND (t.title LIKE '%{$search_term}%' OR t.description LIKE '%{$search_term}%')";
}

$query .= " ORDER BY 
            CASE t.priority 
              WHEN 'urgent' THEN 1 
              WHEN 'high' THEN 2 
              WHEN 'medium' THEN 3 
              WHEN 'low' THEN 4 
            END,
            t.due_date ASC,
            t.created_at DESC";

$todos = $db->query($query);

// Get statistics
$stats_query = "SELECT 
                  COUNT(*) as total,
                  SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                  SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                  SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                  SUM(CASE WHEN due_date < CURDATE() AND status != 'completed' THEN 1 ELSE 0 END) as overdue
                FROM todos 
                WHERE user_id = {$user_id}";
$stats = $db->query($stats_query);
$stats_data = $db->fetch_assoc($stats);

?>
<?php include_once('layouts/header.php'); ?>

<style>
  .page-header-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
  }
  
  .page-header-modern h1 {
    font-size: 2rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 1rem;
  }
  
  .stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
  }
  
  .stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    text-align: center;
  }
  
  .stat-card h3 {
    margin: 0 0 0.5rem 0;
    font-size: 2rem;
    font-weight: 700;
    color: #667eea;
  }
  
  .stat-card p {
    margin: 0;
    color: #64748b;
    font-weight: 600;
  }
  
  .stat-card.overdue h3 {
    color: #ef4444;
  }
  
  .stat-card.completed h3 {
    color: #10b981;
  }
  
  .filters-container {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }
  
  .filters-form {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    align-items: center;
  }
  
  .filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .filter-group label {
    font-weight: 600;
    color: #475569;
    font-size: 0.875rem;
  }
  
  .filter-group select,
  .filter-group input {
    padding: 0.625rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.875rem;
  }
  
  .filter-group select:focus,
  .filter-group input:focus {
    outline: none;
    border-color: #667eea;
  }
  
  .add-btn-modern {
    padding: 0.875rem 2rem;
    background: linear-gradient(135deg, #48bb78, #38a169);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(72, 187, 120, 0.3);
  }
  
  .add-btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(72, 187, 120, 0.4);
    color: white;
    text-decoration: none;
  }
  
  .todo-item {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border-left: 4px solid #e2e8f0;
    transition: all 0.3s ease;
  }
  
  .todo-item:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    transform: translateY(-2px);
  }
  
  .todo-item.priority-urgent {
    border-left-color: #ef4444;
  }
  
  .todo-item.priority-high {
    border-left-color: #f59e0b;
  }
  
  .todo-item.priority-medium {
    border-left-color: #3b82f6;
  }
  
  .todo-item.priority-low {
    border-left-color: #10b981;
  }
  
  .todo-item.completed {
    opacity: 0.7;
    background: #f8f9fa;
  }
  
  .todo-item.completed .todo-title {
    text-decoration: line-through;
  }
  
  .todo-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
  }
  
  .todo-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
    flex: 1;
  }
  
  .todo-actions {
    display: flex;
    gap: 0.5rem;
  }
  
  .todo-actions .btn {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
  }
  
  .todo-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 0.75rem;
    font-size: 0.875rem;
  }
  
  .todo-meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
  }
  
  .priority-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
  }
  
  .priority-urgent .priority-badge {
    background: #fee2e2;
    color: #dc2626;
  }
  
  .priority-high .priority-badge {
    background: #fef3c7;
    color: #d97706;
  }
  
  .priority-medium .priority-badge {
    background: #dbeafe;
    color: #2563eb;
  }
  
  .priority-low .priority-badge {
    background: #d1fae5;
    color: #059669;
  }
  
  .status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
  }
  
  .status-pending .status-badge {
    background: #f1f5f9;
    color: #475569;
  }
  
  .status-in_progress .status-badge {
    background: #dbeafe;
    color: #2563eb;
  }
  
  .status-completed .status-badge {
    background: #d1fae5;
    color: #059669;
  }
  
  .status-cancelled .status-badge {
    background: #fee2e2;
    color: #dc2626;
  }
  
  .due-date {
    color: #64748b;
  }
  
  .due-date.overdue {
    color: #ef4444;
    font-weight: 600;
  }
  
  .due-date.due-soon {
    color: #f59e0b;
    font-weight: 600;
  }
  
  .empty-state {
    text-align: center;
    padding: 3rem;
    color: #64748b;
  }
  
  .empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!-- Modern Page Header -->
<div class="page-header-modern">
  <h1>
    <i class="glyphicon glyphicon-check"></i>
    <span>To-Do List</span>
  </h1>
  <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Manage your tasks and stay organized</p>
</div>

<!-- Statistics Cards -->
<div class="stats-container">
  <div class="stat-card">
    <h3><?php echo $stats_data['total'] ?? 0; ?></h3>
    <p>Total Tasks</p>
  </div>
  <div class="stat-card">
    <h3><?php echo $stats_data['pending'] ?? 0; ?></h3>
    <p>Pending</p>
  </div>
  <div class="stat-card">
    <h3><?php echo $stats_data['in_progress'] ?? 0; ?></h3>
    <p>In Progress</p>
  </div>
  <div class="stat-card completed">
    <h3><?php echo $stats_data['completed'] ?? 0; ?></h3>
    <p>Completed</p>
  </div>
  <div class="stat-card overdue">
    <h3><?php echo $stats_data['overdue'] ?? 0; ?></h3>
    <p>Overdue</p>
  </div>
</div>

<!-- Filters -->
<div class="filters-container">
  <form method="GET" class="filters-form">
    <div class="filter-group">
      <label>Search</label>
      <input type="text" name="search" placeholder="Search tasks..." value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="filter-group">
      <label>Status</label>
      <select name="status">
        <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Status</option>
        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
        <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
        <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
      </select>
    </div>
    <div class="filter-group">
      <label>Priority</label>
      <select name="priority">
        <option value="all" <?php echo $priority_filter === 'all' ? 'selected' : ''; ?>>All Priorities</option>
        <option value="urgent" <?php echo $priority_filter === 'urgent' ? 'selected' : ''; ?>>Urgent</option>
        <option value="high" <?php echo $priority_filter === 'high' ? 'selected' : ''; ?>>High</option>
        <option value="medium" <?php echo $priority_filter === 'medium' ? 'selected' : ''; ?>>Medium</option>
        <option value="low" <?php echo $priority_filter === 'low' ? 'selected' : ''; ?>>Low</option>
      </select>
    </div>
    <div class="filter-group" style="align-self: flex-end;">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="todos.php" class="btn btn-default">Clear</a>
    </div>
  </form>
</div>

<!-- Add Todo Button -->
<div style="margin-bottom: 1rem;">
  <a href="add_todo.php" class="add-btn-modern">
    <i class="glyphicon glyphicon-plus"></i>
    <span>Add New Task</span>
  </a>
</div>

<!-- Todos List -->
<?php if ($db->num_rows($todos) > 0): ?>
  <?php while ($todo = $db->fetch_assoc($todos)): ?>
    <?php
    $is_completed = $todo['status'] === 'completed';
    $due_date = $todo['due_date'];
    $due_class = '';
    $due_text = '';
    
    if ($due_date && !$is_completed) {
      $today = date('Y-m-d');
      $days_diff = (strtotime($due_date) - strtotime($today)) / 86400;
      
      if ($days_diff < 0) {
        $due_class = 'overdue';
        $due_text = 'Overdue';
      } elseif ($days_diff <= 3) {
        $due_class = 'due-soon';
        $due_text = 'Due Soon';
      }
    }
    ?>
    <div class="todo-item priority-<?php echo $todo['priority']; ?> status-<?php echo $todo['status']; ?> <?php echo $is_completed ? 'completed' : ''; ?>">
      <div class="todo-header">
        <h3 class="todo-title"><?php echo htmlspecialchars($todo['title']); ?></h3>
        <div class="todo-actions">
          <?php if (!$is_completed): ?>
            <button class="btn btn-success btn-xs toggle-complete" data-id="<?php echo $todo['id']; ?>" title="Mark Complete">
              <i class="glyphicon glyphicon-ok"></i>
            </button>
          <?php else: ?>
            <button class="btn btn-warning btn-xs toggle-complete" data-id="<?php echo $todo['id']; ?>" title="Mark Incomplete">
              <i class="glyphicon glyphicon-repeat"></i>
            </button>
          <?php endif; ?>
          <a href="edit_todo.php?id=<?php echo $todo['id']; ?>" class="btn btn-info btn-xs" title="Edit">
            <i class="glyphicon glyphicon-edit"></i>
          </a>
          <a href="delete_todo.php?id=<?php echo $todo['id']; ?>" class="btn btn-danger btn-xs" title="Delete" onclick="return confirm('Are you sure you want to delete this task?');">
            <i class="glyphicon glyphicon-trash"></i>
          </a>
        </div>
      </div>
      
      <?php if (!empty($todo['description'])): ?>
        <p style="color: #64748b; margin: 0.5rem 0;"><?php echo nl2br(htmlspecialchars($todo['description'])); ?></p>
      <?php endif; ?>
      
      <div class="todo-meta">
        <span class="priority-badge"><?php echo ucfirst($todo['priority']); ?></span>
        <span class="status-badge"><?php echo ucfirst(str_replace('_', ' ', $todo['status'])); ?></span>
        <?php if ($due_date): ?>
          <span class="todo-meta-item due-date <?php echo $due_class; ?>">
            <i class="glyphicon glyphicon-calendar"></i>
            Due: <?php echo read_date($due_date); ?>
            <?php if ($due_text): ?>
              <span style="margin-left: 0.5rem;">(<?php echo $due_text; ?>)</span>
            <?php endif; ?>
          </span>
        <?php endif; ?>
        <?php if ($is_completed && $todo['completed_at']): ?>
          <span class="todo-meta-item">
            <i class="glyphicon glyphicon-ok-circle"></i>
            Completed: <?php echo read_date($todo['completed_at']); ?>
          </span>
        <?php endif; ?>
        <span class="todo-meta-item">
          <i class="glyphicon glyphicon-time"></i>
          Created: <?php echo read_date($todo['created_at']); ?>
        </span>
      </div>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <div class="empty-state">
    <i class="glyphicon glyphicon-inbox"></i>
    <h3>No tasks found</h3>
    <p>Create your first task to get started!</p>
    <a href="add_todo.php" class="add-btn-modern" style="margin-top: 1rem;">
      <i class="glyphicon glyphicon-plus"></i>
      <span>Add New Task</span>
    </a>
  </div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Toggle complete status
  document.querySelectorAll('.toggle-complete').forEach(button => {
    button.addEventListener('click', function() {
      const todoId = this.getAttribute('data-id');
      const button = this;
      
      fetch('ajax/toggle_todo.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + todoId
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          location.reload();
        } else {
          alert('Error: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
      });
    });
  });
});
</script>

<?php include_once('layouts/footer.php'); ?>

