@extends('manager.layout')

@section('content')
<div class="container">
    <!-- Success & Error Messages -->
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
    <h2>Workers List</h2>
    
    <a href="{{ route('workers.manager.create') }}" class="btn btn-primary">Add New Worker</a>

    <table class="table mt-3">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Role</th>
                <th>Worker ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sortedWorkers = $workers->sortByDesc('status');
            @endphp
            @forelse ($sortedWorkers as $worker)
                <tr>
                    <td>{{ $worker->name }}</td>
                    <td>{{ $worker->email ?? 'N/A' }}</td>
                    <td>{{ $worker->contact ?? 'N/A' }}</td>
                    <td>{{ ucfirst($worker->role) }}</td>
                    <td>{{ $worker->worker_id }}</td>
                    <td>
                        <a href="{{ route('workers.manager.show', $worker->id) }}" class="btn btn-sm btn-info">Show</a>
                        <a href="{{ route('workers.manager.edit', $worker->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @if ($worker->status)
                            <form action="{{ route('workers.manager.destroy', $worker->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to deactivate this worker?')">Deactivate</button>
                            </form>
                        @else
                        <form action="{{ route('workers.manager.activate', $worker->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Are you sure you want to activate this worker?')">Activate</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No workers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
