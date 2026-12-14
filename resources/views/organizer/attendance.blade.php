@extends('layouts.dashboard')

@section('title', 'Presensi Kehadiran — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', 'Pencatatan Kehadiran Peserta')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
<div class="dashboard-card p-4 p-md-5">
    <form method="GET" action="{{ route('organizer.attendance') }}" class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Pilih Event</label>
            <select name="event_id" class="form-select rounded-3" onchange="this.form.submit()">
                @forelse($events as $ev)
                    <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                @empty
                    <option value="">Belum ada event</option>
                @endforelse
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Tiket</th>
                    <th>Nama Peserta</th>
                    <th>NIM</th>
                    <th>Status Kehadiran</th>
                    <th class="text-end">Tandai Presensi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($registrations as $reg)
                <tr>
                    <td class="fw-bold text-ek-primary font-monospace">{{ $reg->registration_code }}</td>
                    <td class="fw-semibold">{{ $reg->user->name }}</td>
                    <td>{{ $reg->user->nim ?? '-' }}</td>
                    <td>
                        @if($reg->attendance_status === 'present')
                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Present (Hadir)</span>
                        @elseif($reg->attendance_status === 'absent')
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Absent</span>
                        @else
                            <span class="badge badge-ek-lavender rounded-pill px-3">Belum Dicatat</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <form method="POST" action="{{ route('organizer.attendance.mark', $reg->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="attendance_status" value="present">
                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Hadir</button>
                            </form>
                            <form method="POST" action="{{ route('organizer.attendance.mark', $reg->id) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="attendance_status" value="absent">
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Tidak Hadir</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-ek-secondary">Belum ada peserta berstatus Approved untuk dipresensi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection