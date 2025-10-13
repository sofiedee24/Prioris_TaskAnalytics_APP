<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task List</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans bg-violet-50 text-gray-800 p-5 min-h-screen">

<div class="card bg-white rounded-lg p-6 max-w-6xl mx-auto shadow-xl shadow-violet-200/50">
  
  <p class="text-2xl font-bold text-violet-700 mb-5 border-b-2 border-violet-200 pb-3">📋 Task List</p>

  <div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-600">
      
      <thead class="text-xs text-violet-700 uppercase bg-violet-100 font-semibold">
        <tr>
          <th scope="col" class="px-6 py-3">ID</th>
          <th scope="col" class="px-6 py-3">Task</th>
          <th scope="col" class="px-6 py-3">Description</th>
          <th scope="col" class="px-6 py-3">Status</th>
          <th scope="col" class="px-6 py-3">Priority</th>
          <th scope="col" class="px-6 py-3">Due</th>
          <th scope="col" class="px-6 py-3">User</th>
          <th scope="col" class="px-6 py-3">Created</th>
          <th scope="col" class="px-6 py-3">Updated</th>
          <th scope="col" class="px-6 py-3">Actions</th>
        </tr>
      </thead>
      
      <tbody>
        @forelse ($tasks as $task)
        <tr class="bg-white border-b border-violet-100 hover:bg-violet-50 transition duration-150 ease-in-out">
          <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $task->id }}</th>
          <td class="px-6 py-4">{{ $task->taskName }}</td>
          <td class="px-6 py-4">{{ $task->description }}</td>
          
          <td class="px-6 py-4 font-medium 
            @if ($task->status == 'pending') text-amber-600
            @elseif ($task->status == 'in_progress') text-indigo-600
            @elseif ($task->status == 'done') text-emerald-600
            @endif
          ">
            {{ ucfirst(str_replace('_',' ', $task->status)) }}
          </td>

          <td class="px-6 py-4">{{ $task->priority }}</td>
          <td class="px-6 py-4">{{ $task->due_date }}</td>
          <td class="px-6 py-4">{{ $task->user_id }}</td>
          <td class="px-6 py-4">{{ $task->created_at }}</td>
          <td class="px-6 py-4">{{ $task->updated_at }}</td>
          
          <td class="px-6 py-4 flex space-x-3 items-center">
            <a class="text-violet-600 hover:text-violet-800 text-lg transition duration-150 ease-in-out" 
               href="{{ route('sampleedit', $task->id) }}" 
               title="Edit">✏️</a>

            <form method="#" action="#">
              @csrf
              @method('DELETE')
              <button type="submit" 
                      class="text-red-600 hover:text-red-800 text-lg p-0 transition duration-150 ease-in-out"
                      title="Delete">
                🗑️
              </button>
            </form>
          </td>
        </tr>
        @empty
        <tr class="bg-white border-b border-violet-100">
          <td colspan="10" class="px-6 py-4 text-center text-gray-400 italic">No tasks found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
</body>
</html>