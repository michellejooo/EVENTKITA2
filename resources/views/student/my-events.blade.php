@extends('layouts.dashboard')

@section('title', 'Event Saya & E-Tiket — EVENT.KITA')
@section('role_label', 'PORTAL MAHASISWA')
@section('page_title', 'Event Saya & E-Tiket')

@section('sidebar_menu')
    @include('student.sidebar')
@endsection

@section('content')
@php
    $stubColors = ['#6D3FE0', '#FF6B2C', '#3B82F6', '#10B981', '#EC4899', '#8B5CF6'];
@endphp

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4 ek-motion">
    <p class="small text-ek-muted mb-0">Kelola seluruh E-Tiket digital dan status pendaftaran kegiatan kampusmu.</p>
    <a href="{{ route('events.index') }}" class="btn btn-ek-glossy rounded-pill px-4 btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Event dari Direktori
    </a>
</div>

<div class="row g-4">
    @forelse($registrations ?? [] as $idx => $reg)
        @php
            $event = $reg->event;
            if (!$event) continue;

            $stubColor = $stubColors[($event->category_id ?? $idx) % count($stubColors)];
            $eventDate = $event->event_date instanceof \Carbon\Carbon
                ? $event->event_date
                : \Carbon\Carbon::parse($event->event_date);
            $delayClass = 'ek-delay-' . (($idx % 4) + 1);
            $statusBadge = match($reg->status) {
                'approved' => 'text-success',
                'pending' => 'text-warning',
                'cancelled' => 'text-danger',
                default => 'text-ek-violet',
            };
        @endphp

        <div class="col-12 col-xl-6 ek-motion {{ $delayClass }}">
            <article class="ek-ticket-card h-100">
                <!-- SISI KIRI: STUB TANGGAL -->
                <div class="ek-ticket-stub" style="--stub-color: {{ $stubColor }};">
                    <div>
                        <div class="ek-ticket-stub-day">{{ $eventDate->format('d') }}</div>
                        <div class="ek-ticket-stub-month">{{ $eventDate->translatedFormat('M Y') }}</div>
                    </div>
                    <div class="mt-sm-3 small fw-semibold opacity-75">
                        {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} WIB
                    </div>
                </div>

                <!-- SISI KANAN: ISI E-TIKET -->
                <div class="ek-ticket-body">
                    <div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="ek-ticket-badge" style="color: {{ $stubColor }};">
                                <i class="bi bi-bookmark-star-fill"></i> {{ $event->category->name ?? 'Event Kampus' }}
                            </span>
                            <span class="ek-ticket-badge {{ $statusBadge }}">
                                {{ strtoupper($reg->status) }}
                            </span>
                        </div>

                        <h5 class="fw-bold mb-1">{{ $event->title }}</h5>
                        <div class="small font-monospace fw-bold text-ek-violet mb-2">
                            Kode: {{ $reg->registration_code }}
                        </div>

                        <div class="small text-ek-muted mb-3">
                            <i class="bi bi-geo-alt-fill text-ek-orange me-1"></i> {{ $event->venue->name ?? '-' }}
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                            Detail
                        </a>

                        @if($reg->status !== 'cancelled' && $eventDate->isFuture())
                            <form method="POST" action="{{ route('student.registrations.cancel', $reg->id) }}" onsubmit="return confirm('Batalkan pendaftaran pada event ini?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                                    Batalkan
                                </button>
                            </form>
                        @endif

                        @if($reg->status === 'approved')
                            <a href="{{ \Illuminate\Support\Facades\Route::has('student.registrations.ticket') ? route('student.registrations.ticket', $reg->id) : url('/student/registrations/' . $reg->id . '/ticket') }}"
                               class="btn btn-sm btn-ek-glossy rounded-pill px-4 ms-auto">
                                <i class="bi bi-qr-code"></i> Buka E-Tiket
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="ek-glass-card rounded-4 p-5 text-center">
                <i class="bi bi-ticket-perforated display-4 text-ek-violet"></i>
                <h5 class="fw-bold mt-3">Belum Ada Tiket Event</h5>
                <p class="small text-ek-muted mb-3">Anda belum mendaftar pada kegiatan kampus mana pun.</p>
                <a href="{{ route('events.index') }}" class="btn btn-ek-glossy rounded-pill px-4">
                    Jelajah Event Sekarang
                </a>
            </div>
        </div>
    @endforelse
</div>
@endsection