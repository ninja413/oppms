@extends('manager.layout')


@section('content')

<style>
    /* CSS for background image with opacity */
    .container_data {
        background-image: url('/images/oil_palm.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

        width: 90%;
        /* Set width to 90% of the viewport width */
        margin: auto;
        /* Center the container horizontally */
        padding: 5px 15px;
        /* Add some padding to the sides */
    }

    /* CSS for status buttons */
    .status-button {
        border: none;
        padding: 5px 10px;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
        text-transform: uppercase;
    }

    .status-pending {
        background-color: #f6e422;
        color: black;
    }

    .status-approved {
        background-color: #1cf616;
        color: black;
    }

    .status-rejected {
        background-color: #ef1515;
        color: black;
    }

    .action-buttons {
        display: flex;
        flex-direction: column;
    }

    .action-buttons form {
        margin-bottom: 5px;
    }

    .btn-fixed-width {
        width: 100px;
    }
</style>

<div class="container_data text-center">
    <h1 class="text-center mb-4">Pending Expenses Record</h1>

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
    <div class="mb-5 my-5">
        @if(isset($expenses) && !$expenses->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color: #faefdd;">ID</th>
                    <th style="background-color: #faefdd;">TITLE</th>
                    <th style="background-color: #faefdd;">DESCRIPTION</th>
                    <th style="background-color: #faefdd;">CATEGORY</th>
                    <th style="background-color: #faefdd;">DATE</th>
                    <th style="background-color: #faefdd;">AMOUNT</th>
                    <th style="background-color: #faefdd;">PICTURE</th>
                    <th style="background-color: #faefdd;">CREATED BY</th>
                    <th style="background-color: #faefdd;">STATUS</th>
                    <th style="background-color: #faefdd;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expenses as $expense)
                <tr>
                    <td>E{{ str_pad($expense->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $expense->expenses_title }}</td>
                    <td>{{ $expense->expenses_description }}</td>
                    <td>{{ $expense->expenses_category }}</td>
                    <td>{{ $expense->expenses_date }}</td>
                    <td>RM{{ number_format($expense->expenses_amount, 2) }}</td>

                    <td>
                        @if ($expense->expenses_prove)
                        <a href="{{ Storage::url($expense->expenses_prove) }}" target="_blank">
                            <img src="{{ Storage::url($expense->expenses_prove) }}" alt="Expense Proof" style="max-width: 100px;">
                        </a>
                        @else
                        No Image
                        @endif
                    </td>
                    <td>{{ $expense->owner->name }}</td>
                    <td>
                        <!-- Display status as a button with appropriate color -->
                        @if($expense->expenses_status == 'PENDING')
                        <button class="status-button status-pending">{{ $expense->expenses_status }}</button>
                        @elseif($expense->expenses_status == 'APPROVED')
                        <button class="status-button status-approved">{{ $expense->expenses_status }}</button>
                        @else
                        <button class="status-button status-rejected">{{ $expense->expenses_status }}</button>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            <form action="{{ route('manager.cashFlows.approve', $expense->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-fixed-width">Approve</button>
                            </form>
                            <form action="{{ route('manager.cashFlows.reject', $expense->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-fixed-width">Reject</button>
                            </form>

                        </div>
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