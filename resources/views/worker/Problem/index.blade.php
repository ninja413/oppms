@extends('worker.layout')

@section('content')
<div class="container">
    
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
    <h1 class="mb-4">Plantation Problems</h1>

    @if(isset($plantations) && !$plantations->isEmpty())
        @foreach ($plantations as $plantation)
        <div class="card mb-3">
            <div class="card-header">
                Plantation: {{ $plantation->plantation_name }}
            </div>
            <div class="card-body">
                <h5 class="card-title">Problem Overview</h5>
                <p class="card-text">
                    Important (Ongoing): {{ $plantation->importantCount }}<br>
                    Less Important (Ongoing): {{ $plantation->lessImportantCount }}<br>
                    Unimportant (Ongoing): {{ $plantation->unimportantCount }}
                </p>
                <a href="{{ route('problem.worker.show', ['plantationId' => $plantation->id]) }}" class="btn btn-warning">View Problems</a>
            </div>
        </div>
        @endforeach
    @else
        <div class="alert alert-info">
            No plantations available.
        </div>
    @endif
</div>
@endsection
