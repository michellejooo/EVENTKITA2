@extends('layouts.dashboard')

@section('title', 'Semua Event — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Monitoring Seluruh Event')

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
                    <th>Judul Event</th>
                    <th>Penyelenggara</th>
                    <th>Tanggal & Venue</th>
                    <th>Peserta</th>
                    <th>Status Publikasi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($events as $ev)
                <tr>
                    <td class="fw-bold">
                        <a href="{{ route('events.show', $ev->slug) }}" class="text-decoration-none text-dark">{{ $ev->title }}</a>
                    </td>
                    <td>{{ $ev->organizer->organization ?? $ev->organizer->name }}</td>
                    <td>{{ $ev->event_date->format('d M Y') }} • {{ $ev->venue->name ?? '-' }}</td>
                    <td>{{ $ev->registration_count }} / {{ $ev->quota }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.events.status', $ev->id) }}" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                @foreach(['draft', 'published', 'ongoing', 'completed', 'cancelled'] as $st)
                                    <option value="{{ $st }}" {{ $ev->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-3">Ubah</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada event tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection