@extends('layout')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-6">
                <main class="form-signin w-100 m-auto">
                @if($errors->any())
                    <div class="alert alert-danger", role="alert">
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
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <img class="mb-4" src="{{ asset('images/oil palm.png') }}" alt="logo" width="72" height="57">
                        <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
                    
                        <div class="form-group">
                            <label for="floatingInput">Email address</label>
                            <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" value="{{ old('email') }}">
                        </div>
                        <div class="form-group">
                            <label for="floatingPassword">Password</label>
                            <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password">
                        </div>

                        <div class="form-check text-start my-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">
                            Remember me
                            </label>
                        </div>
                        <button class="btn btn-primary w-100 py-2 mt-3" type="submit">Sign in</button>
                    </form>
                </main>
            </div>
        </div>
    </div>
</div>
@endsection