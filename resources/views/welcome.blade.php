@extends('layouts.app')

@section('title', 'EVENT.KITA — Campus Event Discovery & Management Platform')

@section('content')
@php
    $spotlightEvent = $featuredEvents->first();
    $spotlightRemaining = $spotlightEvent
        ? max(0, $spotlightEvent->quota - $spotlightEvent->registration_count)
        : 18;
@endphp

<!-- 1. HERO SECTION -->
<section class="ek-hero-stage text-white py-5">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>
    <div class="ek-blob-deep"></div>

    <div class="container py-lg-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">
            <!-- Kiri -->
            <div class="col-lg-7 ek-motion ek-motion-left">
                <span class="ek-ticket-badge text-white mb-3" style="background: rgba(255,255,255,0.12);">
                    <i class="bi bi-stars text-warning"></i> OFFICIAL CAMPUS EVENT PASS
                </span>

                <h1 class="display-5 fw-extrabold mb-3 lh-sm">
                    Ambil Tiket Pengalaman <span style="color: #FF844B;">Kampus Terbaikmu</span>
                </h1>

                <p class="lead text-white-50 mb-4" style="max-width: 570px;">
                    Temukan seminar nasional, workshop praktis, dan kompetisi mahasiswa. Daftar satu klik dan dapatkan E-Tiket QR resmi siap scan.
                </p>

                <!-- Glass Search Bar (AJAX) -->
                <div class="ek-glass-hero rounded-4 p-3 mb-3 ek-motion ek-delay-1">
                    <form id="heroAjaxSearchForm" class="row g-2 align-items-center">
                        <div class="col-12 col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-0 text-ek-deep">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" id="heroKeyword" name="keyword"
                                       class="form-control bg-white border-0 shadow-none"
                                       placeholder="Cari seminar, workshop...">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-md-4">
                            <select id="heroVenue" name="venue" class="form-select bg-white border-0 shadow-none">
                                <option value="all">Semua Venue</option>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-3">
                            <button type="submit" class="btn btn-ek-glossy w-100 py-2 rounded-3">
                                Cari Tiket
                            </button>
                        </div>
                        <input type="hidden" id="heroCategory" name="category" value="all">
                    </form>
                </div>

                <!-- Chip Kategori -->
                <div class="d-flex flex-wrap align-items-center gap-2 ek-motion ek-delay-2">
                    <span class="small text-white-50 me-1">Kategori:</span>
                    <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold quick-cat-chip active btn-light text-ek-deep" data-category="all">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                        <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold quick-cat-chip btn-outline-light" data-category="{{ $cat->slug }}">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Kanan: E-Tiket Miring dengan Animasi Jatuh & Berayun -->
            <div class="col-lg-5">
                <div class="ek-hero-ticket-wrap mx-auto" style="max-width: 410px;">
                    <div class="ek-glass-hero rounded-4 p-4 text-white position-relative">
                        <div class="position-absolute top-0 end-0 m-3" style="z-index: 4;">
                            <span class="ek-quota-stamp">
                                Kuota {{ $spotlightRemaining }} lagi
                            </span>
                        </div>

                        <div class="small text-uppercase fw-bold text-white-50 mb-1" style="letter-spacing: 0.08em;">
                            E-TICKET • ADMIT ONE
                        </div>
                        <h4 class="fw-extrabold mb-3 pe-5">
                            {{ $spotlightEvent->title ?? 'Campus Innovation Summit 2026' }}
                        </h4>

                        <div class="d-flex flex-column gap-2 small mb-4">
                            <div>
                                <i class="bi bi-calendar-event-fill text-warning me-2"></i>
                                <span>{{ $spotlightEvent ? $spotlightEvent->event_date->translatedFormat('l, d F Y') : 'Sabtu, 24 Oktober 2026' }}</span>
                            </div>
                            <div>
                                <i class="bi bi-geo-alt-fill text-warning me-2"></i>
                                <span>{{ $spotlightEvent->venue->name ?? 'Auditorium Utama Kampus' }}</span>
                            </div>
                        </div>

                        <div style="border-top: 2px dashed rgba(255,255,255,0.45);" class="my-3"></div>

                        <div class="d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <div class="small text-white-50">Kode Registrasi</div>
                                <div class="font-monospace fw-bold fs-5 text-warning">
                                    EK-{{ $spotlightEvent ? str_pad($spotlightEvent->id, 4, '0', STR_PAD_LEFT) : '2026' }}-PASS
                                </div>
                                <div class="small text-white-50">Tunjukkan saat check-in</div>
                            </div>
                            <div class="bg-white text-ek-deep rounded-3 p-2 text-center shadow-sm">
                                <i class="bi bi-qr-code fs-1 d-block lh-1"></i>
                                <span class="fw-bold" style="font-size: 0.62rem;">SCAN ME</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<hr class="ek-section-perforation">

<!-- 2. DAFTAR ACARA -->
<section id="featured-events" class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 ek-motion">
            <div>
                <span class="ek-ticket-badge text-ek-orange mb-2">
                    <i class="bi bi-ticket-detailed-fill"></i> BOX OFFICE KAMPUS
                </span>
                <h2 class="fw-extrabold mb-1">Daftar Event & Tiket Tersedia</h2>
                <p class="text-ek-muted mb-0">Pilih kegiatan sesuai minatmu dan amankan kursi sebelum kuota habis.</p>
            </div>
            <div id="featuredAjaxStatus" class="small fw-semibold text-ek-violet d-none">
                <span class="spinner-border spinner-border-sm me-1"></span> Menyaring tiket...
            </div>
        </div>

        <div class="row g-4" id="featuredEventsGrid">
            @include('events.partials.featured-cards', ['events' => $featuredEvents])
        </div>

        <div class="text-center mt-5 ek-motion">
            <a href="{{ route('events.index') }}" class="btn btn-ek-glossy rounded-pill px-5 py-3">
                Lihat Semua Event Kampus <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<hr class="ek-section-perforation">

<!-- 3. CARA KERJA 3 LANGKAH -->
<section id="cara-kerja" class="py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 ek-motion" style="max-width: 600px;">
            <span class="ek-ticket-badge text-ek-violet mb-2">ALUR PRAKTIS</span>
            <h2 class="fw-extrabold">Cara Kerja EVENT.KITA</h2>
            <p class="text-ek-muted mb-0">Tiga langkah cepat dari pencarian acara hingga masuk ke ruangan kegiatan.</p>
        </div>

        <div class="row g-4 position-relative">
            <div class="col-md-4 ek-motion ek-delay-1">
                <div class="ek-glass-card rounded-4 p-4 h-100 text-center">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center text-white fw-extrabold fs-4"
                         style="width: 58px; height: 58px; background: linear-gradient(180deg, #FF844B, #FF6B2C);">
                        1
                    </div>
                    <h5 class="fw-bold">Daftar Event</h5>
                    <p class="small text-ek-muted mb-0">Cari seminar atau workshop favoritmu, cek sisa kuota secara real-time, lalu klik tombol Daftar.</p>
                </div>
            </div>

            <div class="col-md-4 ek-motion ek-delay-2">
                <div class="ek-glass-card rounded-4 p-4 h-100 text-center">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center text-white fw-extrabold fs-4"
                         style="width: 58px; height: 58px; background: linear-gradient(180deg, #7E52EB, #6D3FE0);">
                        2
                    </div>
                    <h5 class="fw-bold">Ambil E-Tiket</h5>
                    <p class="small text-ek-muted mb-0">E-Tiket digital dengan kode registrasi unik dan QR otomatis terbit di dashboard Mahasiswa dan siap cetak.</p>
                </div>
            </div>

            <div class="col-md-4 ek-motion ek-delay-3">
                <div class="ek-glass-card rounded-4 p-4 h-100 text-center">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center text-white fw-extrabold fs-4"
                         style="width: 58px; height: 58px; background: linear-gradient(180deg, #4B23A8, #2B0F6B);">
                        3
                    </div>
                    <h5 class="fw-bold">Scan di Lokasi</h5>
                    <p class="small text-ek-muted mb-0">Tunjukkan E-Tiket ke panitia di pintu masuk untuk validasi presensi kehadiran dan akses materi acara.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@guest
<hr class="ek-section-perforation">

<!-- 4. TAB PERAN (HANYA MUNCUL SAAT GUEST / BELUM LOGIN) -->
<section id="peran-portal" class="py-5">
    <div class="container">
        <div class="text-center mx-auto mb-4 ek-motion" style="max-width: 620px;">
            <span class="ek-ticket-badge text-ek-orange mb-2">EKOSISTEM TERPADU</span>
            <h2 class="fw-extrabold">Satu Platform untuk Tiga Peran Kampus</h2>
        </div>

        <ul class="nav nav-pills justify-content-center gap-2 mb-4 ek-motion ek-delay-1" id="rolePreviewTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4 fw-semibold" id="tab-mhs" data-bs-toggle="pill" data-bs-target="#pane-mhs" type="button" role="tab">
                    <i class="bi bi-mortarboard-fill me-1"></i> Mahasiswa
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-semibold" id="tab-panitia" data-bs-toggle="pill" data-bs-target="#pane-panitia" type="button" role="tab">
                    <i class="bi bi-building me-1"></i> Panitia / UKM
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-semibold" id="tab-admin" data-bs-toggle="pill" data-bs-target="#pane-admin" type="button" role="tab">
                    <i class="bi bi-shield-lock-fill me-1"></i> Administrator
                </button>
            </li>
        </ul>

        <div class="tab-content mx-auto ek-motion ek-motion-scale ek-delay-2" style="max-width: 820px;">
            <div class="tab-pane fade show active" id="pane-mhs" role="tabpanel">
                <div class="ek-glass-card rounded-4 p-4 p-md-5">
                    <h4 class="fw-bold mb-2">Portal Mahasiswa</h4>
                    <p class="text-ek-muted mb-3">Kelola seluruh tiket kegiatanmu, pantau kalender jadwal kuliah & acara kampus, serta simpan bukti riwayat kehadiran.</p>
                    <a href="{{ route('register') }}" class="btn btn-ek-glossy rounded-pill px-4">Daftar sebagai Mahasiswa</a>
                </div>
            </div>
            <div class="tab-pane fade" id="pane-panitia" role="tabpanel">
                <div class="ek-glass-card rounded-4 p-4 p-md-5">
                    <h4 class="fw-bold mb-2">Portal Panitia & Organisasi</h4>
                    <p class="text-ek-muted mb-3">Ajukan proposal kegiatan secara daring, atur kuota & poster publikasi, ekspor daftar peserta CSV, hingga kirim laporan LPJ.</p>
                    <a href="{{ route('register') }}" class="btn btn-ek-glossy rounded-pill px-4">Daftar sebagai Panitia</a>
                </div>
            </div>
            <div class="tab-pane fade" id="pane-admin" role="tabpanel">
                <div class="ek-glass-card rounded-4 p-4 p-md-5">
                    <h4 class="fw-bold mb-2">Portal Administrator Kemahasiswaan</h4>
                    <p class="text-ek-muted mb-3">Tinjau kelayakan proposal kegiatan, kelola pemakaian ruangan/venue kampus, verifikasi LPJ, dan audit log aktivitas sistem.</p>
                    <a href="{{ route('login') }}" class="btn btn-ek-violet rounded-pill px-4">Masuk ke Portal Admin</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. BANNER AJAKAN UNTUK PANITIA (HANYA MUNCUL SAAT GUEST / BELUM LOGIN) -->
<section class="py-5">
    <div class="container">
        <div class="ek-hero-stage rounded-4 p-4 p-md-5 text-white position-relative overflow-hidden ek-motion ek-motion-scale">
            <div class="ek-blob-orange" style="right: -40px; bottom: -80px;"></div>
            <div class="ek-glass-hero rounded-4 p-4 p-md-5 position-relative" style="z-index: 2;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="ek-ticket-badge text-warning mb-2">UNTUK UKM, HIMPUNAN & BEM</span>
                        <h2 class="fw-extrabold mb-2">Punya Acara Kampus Mendatang?</h2>
                        <p class="text-white-50 mb-0">
                            Ajukan proposal kegiatanmu sekarang, terbitkan E-Tiket resmi untuk peserta, dan kelola presensi acara secara digital tanpa antrean panjang.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('register') }}" class="btn btn-ek-glossy rounded-pill px-4 py-3">
                            Ajukan Proposal Event <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endguest
@endsection

@push('scripts')
<script>
$(function () {
    function runHeroFilter(scrollToResults = false) {
        const keyword = $('#heroKeyword').val();
        const venue = $('#heroVenue').val();
        const category = $('#heroCategory').val();

        $('#featuredAjaxStatus').removeClass('d-none');

        $.ajax({
            url: "{{ route('home') }}",
            type: "GET",
            data: { keyword: keyword, venue: venue, category: category },
            success: function (response) {
                $('#featuredEventsGrid').html(response.html);
                if (typeof window.initEkMotion === 'function') {
                    window.initEkMotion();
                }
                if (scrollToResults) {
                    $('html, body').animate({
                        scrollTop: $('#featured-events').offset().top - 85
                    }, 350);
                }
            },
            complete: function () {
                $('#featuredAjaxStatus').addClass('d-none');
            }
        });
    }

    $('#heroAjaxSearchForm').on('submit', function (e) {
        e.preventDefault();
        runHeroFilter(true);
    });

    $('#heroVenue').on('change', function () {
        runHeroFilter(false);
    });

    $('.quick-cat-chip').on('click', function () {
        $('.quick-cat-chip')
            .removeClass('active btn-light text-ek-deep')
            .addClass('btn-outline-light');
        $(this)
            .addClass('active btn-light text-ek-deep')
            .removeClass('btn-outline-light');

        $('#heroCategory').val($(this).data('category'));
        runHeroFilter(false);
    });

    $(document).on('click', '#resetHeroFilterBtn', function () {
        $('#heroKeyword').val('');
        $('#heroVenue').val('all');
        $('#heroCategory').val('all');
        $('.quick-cat-chip').removeClass('active btn-light text-ek-deep').addClass('btn-outline-light');
        $('.quick-cat-chip[data-category="all"]').addClass('active btn-light text-ek-deep').removeClass('btn-outline-light');
        runHeroFilter(false);
    });
});
</script>
@endpush