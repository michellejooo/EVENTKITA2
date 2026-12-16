@extends('layouts.app')

@section('title', 'EVENT.KITA — Portal Event & E-Ticketing Kampus')

@section('content')
@php
    $slides = ($sliderEvents ?? \App\Models\Event::with(['category', 'venue', 'organizer'])->latest()->take(5)->get())->take(5);
@endphp

<!-- BAGIAN PALING ATAS: AUTO-SLIDER 5 EVENT UNGGULAN (GESER TIAP 3 DETIK + FOTO slide1.jpg) -->
<section class="ek-hero-stage text-white py-5 position-relative overflow-hidden">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>

    <div class="container position-relative" style="z-index: 2;">
        @if($slides->count() > 0)
            <div id="topHeroEventCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                <!-- Header Slider + Indikator + Tombol Geser -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <span class="ek-ticket-badge text-warning" style="background: rgba(255,255,255,0.12);">
                        <i class="bi bi-stars"></i> HIGHLIGHT {{ $slides->count() }} EVENT KAMPUS • PROMO DISKON S/D 20%
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="d-flex gap-1 me-2" id="heroSlideDots">
                            @foreach($slides as $idx => $sEv)
                                <button type="button"
                                        data-bs-target="#topHeroEventCarousel"
                                        data-bs-slide-to="{{ $idx }}"
                                        class="hero-dot {{ $idx === 0 ? 'active' : '' }} rounded-pill border-0"
                                        style="width: 28px; height: 7px; background: rgba(255,255,255,{{ $idx === 0 ? '0.95' : '0.35' }}); transition: all 0.3s ease;"
                                        aria-label="Slide {{ $idx + 1 }}"></button>
                            @endforeach
                        </div>
                        <button class="btn btn-sm btn-outline-light rounded-circle" type="button" data-bs-target="#topHeroEventCarousel" data-bs-slide="prev" style="width: 34px; height: 34px; padding: 0;">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-light rounded-circle" type="button" data-bs-target="#topHeroEventCarousel" data-bs-slide="next" style="width: 34px; height: 34px; padding: 0;">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- 5 Slide Event dengan Foto slide1.jpg -->
                <div class="carousel-inner">
                    @foreach($slides as $idx => $slideEv)
                        @php
                            $sQuota = max(1, (int) $slideEv->quota);
                            $sRem = max(0, $sQuota - (int) $slideEv->registration_count);
                            $sPrice = (int) ($slideEv->price ?? 25000);
                            $sPromoPrice = (int) round($sPrice * 0.80);
                            $bgPhoto = asset('images/slide1.jpg');
                        @endphp
                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                            <div class="p-4 p-lg-5 rounded-4 position-relative overflow-hidden"
                                 style="background: linear-gradient(115deg, rgba(24, 9, 64, 0.88) 0%, rgba(43, 15, 107, 0.74) 55%, rgba(24, 9, 64, 0.86) 100%), url('{{ $bgPhoto }}') center/cover no-repeat; border: 1px solid rgba(255,255,255,0.28); box-shadow: 0 24px 48px rgba(15, 6, 40, 0.42);">
                                <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
                                    <div class="col-lg-7">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                                                {{ $slideEv->category->name ?? 'Event Kampus' }}
                                            </span>
                                            <span class="badge rounded-pill px-3 py-2 text-white fw-bold" style="background: var(--orange);">
                                                <i class="bi bi-tag-fill me-1"></i> Kode Promo: KAMPUS20 (-20%)
                                            </span>
                                            <span class="small text-white-50 fw-semibold">
                                                • {{ $slideEv->organizer->organization ?? $slideEv->organizer->name }}
                                            </span>
                                        </div>

                                        <h1 class="display-5 fw-extrabold text-white mb-3" style="line-height: 1.15; text-shadow: 0 4px 16px rgba(0,0,0,0.35);">
                                            {{ $slideEv->title }}
                                        </h1>

                                        @if(!empty($slideEv->description))
                                            <p class="text-white-50 mb-4" style="max-width: 620px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($slideEv->description), 165) }}
                                            </p>
                                        @endif

                                        <div class="d-flex flex-wrap gap-3 small text-white mb-4">
                                            <span><i class="bi bi-calendar-event-fill text-warning me-1"></i> {{ $slideEv->event_date->translatedFormat('l, d F Y') }}</span>
                                            <span><i class="bi bi-clock-fill text-warning me-1"></i> {{ \Carbon\Carbon::parse($slideEv->start_time)->format('H:i') }} WIB</span>
                                            <span><i class="bi bi-geo-alt-fill text-warning me-1"></i> {{ $slideEv->venue->name ?? 'Kampus' }}</span>
                                        </div>

                                        <div class="d-flex flex-wrap align-items-center gap-3">
                                            <a href="{{ route('events.show', $slideEv->slug) }}" class="btn btn-ek-glossy rounded-pill px-4 py-3">
                                                Cek Diskon & Beli Tiket <i class="bi bi-arrow-right"></i>
                                            </a>
                                            <a href="{{ route('events.index') }}" class="btn btn-outline-light rounded-pill px-4 py-3 fw-semibold" style="backdrop-filter: blur(6px);">
                                                Jelajah Semua Event
                                            </a>
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="p-4 rounded-4 position-relative"
                                             style="background: rgba(28, 11, 74, 0.72); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,0.28);">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="small text-uppercase fw-bold text-white-50" style="letter-spacing: 0.08em;">
                                                    E-TICKET • SLIDE {{ $idx + 1 }}/{{ $slides->count() }}
                                                </span>
                                                <span class="badge rounded-pill px-3 py-1 fw-bold text-white" style="background: var(--orange);">
                                                    KUOTA {{ $sRem }} LAGI
                                                </span>
                                            </div>

                                            <div class="small text-white-50 text-decoration-line-through">
                                                Harga Normal: Rp {{ number_format($sPrice, 0, ',', '.') }}
                                            </div>
                                            <div class="display-6 fw-extrabold text-warning mb-1">
                                                Rp {{ number_format($sPromoPrice, 0, ',', '.') }}
                                            </div>
                                            <div class="small text-white-50 mb-4">
                                                Harga setelah kode promo <strong class="text-white">KAMPUS20</strong>
                                            </div>

                                            <div class="pt-3 d-flex justify-content-between align-items-center"
                                                 style="border-top: 2px dashed rgba(255,255,255,0.28);">
                                                <div>
                                                    <div class="small text-white-50" style="font-size: 0.72rem;">Kode Tiket</div>
                                                    <div class="font-monospace fw-extrabold text-warning">EK-000{{ $slideEv->id }}-PASS</div>
                                                </div>
                                                <div class="bg-white text-dark rounded-3 p-2 text-center" style="width: 56px;">
                                                    <i class="bi bi-qr-code fs-3 d-block lh-1"></i>
                                                    <span style="font-size: 0.52rem; font-weight: 800;">SCAN ME</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- BAR PENCARIAN CEPAT DI BAWAH SLIDER -->
        <form action="{{ route('events.index') }}" method="GET" class="p-3 rounded-4 mt-4"
              style="background: rgba(255, 255, 255, 0.14); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.22);">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" class="form-control border-0 shadow-none" placeholder="Cari seminar, workshop...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="venue" class="form-select border-0 shadow-none">
                        <option value="">Semua Venue</option>
                        @foreach($venues ?? \App\Models\Venue::all() as $v)
                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-ek-glossy rounded-3 py-2">
                        Cari Tiket
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<hr class="ek-section-perforation">

<!-- DAFTAR EVENT & TIKET TERSEDIA -->
<section class="py-5" id="daftar-event">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 ek-motion">
            <div>
                <span class="ek-ticket-badge text-ek-orange mb-2" style="background: rgba(255, 107, 44, 0.1);">
                    <i class="bi bi-ticket-perforated-fill"></i> BOX OFFICE KAMPUS
                </span>
                <h2 class="fw-extrabold mb-1">Daftar Event & Tiket Tersedia</h2>
                <p class="text-ek-muted mb-0">Pilih kegiatan sesuai minatmu, terapkan kode diskon, dan amankan kursi sebelum kuota habis.</p>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold">
                Lihat Semua Event <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @include('events.partials.featured-cards', ['events' => $featuredEvents ?? \App\Models\Event::with(['category', 'venue', 'organizer'])->latest()->get()])
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('topHeroEventCarousel');
    if (!el || typeof bootstrap === 'undefined') return;

    const carousel = bootstrap.Carousel.getOrCreateInstance(el, {
        interval: 3000,
        ride: 'carousel',
        pause: false
    });
    carousel.cycle();

    el.addEventListener('slid.bs.carousel', function (event) {
        document.querySelectorAll('#heroSlideDots .hero-dot').forEach((dot, i) => {
            dot.style.background = i === event.to ? 'rgba(255,255,255,0.95)' : 'rgba(255,255,255,0.35)';
            dot.style.width = i === event.to ? '34px' : '24px';
        });
    });
});
</script>
@endpush