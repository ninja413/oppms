@extends('manager.layout')

@section('content')
<div class="container text-center">
    <h1>Expenses Report</h1>

    <!-- Check if there are cash flows for the selected month -->
    @if ($cashFlows->isEmpty())
    <div class="alert alert-info" role="alert">
        No expenses for the selected month.
    </div>

    <!-- Display the form to select another month -->
    <form action="{{ route('manager.cashFlows.generateReport') }}" method="POST" class="mb-3">
        @csrf
        <div class="form-group mx-auto" style="width: 200px;">
            <label for="month">Select Another Month:</label>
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
        <a href="{{ route('manager.cashFlows.generateReport') }}" class="btn btn-danger mt-4" style="color: #000;">Back</a>
    </form>
    @else
    <!-- Display the filtered cash flows for the selected month -->
    
    <div class="mb-3 mt-5">
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color: #faefdd;">ID</th>
                    <th style="background-color: #faefdd;">Title</th>
                    <th style="background-color: #faefdd;">Description</th>
                    <th style="background-color: #faefdd;">Category</th>
                    <th style="background-color: #faefdd;">Date</th>
                    <th style="background-color: #faefdd;">Amount</th>
                    <th style="background-color: #faefdd;">Created By</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalAmount = 0;
                @endphp
                @foreach ($cashFlows as $cashFlow)
                <tr>
                    <td>C{{ str_pad($cashFlow->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $cashFlow->cashFlow_title }}</td>
                    <td>{{ $cashFlow->cashFlow_description }}</td>
                    <td>{{ $cashFlow->cashFlow_category }}</td>
                    <td>{{ $cashFlow->cashFlow_date }}</td>
                    <td>{{ 'RM ' . number_format($cashFlow->cashFlow_amount, 2) }}</td>
                    <td>{{ $cashFlow->owner->name }}</td>
                </tr>
                @php
                    $totalAmount += $cashFlow->cashFlow_amount;
                @endphp
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align: right;"><strong>Total:</strong></td>
                    <td>{{ 'RM ' . number_format($totalAmount, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    
        <a href="{{ route('manager.cashFlows.index') }}" class="btn btn-danger mt-4" style="color: #000;">BACK</a>
    </div>
    @endif
</div>
@endsection
