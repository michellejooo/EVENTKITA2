<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — EVENT.KITA')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --deep: #2B0F6B;
            --violet: #6D3FE0;
            --orange: #FF6B2C;
            --ink: #1B1233;
            --surface-muted: #F5F2FF;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #EDE7FF 0%, #F7F5FF 45%, #F2EEFF 100%);
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .fw-extrabold { font-weight: 800; }
        .text-ek-deep { color: var(--deep); }
        .text-ek-violet { color: var(--violet); }
        .text-ek-orange { color: var(--orange); }
        .text-ek-muted { color: #645B7C; }

        /* SIDEBAR DASHBOARD */
        .ek-dash-sidebar {
            background: linear-gradient(180deg, #2B0F6B 0%, #3E1A94 55%, #5125B8 100%);
            color: #fff;
            min-height: 100vh;
            box-shadow: 8px 0 32px rgba(43, 15, 107, 0.16);
        }

        .ek-dash-sidebar .nav-link,
        .ek-dash-sidebar a {
            color: rgba(255, 255, 255, 0.82);
            border-radius: 14px;
            padding: 0.65rem 1rem;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            position: relative;
            overflow: hidden;
            transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ek-dash-sidebar .nav-link:hover,
        .ek-dash-sidebar a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.14);
            transform: translateY(-2px) translateX(4px);
        }

        .ek-dash-sidebar .nav-link.active,
        .ek-dash-sidebar a.active {
            color: #fff;
            background: linear-gradient(135deg, #FF844B 0%, #FF6B2C 100%);
            box-shadow: 0 8px 20px rgba(255, 107, 44, 0.38);
        }

        /* KARTU GLASSMORPHISM & EFEK MELAYANG */
        .ek-glass-card,
        .card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(109, 63, 224, 0.14);
            box-shadow: 0 14px 34px -8px rgba(43, 15, 107, 0.12), 0 4px 12px -2px rgba(109, 63, 224, 0.06);
            opacity: 0;
            transform: translateY(24px) scale(0.985);
            transition:
                opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                box-shadow 0.35s ease,
                border-color 0.35s ease;
        }

        .ek-glass-card.is-visible,
        .card.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .ek-glass-card.is-visible:hover,
        .card.is-visible:hover {
            transform: translateY(-7px) scale(1.008) !important;
            box-shadow: 0 22px 44px -10px rgba(43, 15, 107, 0.22), 0 8px 20px -4px rgba(255, 107, 44, 0.15) !important;
            border-color: rgba(109, 63, 224, 0.35) !important;
        }

        .ek-ticket-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            background: rgba(109, 63, 224, 0.1);
            animation: ekFloatBadge 4.2s ease-in-out infinite;
        }

        @keyframes ekFloatBadge {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        /* TOMBOL GLOSSY */
        .btn-ek-glossy {
            background: linear-gradient(180deg, #FF844B 0%, #FF6B2C 100%);
            border: none;
            color: #fff;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(255, 107, 44, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.55);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
        }

        .btn-ek-glossy:hover {
            color: #fff;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 26px rgba(255, 107, 44, 0.44);
        }

        .btn-ek-violet {
            background: linear-gradient(135deg, #2B0F6B 0%, #6D3FE0 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
        }

        .btn-ek-violet:hover {
            color: #fff;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 24px rgba(109, 63, 224, 0.36);
        }

        /* MOTION REVEAL & TRANSISI HALAMAN */
        .ek-motion {
            opacity: 0;
            transform: translateY(22px) scale(0.99);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ek-motion.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .ek-delay-1 { transition-delay: 0.08s; }
        .ek-delay-2 { transition-delay: 0.16s; }
        .ek-delay-3 { transition-delay: 0.24s; }
        .ek-delay-4 { transition-delay: 0.32s; }

        .ek-dash-main {
            animation: ekDashEnter 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            transition: opacity 0.22s ease, transform 0.22s ease;
        }

        @keyframes ekDashEnter {
            from { opacity: 0; transform: translateY(18px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        body.ek-dash-leaving .ek-dash-main {
            opacity: 0;
            transform: translateY(-12px) scale(0.99);
        }

        /* RIPPLE KLIK */
        .ek-click-ripple {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 132, 75, 0.65) 0%, rgba(255, 255, 255, 0.25) 70%);
            transform: scale(0);
            animation: ekRippleExpand 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            pointer-events: none;
            z-index: 10;
        }

        @keyframes ekRippleExpand {
            to {
                transform: scale(3.5);
                opacity: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $dashNotifs = \Illuminate\Support\Facades\Schema::hasTable('app_notifications') && auth()->check()
        ? \Illuminate\Support\Facades\DB::table('app_notifications')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->limit(6)
            ->get()
        : collect();
    $dashUnreadCount = $dashNotifs->where('is_read', false)->count();
@endphp

<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- SIDEBAR DESKTOP -->
        <aside class="col-lg-3 col-xl-2 d-none d-lg-flex flex-column justify-content-between p-4 ek-dash-sidebar sticky-top">
            <div>
                <a href="{{ route('home') }}" class="text-decoration-none text-white d-flex align-items-center gap-2 fs-4 fw-extrabold mb-4 px-2 ek-dash-link">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 px-2 py-1"
                          style="background: linear-gradient(180deg, #FF844B 0%, #FF6B2C 100%);">
                        <i class="bi bi-ticket-perforated-fill text-white"></i>
                    </span>
                    <span>EVENT<span style="color: #FF844B;">.</span>KITA</span>
                </a>

                <div class="small text-uppercase fw-bold text-white-50 px-2 mb-3" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                    @yield('role_label', 'PORTAL DASHBOARD')
                </div>

                <nav class="nav flex-column gap-1">
                    @yield('sidebar_menu')
                </nav>
            </div>

            <div class="pt-4 border-top border-white border-opacity-10 mt-4">
                <a href="{{ route('home') }}" class="nav-link mb-2 ek-dash-link">
                    <i class="bi bi-house-door-fill"></i> Ke Beranda Utama
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 rounded-pill btn-sm fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar Akun
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA DASHBOARD -->
        <div class="col-lg-9 col-xl-10 ek-dash-main">
            <!-- TOP BAR -->
            <header class="bg-white bg-opacity-75 border-bottom px-4 py-3 sticky-top" style="backdrop-filter: blur(14px); z-index: 1020;">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-outline-secondary d-lg-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                        <div>
                            <div class="small text-ek-muted fw-bold text-uppercase" style="font-size: 0.7rem;">@yield('role_label', 'DASHBOARD')</div>
                            <h5 class="fw-extrabold mb-0 text-ek-deep">@yield('page_title', 'Dashboard')</h5>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <!-- BEL NOTIFIKASI -->
                        <div class="dropdown">
                            <button class="btn btn-light border rounded-circle position-relative d-inline-flex align-items-center justify-content-center"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    style="width: 40px; height: 40px; padding: 0;">
                                <i class="bi bi-bell-fill text-ek-violet"></i>
                                @if($dashUnreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                        {{ $dashUnreadCount }}
                                    </span>
                                @endif
                            </button>
                            <div class="dropdown-menu dropdown-menu-end rounded-4 border-0 shadow-lg p-0 mt-2 overflow-hidden" style="width: 330px; max-width: 90vw;">
                                <div class="p-3 text-white fw-bold small" style="background: linear-gradient(135deg, #2B0F6B, #6D3FE0);">
                                    <i class="bi bi-bell-fill text-warning me-1"></i> Notifikasi ({{ $dashUnreadCount }} Baru)
                                </div>
                                <div style="max-height: 280px; overflow-y: auto;">
                                    @forelse($dashNotifs as $nf)
                                        <div class="p-3 border-bottom {{ !$nf->is_read ? 'bg-light' : '' }}">
                                            <div class="fw-bold small text-ek-deep">{{ $nf->title }}</div>
                                            <div class="small text-ek-muted mt-1" style="font-size: 0.78rem;">{{ $nf->message }}</div>
                                        </div>
                                    @empty
                                        <div class="p-4 text-center small text-ek-muted">Belum ada notifikasi baru.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="d-none sm-block text-end px-2">
                            <div class="fw-bold small text-ek-deep">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                            <div class="small text-ek-muted" style="font-size: 0.72rem;">{{ strtoupper(auth()->user()->role ?? '') }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4 p-lg-5">
                @yield('content')
            </main>
        </div>
    </div>
</div>

<!-- OFFCANVAS SIDEBAR MOBILE -->
<div class="offcanvas offcanvas-start ek-dash-sidebar" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-extrabold text-white">EVENT<span style="color: #FF844B;">.</span>KITA</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <nav class="nav flex-column gap-1">
            @yield('sidebar_menu')
        </nav>
        <div class="pt-3 border-top border-white border-opacity-10">
            <a href="{{ route('home') }}" class="nav-link mb-2 ek-dash-link">
                <i class="bi bi-house-door-fill"></i> Ke Beranda Utama
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100 rounded-pill btn-sm">Keluar Akun</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-Reveal Motion & Efek Melayang pada Semua Kartu
    const targets = document.querySelectorAll('.ek-motion, .ek-glass-card, .card, .table-responsive');
    targets.forEach((el, idx) => {
        if (!el.classList.contains('ek-motion')) {
            el.classList.add('ek-motion');
        }
        el.style.transitionDelay = ((idx % 4) * 0.06) + 's';
    });

    const showEl = (el) => {
        el.classList.add('is-visible');
        setTimeout(() => { el.style.transitionDelay = '0s'; }, 700);
    };

    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    showEl(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.06 });
        targets.forEach(el => obs.observe(el));
    } else {
        targets.forEach(el => showEl(el));
    }

    setTimeout(() => {
        targets.forEach(el => { if (!el.classList.contains('is-visible')) showEl(el); });
    }, 600);

    // 2. Efek Ripple & Transisi Halaman Saat Menu Sidebar / Link Diklik
    document.querySelectorAll('aside a, .offcanvas a, .ek-dash-link, .btn-ek-glossy, .btn-ek-violet').forEach(link => {
        link.style.position = 'relative';
        link.style.overflow = 'hidden';

        link.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            ripple.className = 'ek-click-ripple';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);

            if (this.tagName === 'A') {
                const href = this.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || e.ctrlKey || e.metaKey || this.hasAttribute('data-bs-toggle')) {
                    return;
                }
                e.preventDefault();
                document.body.classList.add('ek-dash-leaving');
                setTimeout(() => { window.location.href = href; }, 200);
            }
        });
    });

    window.addEventListener('pageshow', function () {
        document.body.classList.remove('ek-dash-leaving');
    });
});
</script>
@stack('scripts')
</body>
</html>