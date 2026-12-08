<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kam na dovolenku?')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: linear-gradient(135deg, #1a73e8, #0d47a1); }
        .navbar-brand { font-size: 1.5rem; font-weight: 700; color: #fff !important; }
        .navbar-nav .nav-link { color: rgba(255,255,255,.85) !important; }
        .navbar-nav .nav-link:hover { color: #fff !important; }
        .hero { background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
                color: white; padding: 60px 0 40px; margin-bottom: 40px; }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        .btn-primary { background: #1a73e8; border-color: #1a73e8; border-radius: 8px; }
        .btn-primary:hover { background: #1557b0; border-color: #1557b0; }
        footer { background: #1a1a2e; color: #aaa; padding: 30px 0; margin-top: 60px; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-airplane-fill me-2"></i>Kam na dovolenku?
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-search me-1"></i>Vyhľadávanie</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('destination.index') }}"><i class="bi bi-geo-alt me-1"></i>Destinácie</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('statistics') }}"><i class="bi bi-bar-chart me-1"></i>Štatistiky</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

@yield('hero')

<div class="container mb-5">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<footer class="text-center">
    <div class="container">
        <p class="mb-0">Kam na dovolenku? &copy; {{ date('Y') }} &mdash; WEBTE2 Zadanie č.4</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
