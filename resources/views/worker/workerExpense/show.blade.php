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
        padding: 0 15px;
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
</style>

<div class="container_data text-center">
    <h2 class="text-center mb-4">Pending Expenses Record</h2>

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

    @if(isset($noCashFlows))
    <div class="alert alert-info" role="alert">
        {{ $noCashFlows }}
    </div>
    @else
    <div class="mb-3 my-5">
        @if(isset($cashFlows) && !$cashFlows->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color: #faefdd;">ID</th>
                    <th style="background-color: #faefdd;">TITLE</th>
                    <th style="background-color: #faefdd;">DESCIPTION</th>
                    <th style="background-color: #faefdd;">CATEGORY</th>
                    <th style="background-color: #faefdd;">DATE</th>
                    <th style="background-color: #faefdd;">AMOUNT</th>
                    <th style="background-color: #faefdd;">PICTURE</th>
                    <th style="background-color: #faefdd;">CREATED BY</th>
                    <th style="background-color: #faefdd;">ACTION</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($cashFlows as $workerExpenses)
                <tr>
                    <td>E{{ str_pad($workerExpenses->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $workerExpenses->cashFlow_title }}</td>
                    <td>{{ $workerExpenses->cashFlow_description }}</td>
                    <td>{{ $workerExpenses->cashFlow_category }}</td>
                    <td>{{ $workerExpenses->cashFlow_date }}</td>
                    <td>{{ $workerExpenses->cashFlow_amount}}</td>
                    <td>{{ $workerExpenses->cashFlow_prove}}</td>
                    <td>{{ ($expense->owner)->name }}</td>
                    <td></td>
                    <td>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info" role="alert">
            No Worker Expenses found.
        </div>
        @endif
    </div>
    @endif
</div>
@endsection