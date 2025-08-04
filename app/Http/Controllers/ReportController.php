<?php

namespace App\Http\Controllers;

use App\Models\ProblemTask;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Plantation;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function showForm($plantationId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        return view('report.generateReport', compact('plantation'));
    }
    public function generateProblemTaskReport(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Retrieve the plantation ID, start date, and end date from the request
        $plantationId = $request->input('plantation_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $plantation = Plantation::findOrFail($plantationId);

        // Retrieve only problem tasks that are finished (status = 3) for the specified plantation within the specified date range
        $problemTasks = ProblemTask::with(['problemCategory', 'workers'])
            ->where('plantation_id', $plantationId)
            ->where('status', 3)  // Filtering by status 3
            ->whereBetween('start_date', [$startDate, $endDate])
            ->get();

        // Calculate counts by category for only finished tasks
        $groupedTasksByCategory = $problemTasks->groupBy(function ($task) {
            return $task->problemCategory ? $task->problemCategory->name : 'Unassigned';
        })->map(function ($group) {
            return count($group);
        });

        // Calculate counts by importance for only finished tasks
        $groupedTasksByImportance = $problemTasks->groupBy('important')->map(function ($group) {
            return count($group);
        });

        // Total number of finished tasks
        $totalFinishedTasks = $problemTasks->count();

        // Pass the data to the view
        return view('report.problemTaskReport', [
            'problemTasks' => $problemTasks,
            'plantation' => $plantation,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'groupedTasksByCategory' => $groupedTasksByCategory,
            'groupedTasksByImportance' => $groupedTasksByImportance,
            'totalFinishedTasks' => $totalFinishedTasks,
        ]);
    }






    public function generate(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'report_type' => 'required|integer|in:1,2,3',
        ]);

        // Retrieve data based on the selected criteria
        $plantationId = $request->input('plantation_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $reportType = $request->input('report_type');

        if ($reportType == 2) {  // Problem Report
            return redirect()->route('reports.generateProblemTaskReport', [
                'plantation' => $plantationId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);
        }

        // Handle other report types or add a default case
        return back()->withErrors(['report_type' => 'Invalid report type selected.']);
    }

    public function managerShowForm($plantationId)
    {
        $plantation = Plantation::findOrFail($plantationId);
        return view('manager.report.generateReport', compact('plantation'));
    }
    public function managerGenerateProblemTaskReport(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Retrieve the plantation ID, start date, and end date from the request
        $plantationId = $request->input('plantation_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $plantation = Plantation::findOrFail($plantationId);

        // Retrieve only problem tasks that are finished (status = 3) for the specified plantation within the specified date range
        $problemTasks = ProblemTask::with(['problemCategory', 'workers'])
            ->where('plantation_id', $plantationId)
            ->where('status', 3)  // Filtering by status 3
            ->whereBetween('start_date', [$startDate, $endDate])
            ->get();

        // Calculate counts by category for only finished tasks
        $groupedTasksByCategory = $problemTasks->groupBy(function ($task) {
            return $task->problemCategory ? $task->problemCategory->name : 'Unassigned';
        })->map(function ($group) {
            return count($group);
        });

        // Calculate counts by importance for only finished tasks
        $groupedTasksByImportance = $problemTasks->groupBy('important')->map(function ($group) {
            return count($group);
        });

        // Total number of finished tasks
        $totalFinishedTasks = $problemTasks->count();

        // Pass the data to the view
        return view('manager.report.problemTaskReport', [
            'problemTasks' => $problemTasks,
            'plantation' => $plantation,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'groupedTasksByCategory' => $groupedTasksByCategory,
            'groupedTasksByImportance' => $groupedTasksByImportance,
            'totalFinishedTasks' => $totalFinishedTasks,
        ]);
    }






    public function managerGenerate(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'plantation_id' => 'required|exists:plantations,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'report_type' => 'required|integer|in:1,2,3',
        ]);

        // Retrieve data based on the selected criteria
        $plantationId = $request->input('plantation_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $reportType = $request->input('report_type');

        if ($reportType == 2) {  // Problem Report
            return redirect()->route('reports.generateProblemTaskReport', [
                'plantation' => $plantationId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);
        }

        // Handle other report types or add a default case
        return back()->withErrors(['report_type' => 'Invalid report type selected.']);
    }
}
