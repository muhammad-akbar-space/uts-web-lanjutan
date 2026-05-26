<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Akademik Kebangsawanan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #E1D7C1c;
            --sage: #597a6f;
            --sage-light: #708d81;
            --sage-pale: #d4e0db;
            --charcoal: #2c3e50;
            --muted: #6b7c74;
            --glass-bg: rgba(255, 255, 255, 0.65);
            --glass-border: 1px solid rgba(90, 120, 111, 0.15);
            --shadow-soft: 0 4px 24px rgba(90, 120, 111, 0.10);
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--cream);
            color: var(--charcoal);
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 15% 20%, rgba(90, 120, 111, 0.07) 0%, transparent 50%),
                radial-gradient(ellipse at 85% 80%, rgba(112, 141, 129, 0.06) 0%, transparent 50%);
        }

        .navbar-sakti {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: var(--glass-border);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand-sakti {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--sage) !important;
            text-decoration: none;
        }

        .navbar-brand-sakti span {
            color: var(--charcoal);
        }

        .nav-link-sakti {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--muted) !important;
            padding: 7px 16px !important;
            border-radius: 50px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .nav-link-sakti:hover,
        .nav-link-sakti.active {
            background: var(--sage);
            color: #fff !important;
        }

        .glass-card {
            background: var(--glass-bg);
            border: var(--glass-border);
            border-radius: var(--radius);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: var(--shadow-soft);
        }

        .btn-sage {
            background: var(--sage);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 8px 22px;
            font-size: 0.83rem;
            font-weight: 500;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-sage:hover {
            background: #4a6660;
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-sage-outline {
            background: transparent;
            color: var(--sage);
            border: 1.5px solid var(--sage);
            border-radius: 50px;
            padding: 7px 20px;
            font-size: 0.83rem;
            font-weight: 500;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-sage-outline:hover,
        .btn-sage-outline.active {
            background: var(--sage);
            color: #fff;
        }

        .btn-sm-sage {
            padding: 5px 14px;
            font-size: 0.78rem;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Playfair Display', serif;
        }

        .badge-jurusan {
            background: var(--sage-pale);
            color: var(--sage);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
            font-family: 'Montserrat', sans-serif;
        }

        .table-sakti thead th {
            background: var(--sage);
            color: #fff;
            font-size: 0.78rem;
            font-weight: 600;
            border: none;
            padding: 12px 16px;
        }

        .table-sakti tbody td {
            font-size: 0.83rem;
            padding: 11px 16px;
            color: var(--charcoal);
            background: none !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
            vertical-align: middle;
        }

        .table-sakti tbody tr:hover td {
            background: rgba(90, 120, 111, 0.04) !important;
        }

        .form-control,
        .form-select {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.84rem;
            border: 1.5px solid rgba(90, 120, 111, 0.2);
            border-radius: 10px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.8);
            color: var(--charcoal);
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(90, 120, 111, 0.12);
            background: #fff;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .alert-sakti-success {
            background: rgba(90, 120, 111, 0.12);
            border: 1px solid rgba(90, 120, 111, 0.25);
            color: var(--sage);
            border-radius: 12px;
            font-size: 0.84rem;
            padding: 12px 16px;
        }

        .footer-sakti {
            background: rgba(255, 255, 255, 0.5);
            border-top: var(--glass-border);
            padding: 18px 0;
            margin-top: 60px;
            font-size: 0.78rem;
            color: var(--muted);
            text-align: center;
        }

        @media print {

            .navbar-sakti,
            .btn-sage,
            .btn-sage-outline,
            .modal,
            .no-print,
            .footer-sakti {
                display: none !important;
            }

            body {
                background: #fff !important;
                background-image: none !important;
            }

            .glass-card {
                background: #fff !important;
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                backdrop-filter: none !important;
            }

            * {
                color: #000 !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar-sakti">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="navbar-brand-sakti">
                <i class="fa-solid fa-school me-2"></i>Portal Akademik<span>-Kebangsawanan</span>
            </a>
            <div class="d-flex align-items-center gap-1">
                <a href="{{ route('home') }}" class="nav-link-sakti {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fa-solid fa-house me-1"></i>Home
                </a>
                <a href="{{ route('about') }}" class="nav-link-sakti {{ request()->routeIs('about') ? 'active' : '' }}">
                    <i class="fa-solid fa-circle-info me-1"></i>About
                </a>
                <a href="{{ route('mahasiswa.index') }}" class="nav-link-sakti {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users me-1"></i>List Mahasiswa
                </a>
                <a href="{{ route('statistik.index') }}" class="nav-link-sakti {{ request()->routeIs('statistik.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie me-1"></i>Statistik
                </a>
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="container mt-3">
        <div class="alert-sakti-success d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    </div>
    @endif

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="footer-sakti">
        <i class="fa-solid fa-leaf me-1" style="color:var(--sage)"></i>
        Portal Akademik-Kebangsawanan &copy; {{ date('Y') }} — Sistem Aplikasi Komparatif Transkrip & Informasi Mahasiswa
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>