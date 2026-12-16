<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — EVENT.KITA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ek-hero-stage d-flex align-items-center min-vh-100 text-white">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>
    <div class="container text-center position-relative" style="max-width: 500px; z-index: 2;">
        <div class="ek-glass-hero rounded-4 p-5">
            <span class="ek-quota-stamp mb-3" style="transform: none;">ACCESS DENIED</span>
            <h1 class="display-3 fw-extrabold mb-1">403</h1>
            <h5 class="fw-bold mb-2">Akses Halaman Dibatasi</h5>
            <p class="small text-white-50 mb-4">
                Peran akun Anda tidak memiliki izin untuk membuka halaman ini.
            </p>
            <a href="{{ url('/') }}" class="btn btn-ek-glossy rounded-pill px-4">
                <i class="bi bi-house-door-fill"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>