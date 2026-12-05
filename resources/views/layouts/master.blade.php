<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Stok Barang</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Dashboard Card Hover Effect -->
    <style>
        .dashboard-card {
            transition: all 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.18) !important;
        }
    </style>

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="{{ route('barang.index') }}">
                <i class="bi bi-box-seam-fill"></i>
                Aplikasi Barang
            </a>

            <!-- Tombol hamburger (untuk HP) -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- Menu sebelah kiri -->
                <ul class="navbar-nav me-auto">

                     @if(auth()->user()->role === 'admin')
                     
                        <li class="nav-item">
                            <a 
                                class="nav-link {{ request()->routeIs  ('dashboard') ? 'active fw-bold' : '' }}"
                                href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2"></i>
                                Dashboard
                            </a>
                        </li>

                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs    ('barang.*') ? 'active fw-bold' : '' }}"
                            href="{{ route('barang.index') }}">
                            <i class="bi bi-box-seam"></i>
                            Barang
                        </a>
                    </li>

                    @if(auth()->user()->role === 'admin')

                        <li class="nav-item">
            
                            <a class="nav-link {{ request()->routeIs   ('activity-log.*') ? 'active fw-bold' : '' }}" href="{{ route('activity-log.index') }}">
                                <i class="bi bi-clock-history"></i>
                                Activity Log
                            </a>
                        </li>

                    @endif

                </ul>

                <!-- User sebelah kanan -->
                @auth

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    
                    <span class="text-white">
                        Halo, {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>

                </div>

                @endauth
            </div>

        </div>
    </nav>

    <main class="container mt-4">
        @yield('content')
    </main>

    <footer class="bg-light border-top py-3 mt-5">
        <div class="container text-center text-muted">

            <small>
                © {{ date('Y') }}
                Aplikasi Inventaris Barang
                • Laravel 13
                • Bootstrap 5
            </small>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    @if(session('success'))

        <script>
            Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            timer: 2000,
            showConfirmButton: false
            });
        </script>
    @endif

    @stack('scripts')


</body>

</html>