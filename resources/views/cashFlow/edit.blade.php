@extends('user.layout')
@section('content')
<style>
    .background-image {
        position: relative;
        width: auto;
        opacity: 1.0;
        /* Adjust opacity as needed */
        background-size: 150%;
    }
</style>

<div class="container mt-5">
    <div class="background-image py-4 px-2" style="background-image: url('/images/oil_palm.jpg');">
        <h2 class="text-center mb-4">Edit Expenses</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="container">
                    <form id="mapForm" action="{{ route('cashFlows.update', $cashFlow->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Each input now includes the existing value where applicable and maintains the same IDs and names -->
                        <div class="form-group mb-3">
                            <label for="cashFlow_title" class="fw-bold">TITLE:</label>
                            <input type="text" class="form-control" id="cashFlow_title" name="cashFlow_title" value="{{ $cashFlow->cashFlow_title }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="cashFlow_description" class="fw-bold">DESCRIPTION:</label>
                            <input type="text" class="form-control" id="cashFlow_description" name="cashFlow_description" value="{{ $cashFlow->cashFlow_description }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="cashFlow_category" class="fw-bold">CATEGORY:</label>
                            <select class="form-control" id="cashFlow_category" name="cashFlow_category" required>
                                <option value="Weedling" {{ $cashFlow->cashFlow_category == 'Weedling' ? 'selected' : '' }}>Weedling</option>
                                <option value="Harvesting" {{ $cashFlow->cashFlow_category == 'Harvesting' ? 'selected' : '' }}>Harvesting</option>
                                <option value="Fertilizing" {{ $cashFlow->cashFlow_category == 'Fertilizing' ? 'selected' : '' }}>Fertilizing</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="cashFlow_date" class="fw-bold">DATE:</label>
                            <input type="date" class="form-control" id="cashFlow_date" name="cashFlow_date" value="{{ $cashFlow->cashFlow_date }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="cashFlow_amount" class="fw-bold">AMOUNT:</label>
                            <input type="number" class="form-control" id="cashFlow_amount" name="cashFlow_amount" value="{{ $cashFlow->cashFlow_amount }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="worker_id" class="fw-bold">WORKER:</label>
                            <select class="form-control" id="worker_id" name="worker_id" required>
                                <option value="">Select a Worker 🔻</option>
                                @foreach ($workers as $worker)
                                    <option value="{{ $worker->id }}" {{ $worker->id == $cashFlow->worker_id ? 'selected' : '' }}>{{ $worker->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="owner_id" class="fw-bold">CREATED BY:</label>
                            <input type="text" class="form-control" id="owner_id" name="owner_id" value="{{ $cashFlow->owner->name }}" disabled>
                            <!-- Hidden field to carry owner_id, not necessary for editing but shown here for reference -->
                            <input type="hidden" name="owner_id_hidden" value="{{ $cashFlow->owner_id }}">
                        </div>
                        

                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary btn-lg mx-2 rounded-pill">EDIT</button>
                            <a href="{{ route('cashFlows.index') }}" class="btn btn-danger btn-lg mx-2 rounded-pill">CANCEL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
