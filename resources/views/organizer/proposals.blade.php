@extends('layouts.dashboard')

@section('title', 'Proposal Kegiatan — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', 'Daftar Proposal Kegiatan')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4 animate-fade-up">
    <p class="text-ek-secondary small mb-0">Ajukan proposal kegiatan terlebih dahulu sebelum memublikasikan event ke mahasiswa.</p>
    <a href="{{ route('organizer.proposals.create') }}" class="btn btn-ek-accent rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-circle-fill me-1"></i> Buat Proposal Baru
    </a>
</div>

<div class="dashboard-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Judul Proposal</th>
                    <th>Kategori</th>
                    <th>Tanggal & Venue</th>
                    <th>Anggaran</th>
                    <th>Status Admin</th>
                    <th class="text-end">Catatan / Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($proposals as $prop)
                <tr>
                    <td class="fw-bold text-dark">{{ $prop->event_title }}</td>
                    <td><span class="badge badge-ek-lavender rounded-pill px-3">{{ $prop->category->name ?? '-' }}</span></td>
                    <td>{{ $prop->event_date->format('d M Y') }} • {{ $prop->venue->name ?? '-' }}</td>
                    <td class="fw-semibold">Rp {{ number_format($prop->estimated_budget, 0, ',', '.') }}</td>
                    <td>
                        @if($prop->status === 'approved')
                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Approved</span>
                        @elseif($prop->status === 'rejected')
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Rejected</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Pending</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($prop->status === 'approved' && !$prop->event)
                            <a href="{{ route('organizer.events.create', ['proposal_id' => $prop->id]) }}" class="btn btn-sm btn-ek-primary rounded-pill px-3">
                                Terbitkan Event
                            </a>
                        @elseif($prop->event)
                            <span class="badge badge-ek-lavender rounded-pill px-3">Event Sudah Dibuat</span>
                        @else
                            <span class="text-ek-secondary">{{ $prop->admin_notes ?? 'Menunggu review admin' }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-ek-secondary">Belum ada proposal kegiatan yang diajukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection