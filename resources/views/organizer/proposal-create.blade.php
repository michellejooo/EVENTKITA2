@extends('layouts.dashboard')

@section('title', 'Buat Proposal Baru — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', 'Ajukan Proposal Kegiatan Baru')

@section('sidebar_menu')
    @include('organizer.sidebar')
@endsection

@section('content')
@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 animate-fade-up">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-card p-4 p-md-5">
    <form method="POST" action="{{ route('organizer.proposals.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Organisasi / Kepanitiaan *</label>
                <input type="text" name="organizer_name" class="form-control rounded-3" value="{{ old('organizer_name', auth()->user()->organization) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kontak Ketua Pelaksana (WhatsApp) *</label>
                <input type="text" name="organizer_contact" class="form-control rounded-3" value="{{ old('organizer_contact', auth()->user()->phone) }}" required>
            </div>
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Judul Kegiatan / Event *</label>
                <input type="text" name="event_title" class="form-control rounded-3" value="{{ old('event_title') }}" placeholder="Contoh: Seminar Nasional Keamanan Siber 2026" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori Event *</label>
                <select name="category_id" class="form-select rounded-3" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Pelaksanaan *</label>
                <input type="date" name="event_date" class="form-control rounded-3" value="{{ old('event_date') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jam Mulai *</label>
                <input type="time" name="start_time" class="form-control rounded-3" value="{{ old('start_time', '09:00') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jam Selesai *</label>
                <input type="time" name="end_time" class="form-control rounded-3" value="{{ old('end_time', '15:00') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pilihan Venue / Ruangan *</label>
                <select name="venue_id" class="form-select rounded-3" required>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}" {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                            {{ $venue->name }} (Kapasitas: {{ $venue->capacity }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Estimasi Jumlah Peserta *</label>
                <input type="number" name="estimated_participants" class="form-control rounded-3" value="{{ old('estimated_participants', 100) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Estimasi Anggaran (Rp) *</label>
                <input type="number" name="estimated_budget" class="form-control rounded-3" value="{{ old('estimated_budget', 0) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi & Latar Belakang Kegiatan *</label>
                <textarea name="description" class="form-control rounded-3" rows="4" required>{{ old('description') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Ringkasan Proposal</label>
                <input type="text" name="proposal_summary" class="form-control rounded-3" value="{{ old('proposal_summary') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Tautan Dokumen Proposal (Google Drive / PDF URL)</label>
                <input type="url" name="proposal_doc_url" class="form-control rounded-3" value="{{ old('proposal_doc_url') }}" placeholder="https://drive.google.com/...">
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-ek-accent px-4 rounded-pill shadow-sm">Kirim Proposal ke Admin</button>
            <a href="{{ route('organizer.proposals') }}" class="btn btn-outline-ek-primary px-4 rounded-pill">Batal</a>
        </div>
    </form>
</div>
@endsection