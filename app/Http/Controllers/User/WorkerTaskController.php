<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Models\WorkerTask;
use App\Models\Task;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class WorkerTaskController extends Controller
{



    public function Workerindex()
    {
        // Retrieve the authenticated worker
        $worker = Auth::guard('worker')->user();

        // Retrieve all tasks that belong to the authenticated worker
        $tasks = WorkerTask::where('worker_id', $worker->id)->get();  // Ensure the column is 'worker_id' if that's how tasks are assigned to workers

        // Check if the tasks collection is empty
        if ($tasks->isEmpty()) {
            // Pass a 'noTasks' message to the view
            return view('worker.workerTask.index', ['noTasks' => 'No Tasks found.']);
        }

        // Pass tasks to the view if not empty
        return view('worker.workerTask.index', compact('tasks'));
    }


    public function Workershow($id)
    {
        $task = Task::with('worker')->find($id);
        if (!$task) {
            return back()->with('fail', 'Task not found.');
        }
        // Pass the task details to the view
        return view('worker.workerTask.show', compact('task'));
    }



    public function Workeredit($id)
    {
        // Retrieve the authenticated user's ID
        $ownerId = Auth::guard('worker')->user()->owner_id;

        $workerTask = WorkerTask::where('id', $id)
            ->where('owner_id', $ownerId)
            ->first();

        // Check if task exists
        if (!$workerTask) {
            return back()->with('fail', 'Worker Task not found.');
        }

        // Validate if due date is not earlier than today
        $today = Carbon::today();
        $taskDueDate = Carbon::parse($workerTask->task_dueDate);
        if ($taskDueDate->isBefore($today)) {
            return back()->with('fail', 'Due date cannot be earlier than today.');
        }

        // Pass the task data and owners to the edit view
        return view('worker.workerTask.edit', compact('task'));
    }

    public function Workerupdate(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'task_description' => 'required|string|max:255',
            'task_category' => 'required|string',
            'task_area' => 'required|string',
            'task_status' => 'required|string',
            'task_startDate' => 'nullable|date|after_or_equal:today', // Ensure start date is after or equal to today
            'task_dueDate' => 'required|date|after_or_equal:today|after_or_equal:task_startDate', // Ensure due date is not before start date and not earlier than today
        ]);

        // Retrieve the authenticated user's ID
        $ownerId = Auth::guard('worker')->user()->owner_id;

        // Find the task by ID for the authenticated user
        $workerTask = WorkerTask::where('id', $id)
            ->where('owner_id', $ownerId)
            ->first();

        // Check if task exists
        if (!$workerTask) {
            return back()->with('fail', 'Task not found.');
        }

        // Clear the task picture if status changes to "New" or "Ongoing"
        if ($request->task_status === 'New' || $request->task_status === 'Ongoing') {
            $workerTask->task_picture = null;
        }

        // Update the task with new data
        $workerTask->task_description = $request->task_description;
        $workerTask->task_category = $request->task_category;
        $workerTask->task_area = $request->task_area;
        $workerTask->task_startDate = $request->task_startDate;
        $workerTask->task_dueDate = $request->task_dueDate;

        // Check if due date is past the current date and time
        if (now() > $workerTask->task_dueDate) {
            // Update status to "Expired"
            $workerTask->task_status = 'Overdue';
        } elseif ($request->task_status === 'Ongoing') {
            // Update status to "Ongoing" and call the function to start location tracking
            $workerTask->task_status = 'Ongoing';
        } else {
            // Update status to whatever status was provided in the request
            $workerTask->task_status = $request->task_status;
        }

        // Store the route coordinates if the task is ongoing
        if ($workerTask->task_status === 'Ongoing') {
            // Check if task already has a route, if not, create a new one
            if (empty($workerTask->task_route)) {
                $workerTask->task_route = [];
            }
        }

        $workerTask->save();

        // Redirect to a specified route with a success message
        return redirect()->route('worker.workerTasks.index')->with('success', 'Worker Task updated successfully.');
    }

    public function WorkerstartTask(Request $request, $id)
    {
        $workerTask = WorkerTask::find($id);
        if (!$workerTask) {
            return back()->with('fail', 'Worker Task not found.');
        }

        if ($workerTask->task_status === 'Ongoing') {
            return back()->with('fail', 'Task is already in progress.');
        }

        // Set starting location from the request
        $workerTask->start_lat = $request->input('start_lat');
        $workerTask->start_long = $request->input('start_long');
        $workerTask->task_status = 'Ongoing';
        $workerTask->task_startDate = now();

        $workerTask->save();

        return redirect()->route('worker.workerTasks.index')->with('success', 'Worker Task started successfully.');
    }

    public function WorkerendTask(Request $request, $id)
    {
        $workerTask = WorkerTask::find($id);
        if (!$workerTask) {
            Log::error("Worker Task not found for ID: $id");
            return back()->with('fail', 'Worker Task not found.');
        }

        if ($workerTask->task_status !== 'Ongoing') {
            return back()->with('fail', 'Task is not in progress.');
        }

        $workerTask->end_lat = $request->input('end_lat');
        $workerTask->end_long = $request->input('end_long');

        Log::info('Ending coordinates before saving:', ['end_lat' => $workerTask->end_lat, 'end_long' => $workerTask->end_long]);


        if ($request->hasFile('task_picture')) {
            $path = $request->file('task_picture')->store('task_picture', 'public');
            $workerTask->task_picture = $path;
        } else {
            return back()->with('fail', 'No image uploaded.');
        }


        $workerTask->save();

        if (now()->greaterThan($workerTask->task_dueDate)) {
            $workerTask->task_status = 'Overdue';
        } else {
            $workerTask->task_status = 'Completed';
        }

        $workerTask->task_dueDate = now();
        $workerTask->save();

        return redirect()->route('worker.workerTasks.index')->with('success', $workerTask->task_status . ' task successfully.');
    }
}
