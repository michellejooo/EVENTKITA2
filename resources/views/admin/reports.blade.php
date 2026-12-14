@extends('layouts.dashboard')

@section('title', 'Review Laporan LPJ — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Review Laporan Pertanggungjawaban')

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
                    <th>Event & Judul LPJ</th>
                    <th>Panitia</th>
                    <th>Hadir Aktual</th>
                    <th>Lampiran</th>
                    <th>Status</th>
                    <th>Verifikasi Admin</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($reports as $rep)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $rep->title }}</div>
                        <small class="text-muted">{{ $rep->event->title ?? '-' }}</small>
                    </td>
                    <td>{{ $rep->organizer->organization ?? $rep->organizer->name }}</td>
                    <td>{{ $rep->participant_count }} Peserta</td>
                    <td>
                        @if($rep->report_file)
                            <a href="{{ asset('storage/' . $rep->report_file) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3">Unduh LPJ</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $rep->status === 'verified' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} rounded-pill px-3">
                            {{ strtoupper($rep->status) }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.reports.review', $rep->id) }}" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <button type="submit" name="status" value="verified" class="btn btn-sm btn-success rounded-3">Verifikasi</button>
                            <button type="submit" name="status" value="revision" class="btn btn-sm btn-outline-warning rounded-3">Minta Revisi</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada laporan LPJ yang dikirimkan panitia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection