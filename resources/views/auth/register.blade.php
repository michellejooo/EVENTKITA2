@extends('layouts.app')

@section('title', 'Daftar Akun — EVENT.KITA')

@section('content')
<section class="ek-hero-stage py-5 min-vh-100 d-flex align-items-center">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 ek-motion ek-motion-scale">
                <div class="ek-glass-card rounded-4 overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #2B0F6B 0%, #6D3FE0 100%);">
                        <span class="ek-ticket-badge text-warning mb-2" style="background: rgba(255,255,255,0.12);">REGISTRASI PASS</span>
                        <h4 class="fw-extrabold mb-1">Buat Akun EVENT.KITA</h4>
                        <p class="small text-white-50 mb-0">Daftar sebagai Mahasiswa atau Panitia Organisasi Kampus</p>
                    </div>

                    <div style="border-top: 2px dashed rgba(109, 63, 224, 0.35);"></div>

                    <div class="p-4 p-md-5">
                        @if($errors->any())
                            <div class="alert alert-danger rounded-3 small">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.post') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-3" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Email Kampus</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Peran Akun</label>
                                    <select name="role" class="form-select rounded-3" required>
                                        <option value="mahasiswa" {{ old('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa (Peserta)</option>
                                        <option value="panitia" {{ old('role') === 'panitia' ? 'selected' : '' }}>Panitia / UKM / Himpunan</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">NIM (Opsional)</label>
                                    <input type="text" name="nim" value="{{ old('nim') }}" class="form-control rounded-3">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Fakultas / Organisasi</label>
                                    <input type="text" name="faculty" value="{{ old('faculty') }}" class="form-control rounded-3" placeholder="Contoh: Fakultas Teknik / HMIF">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Password</label>
                                    <input type="password" name="password" class="form-control rounded-3" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-ek-glossy w-100 rounded-pill py-2 mt-4 mb-3">
                                Daftar Sekarang <i class="bi bi-check-circle"></i>
                            </button>
                        </form>

                        <div class="text-center small text-ek-muted">
                            Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-ek-violet text-decoration-none">Masuk di sini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection