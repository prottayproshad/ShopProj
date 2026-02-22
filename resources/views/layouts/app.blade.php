<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Community Smart Grocery')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 240px; --header-height: 56px; }
        body { min-height: 100vh; background: #f4f6f9; }
        .sidebar { width: var(--sidebar-width); min-height: calc(100vh - var(--header-height)); background: linear-gradient(180deg, #1a3a52 0%, #0f2435 100%); }
        .sidebar .nav-link { color: rgba(255,255,255,.85); border-radius: 8px; margin: 2px 8px; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.1); color: #fff; }
        .sidebar .nav-link.active { background: rgba(255,255,255,.2); color: #fff; }
        .navbar-brand { font-weight: 700; color: #1a3a52 !important; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.08); border-radius: 12px; }
        .stat-card { border-left: 4px solid #1a3a52; }
        .btn-primary { background: #1a3a52; border-color: #1a3a52; }
        .btn-primary:hover { background: #0f2435; border-color: #0f2435; }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">Smart Grocery</a>
            <span class="navbar-text text-muted me-3">{{ \App\Models\User::ROLES[auth()->user()->role] ?? auth()->user()->role }}</span>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
            </form>
        </div>
    </nav>
    <div class="d-flex">
        @hasSection('sidebar')
            <nav class="sidebar p-2">@yield('sidebar')</nav>
        @endif
        <main class="flex-grow-1 p-4">
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @yield('content')
        </main>
    </div>
    @else
    @yield('content')
    @endauth
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
