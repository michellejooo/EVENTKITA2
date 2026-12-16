@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa — EVENT.KITA')

@section('content')
@php
    $notifList = collect($notifications ?? []);
    if ($notifList->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('app_notifications')) {
        $notifList = \Illuminate\Support\Facades\DB::table('app_notifications')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(6)
            ->get();
    }
    $unreadNotifCount = $notifList->where('is_read', false)->count();
@endphp

<div class="container py-4 py-lg-5">
    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 ek-motion is-visible">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Header Profil + Tombol Bel Notifikasi -->
    <div class="ek-hero-stage rounded-4 p-4 p-md-5 text-white mb-4 position-relative overflow-hidden ek-motion">
        <div class="ek-blob-orange" style="right: -50px; top: -60px;"></div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative" style="z-index: 2;">
            <div>
                <span class="ek-ticket-badge text-warning mb-2" style="background: rgba(255,255,255,0.12);">
                    PORTAL MAHASISWA
                </span>
                <h2 class="fw-extrabold mb-1">Halo, {{ $user->name }}!</h2>
                <p class="text-white-50 mb-0">
                    {{ $user->nim ?? 'Mahasiswa Aktif' }} • {{ $user->faculty ?? 'Universitas' }}
                </p>
            </div>

            <!-- TOMBOL BEL NOTIFIKASI DI HEADER DASHBOARD -->
            <div>
                <button type="button"
                        class="btn btn-light rounded-pill px-4 py-2 fw-bold position-relative shadow-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#studentNotifModal">
                    <i class="bi bi-bell-fill text-ek-orange me-1"></i> Notifikasi Pembayaran
                    @if($unreadNotifCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $unreadNotifCount }}
                        </span>
                    @endif
                </button>
            </div>
        </div>
    </div>

    <!-- Navigasi Sub-Halaman Mahasiswa -->
    <div class="d-flex flex-wrap gap-2 mb-4 ek-motion ek-delay-1">
        <a href="{{ route('student.dashboard') }}" class="btn btn-ek-glossy rounded-pill px-4 btn-sm">Ringkasan</a>
        <a href="{{ route('student.my-events') }}" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">Tiket & Event Saya</a>
        <a href="{{ route('student.calendar') }}" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">Kalender Jadwal</a>
        <a href="{{ route('student.history') }}" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold">Riwayat</a>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 ek-motion ek-delay-1">
            <div class="ek-glass-card rounded-4 p-4">
                <div class="small text-ek-muted fw-semibold">Total Tiket Diambil</div>
                <div class="display-6 fw-extrabold text-ek-deep">{{ $registrations->count() }}</div>
            </div>
        </div>
        <div class="col-md-4 ek-motion ek-delay-2">
            <div class="ek-glass-card rounded-4 p-4">
                <div class="small text-ek-muted fw-semibold">Event Mendatang</div>
                <div class="display-6 fw-extrabold text-ek-violet">{{ $upcomingCount }}</div>
            </div>
        </div>
        <div class="col-md-4 ek-motion ek-delay-3">
            <div class="ek-glass-card rounded-4 p-4">
                <div class="small text-ek-muted fw-semibold">Total Kehadiran</div>
                <div class="display-6 fw-extrabold text-ek-orange">{{ $attendedCount }}</div>
            </div>
        </div>
    </div>

    <!-- Daftar Tiket Terbaru -->
    <div class="ek-glass-card rounded-4 p-4 ek-motion ek-delay-2">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">E-Tiket & Pendaftaran Terbaru</h5>
            <a href="{{ route('events.index') }}" class="btn btn-sm btn-ek-violet rounded-pill px-3">Cari Event Baru</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="small text-ek-muted">
                        <th>Kode Tiket</th>
                        <th>Nama Event</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations->take(5) as $reg)
                        <tr>
                            <td class="font-monospace fw-bold text-ek-violet">{{ $reg->registration_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $reg->event->title ?? '-' }}</div>
                                <div class="small text-ek-muted">{{ $reg->event->venue->name ?? '' }}</div>
                            </td>
                            <td class="small">{{ $reg->event?->event_date?->translatedFormat('d M Y') }}</td>
                            <td>
                                @php
                                    $badgeClass = match($reg->status) {
                                        'attended' => 'bg-success',
                                        'approved' => 'bg-primary',
                                        'cancelled' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} rounded-pill px-3">
                                    {{ strtoupper($reg->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if(in_array($reg->status, ['approved', 'attended']))
                                    <a href="{{ \Illuminate\Support\Facades\Route::has('student.registrations.ticket') ? route('student.registrations.ticket', $reg->id) : route('student.my-events') }}"
                                       class="btn btn-sm btn-ek-glossy rounded-pill px-3">
                                        E-Tiket
                                    </a>
                                @else
                                    <span class="text-ek-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-ek-muted">Belum ada pendaftaran tiket event.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DAFTAR NOTIFIKASI PEMBAYARAN TIKET -->
<div class="modal fade" id="studentNotifModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #2B0F6B, #6D3FE0);">
                <h5 class="modal-title fw-bold"><i class="bi bi-bell-fill text-warning me-2"></i>Notifikasi Pembayaran & Tiket</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3" style="max-height: 380px; overflow-y: auto;">
                @forelse($notifList as $nf)
                    <div class="p-3 rounded-3 mb-2 border {{ !$nf->is_read ? 'bg-light border-primary' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small text-ek-deep">{{ $nf->title }}</span>
                            @if(!$nf->is_read)
                                <span class="badge bg-danger rounded-pill">BARU</span>
                            @endif
                        </div>
                        <p class="small text-ek-muted mb-0">{{ $nf->message }}</p>
                    </div>
                @empty
                    <div class="text-center py-4 text-ek-muted small">
                        <i class="bi bi-envelope-check fs-2 d-block mb-2 text-ek-violet"></i>
                        Notifikasi otomatis akan muncul di sini setiap kali Anda berhasil membeli & membayar tiket event.
                    </div>
                @endforelse
            </div>
            <div class="modal-footer border-0 bg-light">
                @if($unreadNotifCount > 0 && \Illuminate\Support\Facades\Route::has('student.notifications.read'))
                    <form method="POST" action="{{ route('student.notifications.read') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-ek-violet rounded-pill px-3">Tandai Semua Dibaca</button>
                    </form>
                @endif
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection