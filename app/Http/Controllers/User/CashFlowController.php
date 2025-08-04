<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Models\CashFlow;
use App\Models\Worker;
use App\Models\WorkerExpense;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Storage;


class CashFlowController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }



    public function addCashFlowPage()
    {
        // Assuming each worker has a 'role' attribute where 'worker' is one of the possible values
        $workers = Worker::where('owner_id', Auth::id())
            ->where('role', 'worker')  // Ensure only workers with the role of 'worker' are fetched
            ->get();

        return view('cashFlow.add', ['workers' => $workers, 'user' => Auth::user()]);
    }



    public function store(Request $request)
    {
        $request->validate([
            'cashFlow_title' => 'required|string|max:255',
            'cashFlow_description' => 'required|string',
            'cashFlow_category' => 'required|string',
            'cashFlow_date' => 'required|date',
            'cashFlow_amount' => 'required|numeric',
            'cashFlow_prove' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle the file upload
        if ($request->hasFile('cashFlow_prove')) {
            $file = $request->file('cashFlow_prove');
            $filename = 'receipt-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/receipts', $filename);
        }

        // Retrieve the authenticated user
        $user = Auth::user();

        // Assuming you have a relationship set up to access the worker
        $worker = Worker::where('id', $request->worker_id)->where('owner_id', $user->id)->first();

        if (!$worker) {
            return back()->with('fail', 'Worker profile not found.');
        }

        // Generate a unique cashFlow ID
        $latestCashFlow = CashFlow::latest()->first();
        $nextId = $latestCashFlow ? ((int) substr($latestCashFlow->cashFlow_id, 1) + 1) : 1;
        $cashFlowId = 'C' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        // Create the cash flow record
        $cashFlow = new CashFlow();
        $cashFlow->owner_id = $user->id;
        $cashFlow->worker_id = $worker->id;
        $cashFlow->cashFlow_title = $request->cashFlow_title;
        $cashFlow->cashFlow_description = $request->cashFlow_description;
        $cashFlow->cashFlow_category = $request->cashFlow_category;
        $cashFlow->cashFlow_date = $request->cashFlow_date;
        $cashFlow->cashFlow_amount = $request->cashFlow_amount;
        $cashFlow->cashFlow_prove = $path ?? null;
        $cashFlow->cashFlow_id = $cashFlowId; // Set the custom CashFlow ID
        $cashFlow->save();

        return redirect()->route('cashFlows.index')->with('success', 'Expenses Record added successfully.');
    }





    public function index(Request $request)
    {
        if ($request->has('search')) {
            return $this->search($request);
        }

        $cashFlows = CashFlow::paginate(10);
        return view('cashFlow.index', compact('cashFlows'));
    }

    public function destroy($id)
    {
        $cashFlow = CashFlow::find($id);

        if ($cashFlow) {
            $cashFlow->delete();
            return redirect()->route('cashFlows.index')->with('success', 'Expenses Record deleted successfully.');
        } else {
            return redirect()->route('cashFlows.index')->with('fail', 'Expenses Record not found.');
        }
    }

    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'selectedCashFlows' => 'required|array',
            'selectedCashFlows.*' => 'exists:cashFlows,id',
        ]);

        $selectedCashFlows = $request->input('selectedCashFlows', []);

        if (count($selectedCashFlows) > 0) {
            // Use destroy() method to delete multiple records in one go
            CashFlow::destroy($selectedCashFlows);

            return redirect()->route('cashFlows.index')->with('success', 'Selected Expenses Record deleted successfully.');
        }

        return back()->with('fail', 'No Expenses Record selected for deletion.');
    }


    public function edit($id)
    {
        $cashFlow = CashFlow::find($id);
        if (!$cashFlow) {
            return back()->with('fail', 'Expenses Record not found.');
        }

        // Fetch only workers excluding managers or other roles
        $workers = Worker::where('owner_id', $cashFlow->owner_id)
            ->where('role', '=', 'worker')  // Adjust the condition to match your role definition
            ->get();

        return view('cashFlow.edit', compact('cashFlow', 'workers'));
    }




    public function update(Request $request, $id)
    {
        $request->validate([
            'cashFlow_title' => 'required|string|max:255',
            'cashFlow_description' => 'required|string',
            'cashFlow_category' => 'required|string',
            'cashFlow_date' => 'required|date',
            'cashFlow_amount' => 'required|numeric',
            'worker_id' => 'required|exists:workers,id',  // Ensure this input is validated and exists in the database
        ]);

        $cashFlow = CashFlow::find($id);
        if (!$cashFlow) {
            return back()->with('fail', 'Expenses Record not found.');
        }

        // Updating fields
        $cashFlow->cashFlow_title = $request->cashFlow_title;
        $cashFlow->cashFlow_description = $request->cashFlow_description;
        $cashFlow->cashFlow_category = $request->cashFlow_category;
        $cashFlow->cashFlow_date = $request->cashFlow_date;
        $cashFlow->cashFlow_amount = $request->cashFlow_amount;
        $cashFlow->worker_id = $request->worker_id;  // Make sure to update the worker_id

        if ($cashFlow->save()) {
            return redirect()->route('cashFlows.index')->with('success', 'Expenses Record updated successfully.');
        } else {
            return back()->with('fail', 'Failed to update the record.');
        }
    }


    public function show($id)
    {
        // Find the cashFlow by ID
        $cashFlow = CashFlow::find($id);

        // Check if the cashFlow exists
        if (!$cashFlow) {
            return back()->with('fail', 'Expenses Record not found.');
        }

        // Pass the cashFlow details to the view
        return view('cashFlow.show', compact('cashFlow'));
    }

    public function generateReport(Request $request)
    {
        // Retrieve the selected month from the request
        $selectedMonth = $request->input('month');

        // Validate the selected month format (optional)
        // Here, assuming the format is 'MM' (e.g., '01' for January)
        $request->validate([
            'month' => 'required|regex:/^\d{2}$/',
        ]);

        // Retrieve all cash flows for the selected month
        $cashFlows = CashFlow::whereMonth('cashFlow_date', '=', $selectedMonth)->get();

        // Pass the filtered cashFlows data to the report view
        return view('cashFlow.generateReport', compact('cashFlows'));
    }



    public function generateReportForm()
    {
        // Return the view containing the form to select the month
        return view('cashFlow.generateReportForm');
    }

    public function search(Request $request)
    {
        // Retrieve the search query from the request
        $search = $request->input('search', '');

        // Return to the index if the search term is empty
        if (empty($search)) {
            return redirect()->route('cashFlows.index');
        }

        // Retrieve cash flows that match the search criteria
        $cashFlows = CashFlow::where('owner_id', Auth::id())
            ->where(function ($query) use ($search) {
                $query->where('cashFlow_title', 'LIKE', "%$search%")
                    ->orWhere('cashFlow_description', 'LIKE', "%$search%")
                    ->orWhere('cashFlow_category', 'LIKE', "%$search%");
            })
            ->paginate(10);

        // Return the view with the filtered results
        return view('cashFlow.index', compact('cashFlows'));
    }


    public function pending()
    {
        // Retrieve pending expenses from the database
        $workerExpense = WorkerExpense::where('expenses_status', 'PENDING')->get();

        // Pass the pending expenses to the view
        return view('cashFlow.pending')->with('expenses', $workerExpense);
    }

    public function approve($id)
    {
        $expense = WorkerExpense::find($id);
        if (!$expense) {
            return back()->with('fail', 'Expense not found.');
        }
        $expense->expenses_status = 'APPROVED';
        $expense->save();
        return back()->with('success', 'Expense approved successfully.');
    }

    public function reject($id)
    {
        $expense = WorkerExpense::find($id);
        if (!$expense) {
            return back()->with('fail', 'Expense not found.');
        }
        $expense->expenses_status = 'REJECTED';
        $expense->save();
        return back()->with('success', 'Expense rejected successfully.');
    }

    //Manager
    public function ManageraddCashFlowPage()
    {
        $ownerId = Auth::guard('worker')->user()->owner_id;
        $user = Auth::guard('worker')->user();

        if ($user->role === 'manager') {
            // Fetch workers managed by this manager
            $workers = Worker::where('owner_id', $ownerId)
                ->where('role', 'worker')
                ->get();
        } else {
            // Handle differently for non-manager users or show no workers
            $workers = collect(); // Returns an empty collection if it's not a manager
        }

        return view('manager.cashFlow.add', [
            'workers' => $workers,
            'user' => $user
        ]);
    }

    public function Managerstore(Request $request)
    {
        $request->validate([
            'cashFlow_title' => 'required|string|max:255',
            'cashFlow_description' => 'required|string',
            'cashFlow_category' => 'required|string',
            'cashFlow_date' => 'required|date',
            'cashFlow_amount' => 'required|numeric',
            'cashFlow_prove' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('cashFlow_prove')) {
            $file = $request->file('cashFlow_prove');
            $filename = 'receipt-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/receipts', $filename);
        }

        $user = Auth::guard('worker')->user();
        $worker = Worker::where('owner_id', $user->owner_id)->first();


        if (!$worker) {
            return back()->with('fail', 'Worker profile not found.');
        }

        $latestCashFlow = CashFlow::latest()->first();
        $nextId = $latestCashFlow ? ((int) substr($latestCashFlow->cashFlow_id, 1) + 1) : 1;
        $cashFlowId = 'C' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        // Create the cash flow record
        $cashFlow = new CashFlow();
        $cashFlow->owner_id = $user->owner_id;
        $cashFlow->worker_id = $worker->id;
        $cashFlow->cashFlow_title = $request->cashFlow_title;
        $cashFlow->cashFlow_description = $request->cashFlow_description;
        $cashFlow->cashFlow_category = $request->cashFlow_category;
        $cashFlow->cashFlow_date = $request->cashFlow_date;
        $cashFlow->cashFlow_amount = $request->cashFlow_amount;
        $cashFlow->cashFlow_prove = $path ?? null;
        $cashFlow->cashFlow_id = $cashFlowId; // Set the custom CashFlow ID
        $cashFlow->save();


        return redirect()->route('manager.cashFlows.index')->with('success', 'Expenses Record added successfully.');
    }




    public function Managerindex(Request $request)
    {
        if ($request->has('search')) {
            return $this->search($request);
        }

        $cashFlows = CashFlow::paginate(10);
        return view('manager.cashFlow.index', compact('cashFlows'));
    }

    public function Managerdestroy($id)
    {
        $cashFlow = CashFlow::find($id);

        if ($cashFlow) {
            $cashFlow->delete();
            return redirect()->route('manager.cashFlows.index')->with('success', 'Expenses Record deleted successfully.');
        } else {
            return redirect()->route('manager.cashFlows.index')->with('fail', 'Expenses Record not found.');
        }
    }

    public function ManagerdestroyMultiple(Request $request)
    {
        $request->validate([
            'selectedCashFlows' => 'required|array',
            'selectedCashFlows.*' => 'exists:cashFlows,id',
        ]);

        $selectedCashFlows = $request->input('selectedCashFlows', []);

        if (count($selectedCashFlows) > 0) {
            // Use destroy() method to delete multiple records in one go
            CashFlow::destroy($selectedCashFlows);

            return redirect()->route('manager.cashFlows.index')->with('success', 'Selected Expenses Record deleted successfully.');
        }

        return back()->with('fail', 'No Expenses Record selected for deletion.');
    }



    public function Manageredit($id)
    {
        $cashFlow = CashFlow::find($id);
        if (!$cashFlow) {
            return back()->with('fail', 'Expenses Record not found.');
        }

        // Fetch only workers excluding managers or other roles
        $workers = Worker::where('owner_id', $cashFlow->owner_id)
            ->where('role', '=', 'worker')  // Adjust the condition to match your role definition
            ->get();

        return view('manager.cashFlow.edit', compact('cashFlow', 'workers'));
    }

    public function Managerupdate(Request $request, $id)
    {
        $request->validate([
            'cashFlow_title' => 'required|string|max:255',
            'cashFlow_description' => 'required|string',
            'cashFlow_category' => 'required|string',
            'cashFlow_date' => 'required|date',
            'cashFlow_amount' => 'required|numeric',
            'worker_id' => 'required|exists:workers,id',
        ]);

        $cashFlow = CashFlow::find($id);

        if (!$cashFlow) {
            return back()->with('fail', 'Expenses Record not found.');
        }

        $cashFlow->cashFlow_title = $request->cashFlow_title;
        $cashFlow->cashFlow_description = $request->cashFlow_description;
        $cashFlow->cashFlow_category = $request->cashFlow_category;
        $cashFlow->cashFlow_date = $request->cashFlow_date;
        $cashFlow->cashFlow_amount = $request->cashFlow_amount;
        $cashFlow->worker_id = $request->worker_id;

        $saved = $cashFlow->save();

        // Check if the save was successful
        if ($saved) {
            return redirect()->route('manager.cashFlows.index')->with('success', 'Expenses Record updated successfully.');
        } else {
            return back()->with('fail', 'Failed to update the record. Check logs for details.');
        }
    }


    public function Managershow($id)
    {
        // Find the cashFlow by ID
        $cashFlow = CashFlow::find($id);

        // Check if the cashFlow exists
        if (!$cashFlow) {
            return back()->with('fail', 'Cash Flow not found.');
        }

        // Pass the cashFlow details to the view
        return view('manager.cashFlow.show', compact('cashFlow'));
    }

    public function ManagergenerateReport(Request $request)
    {
        // Retrieve the selected month from the request
        $selectedMonth = $request->input('month');

        // Validate the selected month format (optional)
        // Here, assuming the format is 'MM' (e.g., '01' for January)
        $request->validate([
            'month' => 'required|regex:/^\d{2}$/',
        ]);

        // Retrieve all cash flows for the selected month
        $cashFlows = CashFlow::whereMonth('cashFlow_date', '=', $selectedMonth)->get();

        // Pass the filtered cashFlows data to the report view
        return view('manager.cashFlow.generateReport', compact('cashFlows'));
    }



    public function ManagergenerateReportForm()
    {
        // Return the view containing the form to select the month
        return view('manager.cashFlow.generateReportForm');
    }

    public function Managersearch(Request $request)
    {
        $search = $request->input('search', '');

        if (empty($search)) {
            return redirect()->route('manager.cashFlows.index');
        }

        $cashFlows = CashFlow::where('owner_id', Auth::guard('worker')->id())
            ->where(function ($query) use ($search) {
                $query->where('cashFlow_title', 'LIKE', "%$search%")
                    ->orWhere('cashFlow_description', 'LIKE', "%$search%")
                    ->orWhere('cashFlow_category', 'LIKE', "%$search%");
            })
            ->paginate(10);

        return view('manager.cashFlow.index', compact('cashFlows'));
    }


    public function Managerpending()
    {
        // Retrieve pending expenses from the database
        $workerExpense = WorkerExpense::where('expenses_status', 'PENDING')->get();

        // Pass the pending expenses to the view
        return view('manager.cashFlow.pending')->with('expenses', $workerExpense);
    }

    public function Managerapprove($id)
    {
        $expense = WorkerExpense::find($id);
        if (!$expense) {
            return back()->with('fail', 'Expense not found.');
        }
        $expense->expenses_status = 'APPROVED';
        $expense->save();
        return back()->with('success', 'Expense approved successfully.');
    }

    public function Managerreject($id)
    {
        $expense = WorkerExpense::find($id);
        if (!$expense) {
            return back()->with('fail', 'Expense not found.');
        }
        $expense->expenses_status = 'REJECTED';
        $expense->save();
        return back()->with('success', 'Expense rejected successfully.');
    }
}
