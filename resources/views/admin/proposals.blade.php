@extends('layouts.dashboard')

@section('title', 'Persetujuan Proposal — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Review & Persetujuan Proposal')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success rounded-4 mb-4 animate-fade-up">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 p-4 animate-fade-up">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Organisasi</th>
                    <th>Judul Proposal</th>
                    <th>Jadwal & Venue</th>
                    <th>Anggaran</th>
                    <th>Status</th>
                    <th>Keputusan Admin</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($proposals as $prop)
                <tr>
                    <td class="fw-bold">{{ $prop->organizer_name }}</td>
                    <td>
                        <div class="fw-semibold">{{ $prop->event_title }}</div>
                        <small class="text-muted">{{ $prop->category->name ?? '-' }} • Est. {{ $prop->estimated_participants }} peserta</small>
                    </td>
                    <td>{{ $prop->event_date->format('d M Y') }} • {{ $prop->venue->name ?? '-' }}</td>
                    <td>Rp {{ number_format($prop->estimated_budget, 0, ',', '.') }}</td>
                    <td>
                        @if($prop->status === 'approved')
                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Approved</span>
                        @elseif($prop->status === 'rejected')
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Rejected</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Pending</span>
                        @endif
                    </td>
                    <td>
                        @if($prop->status === 'pending')
                        <form method="POST" action="{{ route('admin.proposals.review', $prop->id) }}" class="d-flex flex-column gap-1">
                            @csrf @method('PATCH')
                            <input type="text" name="admin_notes" class="form-control form-control-sm" placeholder="Catatan admin (opsional)">
                            <div class="d-flex gap-1">
                                <button type="submit" name="status" value="approved" class="btn btn-sm btn-success rounded-3 flex-grow-1">Approve</button>
                                <button type="submit" name="status" value="rejected" class="btn btn-sm btn-outline-danger rounded-3 flex-grow-1">Reject</button>
                            </div>
                        </form>
                        @else
                            <small class="text-muted">{{ $prop->admin_notes ?? 'Sudah direview' }}</small>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada proposal kegiatan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection