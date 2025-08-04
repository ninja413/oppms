@extends('user.layout')
@section('content')

@if ($errors->any())
<div>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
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

        <h2 class="text-center mb-4">Add New Task</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="Form" action="{{ route('tasks.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="start_long" id="start_long" value="">
                    <input type="hidden" name="start_lat" id="start_lat" value="">
                    <input type="hidden" name="end_long" id="end_long" value="">
                    <input type="hidden" name="end_lat" id="end_lat" value="">
                    <div class="mb-3">
                        <label for="task_description" class="form-label label-bold">TASK DESCRIPTION:</label>
                        <input type="text" class="form-control" id="task_description" name="task_description" required>
                    </div>
                    <div class="mb-3">
                        <label for="task_category" class="form-label label-bold">CATEGORY:</label>
                        <div class="input-group">
                            <select class="form-control" id="task_category" name="task_category" required>
                                <option value="" disabled selected style="font-weight: bold; color: #999;">SELECT A CATEGORY🔻</option>
                                <option value="Weedling">Weedling</option>
                                <option value="Harvesting">Harvesting</option>
                                <option value="Fertilizing">Fertilizing</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="plantation_name">PLANTATION:</label>
                        <input type="text" class="form-control" id="plantation_name" name="plantation_name" value="{{ $plantation->plantation_name }}" disabled>
                    </div>


                    <div class="mb-3">
                        <label for="task_area" class="form-label label-bold">AREA:</label>
                        <div class="input-group">
                            <select class="form-control" id="task_area" name="task_area" required>
                                <option value="" disabled selected style="font-weight: bold; color: #999;">SELECT AN AREA🔻</option>
                                <option value="Alpha">Alpha</option>
                                <option value="Bravo">Bravo</option>
                                <option value="Charlie">Charlie</option>
                                <option value="Delta">Delta</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="owner_id" class="form-label label-bold">HANDLE BY:</label>
                        <div class="input-group">
                            <select class="form-control" id="owner_id" name="worker_id" required>
                                <option value="" disabled selected style="font-weight: bold; color: #999;">SELECT A STAFF🔻</option>
                                @foreach ($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="task_dueDate" class="form-label label-bold">DUE DATE:</label>
                        <input type="datetime-local" class="form-control" id="task_dueDate" name="task_dueDate" required>
                    </div>
                    <div class="mb-3 ">
                        <label for="task_status" class="form-label label-bold">STATUS:</label>
                        <div class="d-flex justify-content-center">
                            <div class="btn-group mx-3" role="group">
                                <input type="radio" class="btn-check" name="task_status" id="newStatus" value="New" autocomplete="off" required>
                                <label class="btn btn-success rounded-pill fw-bold" style="background: #1cf616; width: 8em; color: black;" for="newStatus">NEW</label>
                            </div>

                            <div class="btn-group mx-3" role="group label-bold">
                                <input type="radio" class="btn-check" name="task_status" id="ongoingStatus" value="Ongoing" autocomplete="off" required>
                                <label class="btn btn-warning rounded-pill fw-bold" style="width: 8em;" for="ongoingStatus">ONGOING</label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="plantation_id" value="{{ $plantation->id }}">

                    <style>
                        .btn-check:checked+.btn {
                            background-color: #f8f8ff !important;
                            border-color: #343a40 !important;
                        }
                    </style>

                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-lg mx-2 rounded-pill">ADD</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-danger btn-lg mx-2 rounded-pill">CANCEL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


@endsection