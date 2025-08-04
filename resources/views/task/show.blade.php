@extends('user.layout')
@section('content')

<style>
    .background-image {
        position: relative;
        width: auto;
        opacity: 1.0;
        /* Adjust opacity as needed */
        background-size: cover;
        background-repeat: no-repeat;

    }

    .task-picture {
        max-width: 50%;
        height: 50%;
    }

    /* Styling for status container */
    .status-container {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 5px;
        font-weight: bold;
    }

    /* Custom status colors */
    .status-new {
        background-color: green;
        color: white;
    }

    .status-ongoing {
        background-color: yellow;
        color: black;
    }

    .status-overdue,
    .status-completed {
        background-color: red;
        color: white;
    }

    /* Style for map */
    #map {
        width: 100%;
        height: 250px;
        margin-top: 20px;
    }
</style>

<div class="container p-4 mt-5" style="width: 50%;">
    <div class="background-image py-4 px-2" style="background-image: url('/images/oil_palm.jpg');">

        <h1 class="text-center">Task Details</h1>

        <div class="card mx-auto mt-4" style="width: 24rem;">
            <div class="card-body">
                <p class="card-title text-center "><strong>TASK DESCRIPTION:</strong> {{ $task->task_description }}</p>
                <p class="card-text text-center "><strong>CATEGORY:</strong> {{ $task->task_category }}</p>
                <p class="card-text text-center "><strong>PLANTATION:</strong> {{ $task->plantation->plantation_name }}</p>
                <p class="card-text text-center "><strong>AREA:</strong> {{ $task->task_area }}</p>
                <p class="card-text text-center "><strong>HANDLE BY:</strong> {{ $task->worker->name }}</p>
                <p class="card-text text-center "><strong>STARTED DATE:</strong> {{ $task->task_startDate }}</p>
                <p class="card-text text-center "><strong>DUE DATE:</strong> {{ $task->task_dueDate }}</p>
                <p class="card-text text-center "><strong>STATUS:</strong></p>
                <div class="text-center mb-2">
                    <div class="status-container 
                        @if($task->task_status === 'New')
                            status-new
                        @elseif($task->task_status === 'Ongoing')
                            status-ongoing
                        @elseif($task->task_status === 'Overdue' || $task->task_status === 'Completed')
                            status-overdue
                        @endif">
                        {{ $task->task_status }}
                    </div>
                    @if($task->task_picture)
                    <div class="text-center ">
                        <p><strong>PICTURE:</strong></p>
                        <img src="{{ asset('storage/' . $task->task_picture) }}" alt="Task Picture" class="task-picture">
                    </div>
                    @endif

                    
                </div>
                <p class="card-text text-center "><strong>ROUTE:</strong></p>
                <!-- Display the map -->
                <div id="map"></div>
            </div>

            <div class="mt-3 text-center">
                <a href="{{ route('tasks.index') }}" class="btn btn-primary ml-5 my-3">BACK</a>

                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this Task?')">DELETE</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function initMap() {
    var startPoint = null;
    var endPoint = null;

    if ('{{ $task->start_lat }}' && '{{ $task->start_long }}') {
        startPoint = {
            lat: parseFloat('{{ $task->start_lat }}'),
            lng: parseFloat('{{ $task->start_long }}')
        };
    }

    if ('{{ $task->end_lat }}' && '{{ $task->end_long }}') {
        endPoint = {
            lat: parseFloat('{{ $task->end_lat }}'),
            lng: parseFloat('{{ $task->end_long }}')
        };
    }

    var mapOptions = {
        zoom: 12,
        center: startPoint || endPoint,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    };

    var map = new google.maps.Map(document.getElementById('map'), mapOptions);

    if (startPoint) {
        new google.maps.Marker({
            position: startPoint,
            map: map,
            label: 'Start',
            icon: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png'
        });
    }

    if (endPoint) {
        new google.maps.Marker({
            position: endPoint,
            map: map,
            label: 'End',
            icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
        });
    }
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBQhH7-ulcfWnzqnumMAbkoi942_oNT5_o&callback=initMap"></script>


@endsection