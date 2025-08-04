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

<div class="container p-4 mt-5" style="width: 50%;">
    <div class="background-image py-4 px-2" style="background-image: url('/images/oil_palm.jpg');">
        <h1 class="text-center">Expenses Details</h1>

        <div class="card mx-auto mt-4" style="width: 18rem;">
            <div class="card-body">
                <p class="card-title text-center"><strong>TITLE:</strong> {{ $cashFlow->cashFlow_title }}</p>
                <p class="card-text text-center"><strong>DESCRIPTION:</strong> {{ $cashFlow->cashFlow_description }}</p>
                <p class="card-text text-center"><strong>CATEGORY:</strong> {{ $cashFlow->cashFlow_category }}</p>
                <p class="card-text text-center"><strong>DATE:</strong> {{ $cashFlow->cashFlow_date }}</p>
                <p class="card-text text-center"><strong>AMOUNT:</strong> RM{{ number_format($cashFlow->cashFlow_amount, 2) }}</p>
                <p class="card-text text-center"><strong>CREATED BY:</strong> {{ $cashFlow->owner->name }}</p>
                <p class="card-text text-center"><strong>WORKER:</strong> {{ $cashFlow->worker->name }}</p>
                <div class="text-center ">
                    <p><strong>RECEIPT:</strong></p>
                    @if ($cashFlow->cashFlow_prove)
                    <a href="{{ Storage::url($cashFlow->cashFlow_prove) }}" target="_blank">
                        <img src="{{ Storage::url($cashFlow->cashFlow_prove) }}" alt="Expense Proof" style="max-width: 100px;">
                    </a>
                    @else
                    No Image
                    @endif
                </div>

                <div class="mt-3 text-center">
                    <a href="{{ route('cashFlows.index') }}" class="btn btn-primary ml-5 my-3">BACK</a>

                    <form action="{{ route('cashFlows.destroy', $cashFlow->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this Cash Flow?')">DELETE</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection