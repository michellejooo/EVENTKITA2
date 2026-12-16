@extends('layouts.app')

@section('title', 'Jelajah Event Kampus — EVENT.KITA')

@section('content')
<!-- Header Hero Glass -->
<section class="ek-hero-stage text-white py-5">
    <div class="ek-blob-violet"></div>
    <div class="ek-blob-orange"></div>

    <div class="container position-relative ek-motion" style="z-index: 2;">
        <span class="ek-ticket-badge text-warning mb-2" style="background: rgba(255,255,255,0.12);">
            <i class="bi bi-compass-fill"></i> DIREKTORI TIKET KAMPUS
        </span>
        <h1 class="display-6 fw-extrabold mb-2">Jelajah Event Kampus</h1>
        <p class="text-white-50 mb-0" style="max-width: 580px;">
            Temukan seminar, workshop, kompetisi, dan kegiatan organisasi mahasiswa terkini.
        </p>
    </div>
</section>

<hr class="ek-section-perforation">

<!-- Filter & Daftar Kartu Tiket -->
<section class="py-5">
    <div class="container">
        <!-- Filter Bar Glass -->
        <div class="ek-glass-card rounded-4 p-3 p-md-4 mb-4 ek-motion">
            <form id="exploreFilterForm" class="row g-3 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text border-0 text-ek-violet" style="background: var(--surface-muted);">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="exploreKeyword" name="keyword" value="{{ request('keyword') }}"
                               class="form-control border-0 shadow-none" style="background: var(--surface-muted);"
                               placeholder="Cari judul event atau penyelenggara...">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <select id="exploreVenue" name="venue" class="form-select border-0 shadow-none" style="background: var(--surface-muted);">
                        <option value="all">Semua Lokasi / Venue</option>
                        @foreach($venues as $venue)
                            <option value="{{ $venue->id }}" {{ request('venue') == $venue->id ? 'selected' : '' }}>
                                {{ $venue->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <select id="exploreCategory" name="category" class="form-select border-0 shadow-none" style="background: var(--surface-muted);">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-ek-glossy w-100 py-2 rounded-3">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 ek-motion">
            <div class="small text-ek-muted">
                Menampilkan <strong class="text-ek-violet" id="exploreCount">{{ $events->count() }}</strong> tiket event tersedia
            </div>
            <div id="exploreLoader" class="small text-ek-violet fw-semibold d-none">
                <span class="spinner-border spinner-border-sm me-1"></span> Memperbarui daftar...
            </div>
        </div>

        <div class="row g-4" id="exploreEventsGrid">
            @include('events.partials.featured-cards', ['events' => $events])
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(function () {
    function loadFilteredEvents() {
        const keyword = $('#exploreKeyword').val();
        const venue = $('#exploreVenue').val();
        const category = $('#exploreCategory').val();

        $('#exploreLoader').removeClass('d-none');

        $.ajax({
            url: "{{ route('events.index') }}",
            type: "GET",
            data: { keyword: keyword, venue: venue, category: category },
            success: function (res) {
                $('#exploreEventsGrid').html(res.html);
                $('#exploreCount').text(res.count);
                if (typeof window.initEkMotion === 'function') {
                    window.initEkMotion();
                }
            },
            complete: function () {
                $('#exploreLoader').addClass('d-none');
            }
        });
    }

    $('#exploreFilterForm').on('submit', function (e) {
        e.preventDefault();
        loadFilteredEvents();
    });

    $('#exploreVenue, #exploreCategory').on('change', loadFilteredEvents);

    $(document).on('click', '#resetHeroFilterBtn', function () {
        $('#exploreKeyword').val('');
        $('#exploreVenue').val('all');
        $('#exploreCategory').val('all');
        loadFilteredEvents();
    });
});
</script>
@endpush