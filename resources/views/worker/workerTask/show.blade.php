@extends('worker.layout')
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

    #preview {
        width: 50%;
        height: 50%;
        margin-top: 10px;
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
        color: white;
        font-weight: bold;
    }

    /* Custom status colors */
    .status-new {
        background-color: green;
    }

    .status-ongoing {
        background-color: yellow;
    }

    .status-overdue,
    .status-completed {
        background-color: red;
    }

    /* Style for map */
    #map {
        width: 100%;
        height: 250px;
        margin-top: 20px;
    }
</style>

<div class="container p-4 mt-5" style="width: 50%;">
    <div class="background-image py-4 px-2" src="{{asset('/images/oil_palm.jpg')}}">
        <h1 class="text-center">Task Details</h1>
        <div class="card mx-auto mt-4 text-center" style="width: 24rem;">
            <div class="card-body">
                <p class="card-title text-center "><strong>TASK DESCRIPTION:</strong> {{ $task->task_description }}</p>
                <p class="card-text text-center "><strong>CATEGORY:</strong> {{ $task->task_category }}</p>
                <p class="card-text text-center "><strong>HANDLE BY:</strong> {{ ($task->worker)->name }}</p>
                <p class="card-text text-center "><strong>AREA:</strong> {{ $task->task_area }}</p>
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
                </div>
                <p class="card-text text-center "><strong>DUE DATE:</strong> {{ $task->task_dueDate }}</p>
                @if($task->task_picture)
                <div class="text-center ">
                    <p><strong>PICTURE:</strong></p>
                    <img src="{{ asset('storage/' . $task->task_picture) }}" alt="Task Picture" class="task-picture">
                </div>
                @endif

                <!-- Display the map -->
                <p><strong>ROUTE:</strong></p>
                <div id="map"></div>


                @if($task->task_status === 'Ongoing')
                <form action="{{ route('worker.workerTasks.end', $task->id) }}" method="post" enctype="multipart/form-data" id="endTaskForm">

                    @csrf
                    <div class="mb-3 text-center">
                        <label for="task_picture" class="form-label">Upload Picture:</label>
                        <div class="d-flex align-items-center justify-content-center">
                            <input type="file" class="form-control" id="task_picture" name="task_picture" accept="image/*" required onchange="previewImage(event)">
                            <div id="imagePreview" class="mt-4"></div>
                        </div>
                        <a href="{{ route('worker.workerTasks.index') }}" class="btn btn-primary mt-3">BACK</a>
                        <button type="submit" class="btn btn-danger ml-2 mt-3" id="endTaskBtn">End Task</button>
                    </div>
                </form>
                @elseif($task->task_status === 'New')
                <form action="{{ route('worker.workerTasks.start', $task->id) }}" method="post" id="startTaskForm">
                    @csrf
                    <div class="mb-3 text-center">

                        <button type="submit" class="btn btn-success ml-2 mt-3" id="startTaskBtn">Start Task</button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>


<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('imagePreview');
            output.innerHTML = '<img id="preview" src="' + reader.result + '" alt="Task Picture">';
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function initMap() {
        var startPoint = null;
        var endPoint = null;

        // Check and set the starting point
        if ('{{ $task->start_lat }}' && '{{ $task->start_long }}') {
            startPoint = {
                lat: parseFloat('{{ $task->start_lat }}'),
                lng: parseFloat('{{ $task->start_long }}')
            };
        }

        // Check and set the endpoint
        if ('{{ $task->end_lat }}' && '{{ $task->end_long }}') {
            endPoint = {
                lat: parseFloat('{{ $task->end_lat }}'),
                lng: parseFloat('{{ $task->end_long }}')
            };
        }

        // Map options
        var mapOptions = {
            zoom: 12,
            center: startPoint || endPoint, // Center the map on any available point
            mapTypeId: google.maps.MapTypeId.ROADMAP
        };

        // Initialize the map with options
        var map = new google.maps.Map(document.getElementById('map'), mapOptions);

        // Place start marker if startPoint exists
        if (startPoint) {
            new google.maps.Marker({
                position: startPoint,
                map: map,
                label: 'Start',
                icon: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png'
            });
        }

        // Place end marker if endPoint exists
        if (endPoint) {
            new google.maps.Marker({
                position: endPoint,
                map: map,
                label: 'End',
                icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
            });
        }
    }



    document.addEventListener('DOMContentLoaded', function() {
        document.body.addEventListener('submit', function(event) {
            const form = event.target;
            if (form.id === 'startTaskForm' || form.id === 'endTaskForm') {
                event.preventDefault();
                navigator.geolocation.getCurrentPosition(function(position) {
                    addLocationToForm(form, position.coords.latitude, position.coords.longitude, form.id === 'startTaskForm' ? 'start' : 'end');
                }, function(error) {
                    alert('Error getting location: ' + error.message);
                });
            }
        });
    });



    function addLocationToForm(form, lat, long, prefix) {
        const latInput = document.createElement('input');
        latInput.type = 'hidden';
        latInput.name = prefix + '_lat';
        latInput.value = lat;

        const longInput = document.createElement('input');
        longInput.type = 'hidden';
        longInput.name = prefix + '_long';
        longInput.value = long;

        form.appendChild(latInput);
        form.appendChild(longInput);
        form.submit();
    }
</script>

<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBQhH7-ulcfWnzqnumMAbkoi942_oNT5_o&callback=initMap"></script>


@endsection