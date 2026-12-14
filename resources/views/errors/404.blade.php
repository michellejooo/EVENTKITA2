<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Tidak Ditemukan — EVENT.KITA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ek-soft-lavender d-flex align-items-center min-vh-100">
    <div class="container text-center animate-fade-up" style="max-width: 520px;">
        <div class="bg-white rounded-4 shadow-sm p-5 border">
            <div class="stat-icon-box mx-auto mb-3" style="width: 68px; height: 68px; font-size: 2rem; background-color: #EDE9FE; color: var(--ek-primary);">
                <i class="bi bi-compass"></i>
            </div>
            <h1 class="fw-extrabold text-ek-primary display-4 mb-1">404</h1>
            <h5 class="fw-bold mb-2">Halaman Tidak Ditemukan</h5>
            <p class="text-ek-secondary small mb-4">
                Tautan event atau halaman yang Anda tuju mungkin sudah dipindahkan, dihapus, atau alamat URL-nya keliru.
            </p>
            <a href="{{ url('/events') }}" class="btn btn-ek-accent rounded-pill px-4">
                <i class="bi bi-search me-1"></i> Jelajah Event Kampus
            </a>
        </div>
    </div>
</body>
</html>