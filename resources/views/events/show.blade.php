@extends('layouts.app')

@section('title', $event->title . ' — EVENT.KITA')

@section('content')
<section class="py-5 bg-ek-soft-lavender min-vh-100">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success rounded-4 mb-4 shadow-sm animate-fade-up">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-4 mb-4 shadow-sm animate-fade-up">{{ session('error') }}</div>
        @endif

        <div class="mb-4 animate-fade-up">
            <a href="{{ route('events.index') }}" class="btn btn-outline-ek-primary rounded-pill px-4 btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Jelajah Event
            </a>
        </div>

        <div class="row g-4">
            <!-- Kolom Kiri: Poster & Informasi Utama -->
            <div class="col-lg-8 reveal-on-scroll reveal-left">
                <div class="bg-white rounded-4 shadow-sm overflow-hidden border">
                    @php
                        $banner = $event->poster
                            ? asset('storage/' . $event->poster)
                            : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80';
                    @endphp
                    <div style="height: 340px; overflow: hidden; position: relative;">
                        <img src="{{ $banner }}" alt="{{ $event->title }}" class="w-100 h-100" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 m-3 d-flex gap-2">
                            <span class="badge bg-ek-primary rounded-pill px-3 py-2 shadow-sm">
                                {{ $event->category->name ?? 'Event Kampus' }}
                            </span>
                            <span class="badge bg-white text-ek-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                                {{ strtoupper($event->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4 p-md-5">
                        <div class="small fw-semibold text-ek-violet mb-2">
                            <i class="bi bi-building me-1"></i> Diselenggarakan oleh: {{ $event->organizer->organization ?? $event->organizer->name }}
                        </div>
                        <h1 class="fw-extrabold mb-4" style="color: var(--ek-dark-text);">{{ $event->title }}</h1>

                        <h5 class="fw-bold text-ek-primary mb-2">Deskripsi Kegiatan</h5>
                        <p class="text-ek-secondary mb-4" style="white-space: pre-line;">{{ $event->description }}</p>

                        @if($event->documentations->count() > 0)
                            <hr class="my-4">
                            <h5 class="fw-bold text-ek-primary mb-3">Dokumentasi & Materi Acara</h5>
                            <div class="row g-3">
                                @foreach($event->documentations as $doc)
                                    <div class="col-md-6 reveal-on-scroll">
                                        <div class="p-3 rounded-4 bg-ek-soft-lavender border d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold small">{{ $doc->title }}</div>
                                                <div class="small text-ek-secondary">{{ strtoupper($doc->file_type) }}</div>
                                            </div>
                                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-ek-primary rounded-pill px-3">
                                                Unduh
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Jadwal, Lokasi & Tombol Pendaftaran -->
            <div class="col-lg-4 reveal-on-scroll reveal-right">
                <div class="bg-white rounded-4 shadow-sm p-4 border sticky-top" style="top: 95px;">
                    <h5 class="fw-bold text-ek-primary mb-3">Informasi Pelaksanaan</h5>

                    <div class="d-flex flex-column gap-3 small mb-4">
                        <div class="d-flex gap-3">
                            <div class="stat-icon-box flex-shrink-0" style="width: 42px; height: 42px; background-color: #EDE9FE; color: var(--ek-primary); font-size: 1.1rem;">
                                <i class="bi bi-calendar-event-fill"></i>
                            </div>
                            <div>
                                <div class="text-ek-secondary">Tanggal</div>
                                <div class="fw-bold">{{ $event->event_date->translatedFormat('l, d F Y') }}</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="stat-icon-box flex-shrink-0" style="width: 42px; height: 42px; background-color: #FFE4D6; color: var(--ek-accent); font-size: 1.1rem;">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div>
                                <div class="text-ek-secondary">Waktu</div>
                                <div class="fw-bold">{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="stat-icon-box flex-shrink-0" style="width: 42px; height: 42px; background-color: #F3E8FF; color: var(--ek-violet); font-size: 1.1rem;">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <div class="text-ek-secondary">Lokasi / Venue</div>
                                <div class="fw-bold">{{ $event->venue->name ?? '-' }}</div>
                                <div class="text-ek-secondary">{{ $event->venue->location ?? '' }}</div>
                            </div>
                        </div>
                    </div>

                    @php
                        $pct = $event->quota > 0 ? min(100, round(($event->registration_count / $event->quota) * 100)) : 0;
                        $remaining = max(0, $event->quota - $event->registration_count);
                    @endphp

                    <div class="p-3 rounded-4 bg-ek-soft-lavender mb-4">
                        <div class="d-flex justify-content-between small fw-semibold mb-1">
                            <span>Kuota Peserta</span>
                            <span class="text-ek-primary">{{ $event->registration_count }} / {{ $event->quota }}</span>
                        </div>
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar" style="width: {{ $pct }}%; background-color: var(--ek-accent);"></div>
                        </div>
                        <div class="small text-ek-secondary">Tersisa <strong>{{ $remaining }} kursi</strong> • Tutup: {{ $event->registration_deadline->format('d M Y') }}</div>
                    </div>

                    @auth
                        @if(auth()->user()->role === 'mahasiswa')
                            @if($existingRegistration && $existingRegistration->status !== 'cancelled')
                                <div class="alert alert-success rounded-3 small mb-3">
                                    <i class="bi bi-check-circle-fill me-1"></i> Anda sudah terdaftar (Kode: <strong>{{ $existingRegistration->registration_code }}</strong>)
                                </div>
                                <a href="{{ route('student.my-events') }}" class="btn btn-ek-primary w-100 rounded-pill py-2">
                                    Lihat E-Tiket Saya
                                </a>
                            @elseif($remaining <= 0)
                                <button class="btn btn-secondary w-100 rounded-pill py-2" disabled>Kuota Sudah Penuh</button>
                            @else
                                <form method="POST" action="{{ route('student.events.register', $event->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-ek-accent w-100 rounded-pill py-3 shadow-sm">
                                        Daftar Event Sekarang <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-info rounded-3 small mb-0">
                                Pendaftaran peserta hanya tersedia untuk akun Mahasiswa.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ek-accent w-100 rounded-pill py-3 shadow-sm">
                            Masuk untuk Mendaftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
@endsection