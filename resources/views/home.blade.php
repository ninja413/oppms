@extends('layout')

@section('content')
<div class="px-4 py-5 my-5 text-center">
    <img class="d-block mx-auto mb-4" src="{{ asset('images/oil palm.png') }}" alt="" width="72" height="57">
    <h1 class="display-5 fw-bold text-body-emphasis">Oil Palm Plantation Management System</h1>
    <div class="col-lg-6 mx-auto">
      <p class="lead mb-4">Manage your oil palm plantation efficiently with our comprehensive system. Take advantage of our advanced tools to track plantation performance, manage workers, and ensure the health of your crops.</p>
      <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
      </div>
    </div>
</div>

<section class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <h2 class="h4">Real-time Data Monitoring</h2>
            <p>Monitor plantation conditions in real-time with our state-of-the-art sensors and data analysis tools. Make informed decisions based on up-to-date information on soil moisture, weather conditions, and crop health.</p>
        </div>
        <div class="col-md-4">
            <h2 class="h4">Worker Management</h2>
            <p>Streamline your workforce management with tools designed for scheduling, task assignment, and performance tracking. Ensure that every task is carried out efficiently and on time.</p>
        </div>
        <div class="col-md-4">
            <h2 class="h4">Sustainability Practices</h2>
            <p>Adopt sustainable farming practices with guidance from our experts. Our system helps you implement strategies that maximize yield while minimizing environmental impact.</p>
        </div>
    </div>
</section>

@endsection
