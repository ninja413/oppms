@extends('manager.layout')

@section('content')
<div class="container text-center">
    <h1>Generate Expenses Report</h1>

    <!-- Form to select the month for the report -->
    <form action="{{ route('manager.cashFlows.generateReport') }}" method="POST" class="mb-3">
        @csrf
        <div class="form-group mx-auto" style="width: 200px;">
            <label for="month">Select Month:</label>
            <select name="month" id="month" class="form-select">
                <option value="01">January</option>
                <option value="02">February</option>
                <option value="03">March</option>
                <option value="04">April</option>
                <option value="05">May</option>
                <option value="06">June</option>
                <option value="07">July</option>
                <option value="08">August</option>
                <option value="09">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary mt-4" style="background-color: #faefdd; border-color: #faefdd; color: #000;">Generate Report</button>
        <a href="{{ route('manager.cashFlows.index') }}" class="btn btn-danger mt-4" style="color: #000;">Back</a>
    </form>
</div>
@endsection
