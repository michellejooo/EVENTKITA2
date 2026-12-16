<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Tidak Ditemukan — EVENT.KITA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ek-hero-stage d-flex align-items-center min-vh-100 text-white">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>
    <div class="container text-center position-relative" style="max-width: 500px; z-index: 2;">
        <div class="ek-glass-hero rounded-4 p-5">
            <span class="ek-ticket-badge text-warning mb-3" style="background: rgba(255,255,255,0.12);">TICKET NOT FOUND</span>
            <h1 class="display-3 fw-extrabold mb-1">404</h1>
            <h5 class="fw-bold mb-2">Halaman Tidak Ditemukan</h5>
            <p class="small text-white-50 mb-4">
                Tautan event atau halaman yang Anda tuju sudah dipindahkan atau tidak tersedia.
            </p>
            <a href="{{ url('/events') }}" class="btn btn-ek-glossy rounded-pill px-4">
                <i class="bi bi-ticket-perforated-fill"></i> Jelajah Event
            </a>
        </div>
    </div>
</body>
</html>