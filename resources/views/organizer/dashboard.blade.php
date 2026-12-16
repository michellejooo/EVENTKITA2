@extends('layouts.app')

@section('title', 'Portal Panitia — EVENT.KITA')

@section('content')
<div class="container py-4 py-lg-5">
    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 ek-motion is-visible">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Header Panitia -->
    <div class="ek-hero-stage rounded-4 p-4 p-md-5 text-white mb-4 position-relative overflow-hidden ek-motion">
        <div class="ek-blob-orange" style="right: -50px; top: -60px;"></div>
        <div class="row align-items-center g-3 position-relative" style="z-index: 2;">
            <div class="col-lg-8">
                <span class="ek-ticket-badge text-warning mb-2" style="background: rgba(255,255,255,0.12);">PORTAL PANITIA / UKM</span>
                <h2 class="fw-extrabold mb-1">{{ $user->organization ?? $user->name }}</h2>
                <p class="text-white-50 mb-0">Kelola pengajuan proposal, daftar event aktif, dan laporan penjualan tiket dalam satu tempat.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('organizer.reports') }}" class="btn btn-ek-glossy rounded-pill px-4 py-3">
                    <i class="bi bi-receipt-cutoff"></i> Laporan Tiket & Pembayaran
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan & Notifikasi Penjualan -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 ek-motion ek-delay-1">
            <div class="ek-glass-card rounded-4 p-4 h-100">
                <div class="small text-ek-muted fw-semibold">Total Proposal & Event</div>
                <div class="display-6 fw-extrabold text-ek-deep">{{ $events->count() }}</div>
            </div>
        </div>
        <div class="col-md-4 ek-motion ek-delay-2">
            <div class="ek-glass-card rounded-4 p-4 h-100">
                <div class="small text-ek-muted fw-semibold">Total Pendapatan Tiket</div>
                <div class="h2 fw-extrabold text-ek-orange mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4 ek-motion ek-delay-3">
            <div class="ek-glass-card rounded-4 p-4 h-100">
                <div class="small text-ek-muted fw-semibold mb-1"><i class="bi bi-bell-fill text-ek-violet me-1"></i> Notifikasi Terbaru</div>
                @forelse($notifications->take(2) as $notif)
                    <div class="small border-bottom pb-1 mb-1">
                        <strong>{{ $notif->title }}</strong>
                        <div class="text-ek-muted" style="font-size: 0.78rem;">{{ \Illuminate\Support\Str::limit($notif->message, 75) }}</div>
                    </div>
                @empty
                    <div class="small text-ek-muted">Belum ada notifikasi baru.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- SATU HALAMAN TERPADU: FORM AJUKAN PROPOSAL (KIRI) + DAFTAR PROPOSAL & EVENT (KANAN) -->
    <div class="row g-4">
        <!-- Form Pengajuan Proposal -->
        <div class="col-lg-5 ek-motion">
            <div class="ek-glass-card rounded-4 p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-plus-fill text-ek-orange me-1"></i> Ajukan Proposal Event Baru</h5>
                <form method="POST" action="{{ route('organizer.events.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Acara / Proposal</label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Seminar Nasional AI 2027">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Lokasi / Venue</label>
                            <select name="venue_id" class="form-select" required>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Tanggal</label>
                            <input type="date" name="event_date" class="form-control" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Mulai</label>
                            <input type="time" name="start_time" class="form-control" value="09:00" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Selesai</label>
                            <input type="time" name="end_time" class="form-control" value="14:00" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kuota Peserta</label>
                            <input type="number" name="quota" class="form-control" value="100" min="5" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Harga Tiket (Rp)</label>
                            <input type="number" name="price" class="form-control" value="25000" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi & Detail Proposal</label>
                        <textarea name="description" rows="4" class="form-control" required placeholder="Jelaskan latar belakang, tujuan, susunan acara, dan sasaran peserta..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-ek-glossy w-100 rounded-pill py-2">
                        Kirim Proposal ke Admin <i class="bi bi-send-fill"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Proposal & Event Terpadu -->
        <div class="col-lg-7 ek-motion ek-delay-1">
            <div class="ek-glass-card rounded-4 p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="bi bi-collection-fill text-ek-violet me-1"></i> Daftar Proposal & Event Saya</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr class="small text-ek-muted">
                                <th>Event & Proposal</th>
                                <th>Jadwal</th>
                                <th>Tiket & Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $ev)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $ev->title }}</div>
                                        <div class="small text-ek-muted">{{ $ev->venue->name ?? '-' }}</div>
                                    </td>
                                    <td class="small">{{ $ev->event_date->translatedFormat('d M Y') }}</td>
                                    <td class="small">
                                        <div>{{ $ev->registration_count }} / {{ $ev->quota }}</div>
                                        <div class="fw-semibold text-ek-orange">Rp {{ number_format($ev->price ?? 25000, 0, ',', '.') }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $stBadge = match($ev->status) {
                                                'published' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                                default => 'bg-warning text-dark',
                                            };
                                        @endphp
                                        <span class="badge {{ $stBadge }} rounded-pill px-3">
                                            {{ strtoupper($ev->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-ek-muted">Belum ada proposal atau event diajukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection