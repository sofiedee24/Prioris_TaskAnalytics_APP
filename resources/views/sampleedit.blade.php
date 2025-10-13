<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Task</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Custom style for the gradient background */
    .bg-gradient-body {
      background: linear-gradient(135deg, #e0c3fc, #8ec5fc);
    }
  </style>
</head>
<body class="bg-gradient-body p-5 font-sans min-h-screen">

  <div class="bg-white rounded-xl p-8 max-w-3xl mx-auto shadow-xl shadow-violet-200/50">
    
    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
      @csrf
      @method('PUT')
      
      <div class="space-y-10">
        <div class="border-b border-gray-200 pb-10">
          <h2 class="text-xl font-bold text-violet-700">Task Details</h2>
          <p class="mt-1 text-sm text-gray-600">Update the core information for your task.</p>

          <div class="mt-8 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
            
            <div class="col-span-full">
              <label for="taskName" class="block text-sm font-medium text-violet-700">Task Title</label>
              <div class="mt-2">
                <input 
                  id="taskName" 
                  type="text" 
                  name="taskName" 
                  value="{{ old('taskName', $task->taskName) }}" 
                  placeholder="Enter task title"
                  required
                  class="block w-full rounded-lg bg-white px-3 py-2 text-base text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-violet-600 sm:text-sm/6" 
                />
              </div>
            </div>

            <div class="col-span-full">
              <label for="description" class="block text-sm font-medium text-violet-700">Description</label>
              <div class="mt-2">
                <textarea 
                  id="description" 
                  name="description" 
                  rows="3" 
                  placeholder="Detailed description of the task"
                  class="block w-full rounded-lg bg-white px-3 py-2 text-base text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-violet-600 sm:text-sm/6"
                >{{ old('description', $task->description) }}</textarea>
              </div>
            </div>
          </div>
        </div>

        <div class="border-b border-gray-200 pb-10">
          <h2 class="text-xl font-bold text-violet-700">Status & Priority</h2>
          <p class="mt-1 text-sm text-gray-600">Define the current state and importance of the task.</p>

          <div class="mt-8 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
            
            <div class="sm:col-span-3">
              <label for="status" class="block text-sm font-medium text-violet-700">Status</label>
              <div class="mt-2">
                <select 
                  id="status" 
                  name="status" 
                  class="block w-full rounded-lg bg-white py-2 pr-8 pl-3 text-base text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-violet-600 sm:text-sm/6"
                >
                  <option value="pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                  <option value="in_progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                  <option value="done" {{ $task->status == 'Done' ? 'selected' : '' }}>Done</option>
                </select>
              </div>
            </div>
            
            <div class="sm:col-span-3">
              <label for="priority" class="block text-sm font-medium text-violet-700">Priority</label>
              <div class="mt-2">
                <select 
                  id="priority" 
                  name="priority" 
                  class="block w-full rounded-lg bg-white py-2 pr-8 pl-3 text-base text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-violet-600 sm:text-sm/6"
                >
                  <option value="1" {{ $task->priority == 1 ? 'selected' : '' }}>Low</option>
                  <option value="2" {{ $task->priority == 2 ? 'selected' : '' }}>Medium</option>
                  <option value="3" {{ $task->priority == 3 ? 'selected' : '' }}>High</option>
                </select>
              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="mt-8 flex items-center justify-end gap-x-4">
        <a href="#" class="text-sm font-semibold leading-6 text-gray-900 hover:text-gray-700">Cancel</a>
        <button type="submit" 
                class="rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-md hover:bg-violet-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600 transition duration-150 ease-in-out">
          Save Changes
        </button>
      </div>
    </form>
  </div>
</body>
</html>