@extends('layouts.dashboard')

@section('title', 'Dokumentasi Event — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', 'Upload & Kelola Dokumentasi')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
<div class="dashboard-card p-4 p-md-5 mb-4">
    <h6 class="fw-bold text-ek-primary mb-3">Unggah Dokumentasi Baru</h6>
    <form method="POST" action="{{ route('organizer.documentations.store') }}" enctype="multipart/form-data" class="row g-3">
        @csrf
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Pilih Event *</label>
            <select name="event_id" class="form-select rounded-3" required>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}">{{ $ev->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Judul Dokumentasi *</label>
            <input type="text" name="title" class="form-control rounded-3" placeholder="Contoh: Foto Sesi Pembukaan" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">File (JPG/PNG/PDF/ZIP) *</label>
            <input type="file" name="file" class="form-control rounded-3" required>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Keterangan Singkat</label>
            <input type="text" name="description" class="form-control rounded-3" placeholder="Catatan tambahan mengenai foto atau materi">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-ek-primary px-4 rounded-pill">Upload Dokumentasi</button>
        </div>
    </form>
</div>

<div class="dashboard-card p-4 p-md-5">
    <h6 class="fw-bold text-ek-primary mb-3">Daftar Dokumentasi Terunggah</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Judul Berkas</th>
                    <th>Tipe</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($documentations as $doc)
                <tr>
                    <td class="fw-semibold">{{ $doc->event->title ?? '-' }}</td>
                    <td>{{ $doc->title }}</td>
                    <td><span class="badge badge-ek-lavender text-uppercase px-3">{{ $doc->file_type }}</span></td>
                    <td class="text-end">
                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-outline-ek-primary rounded-pill px-3">
                            Unduh / Lihat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-ek-secondary">Belum ada dokumentasi yang diunggah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection