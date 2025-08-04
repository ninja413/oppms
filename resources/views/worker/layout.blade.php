<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Worker Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex flex-column flex-md-row align-items-stretch">
    <!-- Sidebar -->
    <div class="bg-light" id="sidebar-wrapper">
        <div class="list-group list-group-flush">
            <a href="{{ route('worker.dashboard')}}" class="list-group-item list-group-item-action bg-light">Dashboard</a>
            <a href="{{ route('plantations.worker.problems') }}" class="list-group-item list-group-item-action bg-light">Problem</a>
            <a href="{{ route('worker.workerTasks.index') }}" class="list-group-item list-group-item-action bg-light">Worker Task</a>
            <a href="{{ route('worker.workerExpenses.index') }}" class="list-group-item list-group-item-action bg-light">Worker Expenses</a>
            
            <form action="{{ route('worker.logout') }}" method="POST">
                @csrf
                <button type="submit" class="list-group-item list-group-item-action bg-light btn">Logout</button>
            </form>
        </div>
    </div>

    <!-- Page Content -->
    <div class="p-3" style="flex-grow: 1;">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a class="navbar-brand" href="#"><img width="40" height="auto" src="{{ asset('images/oil palm.png') }}" class="img-fluid" alt="Logo">OPPMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-wrapper" aria-controls="sidebar-wrapper" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
        </nav>

        <div class="container-fluid">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
