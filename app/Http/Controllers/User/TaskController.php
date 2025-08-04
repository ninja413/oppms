<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Worker;
use App\Models\Plantation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

    public function selectPlantationForTask()
    {
        $plantations = Plantation::where('owner_id', Auth::id())->get();
        return view('task.selectPlantation', compact('plantations'));
    }



    public function addTaskPage($plantationId)
    {
        // Find the plantation by ID
        $plantation = Plantation::find($plantationId);

        // Retrieve workers with the role "worker" associated with the selected plantation
        $workers = Worker::whereHas('plantations', function ($query) use ($plantationId) {
            $query->where('plantation_id', $plantationId)->where('role', 'worker');
        })->get();

        // Pass the plantation and workers to the view
        return view('task.add', compact('plantation', 'workers'));
    }



    public function store(Request $request)
    {

        // Validation rules
        $validated = $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'worker_id' => 'required|exists:workers,id',
            'task_description' => 'required|string|max:255',
            'task_category' => 'required|string',
            'task_area' => 'required|string',
            'task_status' => 'required|string',
            'task_dueDate' => 'required|date',
        ]);

        // Creating a new task instance
        $task = new Task($validated);
        $task->owner_id = Auth::id();
        $task->task_id = 'T' . now()->timestamp;

        $task->save();

        // Redirect after saving
        return redirect()->route('tasks.index')->with('success', 'Task added successfully.');
    }


    public function index(Request $request)
    {
        // Retrieve the authenticated user's ID
        $userId = Auth::id();
    
        if ($request->has('search')) {
            return $this->search($request); // Ensure your search function also filters by user ID
        }
    
        // Retrieve tasks where 'owner_id' matches the authenticated user's ID
        $tasks = Task::where('owner_id', $userId)->paginate(10);
    
        // Pass the tasks to the view
        return view('task.index', compact('tasks'));
    }
    

    public function destroy($id)
    {
        // Find the Task model by ID and delete it
        $task = Task::find($id);

        if ($task) {
            $task->delete();
            return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
        } else {
            return redirect()->route('tasks.index')->with('fail', 'Task not found.');
        }
    }

    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'selectedTasks' => 'required|array',
            'selectedTasks.*' => 'exists:tasks,id',
        ]);

        $selectedTasks = $request->input('selectedTasks', []);

        if (count($selectedTasks) > 0) {
            Task::destroy($selectedTasks);

            return redirect()->route('tasks.index')->with('success', 'Selected Tasks deleted successfully.');
        }

        return back()->with('fail', 'No Tasks selected for deletion.');
    }


    public function edit($id)
    {
        $task = Task::findOrFail($id);
        $plantation = Plantation::findOrFail($task->plantation_id);
        $workers = Worker::all();

        return view('task.edit', compact('task', 'plantation', 'workers'));
    }




    public function update(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'task_description' => 'required|string|max:255',
            'task_category' => 'required|string',
            'task_area' => 'required|string',
            'task_dueDate' => 'required|date', // Assuming task_dueDate is a date, not numeric
        ]);

        // Find the task by ID
        $task = Task::find($id);

        // Check if task exists
        if (!$task) {
            return back()->with('fail', 'Task not found.');
        }

        // Update the task with new data
        $task->task_description = $request->task_description;
        $task->task_category = $request->task_category;
        $task->task_area = $request->task_area;
        $task->task_dueDate = $request->task_dueDate;

        $task->save();

        // Redirect to a specified route with a success message
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function show($id)
    {
        // Find the task by ID
        $task = Task::find($id);

        // Check if the task exists
        if (!$task) {
            return back()->with('fail', 'Task not found.');
        }

        // Pass the task details to the view
        return view('task.show', compact('task'));
    }


    public function search(Request $request)
    {
        // Retrieve the search query from the request
        $search = $request->input('search');

        // Retrieve the logged-in owner's ID from the session
        $ownerId = Auth::id();

        // Retrieve tasks that belong to the logged-in owner and match the search query
        $tasks = Task::where('owner_id', $ownerId)
            ->where(function ($query) use ($search) {
                $query->where('task_description', 'LIKE', "%$search%")
                    ->orWhere('task_category', 'LIKE', "%$search%")
                    ->orWhere('task_area', 'LIKE', "%$search%")
                    ->orWhere('task_status', 'LIKE', "%$search%");
            })
            ->paginate(10);

        // Pass the filtered tasks to the view
        return view('task.index', compact('tasks'));
    }

    //manager
    public function ManagerselectPlantationForTask()
    {
        $plantations = Plantation::where('owner_id', Auth::guard('worker')->user()->owner_id)->get();
        return view('manager.task.selectPlantation', compact('plantations'));
    }


    public function ManageraddTaskPage($plantationId)
    {
        // Find the plantation by ID
        $plantation = Plantation::find($plantationId);

        // Retrieve workers with the role "worker" associated with the selected plantation
        $workers = Worker::whereHas('plantations', function ($query) use ($plantationId) {
            $query->where('plantation_id', $plantationId)->where('role', 'worker');
        })->get();

        // Pass the plantation and workers to the view
        return view('manager.task.add', compact('plantation', 'workers'));
    }



    public function Managerstore(Request $request)
    {
        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'worker_id' => 'required|exists:workers,id',
            'task_description' => 'required|string|max:255',
            'task_category' => 'required|string',
            'task_area' => 'required|string',
            'task_status' => 'required|string',
            'task_dueDate' => 'required|date',
        ]);

        $task = new Task([
            'owner_id' => Auth::guard('worker')->user()->owner_id,
            'plantation_id' => $request->plantation_id,
            'worker_id' => $request->worker_id,
            'task_description' => $request->task_description,
            'task_category' => $request->task_category,
            'task_area' => $request->task_area,
            'task_status' => $request->task_status,
            'task_dueDate' => $request->task_dueDate,
            'start_long' => $request->start_long,
            'start_lat' => $request->start_lat,
            'end_long' => $request->end_long,
            'end_lat' => $request->end_lat,

        ]);

        $task->task_id = 'T' . now()->timestamp;
        $task->save();

        return redirect()->route('manager.tasks.index')->with('success', 'Task added successfully.');
    }


    public function Managerindex(Request $request)
    {
        if ($request->has('search')) {
            return $this->search($request);
        }

        $tasks = Task::paginate(10);
        // Pass the cashFlows to the view

        // Pass tasks and owner to the view if not empty
        return view('manager.task.index', compact('tasks'));
    }


    public function Managerdestroy($id)
    {
        // Find the Task model by ID and delete it
        $task = Task::find($id);

        if ($task) {
            $task->delete();
            return redirect()->route('manager.tasks.index')->with('success', 'Task deleted successfully.');
        } else {
            return redirect()->route('manager.tasks.index')->with('fail', 'Task not found.');
        }
    }

    public function ManagerdestroyMultiple(Request $request)
    {
        $request->validate([
            'selectedTasks' => 'required|array',
            'selectedTasks.*' => 'exists:tasks,id',
        ]);

        $selectedTasks = $request->input('selectedTasks', []);

        if (count($selectedTasks) > 0) {
            Task::destroy($selectedTasks);

            return redirect()->route('manager.tasks.index')->with('success', 'Selected Tasks deleted successfully.');
        }

        return back()->with('fail', 'No Tasks selected for deletion.');
    }


    public function Manageredit($id)
    {
        $task = Task::findOrFail($id);
        $plantation = Plantation::findOrFail($task->plantation_id);
        $workers = Worker::all();

        return view('manager.task.edit', compact('task', 'plantation', 'workers'));
    }




    public function Managerupdate(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'task_description' => 'required|string|max:255',
            'task_category' => 'required|string',
            'task_area' => 'required|string',
            'task_dueDate' => 'required|date', // Assuming task_dueDate is a date, not numeric
        ]);

        // Find the task by ID
        $task = Task::find($id);

        // Check if task exists
        if (!$task) {
            return back()->with('fail', 'Task not found.');
        }

        // Update the task with new data
        $task->task_description = $request->task_description;
        $task->task_category = $request->task_category;
        $task->task_area = $request->task_area;
        $task->task_dueDate = $request->task_dueDate;

        $task->save();

        // Redirect to a specified route with a success message
        return redirect()->route('manager.tasks.index')->with('success', 'Task updated successfully.');
    }

    public function Managershow($id)
    {
        // Find the task by ID
        $task = Task::find($id);

        // Check if the task exists
        if (!$task) {
            return back()->with('fail', 'Task not found.');
        }

        // Pass the task details to the view
        return view('manager.task.show', compact('task'));
    }


    public function Managersearch(Request $request)
    {
        // Retrieve the search query from the request
        $search = $request->input('search', '');

        // Retrieve the logged-in owner's ID from the session
        $ownerId = Auth::guard('worker')->user()->owner_id;

        // Retrieve tasks that belong to the logged-in owner and match the search query
        $tasks = Task::where('owner_id', $ownerId)
            ->where(function ($query) use ($search) {
                $query->where('task_description', 'LIKE', "%{$search}%")
                  ->orWhere('task_category', 'LIKE', "%{$search}%")
                  ->orWhere('task_area', 'LIKE', "%{$search}%")
                  ->orWhere('task_status', 'LIKE', "%{$search}%");
            })
            ->paginate(10);


        // Pass the filtered tasks to the view
        return view('manager.task.index', compact('tasks'));
    }
}
