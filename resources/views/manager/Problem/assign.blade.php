@extends('manager.layout')

@section('content')
<div class="container mt-5">
    
    <div class="mb-3">
        <a href="{{ route('problem.manager.show', ['plantation' => $problemTask->plantation_id]) }}" class="btn btn-secondary mb-3">Back to Problems</a>
    </div>

    
    
    <h1 class="mb-4">Assign Workers to Problem Task: {{ $problemTask->name }}</h1>
    
    
    <p>Assigned Workers: {{ $problemTask->workers->count() }}</p>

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

    <form action="{{ route('problemTasks.manager.assignWorkers', $problemTask->id) }}" method="POST" class="mb-3">
        @csrf
        <div class="form-group">
            <label for="workers">Select Workers: (Pressing ctrl to select multiple user)</label>
            <select id="workers" name="worker_ids[]" multiple class="form-control">
                @foreach ($workers as $worker)
                    <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Assign Workers</button>
    </form>

    @foreach ($problemTask->workers as $worker)
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span>{{ $worker->name }}</span>
            <form action="{{ route('problemTasks.manager.unassignWorker', ['problemTaskId' => $problemTask->id, 'workerId' => $worker->id]) }}" method="POST">
                @csrf
                @method('POST')
                <button type="submit" class="btn btn-danger btn-sm">Unassign</button>
            </form>
        </div>
    @endforeach
</div>
@endsection