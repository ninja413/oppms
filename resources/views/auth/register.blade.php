@extends('layout')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-6">
                <main class="form-signin w-100 m-auto">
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

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <img class="mb-4" src="{{ asset('images/oil palm.png') }}" alt="" width="72" height="57">
                        <h1 class="h3 mb-3 fw-normal">Please sign up</h1>
                    
                        <div class="form-group mb-3">
                            <label for="floatingName">Name</label>
                            <input type="text" class="form-control" id="floatingName" name="name" placeholder="Name" value="{{ old('name') }}" required autofocus>
                            <span class="text-danger">@error('name') {{$message}} @enderror</span>
                        </div>
                        <div class="form-group mb-3"> 
                            <label for="floatingEmail">Email address</label>
                            <input type="email" class="form-control" id="floatingEmail" name="email" placeholder="name@example.com" value="{{ old('email') }}" >
                            <span class="text-danger">@error('email') {{$message}} @enderror</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="floatingEmail">Contact Number</label>
                            <input type="tel" class="form-control" id="floatingContact" name="contact" placeholder="0161234567" value="{{ old('contact') }}">
                            <span class="text-danger">@error('contact') {{$message}} @enderror</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="floatingPassword">Password</label>
                            <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password" >
                        </div>
                        <div class="form-group mb-3">
                            <label for="floatingConfirmPassword">Confirm Password</label>
                            <input type="password" class="form-control" id="floatingConfirmPassword" name="password_confirmation" placeholder="Confirm Password">
                            <span class="text-danger">@error('password') {{$message}} @enderror</span>
                        </div>
                    
                        <button class="btn btn-primary w-100 py-2" type="submit">Sign up</button>
                    </form>            
                </main>
            </div>
        </div>
            
        
    </div>
</div>
@endsection