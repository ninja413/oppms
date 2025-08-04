<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Models\WorkerExpense;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class WorkerExpenseController extends Controller
{

    public function WorkeraddExpensesPage()
    {
        $users = User::all();
        return view('worker.workerExpense.add', compact('users'));
    }

    public function Workerstore(Request $request)
    {
        try {
            $request->validate([
                'expenses_title' => 'required|string|max:255',
                'expenses_description' => 'required|string',
                'expenses_category' => 'required|string',
                'expenses_date' => 'required|date',
                'expenses_amount' => 'required|numeric',
                'expenses_prove' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);


            $owner_id = Auth::guard('worker')->id(); // Getting the authenticated worker's ID
            if (!$owner_id) {
                return back()->with('fail', 'Authentication error: No authenticated worker.');
            }


            $workerExpense = new WorkerExpense();
            $workerExpense->owner_id = $owner_id;
            $workerExpense->expenses_title = $request->expenses_title;
            $workerExpense->expenses_description = $request->expenses_description;
            $workerExpense->expenses_category = $request->expenses_category;
            $workerExpense->expenses_date = $request->expenses_date;
            $workerExpense->expenses_amount = $request->expenses_amount;
            $workerExpense->expenses_id = 'E' . now()->timestamp;
            $workerExpense->expenses_status = 'PENDING';


            if ($request->hasFile('expenses_prove')) {
                $path = $request->file('expenses_prove')->store('expenses', 'public');
                $workerExpense->expenses_prove = $path;
            } else {
                return back()->with('fail', 'No image uploaded.');
            }

            $workerExpense->save();

            return redirect()->route('worker.workerExpenses.index')->with('success', 'Expenses record added successfully.');
        } catch (\Exception $e) {
            return back()->with('fail', 'Error occurred while adding expenses record: ' . $e->getMessage());
        }
    }


    public function Workerindex(Request $request)
    {
        $expenses = WorkerExpense::with('owner')->where('owner_id', Auth::guard('worker')->id())->get();
        return view('worker.workerExpense.index', compact('expenses'));
    }

    public function Workerupdate(Request $request, $id)
    {
        $request->validate([
            'expenses_title' => 'required|string|max:255',
            'expenses_description' => 'required|string',
            'expenses_category' => 'required|string',
            'expenses_date' => 'required|date',
            'expenses_amount' => 'required|numeric',
        ]);

        $workerExpense = WorkerExpense::find($id);

        if (!$workerExpense) {
            return back()->with('fail', 'Worker Expense not found.');
        }

        $workerExpense->expenses_title = $request->expenses_title;
        $workerExpense->expenses_description = $request->expenses_description;
        $workerExpense->expenses_category = $request->expenses_category;
        $workerExpense->expenses_date = $request->expenses_date;
        $workerExpense->expenses_amount = $request->expenses_amount;
        $workerExpense->save();

        return redirect()->route('worker.workerExpenses.index')->with('success', 'Worker Expense updated successfully.');
    }

    public function Workershow($id)
    {
        $workerExpense = WorkerExpense::find($id);

        if (!$workerExpense) {
            return back()->with('fail', 'Worker Expense not found.');
        }

        return view('worker.workerExpense.show', compact('workerExpense'));
    }
}
