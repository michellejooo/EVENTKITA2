@extends('layouts.dashboard')

@section('title', 'Kelola Event — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', 'Kelola Event Saya')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4 animate-fade-up">
    <p class="text-ek-secondary small mb-0">Kelola detail, jadwal, kuota, poster, dan status publikasi event Anda.</p>
    <a href="{{ route('organizer.events.create') }}" class="btn btn-ek-primary rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-circle-fill me-1"></i> Buat Event Baru
    </a>
</div>

<div class="dashboard-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Judul Event</th>
                    <th>Jadwal & Venue</th>
                    <th>Kuota Terisi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($events as $ev)
                <tr>
                    <td class="fw-bold text-dark">{{ $ev->title }}</td>
                    <td>{{ $ev->event_date->format('d M Y') }} • {{ $ev->venue->name ?? '-' }}</td>
                    <td class="fw-semibold text-ek-primary">{{ $ev->registration_count }} / {{ $ev->quota }}</td>
                    <td><span class="badge badge-ek-lavender rounded-pill px-3">{{ strtoupper($ev->status) }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('organizer.events.edit', $ev->id) }}" class="btn btn-sm btn-outline-ek-primary rounded-pill px-3">Edit</a>
                        <a href="{{ route('organizer.participants', ['event_id' => $ev->id]) }}" class="btn btn-sm btn-ek-accent rounded-pill px-3">Peserta</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-ek-secondary">Belum ada event yang diterbitkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection