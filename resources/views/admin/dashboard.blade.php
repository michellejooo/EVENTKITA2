@extends('layouts.dashboard')

@section('title', 'Dashboard Administrator — EVENT.KITA')
@section('role_label', 'PORTAL ADMINISTRATOR')
@section('page_title', 'Dashboard Administrator')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 ek-motion is-visible">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 ek-motion is-visible">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    </div>
@endif

<!-- STATISTIK UTAMA -->
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-sm-6 col-xl-3 ek-motion ek-delay-1">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <div class="small text-ek-muted fw-semibold mb-1">Total Pengguna</div>
            <div class="display-6 fw-extrabold text-ek-violet">{{ $stats['total_users'] ?? $stats['users_count'] ?? 0 }}</div>
            <div class="small text-ek-muted mt-1">{{ $stats['mahasiswa_count'] ?? 0 }} Mhs • {{ $stats['panitia_count'] ?? 0 }} Panitia</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 ek-motion ek-delay-2">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <div class="small text-ek-muted fw-semibold mb-1">Proposal Menunggu</div>
            <div class="display-6 fw-extrabold text-ek-orange">{{ $pendingCount ?? $stats['pending_proposals'] ?? 0 }}</div>
            <div class="small text-ek-muted mt-1">Perlu verifikasi detail</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 ek-motion ek-delay-3">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <div class="small text-ek-muted fw-semibold mb-1">Event Tayang</div>
            <div class="display-6 fw-extrabold text-ek-deep">{{ $publishedCount ?? $stats['published_events'] ?? $stats['events_count'] ?? 0 }}</div>
            <div class="small text-ek-muted mt-1">Dari total {{ $stats['total_events'] ?? 0 }} kegiatan</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 ek-motion ek-delay-4">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <div class="small text-ek-muted fw-semibold mb-1">Total Tiket Terbayar</div>
            <div class="h3 fw-extrabold text-success mt-2 mb-1">Rp {{ number_format($totalRevenue ?? $stats['total_revenue'] ?? 0, 0, ',', '.') }}</div>
            <a href="{{ route('admin.reports') }}" class="small fw-semibold text-ek-violet text-decoration-none">
                Buka Laporan Pembayaran <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- NOTIFIKASI & AKSI CEPAT -->
<div class="row g-4 mb-4">
    <div class="col-lg-8 ek-motion">
        <div class="ek-glass-card rounded-4 p-4 h-100 d-flex flex-column justify-content-between"
             style="background: linear-gradient(135deg, rgba(43,15,107,0.95), rgba(109,63,224,0.92)); color: #fff;">
            <div>
                <span class="ek-ticket-badge text-warning mb-2" style="background: rgba(255,255,255,0.12);">
                    PUSAT KENDALI PROPOSAL & KEUANGAN
                </span>
                <h4 class="fw-extrabold mb-2">Proposal & Daftar Event Terpadu</h4>
                <p class="small text-white-50 mb-3">
                    Periksa rincian proposal panitia secara menyeluruh melalui tombol <strong>Detail Proposal</strong> sebelum menyetujui publikasi dan penjualan tiket.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.reports') }}" class="btn btn-ek-glossy rounded-pill px-4 btn-sm">
                    <i class="bi bi-receipt-cutoff me-1"></i> Laporan Tiket & Pembayaran
                </a>
                <a href="{{ route('admin.venues') }}" class="btn btn-outline-light rounded-pill px-4 btn-sm fw-semibold">
                    <i class="bi bi-building me-1"></i> Kelola Venue ({{ $stats['venues_count'] ?? 0 }})
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 ek-motion ek-delay-1">
        <div class="ek-glass-card rounded-4 p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-bell-fill text-ek-orange me-1"></i> Notifikasi Terbaru</h6>
            @forelse($notifications ?? [] as $notif)
                <div class="small border-bottom pb-2 mb-2">
                    <div class="fw-bold text-ek-deep">{{ $notif->title }}</div>
                    <div class="text-ek-muted" style="font-size: 0.78rem;">{{ \Illuminate\Support\Str::limit($notif->message, 80) }}</div>
                </div>
            @empty
                <div class="small text-ek-muted">Belum ada notifikasi proposal baru.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- GABUNGAN PROPOSAL & DAFTAR EVENT + DETAIL PROPOSAL -->
<div class="ek-glass-card rounded-4 p-4 mb-4 ek-motion ek-delay-1">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-0"><i class="bi bi-folder-check text-ek-violet me-1"></i> Proposal & Daftar Event Kampus</h5>
            <span class="small text-ek-muted">Proposal berstatus PENDING otomatis tampil di baris teratas</span>
        </div>
        <a href="{{ route('admin.reports') }}" class="btn btn-sm btn-ek-violet rounded-pill px-3">
            Rekap Pembayaran Tiket
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-ek-muted">
                    <th>Judul Proposal / Event</th>
                    <th>Penyelenggara</th>
                    <th>Jadwal & Venue</th>
                    <th>Harga & Kuota</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($events ?? [] as $ev)
                    <tr>
                        <td>
                            <div class="fw-bold fs-6">{{ $ev->title }}</div>
                            <span class="badge bg-light text-dark border">{{ $ev->category->name ?? 'Umum' }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $ev->organizer->organization ?? $ev->organizer->name ?? '-' }}</div>
                            <div class="text-ek-muted">{{ $ev->organizer->email ?? '' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $ev->event_date?->translatedFormat('d M Y') }}</div>
                            <div class="text-ek-muted">{{ \Carbon\Carbon::parse($ev->start_time)->format('H:i') }} WIB • {{ $ev->venue->name ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-ek-orange">Rp {{ number_format($ev->price ?? 25000, 0, ',', '.') }}</div>
                            <div class="text-ek-muted">{{ $ev->registration_count }} / {{ $ev->quota }} kursi</div>
                        </td>
                        <td>
                            @php
                                $stBadge = match($ev->status) {
                                    'published', 'ongoing' => 'bg-success',
                                    'rejected', 'cancelled' => 'bg-danger',
                                    'pending' => 'bg-warning text-dark',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $stBadge }} rounded-pill px-3">
                                {{ strtoupper($ev->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                <!-- TOMBOL DETAIL PROPOSAL -->
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailProposalModal{{ $ev->id }}">
                                    <i class="bi bi-eye-fill me-1"></i> Detail Proposal
                                </button>

                                @if($ev->status === 'pending')
                                    <form method="POST" action="{{ route('admin.events.approve', $ev->id) }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.events.reject', $ev->id) }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Tolak</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- MODAL DETAIL PROPOSAL LENGKAP -->
                    <div class="modal fade" id="detailProposalModal{{ $ev->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                                <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #2B0F6B, #6D3FE0);">
                                    <div>
                                        <span class="badge bg-warning text-dark rounded-pill mb-1">RINCIAN DETAIL PROPOSAL</span>
                                        <h5 class="modal-title fw-bold">{{ $ev->title }}</h5>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row g-3 small mb-3">
                                        <div class="col-md-6">
                                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                                <div class="text-ek-muted">Organisasi / Panitia Pengaju</div>
                                                <div class="fw-bold">{{ $ev->organizer->organization ?? $ev->organizer->name ?? '-' }}</div>
                                                <div class="text-ek-muted">{{ $ev->organizer->email ?? '' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                                <div class="text-ek-muted">Kategori & Lokasi Venue</div>
                                                <div class="fw-bold">{{ $ev->category->name ?? '-' }} • {{ $ev->venue->name ?? '-' }}</div>
                                                <div class="text-ek-muted">{{ $ev->venue->location ?? 'Area Kampus' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                                <div class="text-ek-muted">Tanggal & Waktu</div>
                                                <div class="fw-bold">{{ $ev->event_date?->translatedFormat('d M Y') }}</div>
                                                <div class="text-ek-muted">{{ \Carbon\Carbon::parse($ev->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($ev->end_time)->format('H:i') }} WIB</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                                <div class="text-ek-muted">Target Kuota</div>
                                                <div class="fw-bold">{{ $ev->quota }} Peserta</div>
                                                <div class="text-ek-muted">Terisi: {{ $ev->registration_count }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                                <div class="text-ek-muted">Usulan Harga Tiket</div>
                                                <div class="fw-bold text-ek-orange fs-6">Rp {{ number_format($ev->price ?? 25000, 0, ',', '.') }}</div>
                                                <div class="text-ek-muted">Status: {{ strtoupper($ev->status) }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($ev->proposal)
                                        <div class="p-3 rounded-3 mb-3 small border" style="background: rgba(109, 63, 224, 0.05);">
                                            <div class="fw-bold text-ek-violet mb-1">Data Tambahan Proposal:</div>
                                            <div>Kontak Penanggung Jawab: <strong>{{ $ev->proposal->organizer_contact ?? '-' }}</strong></div>
                                            <div>Estimasi Anggaran: <strong>Rp {{ number_format($ev->proposal->estimated_budget ?? 0, 0, ',', '.') }}</strong></div>
                                            @if(!empty($ev->proposal->proposal_doc_url))
                                                <div class="mt-1">
                                                    Dokumen Proposal: <a href="{{ $ev->proposal->proposal_doc_url }}" target="_blank" class="fw-bold">Buka Tautan Proposal</a>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="fw-bold small text-ek-deep mb-2">Deskripsi Lengkap & Susunan Proposal:</div>
                                    <div class="p-3 rounded-3 border bg-light small lh-lg" style="white-space: pre-line; max-height: 240px; overflow-y: auto;">{{ $ev->description }}</div>
                                </div>
                                <div class="modal-footer border-0 bg-light">
                                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                    @if($ev->status === 'pending')
                                        <form method="POST" action="{{ route('admin.events.reject', $ev->id) }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak Proposal</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.events.approve', $ev->id) }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-ek-glossy rounded-pill px-4">Setujui & Publikasikan</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-ek-muted">Belum ada proposal atau event terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- LOG AKTIVITAS SISTEM TERBARU -->
<div class="ek-glass-card rounded-4 p-4 ek-motion ek-delay-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h5 class="fw-bold mb-0">Log Aktivitas Sistem Terbaru</h5>
        <a href="{{ route('admin.logs') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
            Lihat Semua Log
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-ek-muted">
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                    <th>Pengguna</th>
                    <th class="text-end">Waktu</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($recentLogs ?? [] as $log)
                    <tr>
                        <td><span class="ek-ticket-badge text-ek-violet">{{ $log->action }}</span></td>
                        <td>{{ $log->description }}</td>
                        <td class="fw-semibold">{{ $log->user->name ?? 'Sistem' }}</td>
                        <td class="text-end text-ek-muted">{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-ek-muted">Belum ada catatan aktivitas terbaru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection