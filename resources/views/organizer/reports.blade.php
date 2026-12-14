@extends('layouts.dashboard')

@section('title', 'Laporan Kegiatan — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', 'Laporan Pertanggungjawaban (LPJ)')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
<div class="dashboard-card p-4 p-md-5 mb-4">
    <h6 class="fw-bold text-ek-primary mb-3">Kirim Laporan Akhir Kegiatan</h6>
    <form method="POST" action="{{ route('organizer.reports.store') }}" enctype="multipart/form-data" class="row g-3">
        @csrf
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Pilih Event *</label>
            <select name="event_id" class="form-select rounded-3" required>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Judul Laporan LPJ *</label>
            <input type="text" name="title" class="form-control rounded-3" placeholder="Laporan Kegiatan..." required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Total Peserta Hadir *</label>
            <input type="number" name="participant_count" class="form-control rounded-3" placeholder="135" required>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Ringkasan Pelaksanaan & Evaluasi *</label>
            <textarea name="report_content" class="form-control rounded-3" rows="4" required></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Lampiran File Laporan (PDF/DOCX)</label>
            <input type="file" name="report_file" class="form-control rounded-3">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-ek-accent px-4 rounded-pill shadow-sm">Kirim Laporan ke Admin</button>
        </div>
    </form>
</div>

<div class="dashboard-card p-4 p-md-5">
    <h6 class="fw-bold text-ek-primary mb-3">Riwayat Laporan Terkirim</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Judul Laporan</th>
                    <th>Hadir Aktual</th>
                    <th>Status Admin</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($reports as $rep)
                <tr>
                    <td class="fw-semibold">{{ $rep->event->title ?? '-' }}</td>
                    <td>{{ $rep->title }}</td>
                    <td>{{ $rep->participant_count }} Peserta</td>
                    <td><span class="badge badge-ek-lavender rounded-pill px-3">{{ strtoupper($rep->status) }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-ek-secondary">Belum ada laporan LPJ yang dikirimkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection