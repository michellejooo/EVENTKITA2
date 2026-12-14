@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa — EVENT.KITA')
@section('role_label', 'Portal Mahasiswa')
@section('page_title', 'Dashboard Mahasiswa')

@section('sidebar_menu')
    @include('student.sidebar')
@endsection

@section('content')
<!-- HERO BANNER MAHASISWA -->
<div class="dashboard-banner p-4 p-md-5 mb-4 shadow-sm animate-fade-up">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-white text-ek-primary rounded-pill px-3 py-1 fw-bold mb-2">
                <i class="bi bi-mortarboard-fill text-warning me-1"></i> {{ $user->faculty ?? 'Mahasiswa Aktif Kampus' }}
            </span>
            <h2 class="fw-extrabold mb-2 display-6">
                Halo, <span class="text-gradient-accent">{{ $user->name }}!</span>
            </h2>
            <p class="text-white-50 mb-4 small" style="max-width: 560px;">
                Pantau tiket event yang sudah kamu amankan, cek jadwal kegiatan bulan ini, dan temukan seminar atau workshop baru untuk menambah portofolio kampusmu.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('events.index') }}" class="btn btn-ek-accent px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-compass-fill me-1"></i> Jelajah Event Baru
                </a>
                <a href="{{ route('student.my-events') }}" class="btn btn-light text-ek-primary fw-semibold px-4 py-2 rounded-pill">
                    <i class="bi bi-ticket-perforated-fill me-1"></i> Lihat Tiket Saya
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-flex justify-content-end">
            <div class="bg-white bg-opacity-10 rounded-4 p-4 text-center animate-float border border-white border-opacity-25">
                <i class="bi bi-ticket-detailed-fill display-3 text-warning"></i>
                <div class="fw-bold mt-2">{{ $stats['approved'] }} Tiket Aktif</div>
                <div class="small text-white-50">NIM: {{ $user->nim ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- 4 STAT CARDS WITH COUNTER MOTION -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3 animate-fade-up delay-1">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Total Event Diikuti</div>
                    <div class="stat-number text-ek-primary mt-2 counter-value" data-target="{{ $stats['total'] }}">0</div>
                </div>
                <div class="stat-icon-box bg-primary-subtle text-ek-primary">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
            </div>
            <div class="small text-muted">Registrasi aktif terdaftar</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-2">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Tiket Disetujui</div>
                    <div class="stat-number text-success mt-2 counter-value" data-target="{{ $stats['approved'] }}">0</div>
                </div>
                <div class="stat-icon-box bg-success-subtle text-success">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
            </div>
            <div class="small text-success fw-semibold">Siap digunakan saat hadir</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-3">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Menunggu Konfirmasi</div>
                    <div class="stat-number mt-2 counter-value" style="color: var(--ek-accent);" data-target="{{ $stats['pending'] }}">0</div>
                </div>
                <div class="stat-icon-box" style="background-color: rgba(249, 115, 22, 0.14); color: var(--ek-accent);">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="small text-muted">Verifikasi oleh panitia</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-4">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Kehadiran Tercatat</div>
                    <div class="stat-number text-dark mt-2 counter-value" data-target="{{ $stats['attended'] }}">0</div>
                </div>
                <div class="stat-icon-box bg-info-subtle text-info-emphasis">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
            <div class="small text-primary fw-semibold">Total presensi hadir</div>
        </div>
    </div>
</div>

<div class="row g-4 animate-fade-up delay-5">
    <!-- Jadwal Event Terdekat -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold text-ek-primary mb-0">Jadwal Event Terdekat Anda</h6>
                    <small class="text-muted">Event yang akan datang sesuai tiket pendaftaran</small>
                </div>
                <a href="{{ route('student.my-events') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Nama Event</th>
                            <th>Tanggal & Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($upcomingEvents as$reg)
                        <tr>
                            <td class="fw-bold text-ek-primary">{{ $reg->registration_code }}</td>
                            <td class="fw-semibold">{{ $reg->event->title }}</td>
                            <td>{{ $reg->event->event_date->format('d M Y') }} • {{$reg->event->venue->name ?? '-' }}</td>
                            <td>
                                @if($reg->status === 'approved')
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">Disetujui</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada jadwal event terdekat. Yuk jelajahi event kampus!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Rekomendasi Event -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h6 class="fw-bold text-ek-primary mb-3">Rekomendasi Event untuk Kamu</h6>
            <div class="d-flex flex-column gap-3">
                @forelse($recommendedEvents as$rec)
                <div class="border rounded-4 p-3 stat-card bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge badge-ek-accent rounded-pill">{{ $rec->category->name ?? 'Event' }}</span>
                        <small class="text-muted">{{ $rec->event_date->format('d M Y') }}</small>
                    </div>
                    <div class="fw-bold text-dark mb-1">{{ $rec->title }}</div>
                    <div class="d-flex justify-content-between align-items-center small text-muted">
                        <span><i class="bi bi-geo-alt me-1"></i> {{ $rec->venue->name ?? '-' }}</span>
                        <a href="{{ route('events.show', $rec->slug) }}" class="fw-semibold text-ek-primary text-decoration-none">Detail →</a>
                    </div>
                </div>
                @empty
                <p class="small text-muted mb-0">Semua event terbaru sudah kamu ikuti!</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection