@extends('manager.layout')

@section('content')
<div class="container">
    @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{Session::get('success')}}
        </div>
    @endif
    @if(Session::has('fail'))
        <div class="alert alert-danger" role="alert">
            {{Session::get('fail')}}
        </div>
    @endif
    <h1>Plantation Problem</h1>
    
    @if(isset($plantations) && !$plantations->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th>Plantation</th>
                    <th>Important(Ongoing)</th>
                    <th>Less Important(Ongoing)</th>
                    <th>Unimportant(Ongoing)</th>
                    <th>Pending</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plantations as $plantation)
                <tr>
                    <td>{{ $plantation->plantation_name }}</td>
                    <td>{{ $plantation->importantCount }}</td>
                    <td>{{ $plantation->lessImportantCount }}</td>
                    <td>{{ $plantation->unimportantCount }}</td>
                    <td>{{ $plantation->pendingCount }}</td>
                    <td>
                        <a href="{{ route('problem.manager.show', $plantation->id) }}" class="btn btn-warning">Problem</a>
                        <a href="{{ route('reports.manager.form', $plantation->id) }}" class="btn btn-warning">Generate Report</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            No plantations available.
        </div>
    @endif
</div>
@endsection
