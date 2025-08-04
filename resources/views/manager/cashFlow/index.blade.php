@extends('manager.layout')

@section('content')

<style>
    /* CSS for background image with opacity */
    .container_data {
        background-image: url('/images/oil_palm.jpg');
        background-size: 100%;
        background-repeat: no-repeat;
        position: relative;
        width: 90%;
        /* Set width to 90% of the viewport width */
        margin: auto;
        /* Center the container horizontally */
        padding: 0 15px;
        /* Add some padding to the sides */
    }
</style>

<div class="container_data text-center">
    <h1>Expenses Record Management</h1>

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
    @endif


    <form action="{{ route('manager.cashFlows.destroyMultiple') }}" method="POST">
        @csrf
        @method('POST')

        <div class="text-end">
            <a href="{{ route('manager.cashFlows.pending') }}" class="btn mb-2 mt-4" style="background-color: #ffff00;"><strong>Pending Expenses Record</strong></a>
            <a href="{{ route('manager.cashFlow.create.page') }}" class="btn mb-2 mt-4" style="background-color: #1cf616;"><strong>Add New Expenses Record</strong></a>
            <button type="submit" class="btn mb-2 mt-4" style="background-color: #ef1515;" onclick="return confirm('Are you sure you want to delete selected Cash Flows?')"><strong>Remove Expenses Record</strong></button>
        </div>

        <div class="row justify-content-end mb-3">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search...">
                    <button type="button" id="searchButton" class="btn btn-primary">Search</button>
                </div>
            </div>
        </div>


        <div class="text-end mb-2">
            <a href="{{ route('manager.cashFlows.generateReport') }}" class="btn btn-primary" style="background-color: #faefdd; border-color: #faefdd; color: #000;"><strong>Generate Report</strong></a>
        </div>

        @if(isset($cashFlows) && !$cashFlows->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color: #faefdd;">ID</th>
                    <th style="background-color: #faefdd;">TITLE</th>
                    <th style="background-color: #faefdd;">TITLE DESCRIPTION</th>
                    <th style="background-color: #faefdd;">CATEGORY</th>
                    <th style="background-color: #faefdd;">WORKER</th>
                    <th style="background-color: #faefdd;">DATE</th>
                    <th style="background-color: #faefdd;">ACTION</th>
                    <th style="background-color: #faefdd;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cashFlows as $cashFlow)
                <tr>
                    <td>C{{ str_pad($cashFlow->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $cashFlow->cashFlow_title }}</td>
                    <td>{{ $cashFlow->cashFlow_description }}</td>
                    <td>{{ $cashFlow->cashFlow_category }}</td>
                    <td>{{ $cashFlow->worker->name }}</td>
                    <td>{{ $cashFlow->cashFlow_date }}</td>
                    <td>
                        {{-- Buttons for Edit and View --}}
                        <a href="{{ route('manager.cashFlows.edit', $cashFlow->id) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('manager.cashFlows.show', $cashFlow->id) }}" class="btn btn-warning">View</a>
                    </td>
                    <td>
                        {{-- Checkbox for Deletion --}}
                        <input type="checkbox" name="selectedCashFlows[]" value="{{ $cashFlow->id }}">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Add pagination links -->
        <div class="d-flex justify-content-center">
            {{ $cashFlows->links() }}
        </div>

        @else
        <div class="alert alert-info" role="alert">
            No Expenses found.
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