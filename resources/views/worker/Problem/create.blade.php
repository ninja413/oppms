@extends('worker.layout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4>Create Problem Task</h4>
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

                    <form action="{{ route('problem_tasks.worker.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="plantation_id" value="{{ $plantation->id }}">

                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', \Carbon\Carbon::today()->toDateString()) }}">
                        </div>

                        <div class="mb-3">
                            <label for="important" class="form-label">Importance</label>
                            <select class="form-select" id="important" name="important">
                                <option value="1">Important <span class="text-danger">(!)(!)(!)</span> </option>
                                <option value="2">Less Important <span class="text-danger">(!)(!)</span></option>
                                <option value="3">Unimportant <span class="text-danger">(!)</span></option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Task Name</label>
                            <input type="text" class="form-control" id="name" name="name" required value="{{ old('name') }}">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="audioRecording" class="form-label">Audio Description (Optional)</label>
                            <div class="d-flex flex-column">
                                <button type="button" id="startRecordBtn" class="btn btn-primary mb-2">Start Recording</button>
                                <button type="button" id="stopRecordBtn" class="btn btn-secondary mb-2" disabled>Stop Recording</button>
                                <input type="hidden" name="audio_data" id="audio_data">
                                <audio id="audioPlayback" controls style="display: none;"></audio>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="images" class="form-label">Problem Images (optional)</label>
                            <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('problem.worker.show', ['workerId' => auth()->id(), 'plantationId' => $plantation->id]) }}" class="btn btn-secondary">Back to Problems</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
                if (audioBlob.size > 0) { 
                    const audioUrl = URL.createObjectURL(audioBlob);
                    document.getElementById('audioPlayback').src = audioUrl;
                    document.getElementById('audioPlayback').style.display = 'block';
                    
                    const reader = new FileReader();
                    reader.readAsDataURL(audioBlob);
                    reader.onloadend = () => {
                        document.getElementById('audio_data').value = reader.result;
                    };
                } else { 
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
</script>
@endsection
