@extends('manager.layout')

@section('content')
<div class="container">
    <h1>Plantations</h1>

    {{-- Only show Add button if a regular user is logged in and not a worker/manager --}}
    @if(Auth::guard('web')->check() && !Auth::guard('worker')->check())
        <a href="{{ route('plantations.create') }}" class="btn btn-primary mb-3">Add Plantation</a>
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

    @if(isset($plantations) && !$plantations->isEmpty())
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Longitude</th>
                    <th>Latitude</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plantations as $plantation)
                <tr>
                    <td>{{ $plantation->plantation_name }}</td>
                    <td>{{ $plantation->plantation_longitude }}</td>
                    <td>{{ $plantation->plantation_latitude }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($plantation->description, 50, '...') }}</td>
                    <td>
                        @if(Auth::guard('web')->check() && !Auth::guard('worker')->check())
                            <a href="{{ route('plantations.edit', $plantation->id) }}" class="btn btn-secondary">Edit</a>
                            <form action="{{ route('plantations.destroy', $plantation->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this plantation?')">Delete</button>
                            </form>
                        @endif
                        <a href="{{ route('plantations.manager.show', $plantation->id) }}" class="btn btn-info">View</a>
                        <a href="{{ route('reports.form', $plantation->id) }}" class="btn btn-warning">Generate Report</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            No plantations available.
        </div>
    @endif
</div>
@endsection
