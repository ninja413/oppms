@extends('user.layout')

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
    <h1>Plantation Worker</h1>
    @if(isset($plantations) && !$plantations->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Assigned Worker</th>
                    <th>Assigned Manager</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plantations as $plantation)
                <tr>
                    <td>{{ $plantation->plantation_name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($plantation->description, 50, '...') }}</td> {{-- Truncate description --}}
                    <td>{{ $plantation->workerCount }}</td>{{-- Count of assigned worker --}}
                    <td>{{ $plantation->managerCount }}</td>{{-- Count of assigned manager --}}
                    <td>
                        <a href="{{ route('plantations.assign.show', $plantation->id) }}" class="btn btn-warning">Assign Worker</a> {{-- Assign Worker button --}}

                        <a href="{{ route('plantations.assignm.show', $plantation->id) }}" class="btn btn-info">Assign Manager</a> {{-- Assign Manager button --}}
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
