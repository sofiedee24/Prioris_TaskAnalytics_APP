<?php

namespace App\Http\Controllers;
use Illuminate\View\View; 

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Models\Task; 

class TaskController extends Controller
{
    public function getTasks(): View { 
        return view('tasks');
    }

    public function getDashboard(): View { 
        return view('sampledashboard');
    }

    //tsaka na me gagawa pag okay na ako

    public function postTask(Request $request): RedirectResponse 
    {
        $request->validate([
            'taskName' => ['required', 'max:255'], 

        ]);

        $task = Task::create([ 
            'taskName' => $request->taskName
        ]); 

        return redirect(route('task')); // tama kaya to tf
    }

    /*

    public function editTask() { 
        
    }

    */

    public function viewForm() { 
        return view('sampleform');
    }
/*
    public function viewForm() { 
        return view('tasklist');
    }

*/

/*
    public function viewDashboard() { 
        return view('sampletable');
    }
*/
    public function viewDashboard() { 
        return view('tasklist');
    }

    public function store(Request $request)
    {
        $request->validate([
            'taskName' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,done',
            'priority' => 'required|integer|min:1|max:3',
            'due_date' => 'nullable|date',
            //'user_id' => 'required|exists:users,id',
        ]);

        Task::create($request->all());

        return redirect()->route('sampledashboard')->with('success', 'Task created successfully.');
    }
/*
    public function getAllTasks()
    {
        $tasks = Task::all();
        return view('sampletable', compact('tasks'));
    }
*/
    public function getAllTasks()
        {
            $tasks = Task::all();
            return view('tasklist', compact('tasks'));
        }
    public function index()
    {
        $tasks = Task::all();
        return view('sampletable', compact('tasks')); // ✅ pass tasks to Blade
    }
/*
    public function sampleEdit() { 
        return view('sampleedit');
    }

    // di ko alam kung tama ba to HAHAHAHA

    public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    $task->update($request->all());
    return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
}

*/


//trial lang po ito

public function sampleEdit($id)
    {
        $task = Task::findOrFail($id);
        return view('sampleedit', compact('task'));
    }

    // Update task data
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'taskName' => 'required',
            'description' => 'nullable|string',
            'status' => 'required',
        ]);

        $task->update($validated);

        return redirect()->route('tasklist')
                         ->with('success', 'Task updated successfully!');
    }

    public function formUpdate($id) { 
        $task = Task::findOrFail($id);
        return view('updateform', compact('task'));
        
    }
    
}
