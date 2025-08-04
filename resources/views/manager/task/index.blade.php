@extends('manager.layout')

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
        padding: 0 15px;
        /* Add some padding to the sides */
    }

    .status-btn {
        border-radius: 20px;
        padding: 5px 20px;
        /* Adjust padding as needed */
        font-weight: bold;
        text-transform: uppercase;
    }

    .status-new {
        background-color: #1cf616;
        color: white;
    }

    .status-ongoing {
        background-color: #f6e422;
        color: black;
    }

    .status-overdue,
    .status-completed {
        background-color: #ef1515;
        color: white;
    }
</style>

<div class="container_data text-center">
    <h1>Task Management</h1>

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

    @if(isset($noTasks))
    <div class="alert alert-info" role="alert">
        {{ $noTasks }}
    </div>
    @endif

    <form action="{{ route('manager.tasks.destroyMultiple') }}" method="POST">
        @csrf
        @method('POST')

        <div class="text-end">
            <a href="{{ route('manager.tasks.selectPlantation') }}" class="btn mb-4 mt-4" style="background-color: #1cf616;"><strong>Add New Task</strong></a>
            <button type="submit" class="btn mb-4 mt-4" style="background-color: #ef1515;" onclick="return confirm('Are you sure you want to delete selected Tasks?')"><strong>Remove Tasks</strong></button>
        </div>

        <div class="row justify-content-end mb-3">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" id="searchInput" name="search" class="form-control" placeholder="Search...">

                    <button type="button" id="searchButton" class="btn btn-primary">Search</button>
                </div>
            </div>
        </div>

        @if(isset($tasks) && !$tasks->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color: #faefdd;">ID</th>
                    <th style="background-color: #faefdd;">TASK DESCRIPTION</th>
                    <th style="background-color: #faefdd;">CATEGORY</th>
                    <th style="background-color: #faefdd;">PLANTATION</th>
                    <th style="background-color: #faefdd;">AREA</th>
                    <th style="background-color: #faefdd;">HANDLE BY</th>
                    <th style="background-color: #faefdd;">STATUS</th>
                    <th style="background-color: #faefdd;">ACTION</th>
                    <th style="background-color: #faefdd;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                <tr>
                    <td>T{{ str_pad($task->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $task->task_description}}</td>
                    <td>{{ $task->task_category }}</td>
                    <td>{{ $task->plantation->plantation_name }}</td>
                    <td>{{ $task->task_area}}</td>
                    <td>{{ $task->worker->name }}</td>
                    
                    <td>
                        {{-- Buttons for different task statuses --}}
                        @if($task->task_status == 'New')
                        <span class="status-btn status-new">{{ $task->task_status }}</span>
                        @elseif($task->task_status == 'Ongoing')
                        <span class="status-btn status-ongoing">{{ $task->task_status }}</span>
                        @elseif($task->task_status == 'Overdue' || $task->task_status == 'Completed')
                        <span class="status-btn status-overdue">{{ $task->task_status }}</span>
                        @endif
                    </td>
                    <td>
                        {{-- Buttons for Edit and View --}}
                        <a href="{{ route('manager.tasks.edit', $task->id) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('manager.tasks.show', $task->id) }}" class="btn btn-warning">View</a>
                    </td>
                    <td>
                        {{-- Checkbox for Deletion --}}
                        <input type="checkbox" name="selectedTasks[]" value="{{ $task->id }}">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Add pagination links -->
        <div class="d-flex justify-content-center">
            {{ $tasks->links() }}
        </div>


        @else
        <div class="alert alert-info" role="alert">
            No Tasks found.
        </div>
        @endif

    </form>
</div>


<script>
    document.getElementById("searchButton").addEventListener("click", function(event) {
        var searchValue = document.getElementById("searchInput").value.trim();
        var currentRoute = window.location.pathname;

        if (searchValue !== "") {
            window.location.href = `${currentRoute}?search=${encodeURIComponent(searchValue)}`;
        } else {
            event.preventDefault(); // Prevent the form from submitting with an empty parameter
            window.location.href = currentRoute; // Stay on the current page or handle as needed
        }
    });
</script>


@endsection