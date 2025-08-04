@extends('worker.layout') {{-- Ensure you are extending the correct layout --}}

@section('content')
<div class="container">
    <br>
    <h1>Assigned Tasks of {{ $plantation->plantation_name }}</h1>
    
    <br>
    <a href="{{ route('problem.worker.create', $plantation->id) }}" class="btn btn-primary mb-3">Create New Problem</a>
    <br>
    <br>
    @forelse ($worker->problemTasks as $task)
        <div class="card mb-3">
            <div class="card-header">
                {{ $task->name }}
                @if($task->important == 1)
                    <span class="text-danger">(!)</span> {{-- Displaying an exclamation mark for important tasks --}}
                    <span class="text-danger">(!)</span>
                    <span class="text-danger">(!)</span>
                @endif
                @if($task->important == 2)
                    <span class="text-danger">(!)</span> {{-- Displaying an exclamation mark for important tasks --}}
                    <span class="text-danger">(!)</span>
                @endif
                @if($task->important == 3)
                    <span class="text-danger">(!)</span> {{-- Displaying an exclamation mark for important tasks --}}
                @endif
            </div>
            <div class="card-body">
                <h5 class="card-title">Details</h5>
                <p class="card-text">{{ $task->description }}</p>
                <p><strong>Start Date:</strong> {{ $task->start_date->format('M d, Y') }}</p> {{-- Format the start date --}}
                <a href="{{ route('problem.worker.view', ['plantationId' => $plantation, 'problemTaskId' => $task]) }}" class="btn btn-info">View</a>


                <form action="{{ route('problemTasks.worker.complete', $task->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning">Complete</button>
                </form>
            </div>
        </div>
    @empty
        <p>No tasks are currently assigned to you for this plantation.</p>
    @endforelse
</div>
@endsection
