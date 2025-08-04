@extends('user.layout')
@section('content')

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
@if ($workers->isEmpty())
<div class="alert alert-danger" role="alert">
    No workers available. Please add workers first.
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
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
        background-size: 150%;
    }

    .label-bold {
        font-weight: bold;
    }

    #preview {
        width: 50%;
        height: 50%;
        margin-top: 10px;
    }
</style>

<div class="container mt-5">
    <div class="background-image py-4 px-2" style="background-image: url('/images/oil_palm.jpg');">
        <h2 class="text-center mb-4">Add New Expenses</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form id="Form" action="{{ route('cashFlows.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="cashFlow_title" class="form-label label-bold">TITLE:</label>
                        <input type="text" class="form-control input-bold" id="cashFlow_title" name="cashFlow_title" required>
                    </div>
                    <div class="mb-3">
                        <label for="cashFlow_description" class="form-label label-bold">DESCRIPTION:</label>
                        <input type="text" class="form-control input-bold" id="cashFlow_description" name="cashFlow_description" required>
                    </div>
                    <div class="mb-3">
                        <label for="cashFlow_category" class="form-label label-bold">CATEGORY:</label>
                        <select class="form-control input-bold" id="cashFlow_category" name="cashFlow_category" required>
                            <option value="" disabled selected>Select a Category 🔻</option>
                            <option value="Weedling">Weedling</option>
                            <option value="Harvesting">Harvesting</option>
                            <option value="Fertilizing">Fertilizing</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="cashFlow_date" class="form-label label-bold">DATE:</label>
                        <input type="date" class="form-control input-bold" id="cashFlow_date" name="cashFlow_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="cashFlow_amount" class="form-label label-bold">AMOUNT:</label>
                        <input type="number" class="form-control input-bold" id="cashFlow_amount" name="cashFlow_amount" required step="0.01">
                    </div>
                    <div class="mb-3">
                        <label for="cashFlow_prove" class="form-label label-bold">RECEIPT:</label>
                        <input type="file" class="form-control" id="cashFlow_prove" name="cashFlow_prove" accept="image/*" required onchange="previewImage(event)">
                        <div id="imagePreview"></div>
                    </div>
                    <div class="mb-3">
                        <label for="worker_id" class="form-label label-bold">WORKER:</label>
                        <select class="form-control" id="worker_id" name="worker_id" required>
                            <option value="">Select a Worker 🔻</option>
                            @foreach ($workers as $worker)
                            <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="mb-3">
                        <label for="owner_id" class="form-label label-bold">CREATED BY:</label>
                        <input type="text" class="form-control input-bold" id="owner_id" name="owner_id" value="{{ Auth::user()->name }}" disabled>
                        <input type="hidden" name="owner_id_hidden" value="{{ Auth::id() }}">
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary btn-lg mx-2 rounded-pill">ADD</button>
                        <a href="{{ route('cashFlows.index') }}" class="btn btn-danger btn-lg mx-2 rounded-pill">CANCEL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('imagePreview');
            output.innerHTML = '<img id="preview" src="' + reader.result + '" alt="CashFlow Proof">';
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection