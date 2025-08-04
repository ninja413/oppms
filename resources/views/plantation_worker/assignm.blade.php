@extends('user.layout')

@section('content')
<div class="container">
    <h1>Plantaion: {{ $plantation->plantation_name }}</h1>
    <h2>Assign Managers</h2>
    <form action="{{ route('plantations.assign', $plantation->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="worker_ids" class="form-label">Select Workers:</label>
            <select id="worker_ids" name="worker_ids[]" class="form-select" multiple>
                @foreach($inactiveManagers as $worker)
                    <option value="{{ $worker->id }}" {{ in_array($worker->id, $selectedManagers) ? 'selected' : '' }}>{{ $worker->name }} - {{ $worker->worker_id }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Assign</button>
    </form>

    <!-- New form to mark a manager as inactive -->
    <div class="mt-5">
        <h3>Unassign Worker</h3>
        <form action="{{ route('plantations.unassignWorker', $plantation->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="worker_id" class="form-label">Select Worker to Mark as Inactive:</label>
                <select id="worker_id" name="worker_id" class="form-select">
                    @foreach($activeManagers as $worker) <!-- Use the $activeWorkers collection -->
                        <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-danger">Unassign</button>
        </form>
    </div>

    <div class="mt-5">
        <h3>Currently Assigned Manager</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Worker ID</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activeManagers as $worker)
                <tr>
                    <td>{{ $worker->name }}</td>
                    <td>{{ $worker->worker_id }}</td>
                    <td><a href="{{ route('workers.show', $worker->id) }}" class="btn btn-info btn-sm">Show</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($activeManagers->isEmpty())
            <p>No workers currently assigned.</p>
        @endif
    </div>
</div>
@endsection
