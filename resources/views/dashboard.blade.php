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
                    <a href="#" 
                       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm shadow-sm">
                        + Create Task
                    </a>
                </div>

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
                            @php
                                // Temporary sample data (replace with DB later)
                                $tasks = [
                                    (object)['id' => 1, 'title' => 'Design Login Page', 'assigned_to' => 'John Doe'],
                                    (object)['id' => 2, 'title' => 'Fix API Integration', 'assigned_to' => 'Jane Smith'],
                                    (object)['id' => 3, 'title' => 'Write Documentation', 'assigned_to' => 'Alice Brown'],
                                    (object)['id' => 4, 'title' => 'Setup Database Schema', 'assigned_to' => 'Michael Scott'],
                                    (object)['id' => 5, 'title' => 'Create API Endpoints', 'assigned_to' => 'Dwight Schrute'],
                                    (object)['id' => 6, 'title' => 'Frontend Styling', 'assigned_to' => 'Pam Beesly'],
                                    (object)['id' => 7, 'title' => 'User Authentication', 'assigned_to' => 'Jim Halpert'],
                                    (object)['id' => 8, 'title' => 'Testing & QA', 'assigned_to' => 'Stanley Hudson'],
                                    (object)['id' => 9, 'title' => 'Deploy to Production', 'assigned_to' => 'Kevin Malone'],
                                    (object)['id' => 10, 'title' => 'Project Review Meeting', 'assigned_to' => 'Angela Martin'],
                                ];
                            @endphp

                            @foreach ($tasks as $task)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $task->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $task->title }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-800 dark:text-gray-200">{{ $task->assigned_to }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="#" 
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm shadow-sm">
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

                <!-- Pagination -->
                <div class="flex justify-between items-center mt-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Showing 1 to 10 of 42 tasks</p>
                    <div class="flex space-x-1">
                        <button class="px-3 py-1 rounded-md border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">
                            Previous
                        </button>
                        <button class="px-3 py-1 rounded-md bg-blue-500 text-white text-sm">1</button>
                        <button class="px-3 py-1 rounded-md border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">
                            2
                        </button>
                        <button class="px-3 py-1 rounded-md border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">
                            3
                        </button>
                        <button class="px-3 py-1 rounded-md border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">
                            Next
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>
</x-app-layout>
