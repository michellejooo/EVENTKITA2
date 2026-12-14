<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — EVENT.KITA')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .dashboard-sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #5722A6 0%, #3E167A 100%);
            color: #FFFFFF;
        }
        .dashboard-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            border-radius: 12px;
            padding: 0.65rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .dashboard-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
        }
        .dashboard-sidebar .nav-link.active {
            background-color: #FF6B35;
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: 0 8px 18px rgba(255, 107, 53, 0.35);
        }
    </style>
</head>
<body class="bg-ek-soft-lavender">

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-lg-3 col-xl-2 px-3 py-4 dashboard-sidebar d-flex flex-column">
            <a href="{{ route('home') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 px-2 mb-4">
                <span class="rounded-3 px-2 py-1 d-inline-flex align-items-center" style="background-color: #FF6B35;">
                    <i class="bi bi-calendar2-event-fill"></i>
                </span>
                <span class="fw-extrabold fs-5">EVENT<span style="color: #FFD1B8;">.</span>KITA</span>
            </a>

            <div class="px-2 mb-3">
                <span class="badge rounded-pill px-3 py-1" style="background-color: rgba(255,255,255,0.16); font-size: 0.72rem;">
                    @yield('role_label', 'Portal Pengguna')
                </span>
            </div>

            <nav class="nav flex-column gap-1 mb-auto">
                @yield('sidebar_menu')
            </nav>

            <div class="pt-4 mt-4 border-top border-light border-opacity-10 px-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm w-100 rounded-pill mb-2">
                    <i class="bi bi-globe2 me-1"></i> Lihat Beranda
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ek-accent btn-sm w-100 rounded-pill">
                        <i class="bi bi-box-arrow-left me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="col-lg-9 col-xl-10 px-3 px-md-4 py-4">
            <header class="bg-white rounded-4 p-3 p-md-4 shadow-sm border mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 animate-fade-up">
                <div>
                    <h4 class="fw-extrabold text-ek-primary mb-0">@yield('page_title', 'Dashboard')</h4>
                    <div class="small text-ek-secondary">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="text-end">
                        <div class="fw-bold small">{{ auth()->user()->name }}</div>
                        <div class="text-ek-secondary" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                    </div>
                    <div class="rounded-circle bg-ek-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            @if(session('success'))
                <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4 animate-fade-up">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 animate-fade-up">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function () {
    // Otomatis tambahkan efek reveal pada card di dalam area main dashboard
    $('main .card, main .dashboard-card').not('.animate-fade-up').each(function (idx) {
        if (!$(this).hasClass('reveal-on-scroll')) {
            $(this).addClass('reveal-on-scroll reveal-delay-' + ((idx % 4) + 1));
        }
    });

    const revealTargets = document.querySelectorAll('.reveal-on-scroll:not(.is-visible)');
    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -25px 0px' });
        revealTargets.forEach(el => obs.observe(el));
    } else {
        revealTargets.forEach(el => el.classList.add('is-visible'));
    }

    // Counter angka statistik
    $('.counter-value').each(function () {
        const $el = $(this);
        const target = parseInt($el.data('target'), 10) || 0;
        $({ countNum: 0 }).animate({ countNum: target }, {
            duration: 950,
            easing: 'swing',
            step: function () { $el.text(Math.floor(this.countNum)); },
            complete: function () { $el.text(target); }
        });
    });

    // Animasi batang grafik
    $('.chart-bar-fill').each(function () {
        const $bar = $(this);
        setTimeout(() => $bar.css('height', $bar.data('height')), 200);
    });
});
</script>
@stack('scripts')
</body>
</html>