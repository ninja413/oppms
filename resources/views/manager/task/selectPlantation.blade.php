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

    .btn-primary {
        background-color: #90ee90; /* Light green color */
        border-color: #90ee90; /* Ensuring the border color matches the background */
        color: #ffffff; /* White text color */
    }

    .btn-primary:hover {
        background-color: #76de76; /* Slightly darker green on hover */
        border-color: #76de76;
    }

</style>

<div class="container mt-5">
    <div class="background-image py-4 px-2" style="background-image: url('/images/oil_palm.jpg');">
        <h1 class="text-center mb-4">Select Plantation for Task</h1>
        <div class="text-center"> <!-- Center aligning the buttons -->
            <ul class="list-unstyled">
                @foreach ($plantations as $plantation)
                <li class="mb-3">
                    <a href="{{ route('manager.tasks.add.page', ['plantationId' => $plantation->id]) }}" class="btn btn-primary">
                        {{ $plantation->plantation_name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
