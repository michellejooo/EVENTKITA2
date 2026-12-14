@extends('layouts.dashboard')

@section('title', 'Review Dokumentasi — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Monitoring Dokumentasi Event')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 animate-fade-up">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Event</th>
                    <th>Judul Dokumentasi</th>
                    <th>Diunggah Oleh</th>
                    <th>Tipe</th>
                    <th>Berkas</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($documentations as $doc)
                <tr>
                    <td class="fw-bold">{{ $doc->event->title ?? '-' }}</td>
                    <td>{{ $doc->title }}</td>
                    <td>{{ $doc->uploader->name ?? '-' }}</td>
                    <td><span class="badge bg-light text-dark border text-uppercase">{{ $doc->file_type }}</span></td>
                    <td><a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-ek-primary rounded-3">Buka File</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada dokumentasi event yang diunggah panitia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection