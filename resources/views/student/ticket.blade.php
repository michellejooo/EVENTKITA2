<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket {{ $registration->registration_code }} — EVENT.KITA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background-color: #F7F4FF; }
        .ticket-card {
            max-width: 720px;
            margin: 2rem auto;
            border-radius: 24px;
            overflow: hidden;
            background: #FFFFFF;
            box-shadow: 0 20px 40px rgba(87, 34, 166, 0.16);
        }
        .ticket-header {
            background: linear-gradient(135deg, #5722A6 0%, #8238CF 100%);
            color: #FFFFFF;
            padding: 2rem;
        }
        .ticket-divider {
            border-top: 2px dashed #B7A1F5;
            position: relative;
        }
        @media print {
            body { background: #FFFFFF; }
            .no-print { display: none !important; }
            .ticket-card { box-shadow: none; border: 1px solid #CBD5E1; margin: 0 auto; }
        }
    </style>
</head>
<body>

<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mx-auto mb-3 no-print" style="max-width: 720px;">
        <a href="{{ route('student.my-events') }}" class="btn btn-outline-ek-primary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Event Saya
        </a>
        <button onclick="window.print()" class="btn btn-ek-accent rounded-pill px-4 shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="ticket-card animate-fade-up">
        <div class="ticket-header">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-extrabold fs-5">EVENT<span style="color: #FF6B35;">.</span>KITA</span>
                <span class="badge px-3 py-2 rounded-pill text-white" style="background-color: #FF6B35;">TIKET RESMI • APPROVED</span>
            </div>
            <span class="badge bg-white text-ek-primary rounded-pill px-3 py-1 fw-semibold mb-2">
                {{ $registration->event->category->name ?? 'Event Kampus' }}
            </span>
            <h3 class="fw-extrabold mb-1">{{ $registration->event->title }}</h3>
            <div class="small text-white-50">
                Penyelenggara: {{ $registration->event->organizer->organization ?? $registration->event->organizer->name }}
            </div>
        </div>

        <div class="p-4">
            <div class="row g-3 small mb-3">
                <div class="col-sm-6">
                    <div class="text-ek-secondary">Nama Peserta</div>
                    <div class="fw-bold fs-6">{{ $registration->user->name }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-ek-secondary">NIM / Fakultas</div>
                    <div class="fw-bold">{{ $registration->user->nim ?? '-' }} • {{ $registration->user->faculty ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-ek-secondary">Tanggal & Waktu</div>
                    <div class="fw-bold">
                        {{ $registration->event->event_date->translatedFormat('l, d F Y') }}<br>
                        {{ \Carbon\Carbon::parse($registration->event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($registration->event->end_time)->format('H:i') }} WIB
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="text-ek-secondary">Lokasi / Venue</div>
                    <div class="fw-bold">{{ $registration->event->venue->name ?? '-' }} ({{ $registration->event->venue->location ?? '' }})</div>
                </div>
            </div>
        </div>

        <div class="ticket-divider"></div>

        <div class="p-4 bg-ek-soft-lavender d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
            <div>
                <div class="small text-ek-secondary">Kode Registrasi / Check-in</div>
                <div class="fw-extrabold fs-4 text-ek-primary font-monospace">{{ $registration->registration_code }}</div>
                <div class="small text-ek-secondary">Tunjukkan kode ini kepada panitia saat registrasi ulang di lokasi acara.</div>
            </div>
            <div class="bg-white border rounded-4 p-3 text-center">
                <i class="bi bi-qr-code display-4 text-ek-primary"></i>
                <div class="fw-bold mt-1 text-ek-violet" style="font-size: 0.7rem;">VALID PASS</div>
            </div>
        </div>
    </div>
</div>

</body>
</html>