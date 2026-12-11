<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Inventaris Barang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/halaman-depan.css') }}" rel="stylesheet">
</head>

<body class="depan">
    @php
        $tujuanAplikasi = auth()->check() && auth()->user()->role === 'admin'
            ? route('dashboard')
            : route('barang.index');
    @endphp

    <header class="container depan-atas">
        <a class="merek" href="/">
            <i class="bi bi-box-seam-fill" aria-hidden="true"></i>
            Inventaris Barang
        </a>

        <nav class="d-flex gap-2">
            @auth
                <a class="btn btn-sm btn-primary" href="{{ $tujuanAplikasi }}">Buka aplikasi</a>
            @else
                <a class="btn btn-sm btn-link text-decoration-none" href="{{ route('login') }}">Masuk</a>
                @if (Route::has('register'))
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('register') }}">Daftar</a>
                @endif
            @endauth
        </nav>
    </header>

    <main class="container">
        <section class="row align-items-center gy-5 gx-lg-5 depan-hero">
            <div class="col-lg-6">
                <h1 class="judul-besar mb-3">Tahu isi rak tanpa hitung ulang.</h1>
                <p class="mb-4">
                    Catat barang beserta gambarnya, lalu lihat langsung mana yang masih aman,
                    mulai menipis, atau sudah habis.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a class="btn btn-primary" href="{{ $tujuanAplikasi }}">Buka aplikasi</a>
                    @else
                        <a class="btn btn-primary" href="{{ route('login') }}">Masuk ke aplikasi</a>
                        @if (Route::has('register'))
                            <a class="btn btn-outline-dark" href="{{ route('register') }}">Buat akun</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="col-lg-6">
                <div class="panel-rak">
                    @include('partials.rak-stok')
                </div>
            </div>
        </section>

        <section class="depan-fitur">
            <h2 class="mb-4">Yang bisa dikerjakan Admin</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
                    <h3 class="mt-2">Dashboard grafik</h3>
                    <p>Total stok, nilai inventaris, dan kondisi stok dalam satu halaman.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                    <h3 class="mt-2">Ekspor PDF</h3>
                    <p>Isi laporan mengikuti pencarian dan filter yang sedang dipakai.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                    <h3 class="mt-2">Activity Log</h3>
                    <p>Catatan siapa yang menambah, mengubah, atau menghapus barang.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-top py-3 mt-5">
        <div class="container text-center text-muted">
            <small>© {{ date('Y') }} Aplikasi Inventaris Barang • Laravel 13 • Bootstrap 5</small>
        </div>
    </footer>
</body>

</html>
