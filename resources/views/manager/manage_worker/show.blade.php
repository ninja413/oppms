@extends('manager.layout')



@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            Worker Details
        </div>
        <div class="card-body">
            <h5 class="card-title">{{ $worker->name }}</h5>
            <p class="card-text">
                <strong>Email:</strong> {{ $worker->email ?? 'N/A' }}<br>
                <strong>Contact:</strong> {{ $worker->contact ?? 'N/A' }}<br>
                <strong>Role:</strong> {{ ucfirst($worker->role) }}<br>
                <strong>Worker ID:</strong> {{ $worker->worker_id }}<br>
            </p>
            @if ($worker->profile_picture)
                <div class="mb-3">
                    <img src="{{ asset($worker->profile_picture) }}" alt="Profile Picture" class="img-thumbnail">
                </div>
            @endif
            <a href="{{ route('workers.index') }}" class="btn btn-primary">Back to List</a>
        </div>
    </div>
</div>
@endsection
