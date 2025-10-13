<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Task List</title>
<style>
  body {
    font-family: 'Inter', sans-serif;
    background-color: #f5f3ff;
    margin: 0;
    padding: 20px;
    color: #1f2937;
  }

  .card {
    background: #fff;
    border-radius: 12px;
    padding: 24px;
    max-width: 1100px;
    margin: auto;
    box-shadow: 0 4px 12px rgba(124,58,237,0.1);
  }

  .card-title {
    font-size: 22px;
    font-weight: 700;
    color: #7c3aed;
    margin-bottom: 16px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
    margin-top: 12px;
  }

  thead {
    background: #ede9fe;
    color: #5b21b6;
    font-weight: 600;
  }

  th, td {
    padding: 12px 16px;
    font-size: 14px;
    text-align: left;
  }

  tr:nth-child(even) {
    background: #f9f7ff;
  }

  tr:hover {
    background: #f3ebff;
  }

  .status-pending { color: #f59e0b; font-weight: 600; }
  .status-in_progress { color: #6366f1; font-weight: 600; }
  .status-done { color: #10b981; font-weight: 600; }

  .actions {
    display: flex;
    gap: 8px;
  }

  .action-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.2s;
  }

  .action-btn:hover {
    transform: scale(1.1);
    opacity: 0.8;
  }

  .edit-btn { color: #7c3aed; }
  .delete-btn { color: #ef4444; }

  /* Modal */
  .modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(124,58,237,0.1);
    backdrop-filter: blur(3px);
    justify-content: center;
    align-items: center;
    z-index: 100;
  }

  .modal-content {
    background: #fff;
    border-radius: 12px;
    padding: 24px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 8px 24px rgba(124,58,237,0.15);
    animation: fadeIn 0.25s ease-in-out;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
  }

  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
  }

  .modal-title {
    font-weight: 700;
    font-size: 18px;
    color: #7c3aed;
  }

  .close-btn {
    background: none;
    border: none;
    font-size: 22px;
    cursor: pointer;
    color: #6b7280;
  }

  .close-btn:hover { color: #000; }

  form .form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 16px;
  }

  form label {
    margin-bottom: 6px;
    font-weight: 600;
    color: #5b21b6;
    font-size: 14px;
  }

  form input, form select, form textarea {
    padding: 10px 14px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 14px;
    transition: all 0.2s;
  }

  form input:focus, form select:focus, form textarea:focus {
    outline: none;
    border-color: #7c3aed;
    box-shadow: 0 0 6px rgba(124,58,237,0.3);
  }

  .modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 18px;
  }

  .btn {
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
  }

  .btn-save {
    background: #7c3aed;
    color: #fff;
  }

  .btn-save:hover {
    background: #5b21b6;
    transform: scale(1.02);
  }

  .btn-cancel {
    background: #e5e7eb;
    color: #111;
  }

  .btn-cancel:hover {
    background: #d1d5db;
  }

</style>
</head>
<body>

<div class="card">
  <p class="card-title">📋 Task List</p>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Task</th>
        <th>Description</th>
        <th>Status</th>
        <th>Priority</th>
        <th>Due</th>
        <th>User</th>
        <th>Created</th>
        <th>Updated</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($tasks as $task)
      <tr>
        <td>{{ $task->id }}</td>
        <td>{{ $task->taskName }}</td>
        <td>{{ $task->description }}</td>
        <td class="status-{{ $task->status }}">{{ ucfirst(str_replace('_',' ', $task->status)) }}</td>
        <td>{{ $task->priority }}</td>
        <td>{{ $task->due_date }}</td>
        <td>{{ $task->user_id }}</td>
        <td>{{ $task->created_at }}</td>
        <td>{{ $task->updated_at }}</td>
        <td class="actions">

        
          <button class="action-btn edit-btn" onclick="openModal({{ $task->id }})">✏️</button>
          <form method="#" action="#">
            @csrf
            @method('DELETE')
            <button type="submit" class="action-btn delete-btn">🗑️</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="10" style="text-align:center; padding:16px;">No tasks found.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div id="editModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <span class="modal-title">✏️ Edit Task</span>
      <button class="close-btn" onclick="closeModal()">&times;</button> 
    </div>

    <form id="editTaskForm" method="POST">
      @csrf
      @method('PUT') 
      
      <input type="hidden" id="task_id" name="id">

      <div class="form-group">
        <label for="taskName">Task Name</label>
        <input type="text" id="taskName" name="taskName" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="done">Done</option>
        </select>
      </div>

      <div class="form-group">
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
          <option value="1">Low</option>
          <option value="2">Medium</option>
          <option value="3">High</option>
        </select>
      </div>

      <div class="form-group">
        <label for="due_date">Due Date</label>
        <input type="date" id="due_date" name="due_date">
      </div>

      <div class="form-group">
        <label for="user_id">User ID</label>
        <input type="number" id="user_id" name="user_id" required>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn btn-save">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const modal = document.getElementById('editModal');
const taskForm = document.getElementById('editTaskForm');

/**
 * Opens the modal and populates it with sample/mock data.
 * @param {number} taskId - The ID of the task to edit (used in mock data).
 */
function openModal(taskId) {
  // --- MOCK DATA SIMULATION ---
  const MOCK_TASK_DATA = { 
    id: taskId, 
    taskName: 'Sample Task ' + taskId, 
    description: 'Review and update the project requirements document.', 
    status: 'in_progress', 
    priority: 3, 
    due_date: '2025-10-15', 
    user_id: 101 
  };
  
  const task = MOCK_TASK_DATA;

  // Populate the form fields with mock data
  document.getElementById('task_id').value = task.id;
  document.getElementById('taskName').value = task.taskName;
  document.getElementById('description').value = task.description ?? '';
  document.getElementById('status').value = task.status;
  document.getElementById('priority').value = task.priority;
  
  // Date input requires YYYY-MM-DD format
  document.getElementById('due_date').value = task.due_date ? task.due_date.substring(0, 10) : ''; 
  
  document.getElementById('user_id').value = task.user_id;
  
  // Set the form's action URL as a placeholder
  taskForm.action = `/tasks/${task.id}`; 
  taskForm.method = 'POST'; // Use POST with @method('PUT')
  
  // Show the modal
  modal.style.display = "flex";
  // --- END MOCK DATA SIMULATION ---
}

/**
 * Hides the modal.
 */
function closeModal() {
  modal.style.display = "none";
}

/**
 * Closes the modal if the user clicks outside of the modal-content.
 */
window.onclick = function(event) {
  if(event.target === modal) closeModal();
}
</script>
</body>
</html>