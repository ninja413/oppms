@extends('manager.layout')

@section('content')
@if(Session::has('success'))
<div class="alert alert-success" role="alert">
    {{ Session::get('success') }}
</div>
@endif
@if(Session::has('fail'))
<div class="alert alert-danger" role="alert">
    {{ Session::get('fail') }}
</div>
@endif
<div class="container">
    <h1>Workers Report</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Worker ID</th>
                <th>Role</th>
                <th>Salary</th>
                <th>Total Expenses</th>
                <th>Final Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $additionalTotal = 0;
            @endphp
            @foreach ($workers as $worker)
            <tr>
                <td>{{ $worker->name }}</td>
                <td>{{ $worker->worker_id }}</td>
                <td>{{ $worker->role }}</td> <!-- Include the worker's role -->
                <td>RM{{ number_format($worker->salary, 2) }}</td>
                <td>RM{{ number_format($worker->expenses_amount, 2) }}</td>
                <td>RM{{ number_format($worker->final_total, 2) }}</td>
            </tr>
            @php
                $additionalTotal += $worker->final_total;
            @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">Additional Total</th>
                <td>RM{{ number_format($additionalTotal, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
