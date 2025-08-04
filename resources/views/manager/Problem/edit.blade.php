@extends('manager.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4>Edit Problem Task: {{ $problemTask->name }}</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        {{Session::get('success')}}
                    </div>
                @endif
                @if(Session::has('fail'))
                    <div class="alert alert-danger" role="alert">
                        {{Session::get('fail')}}
                    </div>
                @endif

                    <form action="{{ route('problem.manager.update', ['plantation' => $problemTask->plantation_id, 'problemTask' => $problemTask->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="plantation_id" value="{{ $problemTask->plantation_id }}">

                        <!-- Start Date -->
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', $problemTask->start_date ? $problemTask->start_date->format('Y-m-d') : null) }}">
                        </div>

                        <!-- Problem Category -->
                        <div class="mb-3">
                            <label for="problem_category_id" class="form-label">Problem Category</label>
                            <select class="form-select" id="problem_category_id" name="problem_category_id">
                                <option value="">Select a category...</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @if($problemTask->problem_category_id == $category->id) selected @endif>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Importance -->
                        <div class="mb-3">
                            <label for="important" class="form-label">Importance</label>
                            <select class="form-select" id="important" name="important">
                                <option value="1" @if($problemTask->important == 1) selected @endif>Important</option>
                                <option value="2" @if($problemTask->important == 2) selected @endif>Less Important</option>
                                <option value="3" @if($problemTask->important == 3) selected @endif>Unimportant</option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" @if($problemTask->status == 1) selected @endif>Pending</option>
                                <option value="2" @if($problemTask->status == 2) selected @endif>Ongoing</option>
                                <option value="3" @if($problemTask->status == 3) selected @endif>Finished</option>
                                <option value="4" @if($problemTask->status == 4) selected @endif>Rejected</option>
                            </select>
                        </div>

                        <!-- Task Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Task Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $problemTask->name) }}" required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $problemTask->description) }}</textarea>
                        </div>

                        <!-- Solution -->
                        <div class="mb-3">
                            <label for="solution" class="form-label">Solution</label>
                            <textarea class="form-control" id="solution" name="solution" rows="3">{{ old('solution', $problemTask->solution) }}</textarea>
                        </div>

                        <!-- Money Expected -->
                        <div class="mb-3">
                            <label for="money_expected" class="form-label">Money Expected ($)</label>
                            <input type="number" class="form-control" id="money_expected" name="money_expected" value="{{ old('money_expected', $problemTask->money_expected) }}" step="0.01">
                        </div>

                        <!-- End Date -->
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date', $problemTask->end_date ? $problemTask->end_date->format('Y-m-d') : null) }}">
                        </div>

                        <!-- Money Used -->
                        <div class="mb-3">
                            <label for="money_used" class="form-label">Money Used ($)</label>
                            <input type="number" class="form-control" id="money_used" name="money_used" value="{{ old('money_used', $problemTask->money_used) }}" step="0.01">
                        </div>

                        <!-- Audio Recording -->
                        <div class="mb-3">
                            <label for="audioRecording" class="form-label">Audio Description (optional)</label>
                            <div class="d-flex flex-column">
                                @if($problemTask->recording)
                                    Current Recording: <audio controls src="{{ asset($problemTask->recording) }}"></audio>
                                @endif
                                <button type="button" id="startRecordBtn" class="btn btn-primary mb-2">Start Recording</button>
                                <button type="button" id="stopRecordBtn" class="btn btn-secondary mb-2" disabled>Stop Recording</button>
                                <input type="hidden" name="audio_data" id="audio_data">
                                <audio id="audioPlayback" controls style="display: none;"></audio>
                                <small class="text-muted">Leave blank if you do not wish to change the audio description.</small>
                            </div>
                        </div>

                        <!-- Problem Images -->
                        <div class="mb-3">
                            <label for="images" class="form-label">Problem Images (optional)</label>
                            <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                            <div id="imagePreview">
                                @foreach($problemTask->images as $image)
                                    <a href="{{ asset($image->image_path) }}" target="_blank">
                                        <img src="{{ asset($image->image_path) }}" alt="Problem Image" style="max-width: 100px; margin: 5px;">
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Receipt Images -->
                        <div class="mb-3">
                            <label for="receipt_images" class="form-label">Receipt Images (optional)</label>
                            <input type="file" class="form-control" id="receipt_images" name="receipt_images[]" accept="image/*" multiple>
                            <div id="receiptPreview">
                                @foreach($problemTask->receiptImages as $image)
                                    <a href="{{ asset($image->image_path) }}" target="_blank">
                                        <img src="{{ asset($image->image_path) }}" alt="Receipt Image" style="max-width: 100px; margin: 5px;">
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('problem.manager.show', ['plantation' => $plantation->id]) }}" class="btn btn-secondary">Back to Problems</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    document.getElementById('receipt_images').addEventListener('change', function() {
        var imageContainer = document.getElementById('imagePreview2');
        imageContainer.innerHTML = '';
        Array.from(this.files).forEach(file => {
            var img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.maxWidth = '100px';
            img.style.margin = '5px';
            imageContainer.appendChild(img);
        });
    });
    
    document.getElementById('images').addEventListener('change', function() {
        var imageContainer = document.getElementById('imagePreview');
        imageContainer.innerHTML = '';
        Array.from(this.files).forEach(file => {
            var img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.maxWidth = '100px';
            img.style.margin = '5px';
            imageContainer.appendChild(img);
        });
    });
    
    let mediaRecorder;
    let audioChunks = [];
    
    document.getElementById('startRecordBtn').addEventListener('click', function() {
        navigator.mediaDevices.getUserMedia({ audio: true })
            .then(stream => {
                mediaRecorder = new MediaRecorder(stream);
                mediaRecorder.start();
                audioChunks = [];
                document.getElementById('startRecordBtn').disabled = true;
                document.getElementById('stopRecordBtn').disabled = false;
    
                mediaRecorder.addEventListener('dataavailable', event => {
                    audioChunks.push(event.data);
                });
    
                mediaRecorder.addEventListener('stop', () => {
                    const audioBlob = new Blob(audioChunks);
                    if (audioBlob.size > 0) { // Check if audioBlob has data
                        const audioUrl = URL.createObjectURL(audioBlob);
                        document.getElementById('audioPlayback').src = audioUrl;
                        document.getElementById('audioPlayback').style.display = 'block';
    
                        const reader = new FileReader();
                        reader.readAsDataURL(audioBlob);
                        reader.onloadend = () => {
                            document.getElementById('audio_data').value = reader.result;
                        };
                    } else { // No recording was made
                        document.getElementById('audio_data').value = ''; // Ensuring empty value for no recording
                    }
                });
            });
    });
    
    document.getElementById('stopRecordBtn').addEventListener('click', function() {
        mediaRecorder.stop();
        document.getElementById('startRecordBtn').disabled = false;
        document.getElementById('stopRecordBtn').disabled = true;
    });
    document.addEventListener('DOMContentLoaded', function () {
        const categorySelect = document.getElementById('problem_category_id');
        const newCategoryInput = document.getElementById('new_category');
    
        // Function to check the status of inputs and adjust their disabled property
        function checkInputs() {
            if (newCategoryInput.value.trim() !== "") {
                // If there is text in 'new_category', disable 'problem_category_id'
                categorySelect.disabled = true;
            } else {
                // If 'new_category' is empty, enable 'problem_category_id'
                categorySelect.disabled = false;
            }
    
            if (categorySelect.value !== "") {
                // If an option is selected in 'problem_category_id', disable 'new_category'
                newCategoryInput.disabled = true;
            } else if (newCategoryInput.value.trim() === "") {
                // If 'problem_category_id' is reset to default and 'new_category' is also empty, enable 'new_category'
                newCategoryInput.disabled = false;
            }
        }
    
        // Attach event listeners
        categorySelect.addEventListener('change', checkInputs);
        newCategoryInput.addEventListener('input', checkInputs);
    });
    
    document.querySelectorAll('.viewable-image').forEach(image => {
    image.addEventListener('click', function() {
        window.open(this.src, '_blank');
    });
});
    </script>
@endsection
