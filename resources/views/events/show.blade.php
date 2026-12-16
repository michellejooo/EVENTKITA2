@extends('layouts.app')

@section('title', $event->title . ' — EVENT.KITA')

@section('content')
@php
    $quota = max(1, (int) $event->quota);
    $registered = (int) $event->registration_count;
    $remaining = max(0, $quota - $registered);
    $pctUsed = min(100, round(($registered / $quota) * 100));
    $ticketPrice = (int) ($event->price ?? 25000);

    $existingRegistration = $existingRegistration ?? null;
    if (!$existingRegistration && auth()->check()) {
        $existingRegistration = \App\Models\Registration::where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->where('status', '!=', 'cancelled')
            ->first();
    }
    $isRegistered = $existingRegistration && $existingRegistration->status !== 'cancelled';
@endphp

<section class="ek-hero-stage text-white py-5">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>

    <div class="container position-relative ek-motion" style="z-index: 2;">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <a href="{{ route('events.index') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <span class="ek-ticket-badge text-warning" style="background: rgba(255,255,255,0.12);">
                {{ $event->category->name ?? 'Event Kampus' }}
            </span>
            <span class="badge rounded-pill px-3 py-2 text-dark fw-bold bg-warning">
                Tiket: Rp {{ number_format($ticketPrice, 0, ',', '.') }}
            </span>
        </div>

        <h1 class="display-6 fw-extrabold mb-2">{{ $event->title }}</h1>
        <p class="text-white-50 mb-0">
            Diselenggarakan oleh <strong class="text-white">{{ $event->organizer->organization ?? $event->organizer->name }}</strong>
        </p>
    </div>
</section>

<hr class="ek-section-perforation">

<section class="py-5">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 ek-motion is-visible">
                <i class="bi bi-envelope-check-fill me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 ek-motion is-visible">
                {{ session('error') }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7 ek-motion">
                <div class="ek-glass-card rounded-4 p-4 p-md-5 mb-4">
                    <h4 class="fw-bold mb-3">Deskripsi Kegiatan</h4>
                    <div class="text-ek-muted lh-lg" style="white-space: pre-line;">{{ $event->description }}</div>

                    <hr style="border-top: 2px dashed rgba(109, 63, 224, 0.25);" class="my-4">

                    <div class="row g-3 small">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                <div class="text-ek-muted mb-1"><i class="bi bi-calendar-event-fill text-ek-orange me-1"></i> Tanggal</div>
                                <div class="fw-bold">{{ $event->event_date->translatedFormat('l, d F Y') }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                <div class="text-ek-muted mb-1"><i class="bi bi-clock-fill text-ek-violet me-1"></i> Waktu</div>
                                <div class="fw-bold">{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-3" style="background: var(--surface-muted);">
                                <div class="text-ek-muted mb-1"><i class="bi bi-geo-alt-fill text-ek-orange me-1"></i> Lokasi / Venue</div>
                                <div class="fw-bold">{{ $event->venue->name ?? '-' }} — {{ $event->venue->location ?? 'Area Kampus' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOX CHECKOUT TIKET + DISKON (MUNCUL UNTUK GUEST MAUPUN LOGIN) -->
            <div class="col-lg-5 ek-motion ek-delay-1">
                <div class="ek-glass-card rounded-4 overflow-hidden sticky-top" style="top: 92px;">
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #2B0F6B 0%, #6D3FE0 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-uppercase fw-bold text-white-50">HARGA TIKET RESMI</span>
                            <span class="badge bg-warning text-dark rounded-pill px-3">PROMO AKTIF</span>
                        </div>
                        <div class="display-6 fw-extrabold mt-1">
                            Rp {{ number_format($ticketPrice, 0, ',', '.') }}
                        </div>
                        <div class="small text-white-50 mt-1">
                            Kode Promo: <strong class="text-warning">KAMPUS20</strong> (20%), <strong class="text-warning">MHS10</strong> (10%), <strong class="text-warning">HEMAT5K</strong>
                        </div>
                    </div>

                    <div style="border-top: 2px dashed rgba(109, 63, 224, 0.35);"></div>

                    <div class="p-4">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold">Kuota Terisi: {{ $registered }} / {{ $quota }}</span>
                                <span class="fw-bold text-ek-violet">Sisa {{ $remaining }}</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px; background: rgba(109, 63, 224, 0.14);">
                                <div class="progress-bar rounded-pill" style="width: {{ $pctUsed }}%; background: var(--violet);"></div>
                            </div>
                        </div>

                        @if(auth()->check() && $isRegistered && $existingRegistration)
                            <div class="alert alert-success rounded-3 small mb-3">
                                <div class="fw-bold mb-1"><i class="bi bi-patch-check-fill me-1"></i> Pembayaran Lunas!</div>
                                <div>Kode Tiket: <strong class="font-monospace">{{ $existingRegistration->registration_code }}</strong></div>
                                <div>Dibayar: <strong>Rp {{ number_format($existingRegistration->amount_paid ?? $ticketPrice, 0, ',', '.') }}</strong> ({{ $existingRegistration->payment_method ?? 'QRIS' }})</div>
                            </div>
                            <a href="{{ route('student.registrations.ticket', $existingRegistration->id) }}"
                               class="btn btn-ek-glossy w-100 rounded-pill py-3">
                                <i class="bi bi-qr-code"></i> Buka E-Tiket Saya
                            </a>
                        @elseif($remaining <= 0)
                            <button type="button" class="btn btn-secondary w-100 rounded-pill py-3" disabled>
                                Kuota Sudah Penuh
                            </button>
                        @else
                            <form method="POST" action="{{ auth()->check() ? route('student.events.register', $event->id) : route('login') }}">
                                @if(auth()->check())
                                    @csrf
                                @endif

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Metode Pembayaran</label>
                                    <select name="payment_method" class="form-select rounded-3" required>
                                        <option value="QRIS (Instant)">QRIS (Scan Semua E-Wallet / M-Banking)</option>
                                        <option value="Transfer Bank (VA)">Transfer Bank Virtual Account</option>
                                        <option value="E-Wallet (GoPay / Dana / OVO)">E-Wallet (GoPay / Dana / OVO)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Kode Diskon / Promo</label>
                                    <div class="input-group">
                                        <input type="text" id="discountInput" name="discount_code" class="form-control text-uppercase" placeholder="Ketik: KAMPUS20 / MHS10 / HEMAT5K">
                                        <button type="button" id="applyDiscountBtn" class="btn btn-ek-violet fw-semibold">Terapkan</button>
                                    </div>
                                    <div id="discountFeedback" class="small mt-1 fw-semibold"></div>
                                </div>

                                <div class="p-3 rounded-3 mb-3 small" style="background: var(--surface-muted); border: 1px dashed rgba(109, 63, 224, 0.3);">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-ek-muted">Harga Tiket</span>
                                        <span class="fw-semibold">Rp {{ number_format($ticketPrice, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>Potongan Diskon</span>
                                        <span id="discountAmountText">- Rp 0</span>
                                    </div>
                                    <div class="d-flex justify-content-between pt-2 border-top fw-bold fs-6">
                                        <span>Total Bayar</span>
                                        <span class="text-ek-orange" id="finalTotalText">Rp {{ number_format($ticketPrice, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                @auth
                                    @if(auth()->user()->role !== 'mahasiswa')
                                        <div class="alert alert-warning rounded-3 small mb-0">
                                            Pembelian tiket hanya dapat diselesaikan menggunakan akun <strong>Mahasiswa</strong>.
                                        </div>
                                    @else
                                        <button type="submit" class="btn btn-ek-glossy w-100 rounded-pill py-3">
                                            Bayar & Kirim Bukti Email <i class="bi bi-envelope-check-fill"></i>
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-ek-glossy w-100 rounded-pill py-3">
                                        Masuk untuk Menyelesaikan Pembayaran <i class="bi bi-box-arrow-in-right"></i>
                                    </a>
                                    <div class="text-center small text-ek-muted mt-2">
                                        Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-ek-violet text-decoration-none">Daftar Mahasiswa</a>
                                    </div>
                                @endauth
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const basePrice = {{ $ticketPrice }};
    const btn = document.getElementById('applyDiscountBtn');
    if (!btn) return;

    const formatRp = (num) => 'Rp ' + num.toLocaleString('id-ID');

    btn.addEventListener('click', function () {
        const code = document.getElementById('discountInput').value.trim().toUpperCase();
        const fb = document.getElementById('discountFeedback');
        let disc = 0;

        if (code === 'KAMPUS20') disc = Math.round(basePrice * 0.20);
        else if (code === 'MHS10') disc = Math.round(basePrice * 0.10);
        else if (code === 'HEMAT5K') disc = Math.min(basePrice, 5000);

        if (disc > 0) {
            fb.className = 'small mt-1 fw-semibold text-success';
            fb.textContent = 'Kode ' + code + ' berhasil diterapkan! Hemat ' + formatRp(disc);
        } else {
            fb.className = 'small mt-1 fw-semibold text-danger';
            fb.textContent = code ? 'Kode diskon tidak valid. Coba KAMPUS20, MHS10, atau HEMAT5K.' : 'Masukkan kode diskon terlebih dahulu.';
        }

        document.getElementById('discountAmountText').textContent = '- ' + formatRp(disc);
        document.getElementById('finalTotalText').textContent = formatRp(Math.max(0, basePrice - disc));
    });
});
</script>
@endpush