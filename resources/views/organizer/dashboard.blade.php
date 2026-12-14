@extends('layouts.dashboard')

@section('title', 'Dashboard Panitia — EVENT.KITA')
@section('role_label', 'Portal Panitia / Organizer')
@section('page_title', 'Dashboard Panitia')
@section('user_name', 'Panitia HMIF')
@section('user_subtitle', 'Himpunan Mahasiswa Informatika')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
<!-- WELCOME HERO BANNER -->
<div class="dashboard-banner p-4 p-md-5 mb-4 shadow-sm animate-fade-up">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-white text-ek-primary rounded-pill px-3 py-1 fw-bold mb-2">
                <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Ringkasan Organisasi
            </span>
            <h2 class="fw-extrabold mb-2 display-6">
                Halo, <span class="text-gradient-accent">Panitia HMIF!</span> Siap Menggelar Event Berikutnya?
            </h2>
            <p class="text-white-50 mb-4 small" style="max-width: 560px;">
                Pantau pengajuan proposal kegiatan, kuota pendaftar mahasiswa secara real-time, presensi kehadiran, hingga laporan pertanggungjawaban dalam satu dasbor.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ url('/organizer/proposals/create') }}" class="btn btn-ek-accent px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> Ajukan Proposal Baru
                </a>
                <a href="{{ url('/organizer/participants') }}" class="btn btn-light text-ek-primary fw-semibold px-4 py-2 rounded-pill">
                    <i class="bi bi-people-fill me-1"></i> Verifikasi Peserta
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-flex justify-content-end">
            <div class="bg-white bg-opacity-10 rounded-4 p-4 text-center animate-float border border-white border-opacity-25">
                <i class="bi bi-calendar2-week-fill display-3 text-warning"></i>
                <div class="fw-bold mt-2">2 Event Aktif</div>
                <div class="small text-white-50">Bulan Desember 2026</div>
            </div>
        </div>
    </div>
</div>

<!-- 4 STAT CARDS WITH MOTION & MODERN TYPOGRAPHY -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3 animate-fade-up delay-1">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Total Proposal</div>
                    <div class="stat-number text-ek-primary mt-2 counter-value" data-target="4">0</div>
                </div>
                <div class="stat-icon-box bg-primary-subtle text-ek-primary">
                    <i class="bi bi-file-earmark-richtext-fill"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between small">
                <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i> 3 Disetujui</span>
                <span class="text-muted">1 Pending</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-2">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Event Aktif</div>
                    <div class="stat-number text-success mt-2 counter-value" data-target="2">0</div>
                </div>
                <div class="stat-icon-box bg-success-subtle text-success">
                    <i class="bi bi-broadcast"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between small">
                <span class="text-success fw-semibold"><i class="bi bi-arrow-up-right me-1"></i> Sedang Tayang</span>
                <span class="text-muted">Publik</span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-3">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Total Pendaftar</div>
                    <div class="stat-number mt-2 counter-value" style="color: var(--ek-accent);" data-target="180">0</div>
                </div>
                <div class="stat-icon-box" style="background-color: rgba(249, 115, 22, 0.14); color: var(--ek-accent);">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="progress mb-2" style="height: 6px;">
                <div class="progress-bar" style="width: 75%; background-color: var(--ek-accent);"></div>
            </div>
            <div class="small text-muted">75% dari total kuota (240 kursi)</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3 animate-fade-up delay-4">
        <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="stat-label">Laporan Terkirim</div>
                    <div class="stat-number text-dark mt-2 counter-value" data-target="1">0</div>
                </div>
                <div class="stat-icon-box bg-info-subtle text-info-emphasis">
                    <i class="bi bi-journal-check"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between small">
                <span class="text-primary fw-semibold"><i class="bi bi-shield-check me-1"></i> Terverifikasi</span>
                <span class="text-muted">LPJ Selesai</span>
            </div>
        </div>
    </div>
</div>

<!-- CHART + RECENT ACTIVITY TIMELINE -->
<div class="row g-4 mb-4 animate-fade-up delay-4">
    <!-- Grafik Tren Pendaftar -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="fw-bold text-ek-primary mb-0">Statistik Pendaftar per Event</h6>
                    <small class="text-muted">Perbandingan jumlah peserta terdaftar vs kuota</small>
                </div>
                <span class="badge badge-ek-accent rounded-pill px-3 py-2">Semester Ganjil 2026</span>
            </div>

            <div class="d-flex align-items-end justify-content-around text-center pt-3 px-2 border-bottom" style="height: 210px;">
                <div class="d-flex flex-column align-items-center" style="width: 18%;">
                    <span class="small fw-bold text-ek-primary mb-1">142</span>
                    <div class="w-100 bg-ek-primary chart-bar-fill" style="height: 0px;" data-height="155px" title="Tech Summit 2026"></div>
                </div>
                <div class="d-flex flex-column align-items-center" style="width: 18%;">
                    <span class="small fw-bold mb-1" style="color: var(--ek-accent);">38</span>
                    <div class="w-100 chart-bar-fill" style="height: 0px; background-color: var(--ek-accent);" data-height="95px" title="Bootcamp Laravel"></div>
                </div>
                <div class="d-flex flex-column align-items-center" style="width: 18%;">
                    <span class="small fw-bold text-ek-primary mb-1">96</span>
                    <div class="w-100 bg-ek-primary chart-bar-fill" style="height: 0px;" data-height="120px" title="UI/UX Workshop"></div>
                </div>
                <div class="d-flex flex-column align-items-center" style="width: 18%;">
                    <span class="small fw-bold mb-1" style="color: var(--ek-accent);">120</span>
                    <div class="w-100 chart-bar-fill" style="height: 0px; background-color: var(--ek-accent);" data-height="140px" title="Seminar Karier"></div>
                </div>
            </div>
            <div class="d-flex justify-content-around text-center pt-2 small text-muted fw-semibold">
                <div style="width: 18%;">Tech Summit</div>
                <div style="width: 18%;">Bootcamp</div>
                <div style="width: 18%;">UI/UX</div>
                <div style="width: 18%;">Seminar</div>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h6 class="fw-bold text-ek-primary mb-4">Aktivitas & Notifikasi Terbaru</h6>
            <div class="d-flex flex-column gap-3">
                <div class="timeline-item pb-2">
                    <div class="small fw-bold text-dark">Pendaftar Baru: Siti Rahmawati</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Mendaftar di Bootcamp Full-Stack Web Laravel 12 • 10 menit lalu</div>
                </div>
                <div class="timeline-item pb-2">
                    <div class="small fw-bold text-success">Proposal Disetujui Admin</div>
                    <div class="text-muted" style="font-size: 0.78rem;">National Tech & Innovation Summit 2026 siap dipublikasikan • 2 jam lalu</div>
                </div>
                <div class="timeline-item pb-2">
                    <div class="small fw-bold text-dark">15 Peserta Diverifikasi</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Status tiket diubah menjadi Approved • Kemarin</div>
                </div>
                <div class="timeline-item">
                    <div class="small fw-bold text-ek-primary">Proposal Baru Diajukan</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Workshop Cloud & DevOps Dasar menunggu review • 2 hari lalu</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABEL STATUS PROPOSAL -->
<div class="card border-0 shadow-sm rounded-4 p-4 animate-fade-up delay-5">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
        <div>
            <h6 class="fw-bold text-ek-primary mb-0">Status Proposal Terbaru</h6>
            <small class="text-muted">Daftar pengajuan kegiatan organisasi Anda</small>
        </div>
        <a href="{{ url('/organizer/proposals') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            Kelola Semua Proposal <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Judul Kegiatan</th>
                    <th>Tanggal Pelaksanaan</th>
                    <th>Venue</th>
                    <th>Estimasi Peserta</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody class="small">
                <tr>
                    <td class="fw-bold text-dark">National Tech & Innovation Summit 2026</td>
                    <td>20 Des 2026 • 09:00 WIB</td>
                    <td>Auditorium Utama</td>
                    <td>200 Orang</td>
                    <td><span class="badge bg-success-subtle text-success rounded-pill px-3 py-2"><i class="bi bi-check-circle me-1"></i> Approved</span></td>
                </tr>
                <tr>
                    <td class="fw-bold text-dark">Workshop Cloud & DevOps Dasar</td>
                    <td>18 Jan 2027 • 13:00 WIB</td>
                    <td>Lab Komputer Terpadu 1</td>
                    <td>50 Orang</td>
                    <td><span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2"><i class="bi bi-hourglass-split me-1"></i> Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection