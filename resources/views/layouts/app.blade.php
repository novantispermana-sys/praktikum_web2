<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">

        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                Praktikum Web 2
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <!-- Home -->
                    <li class="nav-item">

                        <a class="nav-link" href="{{ route('home') }}">
                            Home
                        </a>

                    </li>

                    <!-- Profile -->
                    <li class="nav-item">

                        <a class="nav-link" href="{{ route('profile') }}">
                            Profile
                        </a>

                    </li>

                    <!-- Register -->
                    <li class="nav-item">

                        <a class="nav-link" href="{{ route('register') }}">
                            Register
                        </a>

                    </li>

                    <!-- Data Mahasiswa -->
                    <li class="nav-item">

                        <a class="nav-link" href="{{ route('mahasiswa.index') }}">
                            Data Mahasiswa
                        </a>

                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('nilai.index') }}">
                            Data Nilai
                        </a>
                    </li>
                    

                    <!-- Logout -->
                    <li class="nav-item">

                        <a class="nav-link text-warning" href="{{ route('logout') }}">
                            Logout
                        </a>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Content -->
    <div class="container mt-4">

        @yield('content')

    </div>

    <!-- Footer -->
    <footer class="text-center mt-5 mb-3 text-muted">

        © Praktikum Web 2 Laravel

    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>