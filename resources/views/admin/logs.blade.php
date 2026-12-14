@extends('layouts.dashboard')

@section('title', 'Log Aktivitas — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Log Aktivitas Sistem')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 animate-fade-up">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->created_at->format('d M Y, H:i:s') }}</td>
                    <td class="fw-bold">{{ $log->user->name ?? 'System' }}</td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ $log->action }}</span></td>
                    <td>{{ $log->description }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Belum ada log aktivitas tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection