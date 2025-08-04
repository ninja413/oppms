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
                <th>Email</th>
                <th>Salary</th>
                <th>Total Expenses</th>
                <th>Final Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workers as $worker)
            <tr>
                <td>{{ $worker->name }}</td>
                <td>{{ $worker->email }}</td>
                <td>${{ number_format($worker->salary, 2) }}</td>
                <td>${{ number_format($worker->expenses_amount, 2) }}</td>
                <td>${{ number_format($worker->final_total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection