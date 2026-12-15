<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AETHER Inventory') | AETHER Inventory</title>
    <link href="{{ asset('lib/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .navbar-brand span { color: #5eb1ff; }
        .stat-card .display-6 { font-weight: 700; }
        .table thead th { white-space: nowrap; }
        @media print { .no-print, .navbar, .pagination { display: none !important; } body { background: #fff; } }
    </style>
</head>
<body>
@auth
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-xl">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="bi bi-gear-wide-connected"></i> AETHER <span>Inventory</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @php($links = [
                    ['dashboard', 'Dashboard', 'dashboard'],
                    ['incidents.index', 'Incidents', 'incidents*'],
                    ['actions.index', 'Actions', 'actions*'],
                    ['assets.index', 'Assets', 'assets*'],
                    ['items.index', 'Items', 'items*'],
                    ['transactions.index', 'Stock', 'transactions*'],
                    ['reports.index', 'Reports', 'reports*'],
                ])
                @foreach ($links as [$route, $label, $pattern])
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
                @if (auth()->user()->canWrite())
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('categories*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a></li>
                @endif
                @if (auth()->user()->isAdmin())
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('users*') ? 'active' : '' }}" href="{{ route('users.index') }}">Users</a></li>
                @endif
            </ul>
            <div class="d-flex align-items-center text-light gap-2">
                <span class="small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }} <span class="badge text-bg-secondary">{{ auth()->user()->role }}</span></span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form>
            </div>
        </div>
    </div>
</nav>
@endauth
<main class="container-xl pb-5">
    @if (session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>@endif
    @if (session('error'))<div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>@endif
    @yield('content')
</main>
<footer class="text-center text-muted small pb-4 no-print">AETHER Inventory. PBKK Final Project, Informatics Engineering, ITS.</footer>
<script src="{{ asset('lib/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
