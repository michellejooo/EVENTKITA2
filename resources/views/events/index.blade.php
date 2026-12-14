@extends('layouts.app')

@section('title', 'Jelajah Event Kampus — EVENT.KITA')

@section('content')
<!-- Header Ungu-Violet -->
<section class="py-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #5722A6 0%, #8238CF 70%, #9B51E0 100%);">
    <div class="container position-relative animate-fade-up" style="z-index: 2;">
        <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.25);">
            <i class="bi bi-compass-fill text-warning me-1"></i> Direktori Kegiatan Kampus
        </span>
        <h1 class="fw-extrabold mb-2">Jelajah Event Kampus</h1>
        <p class="text-white-50 mb-0">Temukan seminar, workshop, kompetisi, dan kegiatan organisasi mahasiswa terkini.</p>
    </div>
</section>

<!-- Filter & Daftar Event -->
<section class="py-5 bg-ek-soft-lavender min-vh-100">
    <div class="container">
        <!-- Filter Bar -->
        <div class="bg-white p-3 p-md-4 rounded-4 shadow-sm border mb-4 reveal-on-scroll">
            <form id="exploreFilterForm" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 text-ek-primary">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="exploreKeyword" name="keyword" value="{{ request('keyword') }}"
                               class="form-control bg-light border-0 shadow-none" placeholder="Cari judul event atau penyelenggara...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="exploreVenue" name="venue" class="form-select bg-light border-0 shadow-none">
                        <option value="all">Semua Lokasi / Venue</option>
                        @foreach($venues as $venue)
                            <option value="{{ $venue->id }}" {{ request('venue') == $venue->id ? 'selected' : '' }}>
                                {{ $venue->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="exploreCategory" name="category" class="form-select bg-light border-0 shadow-none">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-ek-accent w-100 rounded-3">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4 reveal-on-scroll">
            <div class="small text-ek-secondary">
                Menampilkan <strong class="text-ek-primary" id="exploreCount">{{ $events->count() }}</strong> event kampus tersedia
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
                if (typeof window.initScrollReveal === 'function') {
                    window.initScrollReveal();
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