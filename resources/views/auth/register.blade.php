@extends('layouts.app')

@section('title', 'Daftar Akun — EVENT.KITA')

@section('content')
<section class="py-5 bg-ek-soft-lavender min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 animate-fade-up">
                <div class="bg-white rounded-4 shadow-sm border overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #5722A6 0%, #8238CF 100%);">
                        <h4 class="fw-extrabold mb-1">Buat Akun EVENT.KITA</h4>
                        <p class="small text-white-50 mb-0">Daftar sebagai Mahasiswa atau Panitia Organisasi Kampus</p>
                    </div>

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

                            <button type="submit" class="btn btn-ek-accent w-100 rounded-pill py-2 shadow-sm mt-4 mb-3">
                                Daftar Sekarang <i class="bi bi-check-circle ms-1"></i>
                            </button>
                        </form>

                        <div class="text-center small text-ek-secondary">
                            Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-ek-primary text-decoration-none">Masuk di sini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection