@extends('layouts.app')

@section('title', 'Masuk — EVENT.KITA')

@section('content')
<section class="ek-hero-stage py-5 min-vh-100 d-flex align-items-center">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 ek-motion ek-motion-scale">
                <div class="ek-glass-card rounded-4 overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #2B0F6B 0%, #6D3FE0 100%);">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2 shadow-sm"
                             style="width: 48px; height: 48px; font-size: 1.4rem; background: #FF6B2C;">
                            <i class="bi bi-ticket-perforated-fill text-white"></i>
                        </div>
                        <h4 class="fw-extrabold mb-1">Masuk ke EVENT.KITA</h4>
                        <p class="small text-white-50 mb-0">Portal Mahasiswa, Panitia UKM, & Administrator</p>
                    </div>

                    <div style="border-top: 2px dashed rgba(109, 63, 224, 0.35);"></div>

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
                                    <label class="form-check-label small text-ek-muted" for="remember">Ingat sesi saya</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-ek-glossy w-100 rounded-pill py-2 mb-3">
                                Masuk Sekarang <i class="bi bi-box-arrow-in-right"></i>
                            </button>
                        </form>

                        <div class="text-center small text-ek-muted">
                            Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-ek-violet text-decoration-none">Daftar Akun</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection