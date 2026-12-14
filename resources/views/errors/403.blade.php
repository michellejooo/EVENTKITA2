<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — EVENT.KITA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ek-soft-lavender d-flex align-items-center min-vh-100">
    <div class="container text-center animate-fade-up" style="max-width: 520px;">
        <div class="bg-white rounded-4 shadow-sm p-5 border">
            <div class="stat-icon-box mx-auto mb-3" style="width: 68px; height: 68px; font-size: 2rem; background-color: #FFE4D6; color: var(--ek-accent);">
                <i class="bi bi-shield-exclamation"></i>
            </div>
            <h1 class="fw-extrabold text-ek-primary display-4 mb-1">403</h1>
            <h5 class="fw-bold mb-2">Akses Halaman Dibatasi</h5>
            <p class="text-ek-secondary small mb-4">
                Maaf, peran akun Anda tidak memiliki izin untuk membuka halaman ini. Pastikan Anda masuk menggunakan portal yang sesuai.
            </p>
            <a href="{{ url('/') }}" class="btn btn-ek-primary rounded-pill px-4">
                <i class="bi bi-house-door-fill me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>