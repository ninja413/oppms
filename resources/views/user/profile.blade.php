@extends('user.layout')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Edit Profile</h1>

    {{-- Display validation errors --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Display current profile picture if exists --}}
    @if(Auth::user()->profile_picture)
    <div class="mb-3 text-center">
        <img src="{{ asset(Auth::user()->profile_picture) }}" alt="Profile Picture" class="img-thumbnail" style="width: 150px; height:150px;">
    </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf
        @method('PATCH')
        <div class="row mb-3">
            <label for="name" class="col-md-4 col-lg-3 col-form-label">Name:</label>
            <div class="col-md-8 col-lg-9">
                <input type="text" class="form-control" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" required>
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <label for="email" class="col-md-4 col-lg-3 col-form-label">Email:</label>
            <div class="col-md-8 col-lg-9">
                <input type="email" class="form-control" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <label for="contact" class="col-md-4 col-lg-3 col-form-label">Contact:</label>
            <div class="col-md-8 col-lg-9">
                <input type="text" class="form-control" name="contact" id="contact" value="{{ old('contact', Auth::user()->contact) }}">
                @error('contact')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <label for="profile_picture" class="col-md-4 col-lg-3 col-form-label">Profile Picture:</label>
            <div class="col-md-8 col-lg-9">
                <input type="file" class="form-control" name="profile_picture" id="profile_picture">
                @error('profile_picture')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Password change section --}}
        <h2 class="mt-5 mb-4">Change Password</h2>
        
        <div class="row mb-3">
            <label for="password" class="col-md-4 col-lg-3 col-form-label">New Password:</label>
            <div class="col-md-8 col-lg-9">
                <input type="password" class="form-control" name="password" id="password">
                <small class="text-muted">Leave blank to keep current password.</small>
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <label for="password_confirmation" class="col-md-4 col-lg-3 col-form-label">Confirm New Password:</label>
            <div class="col-md-8 col-lg-9">
                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation">
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </div>
    </form>
</div>
@endsection
