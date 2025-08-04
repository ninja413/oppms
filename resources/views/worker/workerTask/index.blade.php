@extends('worker.layout')
@section('content')
<style>
    /* CSS for background image with opacity */
    .container_data {
        background-image: url('/images/oil_palm.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;

        width: 90%;
        /* Set width to 90% of the viewport width */
        margin: auto;
        /* Center the container horizontally */
        padding: 10px 15px;
        /* Add some padding to the sides */
    }

    .background-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0);
        /* Adjust the last value (0.5) to change the opacity */
    }

    /* Custom button colors */
    .btn-new {
        background-color: #1cf616;
        color: white;
    }

    .btn-ongoing {
        background-color: #f6e422;
        color: black;
    }

    .btn-completed,
    .btn-overdue {
        background-color: #ef1515;
        color: white;
    }


    /* Set button styles */
    .status-btn {
        border-radius: 20px;
        padding: 3px 15px;
        /* Adjust padding as needed */
        font-weight: bold;
        text-transform: uppercase;
    }
</style>

<div class="container_data text-center mb-5">
    <h1>Worker Task Management</h1>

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

    @if(isset($noWorkerTasks))
    <div class="alert alert-info" role="alert">
        {{ $noWorkerTasks }}
    </div>
    @else
    <div class="mb-3 my-5">
        @if(isset($tasks) && !$tasks->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color: #faefdd;">ID</th>
                    <th style="background-color: #faefdd;">TASK DESCRIPTION</th>
                    <th style="background-color: #faefdd;">CATEGORY</th>
                    <th style="background-color: #faefdd;">HANDLE BY</th>
                    <th style="background-color: #faefdd;">AREA</th>
                    <th style="background-color: #faefdd;">STATUS</th>
                    <th style="background-color: #faefdd;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $workerTask)
                <tr>
                    <td>T{{ str_pad($workerTask->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $workerTask->task_description }}</td>
                    <td>{{ $workerTask->task_category }}</td>
                    <td>{{ ($workerTask->worker)->name }}</td>
                    <td>{{ $workerTask->task_area }}</td>
                    <td>
                        <!-- Status represented as button -->
                        @if($workerTask->task_status === 'New')
                        <button class="status-btn btn-new">{{ $workerTask->task_status }}</button>
                        @elseif($workerTask->task_status === 'Ongoing')
                        <button class="status-btn btn-ongoing">{{ $workerTask->task_status }}</button>
                        @else
                        <button class="status-btn btn-overdue">{{ $workerTask->task_status }}</button>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('worker.workerTasks.show', $workerTask->id) }}" class="btn btn-warning">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info" role="alert">
            No Worker Tasks found.
        </div>
        @endif
    </div>
    @endif
</div>
@endsection