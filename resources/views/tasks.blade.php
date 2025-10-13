<x-app-layout>
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-gray-200 h-screen p-4">
            <h2 class="text-xl font-bold mb-6">Task Management</h2>
            <nav class="space-y-2">
                <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-700">📋 Dashboard</a>
                <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-700">📝 Tasks</a>
                <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-700">👥 Teams</a>
                <a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-700">⚙️ Settings</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 bg-gray-100 dark:bg-gray-900">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Tasks Table</h3>
                    <!-- Button that opens modal -->
                    <button onclick="openModal()" 
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm shadow-sm">
                        + Create Task
                    </button>
                </div>

                <!-- Task Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 rounded-lg overflow-hidden">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">ID</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Task</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Assigned To</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ([
                                (object)['id' => 1, 'title' => 'Design Login Page', 'assigned_to' => 'John Doe'],
                                (object)['id' => 2, 'title' => 'Fix API Integration', 'assigned_to' => 'Jane Smith'],
                                (object)['id' => 3, 'title' => 'Write Documentation', 'assigned_to' => 'Alice Brown'],
                            ] as $task)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $task->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $task->title }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $task->assigned_to }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="#" 
                                           class="w-full sm:w-auto px-5 py-2   mb-4  text-sm     font-medium   focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-gray-900 focus:outline-none transition-colors duration-200 rounded-full block  border-b border-purple-300 bg-indigo-200 hover:bg-indigo-300 text-indigo-900">
                                           Edit
                                        </a>
                                        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm shadow-sm ml-2">
                                           Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal -->
    <div id="taskModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Create Task</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-300">&times;</button>
            </div>
            <form>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Task Title</label>
                    <input type="text" class="w-full mt-1 px-3 py-2 border rounded-md focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-200">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Assign To</label>
                    <input type="text" class="w-full mt-1 px-3 py-2 border rounded-md focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-200">
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal()" class="mr-2 px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-md">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-md">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Script -->
    <script>
        function openModal() {
            document.getElementById('taskModal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('taskModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
