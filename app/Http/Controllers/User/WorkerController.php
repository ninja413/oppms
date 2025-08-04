<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\CashFlow;
use App\Models\WorkerExpense;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class WorkerController extends Controller
{
    public function index()
    {
        // Determine the owner ID based on who is logged in
        $ownerId = Auth::id();  // Default to user logged in through 'web' guard

        // Fetch all workers associated with the user where the status is true
        $workers = Worker::where('owner_id', $ownerId)->get();

        return view('manage_worker.index', compact('workers'));
    }


    public function create()
    {
        return view('manage_worker.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:workers,email',
            'contact' => 'nullable|string|max:255',
            'role' => 'required|in:manager,worker',
            'worker_id' => 'required|string|max:255|unique:workers,worker_id',
            'password' => 'required|string|min:6', // Add password validation
            'profile_picture' => 'nullable|image',
        ]);

        $profilePicturePath = $request->file('profile_picture') ? $request->file('profile_picture')->store('profile_pictures', 'filelocation') : null;

        Worker::create([
            'owner_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'contact' => $request->contact,
            'role' => $request->role,
            'worker_id' => $request->worker_id,
            'password' => Hash::make($request->password), // Hash the password
            'profile_picture' => $profilePicturePath,
        ]);

        return redirect()->route('workers.index')->with('success', 'Worker created successfully.');
    }

    public function show(Worker $worker)
    {
        return view('manage_worker.show', compact('worker'));
    }

    public function destroy(Worker $worker)
    {

        $worker->update(['status' => false]);

        return redirect()->route('workers.index')->with('success', 'Worker deactivate successfully.');
    }

    public function activate(Worker $worker)
    {

        $worker->update(['status' => true]);

        return redirect()->route('workers.index')->with('success', 'Worker activate successfully.');
    }

    public function edit(Worker $worker)
    {
        // Optional: Check if the logged-in user is the owner of the worker
        if ($worker->owner_id !== Auth::id()) {
            return redirect('/');
        }

        return view('manage_worker.edit', compact('worker'));
    }

    public function update(Request $request, Worker $worker)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:workers,email,' . $worker->id,
            'contact' => 'nullable|string|max:255',
            'role' => 'required|in:manager,worker',
            'password' => 'nullable|string|min:6|confirmed',
            'profile_picture' => 'nullable|image',
        ]);

        $profilePicturePath = $request->file('profile_picture') ? $request->file('profile_picture')->store('profile_pictures', 'filelocation') : $worker->profile_picture;

        if ($request->filled('password')) {
            $worker->password = Hash::make($request->password);
        }

        $worker->update([
            'name' => $request->name,
            'email' => $request->email,
            'contact' => $request->contact,
            'role' => $request->role,
            'profile_picture' => $profilePicturePath,
        ]);

        return redirect()->route('workers.index')->with('success', 'Worker updated successfully.');
    }



    public function generateReport()
    {
        // Get the current month and year
        $currentMonth = Carbon::now()->format('m');
        $currentYear = Carbon::now()->format('Y');

        $workers = Worker::where('owner_id', Auth::id())
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->get();

        foreach ($workers as $worker) {
            // Initialize total expenses to 0 for each worker
            $totalExpenses = 0;

            // Sum expenses from the worker_expenses table
            $expenses = WorkerExpense::where('owner_id', $worker->id)
                ->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->sum('expenses_amount');
            $totalExpenses += $expenses;

            // Sum cashflows from the cashflows table
            $cashFlows = CashFlow::where('owner_id', $worker->id)
                ->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->sum('cashFlow_amount');
            $totalExpenses += $cashFlows;

            $worker->expenses_amount = $totalExpenses;

            // Add the expenses to the worker's salary to calculate the final total
            $worker->final_total = $worker->salary + $totalExpenses;
        }

        // Pass the collection of workers with their final totals to the view
        return view('manage_worker.reports', ['workers' => $workers]);
    }


    //manager page
    public function managerIndex()
    {
        // Determine the owner ID based on who is logged in
        $ownerId = Auth::id();  // Default to user logged in through 'web' guard

        if (Auth::guard('worker')->check()) {
            // For both managers and workers logged in through the 'worker' guard
            $ownerId = Auth::guard('worker')->user()->owner_id;

            // For managers, ensure to fetch only workers
            if (Auth::guard('worker')->user()->role === 'manager') {
                $workers = Worker::where('owner_id', $ownerId)->where('role', 'worker')->get();
            } else {
                // If it's not a manager, perhaps handle differently or show no workers
                $workers = collect(); // Returns an empty collection if it's not a manager
            }
        }

        return view('manager.manage_worker.index', compact('workers'));
    }

    public function managerCreate()
    {
        return view('manager.manage_worker.create');
    }

    public function managerStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:workers,email',
            'contact' => 'nullable|string|max:255',
            'role' => 'required|in:manager,worker',
            'worker_id' => 'required|string|max:255|unique:workers,worker_id',
            'password' => 'required|string|min:6',
            'profile_picture' => 'nullable|image',
        ]);

        $ownerId = Auth::guard('worker')->user()->owner_id;
        if (!$ownerId) {
            return redirect()->back()->withErrors('No authenticated user. Please login.');
        }

        $profilePicturePath = $request->file('profile_picture') ? $request->file('profile_picture')->store('profile_pictures', 'filelocation') : null;

        Worker::create([
            'owner_id' => $ownerId,
            'name' => $request->name,
            'email' => $request->email,
            'contact' => $request->contact,
            'role' => $request->role,
            'worker_id' => $request->worker_id,
            'password' => Hash::make($request->password),
            'profile_picture' => $profilePicturePath,
        ]);


        return redirect()->route('workers.manager.index')->with('success', 'Worker created successfully.');
    }

    public function managerShow(Worker $worker)
    {
        return view('manager.manage_worker.show', compact('worker'));
    }

    public function managerUpdate(Request $request, Worker $worker)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:workers,email,' . $worker->id,
            'contact' => 'nullable|string|max:255',
            'role' => 'required|in:manager,worker',
            'password' => 'nullable|string|min:6|confirmed',
            'profile_picture' => 'nullable|image',
        ]);

        $profilePicturePath = $request->file('profile_picture') ? $request->file('profile_picture')->store('profile_pictures', 'filelocation') : $worker->profile_picture;

        if ($request->filled('password')) {
            $worker->password = Hash::make($request->password);
        }

        $worker->update([
            'name' => $request->name,
            'email' => $request->email,
            'contact' => $request->contact,
            'role' => $request->role,
            'profile_picture' => $profilePicturePath,
        ]);

        return redirect()->route('workers.index')->with('success', 'Worker updated successfully.');
    }

    public function managerDestroy(Worker $worker)
    {

        $worker->update(['status' => false]);

        return redirect()->route('workers.manager.index')->with('success', 'Worker deactivate successfully.');
    }

    public function managerActivate(Worker $worker)
    {

        $worker->update(['status' => true]);

        return redirect()->route('workers.manager.index')->with('success', 'Worker activate successfully.');
    }

    public function managerEdit(Worker $worker)
    {
        // Optional: Check if the logged-in user is the owner of the worker
        if ($worker->owner_id !== Auth::id()) {
            return redirect('/');
        }

        return view('manager.manage_worker.edit', compact('worker'));
    }

    public function ManagergenerateReport()
    {
        $workers = Worker::where('owner_id', Auth::id())->get();

        foreach ($workers as $worker) {
            // Initialize total expenses to 0 for each worker
            $totalExpenses = 0;

            // Sum expenses from the worker_expenses table
            $expenses = WorkerExpense::where('owner_id', $worker->id)->sum('expenses_amount');
            $totalExpenses += $expenses;

            // Sum cashflows from the cashflows table
            $cashFlows = CashFlow::where('owner_id', $worker->id)->sum('cashFlow_amount');
            $totalExpenses += $cashFlows;

            $worker->expenses_amount = $totalExpenses;

            // Add the expenses to the worker's salary to calculate the final total
            $worker->final_total = $worker->salary + $totalExpenses;
        }

        // Pass the collection of workers with their final totals to the view
        return view('manager.worker.reports', ['workers' => $workers]);
    }
}
