@extends('layouts.app')

@section('title', 'EVENT.KITA — Discover Your Next Campus Experience')

@section('content')
<!-- 1. HERO SECTION -->
<section class="ek-hero-section pt-5">
    <div class="ek-hero-blob-1"></div>
    <div class="ek-hero-blob-2"></div>

    <div class="container py-lg-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center g-5">
            <!-- Left Column -->
            <div class="col-lg-7 animate-fade-up">
                <span class="badge rounded-pill px-3 py-2 mb-3 shadow-sm" style="background-color: rgba(255, 255, 255, 0.16); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.25);">
                    <i class="bi bi-stars text-warning me-1"></i> Campus Event Discovery Platform
                </span>

                <h1 class="display-4 fw-extrabold mb-3 lh-sm text-white">
                    Discover Your Next <span class="text-gradient-accent">Campus Experience</span>
                </h1>

                <p class="lead text-white-50 mb-4" style="max-width: 580px;">
                    Temukan seminar, workshop, kompetisi, dan berbagai kegiatan kampus dalam satu platform.
                </p>

                <!-- Multi-field Search Bar -->
                <div class="bg-white p-2 p-md-3 rounded-4 shadow-lg mb-4">
                    <form id="heroAjaxSearchForm" class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0 text-ek-primary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" id="heroKeyword" name="keyword" class="form-control border-0 shadow-none" placeholder="Nama event...">
                            </div>
                        </div>
                        <div class="col-md-3 border-start-md">
                            <select id="heroVenue" name="venue" class="form-select border-0 shadow-none text-ek-secondary fw-medium">
                                <option value="all">Semua Lokasi</option>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 border-start-md">
                            <select id="heroCategory" name="category" class="form-select border-0 shadow-none text-ek-secondary fw-medium">
                                <option value="all">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-ek-accent w-100 py-2 rounded-3 shadow-sm">
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Live Database Counters -->
                <div class="row g-3 pt-1 text-center text-sm-start">
                    <div class="col-4">
                        <div class="fw-extrabold fs-4 text-white"><span class="landing-counter" data-target="{{ $stats['events_count'] }}">0</span>+</div>
                        <div class="small text-white-50">Event Kampus</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-extrabold fs-4" style="color: #FFD1B8;"><span class="landing-counter" data-target="{{ $stats['students_count'] }}">0</span>+</div>
                        <div class="small text-white-50">Mahasiswa Aktif</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-extrabold fs-4 text-white"><span class="landing-counter" data-target="{{ $stats['organizers_count'] }}">0</span></div>
                        <div class="small text-white-50">UKM & Himpunan</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Layered Circular Event Photography -->
            <div class="col-lg-5 animate-fade-up delay-2">
                <div class="hero-collage-wrapper">
                    <div class="hero-ring-decor"></div>
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=700&q=80"
                         alt="Seminar & Konferensi Kampus"
                         class="hero-circle-main animate-float">
                    <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=400&q=80"
                         alt="Workshop Mahasiswa"
                         class="hero-circle-sub-top">
                    <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=400&q=80"
                         alt="Festival & Kompetisi Kampus"
                         class="hero-circle-sub-bottom">
                </div>
            </div>
        </div>
    </div>

    <!-- Curved Organic Bottom Shape -->
    <div class="ek-hero-curve">
        <svg viewBox="0 0 1440 90" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="width: 100%; height: 65px;">
            <path d="M0 30C360 95 1080 -15 1440 45V90H0V30Z" fill="#F7F4FF"/>
        </svg>
    </div>
</section>

<!-- 2. FEATURED EVENTS -->
<section id="featured-events" class="py-5 bg-ek-soft-lavender">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 reveal-on-scroll">
            <div>
                <span class="text-uppercase fw-bold small" style="color: var(--ek-accent); letter-spacing: 1px;">
                    Upcoming Events
                </span>
                <h2 class="fw-extrabold text-ek-primary mb-1">Featured Events</h2>
                <p class="text-ek-secondary mb-0">Kegiatan kampus terbaru yang sedang membuka pendaftaran mahasiswa</p>
            </div>
            <div id="featuredAjaxStatus" class="small text-ek-violet fw-semibold d-none mt-2 mt-md-0">
                <span class="spinner-border spinner-border-sm me-1"></span> Memuat hasil pencarian...
            </div>
        </div>

        <div class="row g-4" id="featuredEventsGrid">
            @include('events.partials.featured-cards', ['events' => $featuredEvents])
        </div>

        <div class="text-center mt-5 reveal-on-scroll">
            <a href="{{ route('events.index') }}" class="btn btn-ek-accent px-5 py-3 rounded-pill shadow-sm">
                See More Events <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- 3. EVENT CATEGORIES -->
<section id="kategori" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mx-auto mb-5 reveal-on-scroll" style="max-width: 640px;">
            <span class="badge badge-ek-lavender rounded-pill px-3 py-2 mb-2">Jelajahi Minat & Bakat</span>
            <h2 class="fw-extrabold text-ek-primary">Event Categories</h2>
            <p class="text-ek-secondary mb-0">Temukan kegiatan kampus berdasarkan kategori akademik, teknologi, seni, maupun organisasi.</p>
        </div>

        @php
            $presetBadges = [
                ['label' => 'Seminar', 'icon' => 'bi-mic-fill', 'bg' => '#EDE9FE', 'color' => '#5722A6'],
                ['label' => 'Workshop', 'icon' => 'bi-laptop-fill', 'bg' => '#FFE4D6', 'color' => '#FF6B35'],
                ['label' => 'Competition', 'icon' => 'bi-trophy-fill', 'bg' => '#E0E7FF', 'color' => '#4338CA'],
                ['label' => 'Technology', 'icon' => 'bi-cpu-fill', 'bg' => '#F3E8FF', 'color' => '#8238CF'],
                ['label' => 'Arts & Culture', 'icon' => 'bi-palette-fill', 'bg' => '#FCE7F3', 'color' => '#BE185D'],
                ['label' => 'Organization', 'icon' => 'bi-people-fill', 'bg' => '#DCFCE7', 'color' => '#15803D'],
            ];
        @endphp

        <div class="row g-3">
            @if($categories->count() > 0)
                @foreach($categories as $index => $cat)
                    @php
                        $style = $presetBadges[$index % count($presetBadges)];
                        $delayClass = 'reveal-delay-' . (($index % 5) + 1);
                    @endphp
                    <div class="col-6 col-md-4 col-lg-2 reveal-on-scroll {{ $delayClass }}">
                        <button type="button"
                                class="btn w-100 h-100 p-4 bg-white category-tile text-center quick-cat-filter"
                                data-category="{{ $cat->slug }}">
                            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-4"
                                 style="width: 56px; height: 56px; background-color: {{ $style['bg'] }}; color: {{ $style['color'] }}; font-size: 1.5rem;">
                                <i class="bi {{ $style['icon'] }}"></i>
                            </div>
                            <div class="fw-bold small mb-1" style="color: var(--ek-dark-text);">{{ $cat->name }}</div>
                            <div class="small text-ek-secondary">{{ $cat->events_count }} Event</div>
                        </button>
                    </div>
                @endforeach
            @else
                @foreach($presetBadges as $index => $style)
                    @php $delayClass = 'reveal-delay-' . (($index % 5) + 1); @endphp
                    <div class="col-6 col-md-4 col-lg-2 reveal-on-scroll {{ $delayClass }}">
                        <a href="{{ route('events.index') }}" class="btn w-100 h-100 p-4 bg-white category-tile text-center text-decoration-none">
                            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-4"
                                 style="width: 56px; height: 56px; background-color: {{ $style['bg'] }}; color: {{ $style['color'] }}; font-size: 1.5rem;">
                                <i class="bi {{ $style['icon'] }}"></i>
                            </div>
                            <div class="fw-bold small mb-1" style="color: var(--ek-dark-text);">{{ $style['label'] }}</div>
                            <div class="small text-ek-secondary">Jelajah</div>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- 4. POPULAR EVENTS -->
<section class="py-5 bg-ek-soft-lavender">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 reveal-on-scroll">
            <div>
                <span class="text-uppercase fw-bold small" style="color: var(--ek-violet); letter-spacing: 1px;">Paling Diminati Mahasiswa</span>
                <h2 class="fw-extrabold text-ek-primary mb-1">Popular Events</h2>
                <p class="text-ek-secondary mb-0">Kegiatan kampus dengan antusiasme pendaftar tertinggi</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-outline-ek-primary rounded-pill px-4 mt-3 mt-md-0">
                Semua Event <i class="bi bi-arrow-up-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @include('events.partials.featured-cards', ['events' => $popularEvents])
        </div>
    </div>
</section>

<!-- 5. WHY EVENT.KITA? -->
<section id="tentang" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mx-auto mb-5 reveal-on-scroll" style="max-width: 660px;">
            <span class="badge badge-ek-accent rounded-pill px-3 py-2 mb-2">Keunggulan Platform</span>
            <h2 class="fw-extrabold text-ek-primary">Why EVENT.KITA?</h2>
            <p class="text-ek-secondary mb-0">Dirancang khusus untuk mempermudah mahasiswa menemukan peluang pengembangan diri sekaligus membantu panitia mengelola acara secara tertib.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 reveal-on-scroll reveal-delay-1">
                <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="stat-icon-box mb-3" style="background-color: #EDE9FE; color: var(--ek-primary);">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pendaftaran Satu Klik & E-Tiket</h5>
                    <p class="text-ek-secondary small mb-0">Mahasiswa dapat mendaftar seminar atau workshop secara instan, memantau sisa kursi real-time, dan mengunduh E-Tiket resmi siap cetak.</p>
                </div>
            </div>
            <div class="col-md-4 reveal-on-scroll reveal-delay-2">
                <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="stat-icon-box mb-3" style="background-color: #FFE4D6; color: var(--ek-accent);">
                        <i class="bi bi-kanban-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Alur Proposal & Panitia Terpadu</h5>
                    <p class="text-ek-secondary small mb-0">UKM dan himpunan mengajukan proposal, mencatat presensi kehadiran peserta, mengekspor data CSV, hingga mengunggah LPJ dalam satu portal.</p>
                </div>
            </div>
            <div class="col-md-4 reveal-on-scroll reveal-delay-3">
                <div class="card stat-card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="stat-icon-box mb-3" style="background-color: #F3E8FF; color: var(--ek-violet);">
                        <i class="bi bi-calendar2-check-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Kalender Jadwal & Dokumentasi</h5>
                    <p class="text-ek-secondary small mb-0">Seluruh event yang diikuti tersusun otomatis dalam kalender pribadi mahasiswa lengkap dengan arsip materi dan dokumentasi pasca-acara.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. CAMPUS EVENT GALLERY -->
<section class="py-5 bg-ek-soft-lavender">
    <div class="container">
        <div class="text-center mx-auto mb-5 reveal-on-scroll" style="max-width: 620px;">
            <span class="text-uppercase fw-bold small" style="color: var(--ek-accent); letter-spacing: 1px;">Momen & Kolaborasi</span>
            <h2 class="fw-extrabold text-ek-primary">Campus Event Gallery</h2>
            <p class="text-ek-secondary mb-0">Potret keseruan seminar nasional, workshop teknologi, dan kompetisi mahasiswa di lingkungan kampus.</p>
        </div>

        @php
            $defaultGallery = [
                ['img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80', 'title' => 'Seminar Nasional & Kuliah Umum'],
                ['img' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80', 'title' => 'Workshop & Pelatihan Praktis'],
                ['img' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=800&q=80', 'title' => 'Hackathon & Kompetisi Inovasi'],
                ['img' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=80', 'title' => 'Festival Seni & Organisasi'],
            ];
        @endphp

        <div class="row g-4">
            @if($galleryDocs->count() > 0)
                @foreach($galleryDocs as $idx => $doc)
                    @php $delayClass = 'reveal-delay-' . (($idx % 4) + 1); @endphp
                    <div class="col-sm-6 col-lg-3 reveal-on-scroll reveal-zoom {{ $delayClass }}">
                        <div class="gallery-tile shadow-sm">
                            <img src="{{ asset('storage/' . $doc->file_path) }}" alt="{{ $doc->title }}">
                            <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background: linear-gradient(to top, rgba(41,36,58,0.88), transparent);">
                                <div class="fw-bold small">{{ $doc->title }}</div>
                                <div style="font-size: 0.72rem;" class="text-white-50">{{ $doc->event->title ?? 'Dokumentasi Kampus' }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach($defaultGallery as $idx => $item)
                    @php $delayClass = 'reveal-delay-' . (($idx % 4) + 1); @endphp
                    <div class="col-sm-6 col-lg-3 reveal-on-scroll reveal-zoom {{ $delayClass }}">
                        <div class="gallery-tile shadow-sm">
                            <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}">
                            <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background: linear-gradient(to top, rgba(41,36,58,0.88), transparent);">
                                <div class="fw-bold small">{{ $item['title'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- 7. CALL TO ACTION -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="rounded-4 p-4 p-md-5 text-white shadow-lg position-relative overflow-hidden reveal-on-scroll reveal-zoom" style="background: linear-gradient(135deg, #5722A6 0%, #8238CF 70%, #FF6B35 145%);">
            <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
                <div class="col-lg-8">
                    <h2 class="fw-extrabold mb-2">Siap Memperluas Pengalaman Kampusmu?</h2>
                    <p class="text-white-50 mb-0">
                        Bergabung bersama ribuan mahasiswa lainnya untuk mengikuti seminar inspiratif, mengasah keterampilan di workshop, atau mendaftarkan kegiatan organisasimu.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="{{ route('events.index') }}" class="btn btn-ek-accent px-4 py-3 rounded-pill shadow">
                            Jelajah Event Sekarang
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-light text-ek-primary fw-bold px-4 py-3 rounded-pill">
                                Buat Akun
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(function () {
    // Counter statistik dari database
    $('.landing-counter').each(function () {
        const $el = $(this);
        const target = parseInt($el.data('target'), 10) || 0;
        $({ countNum: 0 }).animate({ countNum: target }, {
            duration: 1100,
            easing: 'swing',
            step: function () { $el.text(Math.floor(this.countNum)); },
            complete: function () { $el.text(target); }
        });
    });

    // AJAX Filter dari Hero Search Bar & Category Cards
    function runHeroFilter(scrollToResults = true) {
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
                if (typeof window.initScrollReveal === 'function') {
                    window.initScrollReveal();
                }
                if (scrollToResults) {
                    $('html, body').animate({
                        scrollTop: $('#featured-events').offset().top - 85
                    }, 400);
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

    $('.quick-cat-filter').on('click', function () {
        const catSlug = $(this).data('category');
        $('#heroCategory').val(catSlug);
        runHeroFilter(true);
    });

    $(document).on('click', '#resetHeroFilterBtn', function () {
        $('#heroKeyword').val('');
        $('#heroVenue').val('all');
        $('#heroCategory').val('all');
        runHeroFilter(false);
    });
});
</script>
@endpush