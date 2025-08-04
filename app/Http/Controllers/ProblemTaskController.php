<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plantation;
use Illuminate\Support\Facades\Auth;
use App\Models\ProblemTask;
use Illuminate\Support\Facades\Storage;
use App\Models\ProblemCategory;
use App\Models\ProblemTaskImage;
use App\Models\ProblemTaskReceiptImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Redirect;
use App\Models\Worker;
use Illuminate\Support\Facades\File;

class ProblemTaskController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve plantations only for the logged-in user
        $plantations = auth()->user()->plantations()->with(['problemTasks' => function ($query) {
            $query->select('plantation_id', 'status', 'important')
                ->where('status', '=', 2) // Corrected to ensure clear logic
                ->orWhere(function ($query) {
                    $query->where('status', '=', 1); // Nested to apply correctly
                });
        }])->get();

        // Process the problem tasks to count by importance and status for each plantation
        $plantations->each(function ($plantation) {
            $important = $plantation->problemTasks->where('important', 1)->where('status', 2)->count();
            $lessImportant = $plantation->problemTasks->where('important', 2)->where('status', 2)->count();
            $unimportant = $plantation->problemTasks->where('important', 3)->where('status', 2)->count();
            $pending = $plantation->problemTasks->where('status', 1)->count();

            $plantation->importantCount = $important;
            $plantation->lessImportantCount = $lessImportant;
            $plantation->unimportantCount = $unimportant;
            $plantation->pendingCount = $pending;
        });

        return view('problem.index', compact('plantations'));
    }


    public function show($plantationId, Request $request)
    {
        $status = $request->input('status');
        $importance = $request->input('importance');
        $searchTerm = $request->input('search');
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $category = $request->input('category');


        $plantation = Plantation::with(['problemTasks' => function ($query) use ($status, $importance, $searchTerm) {
            // Apply status filter if provided
            if (!is_null($status)) {
                $query->where('status', $status);
            }
            // Apply importance filter if provided and not 'all'
            if (!is_null($importance) && $importance != 'all') {
                $query->where('important', $importance);
            }
            // Apply search by name if provided
            if (!is_null($searchTerm)) {
                $query->where('name', 'like', '%' . $searchTerm . '%');
            }
        }])->findOrFail($plantationId);

        // If it's an AJAX request, return only the problem tasks table body as HTML
        if ($request->ajax()) {
            $html = view('problem.partials.tasksTableBody', compact('plantation'))->render();
            return response($html); // Directly return HTML content
        }

        // Pass filters and search term back to the view for UI consistency
        return view('problem.show', compact('plantation', 'status', 'importance', 'searchTerm'));
    }

    public function create($plantationId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        $categories = $plantation->problemCategories()->get();

        return view('problem.create', compact('categories', 'plantation'));
    }

    public function store(Request $request)
    {
        $request->merge(['money_expected' => $request->input('money_expected', 0.00)]);

        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'name' => 'required|max:255',
            'description' => 'required|string',
            'problem_category_id' => 'sometimes|nullable|exists:problem_categories,id',
            'new_category' => 'nullable|string|max:255',
            'important' => 'required|integer|in:1,2,3',
            'status' => 'required|integer|in:1,2,3,4',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'money_expected' => 'numeric|between:0,999999.99',
            'money_used' => 'nullable|numeric|between:0,999999.99',
            'images.*' => 'nullable|image',
            'receipt_images.*' => 'nullable|image',
            'solution' => 'required|string',
            'audio_data' => 'nullable|string',
        ]);

        if (empty($request->start_date)) {
            $request->merge(['start_date' => Carbon::today()->toDateString()]);
        }

        DB::beginTransaction();

        try {
            if (!empty($request->new_category)) {
                $category = ProblemCategory::create([
                    'name' => $request->new_category,
                    'plantation_id' => $request->plantation_id,
                ]);
                $problemCategoryId = $category->id;
            } else {
                $problemCategoryId = $request->problem_category_id;
            }

            $problemTask = ProblemTask::create([
                'plantation_id' => $request->plantation_id,
                'name' => $request->name,
                'description' => $request->description,
                'problem_category_id' => $problemCategoryId,
                'important' => $request->important,
                'status' => $request->status,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'money_expected' => $request->money_expected,
                'money_used' => $request->money_used,
                'solution' => $request->solution,
                'creator_id' => Auth::id(), // or your specific logic to determine the creator
                'creator_type' => 'App\Models\User', // adjust as needed

            ]);

            $audio_data = $request->input('audio_data', '');

            if (!empty($audio_data)) {
                $audioData = explode(';base64,', $audio_data)[1];
                $audioData = base64_decode($audioData);
                $audioFileName = 'audio_' . uniqid() . '.wav';
                $audioPath = 'recordings/' . $audioFileName;
                Storage::disk('filelocation')->put($audioPath, $audioData);
                $problemTask->recording = $audioPath;
                $problemTask->save();
            }

            if ($request->hasFile('images')) {
                foreach ($request->images as $image) {
                    $imagePath = $image->store('problem_images', 'filelocation');
                    ProblemTaskImage::create([
                        'problem_task_id' => $problemTask->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            if ($request->hasFile('receipt_images')) {
                foreach ($request->images as $image) {
                    $imagePath = $image->store('receipt_images', 'filelocation');
                    ProblemTaskReceiptImage::create([
                        'problem_task_id' => $problemTask->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('problem.show', $request->plantation_id)->with('success', 'Problem task created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('fail', 'Failed to create problem task: ' . $e->getMessage());
        }
    }


    public function edit($plantationId, $problemTaskId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        $problemTask = ProblemTask::with('problemCategory', 'images', 'receiptImages')->findOrFail($problemTaskId);
        $categories = ProblemCategory::all(); // Assuming you want to list all categories for selection

        return view('problem.edit', compact('plantation', 'problemTask', 'categories'));
    }


    public function update(Request $request, $plantationId, $problemTaskId)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|string',
            'problem_category_id' => 'nullable|exists:problem_categories,id',
            'new_category' => 'nullable|string|max:255',
            'important' => 'required|integer|in:1,2,3',
            'status' => 'required|integer|in:1,2,3,4',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'money_expected' => 'required|numeric|between:0,999999.99',
            'money_used' => 'nullable|numeric|between:0,999999.99',
            'images.*' => 'nullable|image',
            'receipt_images.*' => 'nullable|image',
            'audio_data' => 'nullable|string',
            'solution' => 'nullable|string',
        ]);

        $problemTask = ProblemTask::findOrFail($problemTaskId);

        DB::beginTransaction();
        try {
            // Handle new category creation if provided
            if (!empty($request->new_category)) {
                $category = ProblemCategory::create([
                    'name' => $request->new_category,
                    'plantation_id' => $plantationId,
                ]);
                $problemCategoryId = $category->id;
            } else {
                $problemCategoryId = $request->problem_category_id;
            }

            // Update the problem task
            $problemTask->update([
                'name' => $request->name,
                'description' => $request->description,
                'problem_category_id' => $problemCategoryId,
                'important' => $request->important,
                'status' => $request->status,
                'start_date' => $request->start_date ?? Carbon::today()->toDateString(),
                'end_date' => $request->end_date,
                'money_expected' => $request->money_expected,
                'money_used' => $request->money_used,
                'solution' => $request->solution,
            ]);


            if (!empty($request->audio_data)) {
                $audioData = explode(';base64,', $request->audio_data)[1];
                $audioData = base64_decode($audioData);
                $audioFileName = 'audio_' . uniqid() . '.wav';
                $audioPath = 'recordings/' . $audioFileName;

                // Delete old recording if it exists
                if ($problemTask->recording && Storage::disk('filelocation')->exists($problemTask->recording)) {
                    Storage::disk('filelocation')->delete($problemTask->recording);
                }

                // Save new recording
                Storage::disk('filelocation')->put($audioPath, $audioData);
                $problemTask->recording = $audioPath;
                $problemTask->save();
            }

            // Handle Problem Images
            if ($request->hasFile('images')) {
                // Delete old images
                foreach ($problemTask->images as $image) {
                    if (File::exists(public_path($image->image_path))) {
                        File::delete(public_path($image->image_path));
                    }
                    $image->delete(); // Assuming cascade delete or not required
                }

                // Store and link new images
                foreach ($request->file('images') as $file) {
                    $imagePath = $file->store('problem_images', 'filelocation');
                    ProblemTaskImage::create([
                        'problem_task_id' => $problemTaskId,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            // Handle Receipt Images
            if ($request->hasFile('receipt_images')) {
                // Delete old receipt images
                foreach ($problemTask->receiptImages as $receiptImage) {
                    if (File::exists(public_path($receiptImage->image_path))) {
                        File::delete(public_path($receiptImage->image_path));
                    }
                    $receiptImage->delete(); // Assuming cascade delete or not required
                }

                // Store and link new receipt images
                foreach ($request->file('receipt_images') as $file) {
                    $imagePath = $file->store('receipt_images', 'filelocation');
                    ProblemTaskReceiptImage::create([
                        'problem_task_id' => $problemTaskId,
                        'image_path' => $imagePath,
                    ]);
                }
            }
            DB::commit();
            return redirect()->route('problem.show', $plantationId)->with('success', 'Problem task updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('fail', 'Failed to update problem task: ' . $e->getMessage());
        }
    }




    public function view($plantationId, $problemTaskId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        $problemTask = ProblemTask::with(['problemCategory', 'images', 'receiptImages'])->findOrFail($problemTaskId);

        return view('problem.view', compact('plantation', 'problemTask'));
    }

    public function destroy($plantationId, $problemTaskId)
    {
        try {
            $problemTask = ProblemTask::findOrFail($problemTaskId);

            // Perform any necessary cleanup before deletion, such as deleting related records or files
            DB::transaction(function () use ($problemTask) {
                $problemTask->delete();
            });

            return Redirect::back()->with('success', 'Problem task deleted successfully.');
        } catch (\Exception $e) {
            return Redirect::back()->with('fail', 'Error deleting problem task: ' . $e->getMessage());
        }
    }

    public function assignWorkers(Request $request, $problemTaskId)
    {
        $problemTask = ProblemTask::findOrFail($problemTaskId);

        // On POST: Process form submission
        if ($request->isMethod('post')) {
            $problemTask->workers()->sync($request->input('worker_ids', []));
            return back()->with('success', 'Workers assigned successfully.');
        }

        // On GET: Show assignment form
        // Fetch all workers who are not already assigned to this problem task
        // but are assigned to the same plantation and have the role "worker"
        $assignedWorkerIds = $problemTask->workers->pluck('id')->toArray();

        $workers = Worker::where('role', 'worker') // Assuming 'role' is a column. Adjust as needed.
            ->whereNotIn('id', $assignedWorkerIds)
            ->whereHas('plantations', function ($query) use ($problemTask) {
                $query->where('plantations.id', $problemTask->plantation_id);
            })->get();

        return view('problem.assign', compact('problemTask', 'workers'));
    }


    public function unassignWorker(Request $request, $problemTaskId, $workerId)
    {
        $problemTask = ProblemTask::findOrFail($problemTaskId);
        $problemTask->workers()->detach($workerId);

        // Assuming you have a route named 'problem.view' that shows the problem task details
        return back()->with('success', 'Worker unassigned successfully.');
    }


    public function approve($problemTaskId)
    {
        $task = ProblemTask::findOrFail($problemTaskId);
        $task->update(['status' => 2]); // Assuming '2' is the status code for "Approved"
        return back()->with('success', 'Problem task approved.');
    }

    public function reject($problemTaskId)
    {
        $task = ProblemTask::findOrFail($problemTaskId);
        $task->update(['status' => 4]); // Assuming '4' is the status code for "Rejected"
        return back()->with('success', 'Problem task rejected.');
    }

    public function complete($problemTaskId)
    {
        $task = ProblemTask::findOrFail($problemTaskId);
        $task->update(['status' => 5]); // Assuming '5' is the status code for "Completed"
        return back()->with('success', 'Problem task marked as completed.');
    }

    public function finish($problemTaskId)
    {
        // This method can be identical to 'complete' or handle a different end-state
        $task = ProblemTask::findOrFail($problemTaskId);
        $today = Carbon::today()->toDateString();
        $task->update([ 'end_date'=> $today ]); 
        $task->update(['status' => 3]); // Adjust if "Finish" has a different meaning in your context
        return back()->with('success', 'Problem task finished.');
    }


    //manager page
    public function managerIndex(Request $request)
    {
        $plantations = auth()->guard('worker')->user()->plantations()->wherePivot('status', true)->with(['problemTasks' => function ($query) {
            $query->select('plantation_id', 'status', 'important')
                ->where('status', '=', 2) // Corrected to ensure clear logic
                ->orWhere(function ($query) {
                    $query->where('status', '=', 1); // Nested to apply correctly
                });
        }])->get();

        // Process the problem tasks to count by importance and status for each plantation
        $plantations->each(function ($plantation) {
            $important = $plantation->problemTasks->where('important', 1)->where('status', 2)->count();
            $lessImportant = $plantation->problemTasks->where('important', 2)->where('status', 2)->count();
            $unimportant = $plantation->problemTasks->where('important', 3)->where('status', 2)->count();
            $pending = $plantation->problemTasks->where('status', 1)->count();

            $plantation->importantCount = $important;
            $plantation->lessImportantCount = $lessImportant;
            $plantation->unimportantCount = $unimportant;
            $plantation->pendingCount = $pending;
        });

        return view('manager.problem.index', compact('plantations'));
    }


    public function managerShow($plantationId, Request $request)
    {
        $status = $request->input('status');
        $importance = $request->input('importance');
        $searchTerm = $request->input('search');
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $category = $request->input('category');


        $plantation = Plantation::with(['problemTasks' => function ($query) use ($status, $importance, $searchTerm) {
            // Apply status filter if provided
            if (!is_null($status)) {
                $query->where('status', $status);
            }
            // Apply importance filter if provided and not 'all'
            if (!is_null($importance) && $importance != 'all') {
                $query->where('important', $importance);
            }
            // Apply search by name if provided
            if (!is_null($searchTerm)) {
                $query->where('name', 'like', '%' . $searchTerm . '%');
            }
        }])->findOrFail($plantationId);

        // If it's an AJAX request, return only the problem tasks table body as HTML
        if ($request->ajax()) {
            $html = view('manager.problem.partials.tasksTableBody', compact('plantation'))->render();
            return response($html); // Directly return HTML content
        }

        // Pass filters and search term back to the view for UI consistency
        return view('manager.problem.show', compact('plantation', 'status', 'importance', 'searchTerm'));
    }

    public function managerCreate($plantationId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        $categories = $plantation->problemCategories()->get();

        return view('manager.problem.create', compact('categories', 'plantation'));
    }

    public function managerStore(Request $request)
    {
        $request->merge(['money_expected' => $request->input('money_expected', 0.00)]);

        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'name' => 'required|max:255',
            'description' => 'required|string',
            'problem_category_id' => 'sometimes|nullable|exists:problem_categories,id',
            'new_category' => 'nullable|string|max:255',
            'important' => 'required|integer|in:1,2,3',
            'status' => 'required|integer|in:1,2,3,4',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'money_expected' => 'numeric|between:0,999999.99',
            'money_used' => 'nullable|numeric|between:0,999999.99',
            'images.*' => 'nullable|image',
            'receipt_images.*' => 'nullable|image',
            'solution' => 'required|string',
            'audio_data' => 'nullable|string',
        ]);

        if (empty($request->start_date)) {
            $request->merge(['start_date' => Carbon::today()->toDateString()]);
        }

        DB::beginTransaction();

        try {
            if (!empty($request->new_category)) {
                $category = ProblemCategory::create([
                    'name' => $request->new_category,
                    'plantation_id' => $request->plantation_id,
                ]);
                $problemCategoryId = $category->id;
            } else {
                $problemCategoryId = $request->problem_category_id;
            }

            $problemTask = ProblemTask::create([
                'plantation_id' => $request->plantation_id,
                'name' => $request->name,
                'description' => $request->description,
                'problem_category_id' => $problemCategoryId,
                'important' => $request->important,
                'status' => $request->status,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'money_expected' => $request->money_expected,
                'money_used' => $request->money_used,
                'solution' => $request->solution,
                'creator_id' => Auth::id(), // or your specific logic to determine the creator
                'creator_type' => 'App\Models\Worker', // adjust as needed

            ]);

            $audio_data = $request->input('audio_data', '');

            if (!empty($audio_data)) {
                $audioData = explode(';base64,', $audio_data)[1];
                $audioData = base64_decode($audioData);
                $audioFileName = 'audio_' . uniqid() . '.wav';
                $audioPath = 'recordings/' . $audioFileName;
                Storage::disk('filelocation')->put($audioPath, $audioData);
                $problemTask->recording = $audioPath;
                $problemTask->save();
            }

            if ($request->hasFile('images')) {
                foreach ($request->images as $image) {
                    $imagePath = $image->store('problem_images', 'filelocation');
                    ProblemTaskImage::create([
                        'problem_task_id' => $problemTask->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            if ($request->hasFile('receipt_images')) {
                foreach ($request->images as $image) {
                    $imagePath = $image->store('receipt_images', 'filelocation');
                    ProblemTaskReceiptImage::create([
                        'problem_task_id' => $problemTask->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('problem.manager.show', $request->plantation_id)->with('success', 'Problem task created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('fail', 'Failed to create problem task: ' . $e->getMessage());
        }
    }


    public function managerEdit($plantationId, $problemTaskId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        $problemTask = ProblemTask::with('problemCategory', 'images', 'receiptImages')->findOrFail($problemTaskId);
        $categories = ProblemCategory::all(); // Assuming you want to list all categories for selection

        return view('manager.problem.edit', compact('plantation', 'problemTask', 'categories'));
    }


    public function managerUpdate(Request $request, $plantationId, $problemTaskId)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|string',
            'problem_category_id' => 'nullable|exists:problem_categories,id',
            'new_category' => 'nullable|string|max:255',
            'important' => 'required|integer|in:1,2,3',
            'status' => 'required|integer|in:1,2,3,4',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'money_expected' => 'required|numeric|between:0,999999.99',
            'money_used' => 'nullable|numeric|between:0,999999.99',
            'images.*' => 'nullable|image',
            'receipt_images.*' => 'nullable|image',
            'audio_data' => 'nullable|string',
            'solution' => 'nullable|string',
        ]);

        $problemTask = ProblemTask::findOrFail($problemTaskId);

        DB::beginTransaction();
        try {
            // Handle new category creation if provided
            if (!empty($request->new_category)) {
                $category = ProblemCategory::create([
                    'name' => $request->new_category,
                    'plantation_id' => $plantationId,
                ]);
                $problemCategoryId = $category->id;
            } else {
                $problemCategoryId = $request->problem_category_id;
            }

            // Update the problem task
            $problemTask->update([
                'name' => $request->name,
                'description' => $request->description,
                'problem_category_id' => $problemCategoryId,
                'important' => $request->important,
                'status' => $request->status,
                'start_date' => $request->start_date ?? Carbon::today()->toDateString(),
                'end_date' => $request->end_date,
                'money_expected' => $request->money_expected,
                'money_used' => $request->money_used,
                'solution' => $request->solution,
            ]);


            if (!empty($request->audio_data)) {
                $audioData = explode(';base64,', $request->audio_data)[1];
                $audioData = base64_decode($audioData);
                $audioFileName = 'audio_' . uniqid() . '.wav';
                $audioPath = 'recordings/' . $audioFileName;

                // Delete old recording if it exists
                if ($problemTask->recording && Storage::disk('filelocation')->exists($problemTask->recording)) {
                    Storage::disk('filelocation')->delete($problemTask->recording);
                }

                // Save new recording
                Storage::disk('filelocation')->put($audioPath, $audioData);
                $problemTask->recording = $audioPath;
                $problemTask->save();
            }

            // Handle Problem Images
            if ($request->hasFile('images')) {
                // Delete old images
                foreach ($problemTask->images as $image) {
                    if (File::exists(public_path($image->image_path))) {
                        File::delete(public_path($image->image_path));
                    }
                    $image->delete(); // Assuming cascade delete or not required
                }

                // Store and link new images
                foreach ($request->file('images') as $file) {
                    $imagePath = $file->store('problem_images', 'filelocation');
                    ProblemTaskImage::create([
                        'problem_task_id' => $problemTaskId,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            // Handle Receipt Images
            if ($request->hasFile('receipt_images')) {
                // Delete old receipt images
                foreach ($problemTask->receiptImages as $receiptImage) {
                    if (File::exists(public_path($receiptImage->image_path))) {
                        File::delete(public_path($receiptImage->image_path));
                    }
                    $receiptImage->delete(); // Assuming cascade delete or not required
                }

                // Store and link new receipt images
                foreach ($request->file('receipt_images') as $file) {
                    $imagePath = $file->store('receipt_images', 'filelocation');
                    ProblemTaskReceiptImage::create([
                        'problem_task_id' => $problemTaskId,
                        'image_path' => $imagePath,
                    ]);
                }
            }
            DB::commit();
            return redirect()->route('problem.manager.show', $plantationId)->with('success', 'Problem task updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('fail', 'Failed to update problem task: ' . $e->getMessage());
        }
    }




    public function managerView($plantationId, $problemTaskId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        $problemTask = ProblemTask::with(['problemCategory', 'images', 'receiptImages'])->findOrFail($problemTaskId);

        return view('manager.problem.view', compact('plantation', 'problemTask'));
    }

    public function managerDestroy($plantationId, $problemTaskId)
    {
        try {
            $problemTask = ProblemTask::findOrFail($problemTaskId);

            // Perform any necessary cleanup before deletion, such as deleting related records or files
            DB::transaction(function () use ($problemTask) {
                $problemTask->delete();
            });

            return Redirect::back()->with('success', 'Problem task deleted successfully.');
        } catch (\Exception $e) {
            return Redirect::back()->with('fail', 'Error deleting problem task: ' . $e->getMessage());
        }
    }

    public function managerAssignWorkers(Request $request, $problemTaskId)
    {
        $problemTask = ProblemTask::findOrFail($problemTaskId);

        // On POST: Process form submission
        if ($request->isMethod('post')) {
            $problemTask->workers()->sync($request->input('worker_ids', []));
            return back()->with('success', 'Workers assigned successfully.');
        }

        // On GET: Show assignment form
        // Fetch all workers who are not already assigned to this problem task
        // but are assigned to the same plantation and have the role "worker"
        $assignedWorkerIds = $problemTask->workers->pluck('id')->toArray();

        $workers = Worker::where('role', 'worker') // Assuming 'role' is a column. Adjust as needed.
            ->whereNotIn('id', $assignedWorkerIds)
            ->whereHas('plantations', function ($query) use ($problemTask) {
                $query->where('plantations.id', $problemTask->plantation_id);
            })->get();

        return view('manager.problem.assign', compact('problemTask', 'workers'));
    }


    public function managerUnassignWorker(Request $request, $problemTaskId, $workerId)
    {
        $problemTask = ProblemTask::findOrFail($problemTaskId);
        $problemTask->workers()->detach($workerId);

        // Assuming you have a route named 'problem.view' that shows the problem task details
        return back()->with('success', 'Worker unassigned successfully.');
    }


    public function managerApprove($problemTaskId)
    {
        $task = ProblemTask::findOrFail($problemTaskId);
        $task->update(['status' => 2]); // Assuming '2' is the status code for "Approved"
        return back()->with('success', 'Problem task approved.');
    }

    public function managerReject($problemTaskId)
    {
        $task = ProblemTask::findOrFail($problemTaskId);
        $task->update(['status' => 4]); // Assuming '4' is the status code for "Rejected"
        return back()->with('success', 'Problem task rejected.');
    }

    public function managerComplete($problemTaskId)
    {
        $task = ProblemTask::findOrFail($problemTaskId);
        $task->update(['status' => 5]); // Assuming '5' is the status code for "Completed"
        return back()->with('success', 'Problem task marked as completed.');
    }

    public function managerFinish($problemTaskId)
    {
        // This method can be identical to 'complete' or handle a different end-state
        $task = ProblemTask::findOrFail($problemTaskId);
        $today = Carbon::today()->toDateString();
        $task->update([ 'end_date'=> $today ]); 
        $task->update(['status' => 3]); // Adjust if "Finish" has a different meaning in your context
        return back()->with('success', 'Problem task finished.');
    }





    //worker_page
    public function workerIndex(Request $request)
    {
        $plantations = auth()->guard('worker')->user()->plantations()->wherePivot('status', true)->with(['problemTasks' => function ($query) {
            $query->select('plantation_id', 'status', 'important')
                ->where('status', '=', 2) // Corrected to ensure clear logic
                ->orWhere(function ($query) {
                    $query->where('status', '=', 1); // Nested to apply correctly
                });
        }])->get();

        // Process the problem tasks to count by importance and status for each plantation
        $plantations->each(function ($plantation) {
            $important = $plantation->problemTasks->where('important', 1)->where('status', 2)->count();
            $lessImportant = $plantation->problemTasks->where('important', 2)->where('status', 2)->count();
            $unimportant = $plantation->problemTasks->where('important', 3)->where('status', 2)->count();
            $pending = $plantation->problemTasks->where('status', 1)->count();

            $plantation->importantCount = $important;
            $plantation->lessImportantCount = $lessImportant;
            $plantation->unimportantCount = $unimportant;
            $plantation->pendingCount = $pending;
        });

        return view('worker.problem.index', compact('plantations'));
    }

    public function workerShow($plantationId)
    {
        $workerId = Auth::guard('worker')->id(); // Assuming worker authentication
        $worker = Worker::with(['problemTasks' => function ($query) use ($plantationId) {
            $query->where('plantation_id', $plantationId)->where('status', 2); // Fetch tasks for the specific plantation
        }])->findOrFail($workerId);

        $plantation = Plantation::findOrFail($plantationId); // Fetch the specific plantation

        return view('worker.problem.show', compact('worker', 'plantation'));
    }

    public function workerCreate(Request $request, $plantationId)
    {
        // Fetch the plantation information from the database
        $plantation = Plantation::find($plantationId);

        if (!$plantation) {
            return redirect()->route('plantations.worker.problems')->with('error', 'Plantation not found.');
        }

        // Assuming the view is 'manager.problem.create'
        return view('worker.problem.create', compact('plantation'));
    }

    public function workerStore(Request $request)
    {
        // Default money expected to 0.00 if not provided
        $request->merge(['money_expected' => $request->input('money_expected', 0.00)]);

        // Validate input data
        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'important' => 'required|integer|in:1,2,3',
            'start_date' => 'required|date',
            'images.*' => 'nullable|image',
            'audio_data' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Create the problem task
            $problemTask = ProblemTask::create([
                'name' => $request->name,
                'plantation_id' => $request->plantation_id,
                'description' => $request->description,
                'important' => $request->important,
                'status' => 1, // Assuming default status is 'Pending' when created by a worker
                'start_date' => $request->start_date ?: Carbon\Carbon::today()->toDateString(),
                'creator_id' => Auth::id(),
                'creator_type' => 'App\Models\Worker',
            ]);

            if (!empty($audio_data)) {
                $audioData = explode(';base64,', $audio_data)[1];
                $audioData = base64_decode($audioData);
                $audioFileName = 'audio_' . uniqid() . '.wav';
                $audioPath = 'recordings/' . $audioFileName;
                Storage::disk('filelocation')->put($audioPath, $audioData);
                $problemTask->recording = $audioPath;
                $problemTask->save();
            }

            if ($request->hasFile('images')) {
                foreach ($request->images as $image) {
                    $imagePath = $image->store('problem_images', 'filelocation');
                    ProblemTaskImage::create([
                        'problem_task_id' => $problemTask->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('problem.worker.show', $request->plantation_id)->with('success', 'Problem task created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('fail', "Failed to create problem task: " . $e->getMessage());
        }
    }

    public function workerComplete($problemTaskId)
    {
        $task = ProblemTask::findOrFail($problemTaskId);
        $task->update(['status' => 5]); // Assuming '5' is the status code for "Completed"
        return back()->with('success', 'Problem task marked as completed.');
    }

    public function workerView($plantationId, $problemTaskId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        $problemTask = ProblemTask::with(['problemCategory', 'images', 'receiptImages'])->findOrFail($problemTaskId);

        return view('worker.problem.view', compact('plantation', 'problemTask'));
    }
}
