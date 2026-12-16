@extends('layouts.app')

@section('title', 'E-Tiket ' . ($registration->event->title ?? 'Event') . ' — EVENT.KITA')

@section('content')
@php
    $event = $registration->event;
    $holder = $registration->user ?? auth()->user();
@endphp

<section class="py-5">
    <div class="container" style="max-width: 780px;">
        <!-- Tombol Navigasi Atas (Sembunyi saat Print) -->
        <div class="d-flex justify-content-between align-items-center mb-4 d-print-none ek-motion">
            <a href="{{ route('student.my-events') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Event Saya
            </a>
            <button type="button" onclick="window.print()" class="btn btn-ek-glossy rounded-pill px-4">
                <i class="bi bi-printer-fill"></i> Cetak / Simpan PDF
            </button>
        </div>

        <!-- KARTU E-TIKET UTAMA -->
        <div class="ek-glass-card rounded-4 overflow-hidden shadow-lg ek-motion ek-motion-scale">
            <!-- Header Tiket -->
            <div class="p-4 p-md-5 text-white position-relative" style="background: linear-gradient(135deg, #2B0F6B 0%, #6D3FE0 100%);">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <span class="fw-extrabold fs-5 font-display">
                        EVENT<span style="color: #FF844B;">.</span>KITA
                    </span>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                        <i class="bi bi-patch-check-fill me-1"></i> TERVERIFIKASI
                    </span>
                </div>

                <div class="small text-uppercase fw-bold text-warning mb-1" style="letter-spacing: 0.08em;">
                    OFFICIAL EVENT E-TICKET • {{ $event->category->name ?? 'CAMPUS EVENT' }}
                </div>
                <h2 class="fw-extrabold mb-2">{{ $event->title }}</h2>
                <div class="small text-white-50">
                    Diselenggarakan oleh <strong class="text-white">{{ $event->organizer->organization ?? $event->organizer->name }}</strong>
                </div>
            </div>

            <!-- Garis Sobekan Tiket -->
            <div style="border-top: 3px dashed rgba(109, 63, 224, 0.35);"></div>

            <!-- Isi Detail Peserta, Jadwal & QR -->
            <div class="p-4 p-md-5 bg-white">
                <div class="row g-4 align-items-center">
                    <div class="col-md-8">
                        <div class="row g-3 small">
                            <div class="col-sm-6">
                                <div class="text-ek-muted mb-1">Nama Peserta</div>
                                <div class="fw-bold fs-6">{{ $holder->name }}</div>
                                @if(!empty($holder->nim))
                                    <div class="text-ek-muted">NIM: {{ $holder->nim }}</div>
                                @endif
                            </div>

                            <div class="col-sm-6">
                                <div class="text-ek-muted mb-1">Status Tiket</div>
                                <div class="fw-bold text-success">Aktif (Siap Scan)</div>
                                <div class="text-ek-muted">Admit One</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-ek-muted mb-1">Tanggal & Waktu</div>
                                <div class="fw-bold">{{ $event->event_date->translatedFormat('l, d F Y') }}</div>
                                <div class="text-ek-muted">{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-ek-muted mb-1">Lokasi / Venue</div>
                                <div class="fw-bold">{{ $event->venue->name ?? '-' }}</div>
                                <div class="text-ek-muted">{{ $event->venue->location ?? 'Kampus' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: QR Code & Kode Registrasi -->
                    <div class="col-md-4 text-center">
                        <div class="p-3 rounded-4 border d-inline-block" style="background: var(--surface-muted); border-style: dashed !important;">
                            <i class="bi bi-qr-code text-ek-deep d-block lh-1" style="font-size: 6.5rem;"></i>
                            <div class="font-monospace fw-extrabold fs-6 text-ek-violet mt-2">
                                {{ $registration->registration_code }}
                            </div>
                            <div class="text-ek-muted" style="font-size: 0.72rem;">Tunjukkan ke panitia saat masuk</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection