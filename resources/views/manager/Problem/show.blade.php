@extends('manager.layout')

@section('content')
<div class="container mt-3">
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
    <h1>Problem Tasks Overview for {{ $plantation->plantation_name }}</h1>

    <a href="{{ route('problem.manager.create', $plantation->id) }}" class="btn btn-primary mb-3">Create New Problem</a>

    <a href="{{ route('manager.manage_categories', $plantation->id) }}" class="btn btn-secondary mb-3">Manage Categories</a>

    {{-- Navigation and Search Form --}}
    <nav class="navbar navbar-expand-lg bg-body-tertiary rounded" aria-label="Eleventh navbar example">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="navbarsExample09">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ is_null(request('status')) ? 'text-decoration-underline' : '' }}" href="{{ route('problem.manager.show', $plantation->id) }}">All Problem</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('status') == '1' ? 'text-decoration-underline' : '' }}" href="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'status' => 1]) }}">Pending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('status') == '2' ? 'text-decoration-underline' : '' }}" href="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'status' => 2]) }}">Ongoing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('status') == '5' ? 'text-decoration-underline' : '' }}" href="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'status' => 5]) }}">Completed</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('status') == '3' ? 'text-decoration-underline' : '' }}" href="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'status' => 3]) }}">Finished</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request('status') == '4' ? 'text-decoration-underline' : '' }}" href="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'status' => 4]) }}">Rejected</a>
                    </li>
                    
                </ul>
                
                <div class="me-2">
                    <select class="form-select" onchange="location = this.value;">
                        <option value="{{ route('problem.manager.show', ['plantation' => $plantation->id]) }}" {{ request('importance') == 'all' ? 'selected' : '' }}>Display All</option>
                        <option value="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'importance' => 1]) }}" {{ request('importance') == 1 ? 'selected' : '' }}>Important</option>
                        <option value="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'importance' => 2]) }}" {{ request('importance') == 2 ? 'selected' : '' }}>Less Important</option>
                        <option value="{{ route('problem.manager.show', ['plantation' => $plantation->id, 'importance' => 3]) }}" {{ request('importance') == 3 ? 'selected' : '' }}>Unimportant</option>
                    </select>
                </div>
                
                <form action="{{ route('problem.manager.show', $plantation->id) }}" method="GET" class="form-inline">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="hidden" name="importance" value="{{ $importance }}">
                    <input class="form-control" type="search" id="search" name="search" placeholder="Search by name" aria-label="Search" value="{{ $searchTerm }}"> 
                </form>
              </div>
            </div>
        </nav>

      <br>


    @if($plantation->problemTasks->isEmpty())
        <p>No problem tasks found for this plantation.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Importance</th>
                    <th>Status</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Start Date</th>
                    <th>Assign Worker</th>
                    <th>Actions</th>
                    <th>Quick Action</th>
                </tr>
            </thead>
            <tbody id="problemTasksResults">
                @include('manager.problem.partials.tasksTableBody', ['plantation' => $plantation])
            </tbody>
        </table>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('search');

    searchInput.addEventListener('input', function () { // Changed to 'input' event
        const searchTerm = this.value;

        fetch(`{{ route('problem.manager.show', ['plantation' => $plantation->id]) }}?search=${encodeURIComponent(searchTerm)}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html', // Explicitly accept HTML response
            }
        })
        .then(response => response.text())
        .then(html => {
            document.getElementById('problemTasksResults').innerHTML = html;
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>

@endsection