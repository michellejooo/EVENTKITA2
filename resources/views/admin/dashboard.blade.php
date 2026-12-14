@extends('layouts.dashboard')

@section('title', 'Dashboard Admin — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Dashboard Administrator')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
<!-- ADMIN HERO BANNER -->
<div class="dashboard-banner p-4 p-md-5 mb-4 shadow-sm animate-fade-up">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-white text-ek-primary rounded-pill px-3 py-1 fw-bold mb-2">
                <i class="bi bi-shield-lock-fill text-warning me-1"></i> Pusat Kendali Platform Kampus
            </span>
            <h2 class="fw-extrabold mb-2 display-6">
                Selamat Datang, <span class="text-gradient-accent">{{ auth()->user()->name }}</span>
            </h2>
            <p class="text-white-50 mb-4 small" style="max-width: 560px;">
                Kelola seluruh pengguna kampus, tinjau proposal kegiatan mahasiswa yang masuk, atur ketersediaan venue, dan pantau aktivitas sistem secara menyeluruh.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.proposals') }}" class="btn btn-ek-accent px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-check2-square me-1"></i> Tinjau Proposal ({{ $stats['pending_proposals'] }} Pending)
                </a>
                <a href="{{ route('admin.users') }}" class="btn btn-light text-ek-primary fw-semibold px-4 py-2 rounded-pill">
                    <i class="bi bi-people-fill me-1"></i> Kelola Pengguna
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-flex justify-content-end">
            <div class="bg-white bg-opacity-10 rounded-4 p-4 text-center animate-float border border-white border-opacity-25">
                <i class="bi bi-building-check display-3 text-warning"></i>
                <div class="fw-bold mt-2">Sistem Aktif</div>
                <div class="small text-white-50">{{ $stats['venues_count'] }} Venue • {{ $stats['categories_count'] }} Kategori</div>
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
                    <div class="stat-label">Total Pengguna</div>
                    <div class="stat-number text-ek-primary mt-2 counter-value" data-target="{{ $stats['total_users'] }}">0</div>
                </div>
                <div class="stat-icon-box bg-primary-subtle text-ek-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="small text-muted">{{ $stats['mahasiswa_count'] }} Mahasiswa • {{ $stats['panitia_count'] }} Panitia • {{ $stats['admin_count'] }} Admin</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-2">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Proposal Menunggu</div>
                    <div class="stat-number mt-2 counter-value" style="color: var(--ek-accent);" data-target="{{ $stats['pending_proposals'] }}">0</div>
                </div>
                <div class="stat-icon-box" style="background-color: rgba(249, 115, 22, 0.14); color: var(--ek-accent);">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="small text-warning-emphasis fw-semibold">Memerlukan review Admin</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-3">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Total Event Kampus</div>
                    <div class="stat-number text-success mt-2 counter-value" data-target="{{ $stats['total_events'] }}">0</div>
                </div>
                <div class="stat-icon-box bg-success-subtle text-success">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
            </div>
            <div class="small text-success fw-semibold"><i class="bi bi-broadcast me-1"></i> {{ $stats['published_events'] }} Event tayang publik</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-4">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Total Registrasi</div>
                    <div class="stat-number text-dark mt-2 counter-value" data-target="{{ $stats['total_registrations'] }}">0</div>
                </div>
                <div class="stat-icon-box bg-info-subtle text-info-emphasis">
                    <i class="bi bi-ticket-detailed-fill"></i>
                </div>
            </div>
            <div class="small text-muted">Akumulasi tiket mahasiswa aktif</div>
        </div>
    </div>
</div>

<!-- ANTRIAN PROPOSAL & LOG SISTEM -->
<div class="row g-4 animate-fade-up delay-5">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-ek-primary mb-0">Proposal Menunggu Review</h6>
                <a href="{{ route('admin.proposals') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Organisasi</th>
                            <th>Judul Proposal</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($pendingProposals as $prop)
                        <tr>
                            <td class="fw-semibold">{{ $prop->organizer_name }}</td>
                            <td>{{ $prop->event_title }}</td>
                            <td>{{ $prop->event_date->format('d M Y') }}</td>
                            <td><a href="{{ route('admin.proposals') }}" class="btn btn-sm btn-ek-primary rounded-3">Tinjau</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Tidak ada proposal pending saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold text-ek-primary mb-0">Log Aktivitas Sistem</h6>
                <a href="{{ route('admin.logs') }}" class="small text-decoration-none fw-semibold">Semua Log →</a>
            </div>
            <div class="d-flex flex-column gap-3">
                @forelse($recentLogs as $log)
                <div class="timeline-item pb-2">
                    <div class="small fw-bold text-dark">{{ $log->action }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        {{ $log->description }} • {{ $log->created_at->diffForHumans() }}
                    </div>
                </div>
                @empty
                <p class="small text-muted mb-0">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection