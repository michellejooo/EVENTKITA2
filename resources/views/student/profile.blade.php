@extends('layouts.dashboard')

@section('title', 'Profil Saya — EVENT.KITA')
@section('role_label', 'Portal Mahasiswa')
@section('page_title', 'Pengaturan Profil Mahasiswa')

@section('sidebar_menu')
    @include('student.sidebar')
@endsection

@section('content')
@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 animate-fade-up">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Kartu Identitas Singkat -->
    <div class="col-lg-4 reveal-on-scroll reveal-left">
        <div class="dashboard-card p-4 text-center h-100">
            <div class="mx-auto mb-3 rounded-circle text-white d-flex align-items-center justify-content-center fw-extrabold shadow"
                 style="width: 84px; height: 84px; font-size: 2rem; background: linear-gradient(135deg, #5722A6 0%, #8238CF 100%);">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <p class="small text-ek-secondary mb-2">{{ $user->email }}</p>
            <span class="badge badge-ek-lavender rounded-pill px-3 py-2 mb-3">
                {{ strtoupper($user->role) }} • {{ $user->nim ?? 'NIM Belum Diisi' }}
            </span>
            <div class="border-top pt-3 text-start small text-ek-secondary d-flex flex-column gap-2">
                <div><i class="bi bi-building text-ek-primary me-2"></i> {{ $user->faculty ?? 'Fakultas belum diatur' }}</div>
                <div><i class="bi bi-telephone-fill text-ek-violet me-2"></i> {{ $user->phone ?? 'Nomor HP belum diatur' }}</div>
                <div><i class="bi bi-calendar-check-fill me-2" style="color: var(--ek-accent);"></i> Bergabung {{ $user->created_at->translatedFormat('F Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Form Pembaruan Data -->
    <div class="col-lg-8 reveal-on-scroll reveal-right">
        <div class="dashboard-card p-4 p-md-5">
            <h5 class="fw-bold text-ek-primary mb-1">Perbarui Data Pribadi</h5>
            <p class="small text-ek-secondary mb-4">Informasi ini akan otomatis tercantum pada E-Tiket pendaftaran event kampus Anda.</p>

            <form method="POST" action="{{ route('student.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email Kampus (Tidak dapat diubah)</label>
                        <input type="email" value="{{ $user->email }}" class="form-control rounded-3 bg-light" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Fakultas / Program Studi</label>
                        <input type="text" name="faculty" value="{{ old('faculty', $user->faculty) }}" class="form-control rounded-3" placeholder="Contoh: Fakultas Ilmu Komputer">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor WhatsApp / HP</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control rounded-3" placeholder="0812xxxxxxxx">
                    </div>

                    <div class="col-12 mt-4">
                        <h6 class="fw-bold text-ek-primary border-bottom pb-2 mb-3">Ubah Password (Opsional)</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password Baru</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-ek-accent rounded-pill px-4 py-2 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection