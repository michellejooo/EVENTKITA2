@extends('layouts.app')

@section('title', 'Masuk — EVENT.KITA')

@section('content')
<section class="py-5 bg-ek-soft-lavender min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 animate-fade-up">
                <div class="bg-white rounded-4 shadow-sm border overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #5722A6 0%, #8238CF 100%);">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-ek-primary mb-2 shadow-sm" style="width: 48px; height: 48px; font-size: 1.4rem;">
                            <i class="bi bi-calendar2-event-fill"></i>
                        </div>
                        <h4 class="fw-extrabold mb-1">Selamat Datang Kembali</h4>
                        <p class="small text-white-50 mb-0">Masuk ke portal Mahasiswa, Panitia, atau Administrator</p>
                    </div>

                    <div class="p-4 p-md-5">
                        @if(session('error'))
                            <div class="alert alert-danger rounded-3 small">{{ session('error') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger rounded-3 small">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email Kampus</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 py-2" placeholder="nama@eventkita.ac.id" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="••••••••" required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label small text-ek-secondary" for="remember">Ingat saya</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-ek-accent w-100 rounded-pill py-2 shadow-sm mb-3">
                                Masuk Sekarang <i class="bi bi-box-arrow-in-right ms-1"></i>
                            </button>
                        </form>

                        <div class="text-center small text-ek-secondary">
                            Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-ek-primary text-decoration-none">Daftar di sini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection