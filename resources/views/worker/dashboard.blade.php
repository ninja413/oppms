@extends('worker.layout')

@section('content')
<div class="px-4 py-5 my-5 text-center">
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

  <div class="col-lg-6 mx-auto">
    <h1>Dashboard</h1>
    <p>Welcome to your dashboard, {{ Auth::guard('worker')->user()->name }}!</p>
    <p>Owner's Subscription Days Left: {{ Auth::guard('worker')->user()->owner->subscription_days_left }}</p>
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
    </div>
  </div>
</div>
@endsection