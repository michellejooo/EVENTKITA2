@extends('layouts.app')

@section('title', 'Tentang EVENT.KITA — Tugas Besar Pemrograman Web')

@section('content')
<!-- HERO TENTANG -->
<section class="ek-hero-stage text-white py-5 position-relative overflow-hidden">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>

    <div class="container position-relative py-lg-3 ek-motion" style="z-index: 2;">
        <span class="ek-ticket-badge text-warning mb-3" style="background: rgba(255,255,255,0.12);">
            <i class="bi bi-info-circle-fill"></i> TENTANG PLATFORM
        </span>
        <h1 class="display-5 fw-extrabold mb-3">
            Mengenal <span style="color: #FF844B;">EVENT.KITA</span>
        </h1>
        <p class="lead text-white-50 mb-0" style="max-width: 720px;">
            Platform digital terintegrasi untuk manajemen kegiatan kemahasiswaan, pengajuan proposal acara, sistem pembayaran tiket dengan promo diskon, hingga penerbitan E-Tiket QR otomatis di lingkungan kampus.
        </p>
    </div>
</section>

<hr class="ek-section-perforation">

<section class="py-5">
    <div class="container">
        <!-- APA ITU EVENT.KITA & TUJUAN PENGEMBANGAN -->
        <div class="row g-4 mb-5">
            <div class="col-lg-7 ek-motion">
                <div class="ek-glass-card rounded-4 p-4 p-md-5 h-100">
                    <span class="ek-ticket-badge text-ek-violet mb-2">PROFIL SISTEM</span>
                    <h3 class="fw-extrabold mb-3">Apa itu EVENT.KITA?</h3>
                    <p class="text-ek-muted lh-lg">
                        <strong>EVENT.KITA</strong> adalah sistem informasi manajemen acara dan <em>e-ticketing</em> kampus yang menghubungkan tiga peran utama secara <em>real-time</em>: <strong>Mahasiswa</strong> sebagai peserta, <strong>Panitia / UKM</strong> sebagai penyelenggara kegiatan, serta <strong>Administrator Kemahasiswaan</strong> sebagai verifikator proposal dan audit keuangan.
                    </p>
                    <p class="text-ek-muted lh-lg mb-0">
                        Melalui sistem ini, alur birokrasi pengajuan proposal kegiatan, pemesanan tiket berdiskon, pengiriman bukti pembayaran melalui email, hingga laporan pertanggungjawaban (LPJ) tersentralisasi dalam satu portal modern.
                    </p>
                </div>
            </div>

            <!-- KARTU CREATOR & TUGAS BESAR -->
            <div class="col-lg-5 ek-motion ek-delay-1">
                <div class="ek-glass-card rounded-4 overflow-hidden h-100 d-flex flex-column justify-content-between">
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #2B0F6B 0%, #6D3FE0 100%);">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2">
                            INFORMASI AKADEMIK
                        </span>
                        <h4 class="fw-extrabold mb-1">Tugas Besar Pemrograman Web</h4>
                        <div class="small text-white-50">Dikembangkan untuk memenuhi nilai Tugas Besar mata kuliah Pemrograman Web</div>
                    </div>

                    <div style="border-top: 2px dashed rgba(109, 63, 224, 0.35);"></div>

                    <div class="p-4">
                        <div class="small text-uppercase fw-bold text-ek-muted mb-2" style="letter-spacing: 0.06em;">
                            CREATOR / PENGEMBANG
                        </div>
                        <div class="p-3 rounded-4 d-flex align-items-center gap-3" style="background: var(--surface-muted); border: 1px solid rgba(109, 63, 224, 0.16);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-extrabold fs-4 flex-shrink-0"
                                 style="width: 56px; height: 56px; background: linear-gradient(135deg, #6D3FE0, #FF6B2C);">
                                JM
                            </div>
                            <div>
                                <div class="fw-extrabold fs-5 text-ek-deep">Joanna Michelle Tambunan</div>
                                <div class="font-monospace fw-bold text-ek-violet small">103032400042</div>
                                <span class="badge rounded-pill px-3 py-1 text-white mt-1" style="background: var(--orange);">
                                    Kelas IT4802
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARA KERJA EVENT.KITA -->
        <div class="mb-5">
            <div class="text-center mb-4 ek-motion">
                <span class="ek-ticket-badge text-ek-orange mb-2" style="background: rgba(255, 107, 44, 0.1);">ALUR PRAKTIS</span>
                <h2 class="fw-extrabold">Cara Kerja EVENT.KITA</h2>
                <p class="text-ek-muted small mb-0">Tiga langkah mudah untuk mengikuti event resmi di lingkungan kampus</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4 ek-motion ek-delay-1">
                    <div class="ek-glass-card rounded-4 p-4 h-100 text-center">
                        <div class="display-6 text-ek-violet mb-2"><i class="bi bi-search-heart-fill"></i></div>
                        <h5 class="fw-bold">1. Pilih Acara & Promo</h5>
                        <p class="small text-ek-muted mb-0">Jelajahi jadwal seminar atau workshop kampus lalu gunakan kode promo diskon yang tersedia.</p>
                    </div>
                </div>
                <div class="col-md-4 ek-motion ek-delay-2">
                    <div class="ek-glass-card rounded-4 p-4 h-100 text-center">
                        <div class="display-6 text-ek-orange mb-2"><i class="bi bi-wallet2"></i></div>
                        <h5 class="fw-bold">2. Bayar & Terima Email</h5>
                        <p class="small text-ek-muted mb-0">Selesaikan pembayaran melalui QRIS, Virtual Account, atau E-Wallet dan terima bukti bayar otomatis di email.</p>
                    </div>
                </div>
                <div class="col-md-4 ek-motion ek-delay-3">
                    <div class="ek-glass-card rounded-4 p-4 h-100 text-center">
                        <div class="display-6 text-success mb-2"><i class="bi bi-qr-code-scan"></i></div>
                        <h5 class="fw-bold">3. Scan E-Tiket Saat Masuk</h5>
                        <p class="small text-ek-muted mb-0">Tunjukkan kode QR E-Tiket dari dashboard mahasiswa saat registrasi ulang di lokasi acara.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- DIBUAT DENGAN APA (TECH STACK) -->
        <div class="ek-glass-card rounded-4 p-4 p-md-5 ek-motion">
            <div class="text-center mb-4">
                <span class="ek-ticket-badge text-ek-violet mb-2">ARSITEKTUR & TEKNOLOGI</span>
                <h3 class="fw-extrabold mb-1">Dibuat Dengan Teknologi Modern</h3>
                <p class="small text-ek-muted mb-0">Stack teknologi yang digunakan dalam membangun aplikasi EVENT.KITA</p>
            </div>

            <div class="row g-3 text-center">
                <div class="col-6 col-md-3 ek-motion ek-delay-1">
                    <div class="p-3 rounded-4 h-100" style="background: var(--surface-muted);">
                        <i class="bi bi-layers-fill fs-2 text-danger d-block mb-2"></i>
                        <div class="fw-bold">Laravel 12</div>
                        <div class="small text-ek-muted">Backend Framework & MVC</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 ek-motion ek-delay-2">
                    <div class="p-3 rounded-4 h-100" style="background: var(--surface-muted);">
                        <i class="bi bi-filetype-php fs-2 text-ek-violet d-block mb-2"></i>
                        <div class="fw-bold">PHP 8.5 & Blade</div>
                        <div class="small text-ek-muted">Server-Side & Templating</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 ek-motion ek-delay-3">
                    <div class="p-3 rounded-4 h-100" style="background: var(--surface-muted);">
                        <i class="bi bi-database-fill-check fs-2 text-primary d-block mb-2"></i>
                        <div class="fw-bold">MySQL Database</div>
                        <div class="small text-ek-muted">Relasi Data & Transaksi</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 ek-motion ek-delay-4">
                    <div class="p-3 rounded-4 h-100" style="background: var(--surface-muted);">
                        <i class="bi bi-bootstrap-fill fs-2 text-ek-orange d-block mb-2"></i>
                        <div class="fw-bold">Bootstrap 5 & JS</div>
                        <div class="small text-ek-muted">Glassmorphism UI & Motion</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection