<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Kafe Kita') }}</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --coffee-dark: #1a0a00;
            --coffee-brown: #3d1a00;
            --coffee-amber: #d97706;
            --coffee-light: #fffbf5;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--coffee-light);
        }
        .font-display { font-family: 'Playfair Display', serif; }

        /* NAVBAR */
        .navbar-custom {
            background-color: var(--coffee-dark);
            border-bottom: 2px solid var(--coffee-amber);
        }
        .navbar-brand-text {
            font-family: 'Playfair Display', serif;
            color: var(--coffee-amber) !important;
            font-size: 1.4rem;
        }
        .nav-link-custom {
            color: #e7d5c0 !important;
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        .nav-link-custom:hover { color: var(--coffee-amber) !important; }
        .btn-logout {
            background: var(--coffee-amber);
            color: var(--coffee-dark);
            font-weight: 700;
            border: none;
            border-radius: 50px;
            padding: 6px 20px;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .btn-logout:hover { background: #b45309; color: white; }

        /* FOOTER */
        .footer-custom {
            background: var(--coffee-dark);
            border-top: 1px solid rgba(217,119,6,0.3);
            padding: 1.5rem 0;
            margin-top: 3rem;
        }

        /* FLASH MESSAGES */
        .alert-success-custom {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .alert-danger-custom {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 0.875rem;
            font-weight: 500;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar navbar-expand-lg navbar-custom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand navbar-brand-text" href="{{ route('home') }}">☕ Kafe Kita</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="bi bi-list text-warning fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto gap-2">
                <li class="nav-item">
                    <a class="nav-link nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i> Menu
                    </a>
                </li>
                @auth
                    @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                           href="{{ route('admin.laporan') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('kasir.*') ? 'active' : '' }}"
                           href="{{ route('kasir.index') }}">
                            <i class="bi bi-display me-1"></i> Kasir
                        </a>
                    </li>
                @endauth
            </ul>
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="btn btn-logout">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </a>
            @endauth
        </div>
    </div>
</nav>

{{-- ===== FLASH MESSAGES ===== --}}
@if(session('success'))
<div class="container mt-3">
    <div class="alert-success-custom d-flex align-items-center justify-content-between">
        <span>✅ {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;color:#065f46;font-size:1.1rem;cursor:pointer;">✕</button>
    </div>
</div>
@endif

@if(session('error'))
<div class="container mt-3">
    <div class="alert-danger-custom d-flex align-items-center justify-content-between">
        <span>❌ {{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;color:#991b1b;font-size:1.1rem;cursor:pointer;">✕</button>
    </div>
</div>
@endif

{{-- ===== MAIN CONTENT ===== --}}
@yield('content')

{{-- ===== FOOTER ===== --}}
<footer class="footer-custom text-center">
    <p class="mb-0" style="color:#9a7c60;font-size:0.8rem;">
        ☕ <span style="font-family:'Playfair Display',serif;color:#d97706;font-weight:600;">Kafe Kita</span>
        &nbsp;·&nbsp; © {{ date('Y') }} Kafe Kita. All rights reserved.
    </p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>