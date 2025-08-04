@extends('manager.layout')

@section('content')
<style>
    .background-image {
        position: relative;
        width: auto;
        opacity: 1.0;
        /* Adjust opacity as needed */
        background-size: 150%;
    }

    .label-bold {
        font-weight: bold;
    }
</style>

<div class="container mt-5 py-4 px-2">
    <div class="background-image py-4 px-2" style="background-image: url('/images/oil_palm.jpg');">

        <h2 class="text-center mb-4">Edit Task</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="container">
                    <form id="mapForm" action="{{ route('manager.tasks.update', $task->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-4 ">
                            <label for="task_description" class="label-bold">TASK DESCRIPTION:</label>
                            <input type="text" class="form-control" id="task_description" name="task_description" value="{{ $task->task_description }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="task_category" class="form-label label-bold">CATEGORY:</label>
                            <div class="input-group">
                                <select class="form-control" id="task_category" name="task_category" required>
                                    <option value="" style="font-weight: bold; color: #999;">SELECT A CATEGORY🔻</option>
                                    <option value="Weedling" {{ $task->task_category === 'Weedling' ? 'selected' : '' }}>Weedling</option>
                                    <option value="Harvesting" {{ $task->task_category === 'Harvesting' ? 'selected' : '' }}>Harvesting</option>
                                    <option value="Fertilizing" {{ $task->task_category === 'Fertilizing' ? 'selected' : '' }}>Fertilizing</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="plantation_name" class="form-label label-bold">PLANTATION:</label>
                            <input type="text" class="form-control" id="plantation_name" name="plantation_name" value="{{ $plantation->plantation_name }}" disabled>
                        </div>

                        <div class="form-group label-bold mb-4">
                            <label for="task_area">AREA:</label>
                            <div class="input-group">
                                <select class="form-control" id="task_area" name="task_area" required>
                                    <option value="" style="font-weight: bold; color: #999;">SELECT AN AREA🔻</option>
                                    <option value="Alpha" {{ $task->task_area === 'Alpha' ? 'selected' : '' }}>Alpha</option>
                                    <option value="Bravo" {{ $task->task_area === 'Bravo' ? 'selected' : '' }}>Bravo</option>
                                    <option value="Charlie" {{ $task->task_area === 'Charlie' ? 'selected' : '' }}>Charlie</option>
                                    <option value="Delta" {{ $task->task_area === 'Delta' ? 'selected' : '' }}>Delta</option>
                                </select>
                            </div>
                        </div>
                        

                        <div class="form-group label-bold mb-4">
                            <label for="owner_id">HANDLE BY:</label>
                            <input type="text" class="form-control" id="owner_id" name="owner_id" value="{{ $task->worker->name }}" disabled>
                        </div>



                        <div class="form-group label-bold mb-4">
                            <label for="task_dueDate">DUE DATE:</label>
                            <input type="datetime-local" class="form-control" id="task_dueDate" name="task_dueDate" value="{{ date('Y-m-d\TH:i', strtotime($task->task_dueDate)) }}" required>
                        </div>


                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary btn-lg mx-2 rounded-pill">EDIT</button>
                            <a href="{{ route('manager.tasks.index') }}" class="btn btn-danger btn-lg mx-2 rounded-pill">CANCEL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection