@extends('layouts.dashboard')

@section('title', 'Kalender Jadwal — EVENT.KITA')
@section('role_label', 'PORTAL MAHASISWA')
@section('page_title', 'Kalender Jadwal Kegiatan')

@section('sidebar_menu')
    @include('student.sidebar')
@endsection

@section('content')
<div class="ek-glass-card rounded-4 p-4 p-md-5 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="ek-ticket-badge text-ek-violet mb-2">AGENDA TERJADWAL</span>
            <h5 class="fw-bold mb-0">Timeline Kegiatan Kampus Anda</h5>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-ek-glossy rounded-pill px-4 btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Event dari Direktori
        </a>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse($scheduledRegistrations ?? [] as $idx => $reg)
            @php
                $event = $reg->event;
                if (!$event) continue;

                $eventDate = $event->event_date instanceof \Carbon\Carbon
                    ? $event->event_date
                    : \Carbon\Carbon::parse($event->event_date);
                $isPast = $eventDate->isPast();
            @endphp
            <div class="ek-motion ek-delay-{{ ($idx % 4) + 1 }}">
                <div class="p-3 p-md-4 rounded-4 border d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3"
                     style="background: {{ $isPast ? 'var(--surface-muted)' : 'var(--surface)' }}; border-left: 4px dashed {{ $isPast ? '#777487' : 'var(--orange)' }} !important;">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge rounded-pill px-3 py-1 text-white" style="background-color: {{ $isPast ? '#777487' : 'var(--orange)' }};">
                                {{ $eventDate->translatedFormat('d M Y') }}
                            </span>
                            <span class="ek-ticket-badge text-ek-violet">
                                {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB
                            </span>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-1">
                                {{ $event->category->name ?? 'Event' }}
                            </span>
                        </div>
                        <h6 class="fw-bold mb-1">{{ $event->title }}</h6>
                        <div class="small text-ek-muted">
                            <i class="bi bi-geo-alt-fill text-ek-orange me-1"></i> {{ $event->venue->name ?? '-' }} •
                            <i class="bi bi-building text-ek-violet ms-2 me-1"></i> {{ $event->organizer->organization ?? $event->organizer->name ?? '-' }}
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-shrink-0">
                        @if($reg->status === 'approved')
                            <a href="{{ \Illuminate\Support\Facades\Route::has('student.registrations.ticket') ? route('student.registrations.ticket', $reg->id) : url('/student/registrations/' . $reg->id . '/ticket') }}"
                               class="btn btn-sm btn-ek-glossy rounded-pill px-3">
                                E-Tiket
                            </a>
                        @endif
                        <a href="{{ route('events.show', $event->slug) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-calendar2-week display-4 text-ek-violet"></i>
                <h6 class="fw-bold mt-3">Belum Ada Jadwal Event</h6>
                <p class="text-ek-muted small mb-3">Kegiatan yang Anda daftarkan akan otomatis tersusun di halaman kalender ini.</p>
                <a href="{{ route('events.index') }}" class="btn btn-ek-glossy rounded-pill px-4">Cari Kegiatan</a>
            </div>
        @endforelse
    </div>
</div>
@endsection