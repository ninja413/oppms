@extends('manager.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4>Viewing Problem Task: {{ $problemTask->name }}</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3"><strong>Importance:</strong> 
                        @switch($problemTask->important)
                            @case(1) Important @break
                            @case(2) Less Important @break
                            @case(3) Unimportant @break
                            @default Not Set
                        @endswitch
                    </div>

                    <div class="mb-3"><strong>Status:</strong> 
                        @switch($problemTask->status)
                            @case(1) Pending @break
                            @case(2) Ongoing @break
                            @case(3) Finished @break
                            @case(4) Rejected @break
                            @case(5) Completed @break
                            @default Not Set
                        @endswitch
                    </div>

                    <div class="mb-3"><strong>Category:</strong> {{ $problemTask->problemCategory->name ?? 'N/A' }}</div>

                    <div class="mb-3"><strong>Description:</strong> {{ $problemTask->description }}</div>

                    @if($problemTask->recording)
                        <div class="mb-3">
                            <strong>Audio Description:</strong>
                            <audio controls class="w-100">
                                <source src="{{ asset($problemTask->recording) }}" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>
                        </div>
                    @endif
                    


                    @if($problemTask->images->isNotEmpty())
                        <div class="mb-3">
                            <strong>Problem Images:</strong><br>
                            @foreach($problemTask->images as $image)
                                <img src="{{ asset($image->image_path) }}" alt="Problem Image" class="img-thumbnail m-1" style="max-width: 100px;"> 
                            @endforeach
                        </div>
                    @endif

                    <div class="mb-3"><strong>Solution:</strong> {{ $problemTask->solution }}</div>
                    <div class="mb-3"><strong>Start Date:</strong> {{ $problemTask->start_date->format('Y-m-d') }}</div>
                    <div class="mb-3"><strong>End Date:</strong> {{ optional($problemTask->end_date)->format('Y-m-d') ?? 'N/A' }}</div>

                    <div class="mb-3"><strong>Money Expected:</strong> ${{ number_format($problemTask->money_expected, 2) }}</div>
                    <div class="mb-3"><strong>Money Used:</strong> ${{ number_format($problemTask->money_used, 2) }}</div>

                    @if($problemTask->receiptImages->isNotEmpty())
                        <div class="mb-3">
                            <strong>Receipt Images:</strong><br>
                            @foreach($problemTask->receiptImages as $receiptImage)
                                <img src="{{ asset($receiptImage->image_path) }}" alt="Receipt Image" class="img-thumbnail m-1" style="max-width: 100px;">
                            @endforeach
                        </div>
                    @endif

                    <div class="text-center mt-4">
                        <a href="{{ route('problem.manager.edit', ['plantation' => $plantation->id, 'problemTask' => $problemTask->id]) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('problem.manager.show', ['plantation' => $plantation->id]) }}" class="btn btn-secondary">Back to Problems</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
