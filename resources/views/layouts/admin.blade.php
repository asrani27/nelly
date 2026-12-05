<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Toko Kue Sari Rasa Donut & Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --sidebar-bg: #1e293b; --sidebar-hover: #334155; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; color: #1e293b; }
        .admin-sidebar { min-height: 100vh; background-color: var(--sidebar-bg); color: #cbd5e1; }
        .admin-sidebar .nav-link { color: #94a3b8; padding: 9px 14px; border-radius: 8px; margin-bottom: 3px; font-weight: 500; }
        .admin-sidebar .nav-link:hover { color: #fff; background-color: var(--sidebar-hover); }
        .admin-sidebar .nav-link.active { color: #fff; background-color: #dc2626; font-weight: 600; }
        .card-stat { border: 0; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            @include('layouts.partials.admin_sidebar')

            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <div>
                        <h4 class="mb-0 fw-bold">@yield('page_title', 'Admin Dashboard')</h4>
                        <small class="text-muted">Sari Rasa Donut &amp; Bakery - Banjarbaru</small>
                    </div>
                    <div>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill" target="_blank">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Katalog Web
                        </a>
                    </div>
                </div>

                @include('layouts.partials.alerts')

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
