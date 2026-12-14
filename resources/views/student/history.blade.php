@extends('layouts.dashboard')

@section('title', 'Riwayat Partisipasi — EVENT.KITA')
@section('role_label', 'Portal Mahasiswa')
@section('page_title', 'Riwayat Partisipasi Event')

@section('sidebar_menu')
    @include('student.sidebar')
@endsection

@section('content')
<div class="dashboard-card p-4 p-md-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge badge-ek-lavender rounded-pill px-3 py-1 mb-2">Rekam Jejak Kegiatan</span>
            <h5 class="fw-bold text-ek-primary mb-0">Daftar Riwayat Event & Kehadiran</h5>
        </div>
        <a href="{{ route('events.index') }}" class="btn btn-ek-accent rounded-pill px-4 btn-sm shadow-sm">
            <i class="bi bi-compass me-1"></i> Jelajah Event Lainnya
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Nama Event & Penyelenggara</th>
                    <th>Tanggal</th>
                    <th>Status Tiket</th>
                    <th>Presensi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($history as $reg)
                    @php
                        $statusBadge = match($reg->status) {
                            'approved' => 'bg-success-subtle text-success',
                            'pending' => 'bg-warning-subtle text-warning-emphasis',
                            'cancelled' => 'bg-danger-subtle text-danger',
                            default => 'bg-secondary-subtle text-secondary',
                        };
                        $attBadge = match($reg->attendance_status) {
                            'present' => 'bg-success-subtle text-success',
                            'absent' => 'bg-danger-subtle text-danger',
                            default => 'bg-light text-ek-secondary border',
                        };
                        $attLabel = match($reg->attendance_status) {
                            'present' => 'Hadir',
                            'absent' => 'Tidak Hadir',
                            default => 'Belum Dicatat',
                        };
                    @endphp
                    <tr>
                        <td class="fw-bold text-ek-primary font-monospace">{{ $reg->registration_code }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $reg->event->title ?? '-' }}</div>
                            <div class="text-ek-secondary">{{ $reg->event->organizer->organization ?? $reg->event->organizer->name ?? '-' }}</div>
                        </td>
                        <td class="text-nowrap">{{ optional($reg->event->event_date)->translatedFormat('d M Y') }}</td>
                        <td>
                            <span class="badge {{ $statusBadge }} rounded-pill px-3 py-1 fw-semibold">
                                {{ strtoupper($reg->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $attBadge }} rounded-pill px-3 py-1 fw-semibold">
                                {{ $attLabel }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if($reg->status === 'approved')
                                <a href="{{ route('student.registrations.ticket', $reg->id) }}" class="btn btn-sm btn-ek-primary rounded-pill px-3">
                                    E-Tiket
                                </a>
                            @endif
                            @if($reg->event)
                                <a href="{{ route('events.show', $reg->event->slug) }}" class="btn btn-sm btn-outline-ek-primary rounded-pill px-3">
                                    Detail
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-ek-secondary">
                            Belum ada riwayat pendaftaran atau partisipasi event.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection