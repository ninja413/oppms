@extends('layout')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-6">
                <main class="form-signin w-100 m-auto">
                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        {{$errors->first()}}
                    </div>
                @endif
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
                    <form method="POST" action="{{ route('worker.login.submit') }}">
                        @csrf
                        <img class="mb-4" src="{{ asset('images/oil palm.png') }}" alt="" width="72" height="57">
                        <h1 class="h3 mb-3 fw-normal">Worker Sign In</h1>
                    
                        <div class="form-group">
                            <label for="worker_id">Worker ID</label>
                            <input type="text" name="worker_id" class="form-control" id="worker_id" placeholder="Worker ID" value="{{ old('worker_id') }}" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                        </div>

                        <div class="form-check text-start my-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">
                            Remember me
                            </label>
                        </div>
                        <button class="btn btn-lg btn-primary w-100" type="submit">Sign in</button>
                    </form>
                </main>
            </div>
        </div>
    </div>
</div>
@endsection