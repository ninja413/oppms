<header class="bg-light">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
          <div>
            <a class="navbar-brand" href="#"><img width="40" height="auto" src="{{ asset('images/oil palm.png') }}" alt="Logo">OPPMS</a>
          </div>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{ route('manager.dashboard') }}">Dashboard</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{ route('plantations.manager.index')}}">Plantation</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="{{ route('workers.manager.index')}}">Worker</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="{{ route('plantation_workers.manager.index')}}">Plantation Worker</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="{{ route('plantations.manager.problems')}}">Problem</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="{{ route('manager.tasks.index')}}">Task</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="{{ route('manager.cashFlows.index')}}">Expenses</a>
              </li>
            </ul>
            <div class="d-flex dropdown me-3">
              <p class="nav-link" >Logged</p>
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"></a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><form action="{{ route('worker.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn ">Logout</button>
                </form></li>
                </ul>
            </div>
          </div>
        </div>
    </nav>
</header>