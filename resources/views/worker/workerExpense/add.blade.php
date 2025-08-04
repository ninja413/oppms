@extends('worker.layout')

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

    /* CSS for previewing image */
    #preview {
        width: 50%;
        height: 50%;
        margin-top: 10px;
    }
</style>

@if(session('fail'))
    <div class="alert alert-danger" role="alert">
        {{ session('fail') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success" role="alert">
        {{ session('success') }}
    </div>
@endif

<div class="container mt-5">
    <div class="background-image py-4 px-2" style="background-image: url('/images/oil_palm.jpg');">

        <h2 class="text-center mb-4">Add New Expenses</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="Form" action="{{ route('worker.workerExpenses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="expenses_title" class="form-label label-bold">TITLE:</label>
                        <input type="text" class="form-control input-bold" id="expenses_title" name="expenses_title" required>
                    </div>
                    <div class="mb-3">
                        <label for="expenses_description" class="form-label label-bold">DESCRIPTION:</label>
                        <input type="text" class="form-control input-bold" id="expenses_description" name="expenses_description" required>
                    </div>
                    <div class="mb-3">
                        <label for="expenses_category" class="form-label label-bold">CATEGORY:</label>
                        <div class="input-group">
                            <select class="form-control input-bold" id="expenses_category" name="expenses_category" required>
                                <option value="" disabled selected style="font-weight: bold; color: #999;">SELECT A CATEGORY🔻</option>
                                <option value="Weedling">Weedling</option>
                                <option value="Harvesting">Harvesting</option>
                                <option value="Fertilizing">Fertilizing</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="expenses_date" class="form-label label-bold">DATE:</label>
                        <input type="date" class="form-control input-bold" id="expenses_date" name="expenses_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="expenses_amount" class="form-label label-bold">AMOUNT:</label>
                        <input type="number" class="form-control input-bold" id="expenses_amount" name="expenses_amount" required step="0.01">
                    </div>
                    <div class="mb-3">
                        <label for="expenses_prove" class="form-label label-bold">PICTURE:</label>
                        <input type="file" class="form-control input-bold" id="expenses_prove" name="expenses_prove" accept="image/*" required onchange="previewImage(event)">
                        <!-- Image preview container -->
                        <div id="imagePreview"></div>
                    </div>
                    <input type="hidden" name="expenses_status" value="pending">
                    <div class="mb-3">
                        <label for="owner_id" class="form-label label-bold">CREATED BY:</label>
                        <input type="text" class="form-control input-bold" id="owner_id" name="owner_id" value="{{ Auth::user()->name }}" disabled>
                        <input type="hidden" name="worker_id" value="{{ Auth::id() }}">
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-lg mx-2 rounded-pill">ADD</button>
                        <a href="{{ route('worker.workerExpenses.index') }}" class="btn btn-danger btn-lg mx-2 rounded-pill">CANCEL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for previewing image -->
<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('imagePreview');
            output.innerHTML = '<img id="preview" src="' + reader.result + '" alt="Expense Proof">';
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

@endsection
