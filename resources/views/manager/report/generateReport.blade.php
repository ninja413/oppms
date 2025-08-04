@extends('manager.layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="w-50">
        <h2 class="mb-4 text-center">Generate Report</h2>
        <form action="{{ route('reports.manager.generate', ['plantation' => $plantation->id]) }}" method="POST" class="shadow-lg p-4 rounded">
            @csrf
            <input type="hidden" name="plantation_id" value="{{ $plantation->id }}">

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="startDate" class="form-label">Start Date:</label>
                        <input type="date" class="form-control" id="startDate" name="start_date" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="endDate" class="form-label">End Date:</label>
                        <input type="date" class="form-control" id="endDate" name="end_date" required>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label for="reportType" class="form-label">Report Type:</label>
                <select class="form-select" id="reportType" name="report_type">
                    <option value="2">Problem Report</option>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Set the default value of the end date input to today
        var today = new Date().toISOString().split('T')[0];
        document.getElementById('endDate').value = today;
        
        // Calculate and set the default value of the start date input
        var endDate = new Date(today);
        endDate.setDate(endDate.getDate() - 31);
        var startDate = endDate.toISOString().split('T')[0];
        document.getElementById('startDate').value = startDate;
        
        // Add event listener to update start date when end date changes
        document.getElementById('endDate').addEventListener('change', function() {
            var endDateValue = new Date(this.value);
            var startDateValue = new Date(this.value);
            startDateValue.setDate(endDateValue.getDate() - 31);
            document.getElementById('startDate').value = startDateValue.toISOString().split('T')[0];
        });
    });
</script>
@endsection
