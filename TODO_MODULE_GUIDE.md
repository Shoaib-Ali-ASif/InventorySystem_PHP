# To-Do List Module - Complete Guide

## Overview
The To-Do List Module provides a comprehensive task management system for the Inventory Management System. It allows users to create, manage, and track their tasks with priorities, due dates, and status tracking.

## Features

### ✅ Complete Task Management
- **Task Creation**: Create tasks with title, description, priority, status, and due date
- **Task Editing**: Update task details at any time
- **Task Deletion**: Remove tasks when no longer needed
- **Quick Toggle**: Mark tasks as complete/incomplete with one click

### ✅ Priority System
- **Urgent**: Critical tasks requiring immediate attention
- **High**: Important tasks with high priority
- **Medium**: Normal priority tasks (default)
- **Low**: Low priority tasks

### ✅ Status Tracking
- **Pending**: Newly created tasks
- **In Progress**: Tasks currently being worked on
- **Completed**: Finished tasks
- **Cancelled**: Cancelled tasks

### ✅ Due Date Management
- Set due dates for tasks
- Visual indicators for overdue tasks
- "Due Soon" warnings for tasks due within 3 days
- Automatic overdue detection

### ✅ Filtering & Search
- Filter by status (All, Pending, In Progress, Completed, Cancelled)
- Filter by priority (All, Urgent, High, Medium, Low)
- Search tasks by title or description
- Combined filters for precise task finding

### ✅ Statistics Dashboard
- Total tasks count
- Pending tasks count
- In progress tasks count
- Completed tasks count
- Overdue tasks count

### ✅ User-Specific Tasks
- Each user sees only their own tasks
- Admins can view all tasks (if needed)
- Privacy and security built-in

### ✅ Audit Trail
- All task actions are logged in audit log
- Track task creation, updates, deletions, and status changes
- Complete history of task modifications

## Installation

### Step 1: Database Setup
Run the SQL file to create the necessary database table:

```sql
SOURCE DATABASE FILE/todo_module_tables.sql;
```

Or import through phpMyAdmin:
1. Open phpMyAdmin
2. Select your `inventory_system` database
3. Go to the "Import" tab
4. Choose the file: `DATABASE FILE/todo_module_tables.sql`
5. Click "Go"

This will create the following table:
- `todos` - Stores all to-do items with user relationships

### Step 2: Verify Files
All necessary files have been created:
- ✅ `todos.php` - Main to-do list page with filters and statistics
- ✅ `add_todo.php` - Add new task form
- ✅ `edit_todo.php` - Edit existing task form
- ✅ `delete_todo.php` - Delete task functionality
- ✅ `ajax/toggle_todo.php` - AJAX handler for quick status toggle
- ✅ Menu item added to admin menu

## Usage

### Creating a Task
1. Navigate to **To-Do List** in the menu
2. Click "Add New Task" button
3. Fill in the form:
   - **Title** (required): Task title
   - **Description** (optional): Detailed task description
   - **Priority** (required): Select priority level
   - **Status** (required): Select initial status
   - **Due Date** (optional): Set a due date
4. Click "Create Task"

### Viewing Tasks
1. Navigate to **To-Do List**
2. View statistics at the top
3. Use filters to find specific tasks:
   - Search by title/description
   - Filter by status
   - Filter by priority
4. Tasks are sorted by:
   - Priority (Urgent → High → Medium → Low)
   - Due date (earliest first)
   - Creation date (newest first)

### Editing a Task
1. Click the "Edit" button (pencil icon) on any task
2. Modify the task details
3. Click "Update Task"
4. Changes are saved and logged

### Completing a Task
**Quick Method:**
1. Click the green checkmark button on any task
2. Task status toggles between completed and pending
3. Completed date is automatically set/cleared

**Manual Method:**
1. Click "Edit" on the task
2. Change status to "Completed"
3. Click "Update Task"

### Deleting a Task
1. Click the "Delete" button (trash icon) on any task
2. Confirm deletion
3. Task is permanently removed

### Filtering Tasks
1. Use the filter form at the top
2. Select status filter (All, Pending, In Progress, Completed, Cancelled)
3. Select priority filter (All, Urgent, High, Medium, Low)
4. Enter search text to search titles and descriptions
5. Click "Filter" to apply
6. Click "Clear" to reset filters

## Database Structure

### todos Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- user_id (INT, FOREIGN KEY → users.id)
- title (VARCHAR(255), NOT NULL)
- description (TEXT, NULLABLE)
- priority (ENUM: 'low', 'medium', 'high', 'urgent')
- status (ENUM: 'pending', 'in_progress', 'completed', 'cancelled')
- due_date (DATE, NULLABLE)
- completed_at (DATETIME, NULLABLE)
- created_at (DATETIME, DEFAULT CURRENT_TIMESTAMP)
- updated_at (DATETIME, DEFAULT CURRENT_TIMESTAMP ON UPDATE)
```

### Indexes
- `user_id` - For user-specific queries
- `status` - For status filtering
- `priority` - For priority sorting
- `due_date` - For due date sorting
- `idx_user_status` - Composite index for user + status queries
- `idx_due_date` - For overdue detection
- `idx_created_at` - For chronological sorting

## Visual Indicators

### Priority Colors
- **Urgent**: Red border (left side)
- **High**: Orange border
- **Medium**: Blue border
- **Low**: Green border

### Status Badges
- **Pending**: Gray badge
- **In Progress**: Blue badge
- **Completed**: Green badge
- **Cancelled**: Red badge

### Due Date Warnings
- **Overdue**: Red text with "Overdue" label
- **Due Soon** (≤3 days): Orange text with "Due Soon" label
- **Normal**: Gray text

### Completed Tasks
- Opacity reduced to 70%
- Title has strikethrough
- Background slightly grayed

## Best Practices

1. **Use Clear Titles**: Make task titles descriptive and actionable
2. **Set Priorities**: Use priority levels to focus on important tasks
3. **Set Due Dates**: Add due dates for time-sensitive tasks
4. **Update Status**: Keep task status current (Pending → In Progress → Completed)
5. **Use Descriptions**: Add detailed descriptions for complex tasks
6. **Regular Review**: Review and update tasks regularly
7. **Clean Up**: Delete completed or cancelled tasks periodically

## Security Features

- **User Isolation**: Users can only see and manage their own tasks
- **Permission Checks**: All operations verify user ownership
- **Admin Override**: Admins can manage any user's tasks
- **Input Validation**: All inputs are sanitized and validated
- **SQL Injection Protection**: All queries use parameterized inputs
- **XSS Protection**: All outputs are escaped

## Audit Trail

All task operations are logged in the audit log:
- `todo_created` - When a task is created
- `todo_updated` - When a task is edited
- `todo_deleted` - When a task is deleted
- `todo_status_toggled` - When status is toggled via quick action

Each log entry includes:
- User who performed the action
- Task ID
- Action details (JSON format)
- Timestamp

## Troubleshooting

### Tasks Not Showing
- Check if you're logged in
- Verify database table exists
- Check user_id matches your user ID

### Cannot Edit/Delete Task
- Verify you own the task (or are an admin)
- Check database permissions
- Review error messages

### Filters Not Working
- Clear browser cache
- Check URL parameters
- Verify database indexes exist

### Quick Toggle Not Working
- Check browser console for JavaScript errors
- Verify AJAX endpoint is accessible
- Check network tab for failed requests

## Future Enhancements

Potential features for future versions:
- Task categories/tags
- Task attachments
- Task comments/notes
- Task sharing between users
- Task templates
- Recurring tasks
- Task reminders/notifications
- Task dependencies
- Task time tracking
- Task export (CSV/PDF)

---

**Module Version:** 1.0  
**Last Updated:** December 2025  
**Compatible With:** Inventory Management System v2.0+

