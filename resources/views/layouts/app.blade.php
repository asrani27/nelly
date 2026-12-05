<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Kue Sari Rasa Donut & Bakery') - Landasan Ulin Utara Banjarbaru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sr-primary: #8d4925;
            --sr-primary-hover: #70381b;
            --sr-accent: #d97706;
            --sr-cream: #fffaf0;
            --sr-dark: #2c1810;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fbf9f6;
            color: #332d29;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .bg-sr-primary { background-color: var(--sr-primary) !important; }
        .btn-sr-primary { background-color: var(--sr-primary); color: #fff; border: none; font-weight: 600; }
        .btn-sr-primary:hover { background-color: var(--sr-primary-hover); color: #fff; }
        .btn-sr-outline { border: 1.5px solid var(--sr-primary); color: var(--sr-primary); font-weight: 600; }
        .btn-sr-outline:hover { background-color: var(--sr-primary); color: #fff; }
        .product-card {
            border: 1px solid #ebd9c0;
            border-radius: 14px;
            transition: all 0.25s ease;
            background: #fff;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(141, 73, 37, 0.12);
        }
        .product-card .card-img-wrap {
            height: 190px;
            background: #fff9f0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .product-card .card-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        footer { margin-top: auto; background-color: var(--sr-dark); color: #d7ccc8; }
    </style>
    @stack('styles')
</head>
<body>
    @include('layouts.partials.navbar')
    @include('layouts.partials.alerts')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
