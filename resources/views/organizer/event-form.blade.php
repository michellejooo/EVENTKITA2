@extends('layouts.dashboard')

@section('title', 'Form Event — EVENT.KITA')
@section('role_label', 'Portal Panitia / UKM')
@section('page_title', $event ? 'Edit Informasi Event' : 'Terbitkan Event Baru')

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
    <form method="POST" action="{{ $event ? route('organizer.events.update', $event->id) : route('organizer.events.store') }}" enctype="multipart/form-data">
        @csrf
        @if($event) @method('PUT') @endif

        <div class="row g-3">
            @if(!$event)
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Berdasarkan Proposal Disetujui *</label>
                <select name="proposal_id" class="form-select rounded-3" required>
                    @forelse($approvedProposals as $prop)
                        <option value="{{ $prop->id }}" {{ ($selectedProposal && $selectedProposal->id == $prop->id) ? 'selected' : '' }}>
                            {{ $prop->event_title }}
                        </option>
                    @empty
                        <option value="">-- Belum ada proposal Approved yang belum diterbitkan --</option>
                    @endforelse
                </select>
            </div>
            @endif

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Judul Publikasi Event *</label>
                <input type="text" name="title" class="form-control rounded-3" value="{{ old('title', $event->title ?? $selectedProposal->event_title ?? '') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori *</label>
                <select name="category_id" class="form-select rounded-3" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $event->category_id ?? $selectedProposal->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Venue / Lokasi *</label>
                <select name="venue_id" class="form-select rounded-3" required>
                    @foreach($venues as $venue)
                        <option value="{{ $venue->id }}" {{ old('venue_id', $event->venue_id ?? $selectedProposal->venue_id ?? '') == $venue->id ? 'selected' : '' }}>
                            {{ $venue->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kuota Maksimal Peserta *</label>
                <input type="number" name="quota" class="form-control rounded-3" value="{{ old('quota', $event->quota ?? $selectedProposal->estimated_participants ?? 100) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Pelaksanaan *</label>
                <input type="date" name="event_date" class="form-control rounded-3" value="{{ old('event_date', isset($event) ? $event->event_date->format('Y-m-d') : ($selectedProposal ? $selectedProposal->event_date->format('Y-m-d') : '')) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jam Mulai *</label>
                <input type="time" name="start_time" class="form-control rounded-3" value="{{ old('start_time', $event->start_time ?? $selectedProposal->start_time ?? '09:00') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jam Selesai *</label>
                <input type="time" name="end_time" class="form-control rounded-3" value="{{ old('end_time', $event->end_time ?? $selectedProposal->end_time ?? '15:00') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Batas Akhir Pendaftaran *</label>
                <input type="datetime-local" name="registration_deadline" class="form-control rounded-3" value="{{ old('registration_deadline', isset($event) ? $event->registration_deadline->format('Y-m-d\TH:i') : '') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Publikasi *</label>
                <select name="status" class="form-select rounded-3" required>
                    @foreach(['published' => 'Published (Tampil Publik)', 'draft' => 'Draft', 'ongoing' => 'Ongoing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $lbl)
                        <option value="{{ $val }}" {{ old('status', $event->status ?? 'published') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold">Upload Poster Event (JPG/PNG)</label>
                <input type="file" name="poster" class="form-control rounded-3" accept="image/*">
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Deskripsi Lengkap Event *</label>
                <textarea name="description" class="form-control rounded-3" rows="4" required>{{ old('description', $event->description ?? $selectedProposal->description ?? '') }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-ek-accent px-4 rounded-pill shadow-sm">Simpan Event</button>
            <a href="{{ route('organizer.events') }}" class="btn btn-outline-ek-primary px-4 rounded-pill">Kembali</a>
        </div>
    </form>
</div>
@endsection