{{-- resources/views/problem/partials/tasksTableBody.blade.php --}}
@if($plantation->problemTasks->isEmpty())
<tr>
    <td colspan="6">No problem tasks found for this plantation.</td>
</tr>
@else
@foreach ($plantation->problemTasks as $task)
<tr>
    <td>{{ $task->important == 1 ? 'Important' : ($task->important == 2 ? 'Less Important' : 'Unimportant') }}</td>
    <td>{{ $task->status == 1 ? 'Pending' : ($task->status == 2 ? 'Ongoing' : ($task->status == 3 ? 'Finished' : ($task->status == 4 ? 'Rejected' : 'Complete'))) }}</td>
    <td>{{ $task->name }}</td>
    <td>{{ $task->problemCategory->name ?? 'N/A' }}</td>
    
    <td>{{ $task->start_date->format('Y-m-d') }}</td>
    <td>{{ $task->workers->count() }}</td>
    <td>
        <a href="{{ route('problem.manager.view', ['plantation' => $plantation->id, 'problemTask' => $task->id]) }}" class="btn btn-success btn-sm">View</a>
        <a href="{{ route('problem.manager.edit', ['plantation' => $plantation->id, 'problemTask' => $task->id]) }}" class="btn btn-primary btn-sm">Edit</a>
        <form action="{{ route('problem.manager.destroy', ['plantation' => $plantation->id, 'problemTask' => $task->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
    <td>
        <a href="{{ route('problemTasks.manager.assignWorkers', ['problemTaskId' => $task->id]) }}" class="btn btn-warning btn-sm">Assign Worker</a>
        @if($task->status == 1) {{-- When status is Pending --}}
            <form action="{{ route('problemTasks.manager.approve', $task->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success btn-sm me-1">Approve</button>
            </form>
            <form action="{{ route('problemTasks.manager.reject', $task->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm me-1">Reject</button>
            </form>
        @elseif($task->status == 2) {{-- When status is Ongoing or Completed --}}
            <form action="{{ route('problemTasks.manager.finish', $task->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-info btn-sm me-1">Finish</button>
            </form>
        @elseif($task->status == 5) {{-- When status is Completed --}}
            <form action="{{ route('problemTasks.manager.approve', $task->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm me-1">Haven't Finish</button>
            </form>
            <form action="{{ route('problemTasks.manager.finish', $task->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-info btn-sm me-1">Finish</button>
            </form>
            <p>DIKC</p>
        @endif
    </td>
</tr>
@endforeach
@endif
