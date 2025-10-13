<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Task</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e0c3fc, #8ec5fc);
      margin: 0;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .card {
      background: #fff;
      border-radius: 16px;
      padding: 36px 32px;
      max-width: 600px;
      width: 100%;
      box-shadow: 0 12px 28px rgba(0,0,0,0.12);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 36px rgba(0,0,0,0.16);
    }

    .card-title {
      font-size: 24px;
      font-weight: 700;
      color: #7c3aed;
      margin-bottom: 6px;
    }

    .card-subtitle {
      font-size: 14px;
      color: #6b7280;
      margin-bottom: 28px;
    }

    .form-group {
      margin-bottom: 20px;
      display: flex;
      flex-direction: column;
    }

    .form-label {
      font-size: 14px;
      font-weight: 600;
      color: #5b21b6;
      margin-bottom: 8px;
    }

    .form-input, .form-select, .form-textarea {
      padding: 12px 14px;
      border: 1.5px solid #d1d5db;
      border-radius: 10px;
      font-size: 14px;
      transition: all 0.2s;
    }

    .form-input:focus, .form-select:focus, .form-textarea:focus {
      border-color: #7c3aed;
      box-shadow: 0 0 6px rgba(124, 58, 237, 0.4);
      outline: none;
    }

    .form-textarea {
      min-height: 100px;
      resize: vertical;
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      margin-top: 24px;
    }

    .btn-submit {
      background: linear-gradient(90deg, #7c3aed, #a78bfa);
      color: white;
      border: none;
      border-radius: 10px;
      padding: 12px 24px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }

    .btn-submit:hover {
      background: linear-gradient(90deg, #5b21b6, #7c3aed);
      transform: scale(1.04);
    }

    /* Smooth placeholder text */
    .form-input::placeholder,
    .form-textarea::placeholder {
      color: #9ca3af;
      opacity: 1;
    }
  </style>
</head>
<body>
  <div class="card">
    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
      @csrf
      @method('PUT')
      <p class="card-title">Update Task</p>
      <p class="card-subtitle">Fill out the details for your task below.</p>

      <!-- Task Name -->
      <div class="form-group">
        <label for="taskName" class="form-label">Task Name</label>
        <input type="text" id="taskName" name="taskName" class="form-input" placeholder="Enter task title" required>
      </div>

      <!-- Description -->
      <div class="form-group">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" class="form-textarea">{{ old('description', $task->description) }}</textarea>
      </div>

      <!-- Status -->
      <div class="form-group">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
          <option value="in_progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
          <option value="done"{{ $task->status == 'Done' ? 'selected' : '' }}>Done</option>
        </select>
      </div>

      <!-- Priority -->
      <div class="form-group">
        <label for="priority" class="form-label">Priority</label>
        <select id="priority" name="priority" class="form-select">
          <option value="1" {{ $task->priority == 1 ? 'selected' : '' }}>Low</option>
          <option value="2" {{ $task->priority == 2 ? 'selected' : '' }}>Medium</option>
          <option value="3" {{ $task->priority == 3 ? 'selected' : '' }}>High</option>
        </select>
      </div>

      <!-- Due Date -->
      <div class="form-group">
        <label for="due_date" class="form-label">Due Date</label>
        <input 
            type="date" 
            id="due_date" 
            name="due_date" 
            class="form-input" 
            value="{{ $task->due_date ?? '' }}"
        >
        </div>

      <div class="form-actions">
        <button type="submit" class="btn-submit">Save Task</button>
      </div>
    </form>
  </div>
</body>
</html>



