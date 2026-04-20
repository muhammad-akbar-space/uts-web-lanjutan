<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akademik App | @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background: #1e293b !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .nav-link {
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #38bdf8 !important;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .footer {
            padding: 20px 0;
            color: #64748b;
            font-size: 14px;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        /* Background Utama */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FDF5E6;
            color: #5D4037;
        }

        .navbar {
            background: #A68069 !important;
            box-shadow: 0 4px 15px rgba(166, 128, 105, 0.2);
        }

        .card {
            border: none;
            border-radius: 25px;

            background-color: #EDE0D4;
            box-shadow: 20px 20px 60px #d9cec4,
                -20px -20px 60px #ffffff;

            transition: all 0.4s ease;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 10px 10px 30px rgba(166, 128, 105, 0.3);
        }


        .btn-primary {
            background-color: #8D6E63;
            border: none;
            border-radius: 12px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #6D4C41;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(109, 76, 65, 0.4);
        }

        .nav-link {
            color: #FFF2E2 !important;
        }

        .footer {
            color: #8D6E63;
            font-weight: 500;
        }
    </style>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🎓 AKADEMIK-APP</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/profile">Profile</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-5 mt-3">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center footer mt-5">
        &copy; 2026 - Muhammad Akbar Firnanda | STMIK Antar Bangsa
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>