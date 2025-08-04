{{-- Extend from your main layout --}}
@extends('layout')

{{-- Content Section --}}
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Display success message if session has 'success' --}}
            @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
            @endif

            {{-- Display failure message if session has 'fail' --}}
            @if(session('fail'))
            <div class="alert alert-danger" role="alert">
                {{ session('fail') }}
            </div>
            @endif

            {{-- Show errors from validation --}}
            @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif
            
            <div class="card">
                <div class="card-header">Subscription Payment</div>
                <div class="card-body">
                    <p>Pay for your subscription to continue access.</p>
                    <form action="{{ route('payment.process') }}" method="post" id="payment-form">
                        @csrf

                        {{-- Email and contact input fields --}}
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>

                        {{-- Subscription Plan Selection --}}
                        <div class="form-group">
                            <label for="plan">Select Subscription Plan:</label>
                            <select class="form-control" id="plan" name="plan">
                                <option value="basic">Basic - RM 1 - 30 days</option>
                                {{-- Add more options here if needed --}}
                            </select>
                        </div>
                        <br>
                        <button class="btn btn-primary btn-block" type="submit">Go to Payment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
