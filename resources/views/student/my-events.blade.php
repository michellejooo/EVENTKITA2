@extends('layouts.dashboard')

@section('title', 'Event Saya & E-Tiket — EVENT.KITA')
@section('role_label', 'Portal Mahasiswa')
@section('page_title', 'Event Saya & E-Tiket')

@section('sidebar_menu')
    @include('student.sidebar')
@endsection

@section('content')
<div class="row g-4">
    @forelse($registrations as $idx => $reg)
        @php
            $event = $reg->event;
            $delayClass = 'reveal-delay-' . (($idx % 3) + 1);
            $statusBadge = match($reg->status) {
                'approved' => 'bg-success-subtle text-success',
                'pending' => 'bg-warning-subtle text-warning',
                'cancelled' => 'bg-danger-subtle text-danger',
                default => 'badge-ek-lavender',
            };
        @endphp
        <div class="col-md-6 col-xl-4 reveal-on-scroll {{ $delayClass }}">
            <div class="dashboard-card h-100 d-flex flex-column overflow-hidden">
                <div class="p-4 text-white" style="background: linear-gradient(135deg, #5722A6 0%, #8238CF 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-white text-ek-primary rounded-pill px-3 py-1 fw-semibold">
                            {{ $event->category->name ?? 'Event Kampus' }}
                        </span>
                        <span class="badge {{ $statusBadge }} rounded-pill px-3 py-1 fw-bold">
                            {{ strtoupper($reg->status) }}
                        </span>
                    </div>
                    <h5 class="fw-bold mb-1 text-white">{{ $event->title ?? '-' }}</h5>
                    <div class="small text-white-50 font-monospace">Kode: {{ $reg->registration_code }}</div>
                </div>

                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex flex-column gap-2 small text-ek-secondary mb-4">
                        <div>
                            <i class="bi bi-calendar-event-fill text-ek-primary me-2"></i>
                            {{ optional($event->event_date)->translatedFormat('l, d F Y') }}
                        </div>
                        <div>
                            <i class="bi bi-clock-fill text-ek-violet me-2"></i>
                            {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '-' }} WIB
                        </div>
                        <div>
                            <i class="bi bi-geo-alt-fill me-2" style="color: var(--ek-accent);"></i>
                            {{ $event->venue->name ?? '-' }}
                        </div>
                    </div>

                    <div class="mt-auto d-flex flex-column gap-2">
                        @if($reg->status === 'approved')
                            <a href="{{ route('student.ticket', $reg->id) }}" class="btn btn-ek-accent w-100 rounded-pill py-2 shadow-sm">
                                <i class="bi bi-qr-code me-1"></i> Buka & Cetak E-Tiket
                            </a>
                        @endif

                        <div class="d-flex gap-2">
                            <a href="{{ route('events.show', $event->slug) }}" class="btn btn-outline-ek-primary btn-sm flex-grow-1 rounded-pill">
                                Detail Event
                            </a>
                            @if($reg->status !== 'cancelled' && $event->event_date->isFuture())
                                <form method="POST" action="{{ route('student.registrations.cancel', $reg->id) }}" onsubmit="return confirm('Batalkan pendaftaran pada event ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                        Batal
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="dashboard-card p-5 text-center">
                <div class="stat-icon-box mx-auto mb-3" style="background-color: #EDE9FE; color: var(--ek-primary);">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
                <h5 class="fw-bold mb-1">Belum Ada Tiket Event</h5>
                <p class="text-ek-secondary small mb-3">Anda belum mendaftar pada kegiatan kampus mana pun.</p>
                <a href="{{ route('events.index') }}" class="btn btn-ek-accent rounded-pill px-4">
                    Jelajah Event Sekarang
                </a>
            </div>
        </div>
    @endforelse
</div>
@endsection