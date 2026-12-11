<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($judul) ? $judul.' - ' : '' }}Aplikasi Inventaris Barang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/halaman-depan.css') }}" rel="stylesheet">
</head>

<body class="halaman-auth">
    <div class="auth">
        <aside class="auth-panel">
            <a class="merek merek-terang" href="/">
                <i class="bi bi-box-seam-fill" aria-hidden="true"></i>
                Inventaris Barang
            </a>

            <p class="auth-slogan">Tahu isi rak tanpa hitung ulang.</p>

            @include('partials.rak-stok')
        </aside>

        <main class="auth-isi">
            <div class="auth-kotak">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>
