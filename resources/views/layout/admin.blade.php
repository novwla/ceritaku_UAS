<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Ceritaku</title>
    <link rel="stylesheet" href="{{ asset('assetsCeritaku/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #FDFBF0 !important;
            color: #4A3B32;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .sidebar-ceritaku {
            background-color: #3A2E27;
            width: 250px;
            min-height: 100vh;
        }
        .sidebar-ceritaku .nav-link {
            color: #EFECE0;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 500;
        }
        .sidebar-ceritaku .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }
        .sidebar-ceritaku .nav-link.active {
            background-color: #DE7272 !important;
            color: #FFFFFF !important;
            font-weight: 600;
        }
        .btn-coral {
            background-color: #DE7272;
            color: #FFFFFF;
            border: none;
            font-weight: 600;
        }
        .btn-coral:hover {
            background-color: #c95d5d;
            color: #FFFFFF;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        @include('layout.sidebar-admin')

        <div class="flex-grow-1 p-4">
            <div class="mb-4 pb-2 border-bottom border-secondary-subtle">
                <h2 class="fw-bold mb-1" style="color: #4A3B32;">@yield('title')</h2>
                <p class="text-muted mb-0">@yield('subtitle')</p>
            </div>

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

            @yield('content')
        </div>
    </div>

    <script src="{{ asset('assetsCeritaku/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>