@extends('layouts.dashboard')

@section('title', 'Kelola Peserta — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', 'Manajemen Peserta & Export CSV')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
<div class="dashboard-card p-4 p-md-5">
    <form method="GET" action="{{ route('organizer.participants') }}" class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Pilih Event</label>
            <select name="event_id" class="form-select rounded-3" onchange="this.form.submit()">
                @forelse($events as $ev)
                    <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>
                        {{ $ev->title }} ({{ $ev->registration_count }}/{{ $ev->quota }})
                    </option>
                @empty
                    <option value="">Belum ada event</option>
                @endforelse
            </select>
        </div>

        @if($selectedEventId)
        <div class="col-md-6 d-flex align-items-end justify-content-md-end">
            <a href="{{ route('organizer.participants.export', $selectedEventId) }}" class="btn btn-ek-accent rounded-pill px-4 shadow-sm">
                <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Export Excel (CSV)
            </a>
        </div>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM & Fakultas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($registrations as $reg)
                <tr>
                    <td class="fw-bold text-ek-primary font-monospace">{{ $reg->registration_code }}</td>
                    <td class="fw-semibold">{{ $reg->user->name }}</td>
                    <td>{{ $reg->user->nim ?? '-' }} • {{ $reg->user->faculty ?? '-' }}</td>
                    <td>
                        @if($reg->status === 'approved')
                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Approved</span>
                        @elseif($reg->status === 'pending')
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Pending</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">{{ strtoupper($reg->status) }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            @if($reg->status !== 'approved')
                            <form method="POST" action="{{ route('organizer.participants.status', $reg->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Setujui</button>
                            </form>
                            @endif
                            @if($reg->status !== 'rejected')
                            <form method="POST" action="{{ route('organizer.participants.status', $reg->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Tolak</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-ek-secondary">Belum ada peserta terdaftar pada event ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection