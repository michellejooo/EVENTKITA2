@extends('layouts.dashboard')

@section('title', 'Manajemen Venue — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Manajemen Ruangan & Venue')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success rounded-4 mb-4 animate-fade-up">{{ session('success') }}</div>
@endif

<div class="row g-4 animate-fade-up">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold text-ek-primary mb-3">Tambah Venue Kampus</h6>
            <form method="POST" action="{{ route('admin.venues.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Venue *</label>
                    <input type="text" name="name" class="form-control" placeholder="Auditorium Utama" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lokasi Gedung *</label>
                    <input type="text" name="location" class="form-control" placeholder="Gedung Rektorat Lt. 1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kapasitas Maksimal *</label>
                    <input type="number" name="capacity" class="form-control" placeholder="250" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Ketersediaan</label>
                    <select name="status" class="form-select">
                        <option value="available">Tersedia (Available)</option>
                        <option value="unavailable">Tidak Tersedia</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-ek-primary w-100 rounded-3">Simpan Venue</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Nama Venue</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($venues as $v)
                        <tr>
                            <td class="fw-bold">{{ $v->name }}</td>
                            <td>{{ $v->location }}</td>
                            <td>{{ $v->capacity }} Kursi</td>
                            <td>
                                <span class="badge {{ $v->status === 'available' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill px-3">
                                    {{ strtoupper($v->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection