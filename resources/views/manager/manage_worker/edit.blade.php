@extends('manager.layout')

@section('content')
<div class="container">
    <h2>Edit Worker</h2>
    <form action="{{ route('workers.update', $worker->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Spoofing PUT method -->
        <div class="mb-3">
            <label for="worker_id" class="form-label">Worker ID:</label>
            <input type="text" class="form-control" id="worker_id" name="worker_id" value="{{ $worker->worker_id }}" required>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Name:</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $worker->name }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email: (Can be BLANK)</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ $worker->email }}">
        </div>
        <div class="mb-3">
            <label for="contact" class="form-label">Contact: (Can be BLANK)</label>
            <input type="text" class="form-control" id="contact" name="contact" value="{{ $worker->contact }}">
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Role:</label>
            <select class="form-control" id="role" name="role">
                <option value="manager" {{ $worker->role == 'manager' ? 'selected' : '' }}>Manager</option>
                <option value="worker" {{ $worker->role == 'worker' ? 'selected' : '' }}>Worker</option>
            </select>
        </div>
        
        <div class="mb-3">
            <label for="profile_picture" class="form-label">Profile Picture:</label>
            @if($worker->profile_picture)
                <img src="{{ asset($worker->profile_picture) }}" alt="Profile Picture" style="width: 100px; height: 100px; border-radius: 50%; margin-top: 10px;">
            @endif
            <p>{{$worker->profile_picture}}</p>
            <input type="file" class="form-control" id="profile_picture" name="profile_picture">
            
        </div>

        <br><hr><br>

        <div class="mb-3">
            <label for="password" class="form-label">New Password: (optional)</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password">
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm New Password:</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
        </div>
        <button type="submit" class="btn btn-primary">Update Worker</button>
    </form>
</div>
@endsection
