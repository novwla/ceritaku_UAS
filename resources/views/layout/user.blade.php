@php
    use Illuminate\Support\Facades\Auth;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ceritaku - Baca dan Koleksi Cerita Pilihan')</title>
    <!-- Bootstrap Lokal (100% Offline Ready) -->
    <link rel="stylesheet" href="{{ asset('assetsCeritaku/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #FDFBF0;
            --text-brown: #4A3B32;
            --accent-coral: #DE7272;
            --accent-coral-hover: #c95d5d;
            --accent-yellow: #FBD18B;
            --accent-mint: #A8DDD0;
        }
        body {
            background-color: var(--bg-cream) !important;
            color: var(--text-brown);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .navbar-ceritaku {
            background-color: #FFFFFF;
            border-bottom: 1px solid #EFECE0;
        }
        .brand-ceritaku {
            color: var(--accent-coral) !important;
            font-weight: 800;
            font-size: 1.45rem;
            letter-spacing: -0.5px;
        }
        .btn-coral {
            background-color: var(--accent-coral);
            color: #fff;
            border: none;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-coral:hover {
            background-color: var(--accent-coral-hover);
            color: #fff;
        }
        .btn-outline-coral {
            border: 1.5px solid var(--accent-coral);
            color: var(--accent-coral);
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-outline-coral:hover {
            background-color: var(--accent-coral);
            color: #fff;
        }
        .badge-genre {
            background-color: #FFF3C4;
            color: #6B531B;
            font-weight: 700;
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 0.75rem;
            display: inline-block;
        }
        .story-card {
            background: transparent;
            border: none;
            transition: transform 0.2s ease;
        }
        .story-card:hover {
            transform: translateY(-4px);
        }
        .story-cover {
            width: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(74, 59, 50, 0.12);
        }
        .footer-ceritaku {
            background-color: var(--accent-mint);
            color: var(--text-brown);
            font-weight: 500;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navbar Ala Wattpad -->
    <nav class="navbar navbar-expand-lg navbar-ceritaku sticky-top py-2">
        <div class="container">
            <a class="navbar-brand brand-ceritaku" href="{{ route('user.beranda') }}">
                Ceritaku
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('user.beranda') ? 'text-danger' : 'text-dark' }}" href="{{ route('user.beranda') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('user.katalog') ? 'text-danger' : 'text-dark' }}" href="{{ route('user.katalog') }}">Jelajahi Cerita</a>
                    </li>
                </ul>

                <!-- Kotak Telusuri Cepat di Navbar -->
                <form action="{{ route('user.katalog') }}" method="GET" class="d-flex me-lg-3 my-2 my-lg-0" style="max-width: 260px;">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm bg-light rounded-pill px-3" placeholder="Telusuri cerita...">
                </form>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('cart.index') }}" class="btn btn-light btn-sm rounded-pill px-3 border">
                            Keranjang
                            @if(session('cart') && count(session('cart')) > 0)
                                <span class="badge rounded-pill bg-danger ms-1">{{ count(session('cart')) }}</span>
                            @endif
                        </a>
                        <a href="{{ route('user.orders') }}" class="btn btn-light btn-sm rounded-pill px-3 border">Pesanan</a>

                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm rounded-pill fw-semibold">
                                Admin
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-sm rounded-circle fw-bold text-dark dropdown-toggle" style="background-color: var(--accent-yellow); width: 38px; height: 38px;" type="button" data-bs-toggle="dropdown">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li class="dropdown-header fw-bold">{{ Auth::user()->name }}</li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-coral btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-coral btn-sm px-3">Daftar</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer Mint Pastel -->
    <footer class="footer-ceritaku text-center py-3 mt-5">
        <div class="container">
            <small>&copy; 2026 Ceritaku &mdash; Platform Baca & Koleksi Cerita</small>
        </div>
    </footer>

    <script src="{{ asset('assetsCeritaku/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>