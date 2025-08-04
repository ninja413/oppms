<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plantation;
use App\Models\Worker;
use Illuminate\Support\Facades\Auth;

class PlantationController extends Controller
{
    //user
    public function index()
    {
        $plantations = Plantation::where('owner_id', Auth::id())->get();

        return view('plantation.index', compact('plantations'));
    }


    public function create()
    {
        return view('plantation.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'plantation_name' => 'required|string|max:255',
            'plantation_longitude' => 'required|numeric',
            'plantation_latitude' => 'required|numeric',
            'plantation_zoom' => 'required|numeric',
            'description' => 'nullable|string', // Assuming description can be nullable
        ]);

        Plantation::create([
            'owner_id' => auth()->id(),
            'plantation_name' => $request->plantation_name,
            'plantation_longitude' => $request->plantation_longitude,
            'plantation_latitude' => $request->plantation_latitude,
            'plantation_zoom' => $request->plantation_zoom,
            'description' => $request->description,
        ]);

        return redirect()->route('plantations.index')->with('success', 'Plantation added successfully.');
    }

    public function update(Request $request, Plantation $plantation)
    {
        $request->validate([
            'plantation_name' => 'required|string|max:255',
            'plantation_longitude' => 'required|numeric',
            'plantation_latitude' => 'required|numeric',
            'plantation_zoom' => 'required|numeric',
            'description' => 'nullable|string', // Assuming description can be nullable
        ]);

        $plantation->update([
            'plantation_name' => $request->plantation_name,
            'plantation_longitude' => $request->plantation_longitude,
            'plantation_latitude' => $request->plantation_latitude,
            'plantation_zoom' => $request->plantation_zoom,
            'description' => $request->description,
        ]);

        return redirect()->route('plantations.index')->with('success', 'Plantation updated successfully.');
    }


    public function show(Plantation $plantation)
    {
        return view('plantation.show', compact('plantation'));
    }

    public function edit(Plantation $plantation)
    {
        return view('plantation.edit', compact('plantation'));
    }

    public function destroy(Plantation $plantation)
    {
        $plantation->delete();
        return back()->with('success', 'Plantation deleted successfully.');
    }




    //assign worker
    public function showAssignWorkersForm(Plantation $plantation)
    {
        // Retrieve active workers based on the criteria you provided
        $activeWorkers = Worker::whereHas('plantations', function ($query) use ($plantation) {
            $query->where('plantation_id', $plantation->id)
                ->where('status', true);
        })
            ->where('owner_id', auth()->id())
            ->where('role', 'worker')
            ->get();

        // Retrieve inactive workers
        $inactiveWorkers = Worker::where('owner_id', auth()->id())
            ->where('role', 'worker')
            ->whereNotIn('id', function ($query) use ($plantation) {
                $query->select('worker_id')
                    ->from('worker_plantation')
                    ->where('plantation_id', $plantation->id)
                    ->where('status', true);
            })
            ->get();

        // Retrieve assigned workers' IDs for the current plantation
        $assignedWorkersIds = $plantation->workers()
            ->where('owner_id', auth()->id())
            ->pluck('workers.id')
            ->toArray();

        $selectedWorkers = $assignedWorkersIds;

        // Merge active and inactive workers
        $allWorkers = $activeWorkers->merge($inactiveWorkers);

        // Pass data to the view
        return view('plantation_worker.assign', compact('plantation', 'allWorkers', 'selectedWorkers', 'activeWorkers', 'inactiveWorkers'));
    }

    public function assignWorkers(Request $request, Plantation $plantation)
    {
        $validatedData = $request->validate([
            'worker_ids' => 'required|array',
            'worker_ids.*' => 'exists:workers,id',
        ]);

        foreach ($validatedData['worker_ids'] as $workerId) {
            // Try to sync without detaching to ensure we don't lose any existing associations
            $plantation->workers()->syncWithoutDetaching([$workerId]);

            // Then, ensure the worker is marked as active ('true' for the boolean status)
            $plantation->workers()->updateExistingPivot($workerId, ['status' => true]);
        }

        return redirect()->back()->with('success', 'Workers assigned successfully.');
    }

    public function unassignWorker(Request $request, Plantation $plantation)
    {
        $validated = $request->validate([
            'worker_id' => 'required|exists:worker_plantation,worker_id',
        ]);

        // Mark the worker as inactive ('false' for the boolean status)
        $plantation->workers()->updateExistingPivot($validated['worker_id'], ['status' => false]);

        return redirect()->back()->with('success', 'Worker marked as inactive successfully.');
    }

    public function pwindex()
    {
        $plantations = Plantation::where('owner_id', Auth::id())
            ->with(['workers' => function ($query) {
                // Correct the table name to 'worker_plantation'
                $query->where('worker_plantation.status', true);
            }])
            ->get()
            ->map(function ($plantation) {
                $plantation->workerCount = $plantation->workers->where('role', 'worker')->count();
                $plantation->managerCount = $plantation->workers->where('role', 'manager')->count();

                return $plantation;
            });

        return view('plantation_worker.index', compact('plantations'));
    }

    //assign manager
    public function showAssignManagerForm(Plantation $plantation)
    {
        // Retrieve active managers based on the criteria you provided
        $activeManagers = Worker::whereHas('plantations', function ($query) use ($plantation) {
            $query->where('plantation_id', $plantation->id)
                ->where('status', true);
        })
            ->where('owner_id', auth()->id())
            ->where('role', 'manager') // Change 'worker' to 'manager'
            ->get();

        // Retrieve inactive managers
        $inactiveManagers = Worker::where('owner_id', auth()->id())
            ->where('role', 'manager') // Change 'worker' to 'manager'
            ->whereNotIn('id', function ($query) use ($plantation) {
                $query->select('worker_id')
                    ->from('worker_plantation')
                    ->where('plantation_id', $plantation->id)
                    ->where('status', true);
            })
            ->get();

        // Retrieve assigned managers' IDs for the current plantation
        $assignedManagersIds = $plantation->workers()
            ->where('owner_id', auth()->id())
            ->pluck('workers.id')
            ->toArray();

        $selectedManagers = $assignedManagersIds;

        // Merge active and inactive managers
        $allManagers = $activeManagers->merge($inactiveManagers);

        // Pass data to the view
        return view('plantation_worker.assignm', compact('plantation', 'allManagers', 'selectedManagers', 'activeManagers', 'inactiveManagers'));
    }

    public function manageCategories($plantationId)
    {
        $plantation = Plantation::with('problemCategories')->findOrFail($plantationId);
        return view('plantation.manage_categories', compact('plantation'));
    }





    //manager plantation
    public function managerIndex()
    {
        // Check if the logged-in user is a manager and fetch plantations accordingly
        if (auth()->guard('worker')->check() && auth()->guard('worker')->user()->role == 'manager') {
            // Assuming the manager is a 'Worker' with access to certain plantations
            $plantations = auth()->guard('worker')->user()->plantations()
                ->wherePivot('status', true)  // Ensure the status is active
                ->get();
        } else {
            abort(403, 'Unauthorized access.');
        }

        return view('manager.plantation.index', compact('plantations'));
    }

    public function managerShow(Plantation $plantation)
    {
        return view('plantation.show', compact('plantation'));
    }




    //manager plantation worker
    public function managerPwindex()
    {
        if (auth()->guard('worker')->check() && auth()->guard('worker')->user()->role == 'manager') {
            // If logged in as a manager, show only the plantations they are assigned to.
            $plantations = auth()->guard('worker')->user()->plantations()
                ->wherePivot('status', true)
                ->with(['workers' => function ($query) {
                    $query->where('worker_plantation.status', true);
                }])
                ->get()
                ->map(function ($plantation) {
                    $plantation->workerCount = $plantation->workers->where('role', 'worker')->count();
                    $plantation->managerCount = $plantation->workers->where('role', 'manager')->count();
                    return $plantation;
                });
        } else {
            abort(403, 'Unauthorized access.');
        }

        return view('manager.plantation_worker.index', compact('plantations'));
    }

    public function managershowAssignWorkersForm(Plantation $plantation)
    {
        // Retrieve active workers based on the criteria you provided
        $activeWorkers = Worker::whereHas('plantations', function ($query) use ($plantation) {
            $query->where('plantation_id', $plantation->id)
                ->where('status', true);
        })
            ->where('owner_id', Auth::guard('worker')->user()->owner_id)
            ->where('role', 'worker')
            ->get();

        // Retrieve inactive workers
        $inactiveWorkers = Worker::where('owner_id', Auth::guard('worker')->user()->owner_id)
            ->where('role', 'worker')
            ->whereNotIn('id', function ($query) use ($plantation) {
                $query->select('worker_id')
                    ->from('worker_plantation')
                    ->where('plantation_id', $plantation->id)
                    ->where('status', true);
            })
            ->get();

        // Retrieve assigned workers' IDs for the current plantation
        $assignedWorkersIds = $plantation->workers()
            ->where('owner_id', Auth::guard('worker')->user()->owner_id)
            ->pluck('workers.id')
            ->toArray();

        $selectedWorkers = $assignedWorkersIds;

        // Merge active and inactive workers
        $allWorkers = $activeWorkers->merge($inactiveWorkers);

        // Pass data to the view
        return view('manager.plantation_worker.assign', compact('plantation', 'allWorkers', 'selectedWorkers', 'activeWorkers', 'inactiveWorkers'));
    }

    public function managerAssignWorkers(Request $request, Plantation $plantation)
    {
        $validatedData = $request->validate([
            'worker_ids' => 'required|array',
            'worker_ids.*' => 'exists:workers,id',
        ]);

        foreach ($validatedData['worker_ids'] as $workerId) {
            // Try to sync without detaching to ensure we don't lose any existing associations
            $plantation->workers()->syncWithoutDetaching([$workerId]);

            // Then, ensure the worker is marked as active ('true' for the boolean status)
            $plantation->workers()->updateExistingPivot($workerId, ['status' => true]);
        }

        return redirect()->back()->with('success', 'Workers assigned successfully.');
    }

    public function managerUnassignWorker(Request $request, Plantation $plantation)
    {
        $validated = $request->validate([
            'worker_id' => 'required|exists:worker_plantation,worker_id',
        ]);

        // Mark the worker as inactive ('false' for the boolean status)
        $plantation->workers()->updateExistingPivot($validated['worker_id'], ['status' => false]);

        return redirect()->back()->with('success', 'Worker marked as inactive successfully.');
    }


    public function managerManageCategories($plantationId)
    {
        $plantation = Plantation::with('problemCategories')->findOrFail($plantationId);
        return view('manager.plantation.manage_categories', compact('plantation'));
    }
}
