<style>
    /* MOTION KLIK & MELAYANG UNTUK SEMUA USER (GUEST, MAHASISWA, PANITIA, ADMIN) */
    .ek-navbar .navbar-brand,
    .ek-navbar .nav-link,
    .ek-navbar .btn,
    .ek-sidebar .nav-link,
    .sidebar .nav-link {
        position: relative;
        overflow: hidden;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
    }

    .ek-navbar .navbar-brand:hover,
    .ek-navbar .nav-link:hover,
    .ek-sidebar .nav-link:hover,
    .sidebar .nav-link:hover {
        transform: translateY(-3px);
    }

    .ek-navbar .navbar-brand:active,
    .ek-navbar .nav-link:active,
    .ek-navbar .btn:active,
    .ek-sidebar .nav-link:active,
    .sidebar .nav-link:active {
        transform: scale(0.92) translateY(1px);
    }

    /* Garis Bawah Melayang pada Menu Navbar */
    .ek-navbar .nav-link::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 2px;
        width: 0;
        height: 2.5px;
        border-radius: 99px;
        background: linear-gradient(90deg, #FF844B, #FF6B2C);
        transform: translateX(-50%);
        transition: width 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ek-navbar .nav-link:hover::after,
    .ek-navbar .nav-link.active::after {
        width: 75%;
    }

    /* Lingkaran Ripple Melayang Saat Tombol / Menu Diklik */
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

    /* Animasi Halaman Masuk & Keluar Melayang */
    main,
    .ek-page-stage,
    .dashboard-content {
        animation: ekFloatPageIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: opacity 0.24s ease, transform 0.24s ease;
    }

    @keyframes ekFloatPageIn {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.985);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    body.ek-navigating main,
    body.ek-navigating .ek-page-stage,
    body.ek-navigating .dashboard-content {
        opacity: 0;
        transform: translateY(-14px) scale(0.985);
    }
</style>

<nav id="mainStickyNavbar" class="navbar navbar-expand-lg navbar-dark sticky-top ek-navbar py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 font-display fw-extrabold fs-4 ek-nav-trigger" href="{{ route('home') }}">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 px-2 py-1"
                  style="background: linear-gradient(180deg, #FF844B 0%, #FF6B2C 100%); box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);">
                <i class="bi bi-ticket-perforated-fill text-white"></i>
            </span>
            <span>EVENT<span style="color: #FF844B;">.</span>KITA</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#ekNavbarCollapse"
                aria-controls="ekNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="ekNavbarCollapse">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3 fw-medium">
                <li class="nav-item">
                    <a class="nav-link ek-nav-trigger {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ek-nav-trigger {{ request()->routeIs('events.*') ? 'active fw-semibold' : '' }}" href="{{ route('events.index') }}">Jelajah Event</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ek-nav-trigger {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">Tentang</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    @php
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'panitia' => route('organizer.dashboard'),
                            default => route('student.dashboard'),
                        };
                        $logoutUrl = \Illuminate\Support\Facades\Route::has('logout')
                            ? route('logout')
                            : url('/logout');

                        $navNotifs = \Illuminate\Support\Facades\Schema::hasTable('app_notifications')
                            ? \Illuminate\Support\Facades\DB::table('app_notifications')
                                ->where('user_id', auth()->id())
                                ->orderByDesc('id')
                                ->limit(6)
                                ->get()
                            : collect();
                        $unreadCount = $navNotifs->where('is_read', false)->count();
                    @endphp

                    <!-- BEL NOTIFIKASI DROPDOWN -->
                    <div class="dropdown">
                        <button class="btn btn-outline-light rounded-circle position-relative d-inline-flex align-items-center justify-content-center"
                                type="button"
                                id="ekNotifDropdown"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                style="width: 38px; height: 38px; padding: 0;">
                            <i class="bi bi-bell-fill"></i>
                            @if($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                      style="font-size: 0.65rem;">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div class="dropdown-menu dropdown-menu-end rounded-4 border-0 shadow-lg p-0 mt-2 overflow-hidden"
                             aria-labelledby="ekNotifDropdown"
                             style="width: 340px; max-width: 90vw;">
                            <div class="p-3 text-white d-flex justify-content-between align-items-center"
                                 style="background: linear-gradient(135deg, #2B0F6B, #6D3FE0);">
                                <span class="fw-bold small"><i class="bi bi-bell-fill me-1"></i> Notifikasi ({{ $unreadCount }} Baru)</span>
                                @if($unreadCount > 0 && \Illuminate\Support\Facades\Route::has('student.notifications.read'))
                                    <form method="POST" action="{{ route('student.notifications.read') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-warning rounded-pill px-2 py-0 fw-bold" style="font-size: 0.7rem;">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div style="max-height: 300px; overflow-y: auto;">
                                @forelse($navNotifs as $nf)
                                    <div class="p-3 border-bottom {{ !$nf->is_read ? 'bg-light' : '' }}">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <div class="fw-bold small text-ek-deep">{{ $nf->title }}</div>
                                            @if(!$nf->is_read)
                                                <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem;">BARU</span>
                                            @endif
                                        </div>
                                        <div class="small text-ek-muted mt-1" style="font-size: 0.78rem; line-height: 1.4;">
                                            {{ $nf->message }}
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-4 text-center small text-ek-muted">
                                        <i class="bi bi-bell-slash fs-4 d-block mb-1"></i>
                                        Belum ada notifikasi transaksi.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <a href="{{ $dashRoute }}" class="btn btn-ek-glossy rounded-pill px-4 py-2 btn-sm ek-nav-trigger">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ $logoutUrl }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light rounded-pill px-3 py-2 btn-sm fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-3 py-2 btn-sm fw-semibold ek-nav-trigger">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-ek-glossy rounded-pill px-4 py-2 btn-sm ek-nav-trigger">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const clickableItems = document.querySelectorAll('.ek-nav-trigger, .ek-navbar .nav-link, .ek-navbar .navbar-brand, .ek-sidebar .nav-link, .sidebar .nav-link');

    clickableItems.forEach(el => {
        el.addEventListener('click', function (e) {
            // Efek Ripple Melayang pada titik klik
            const rect = this.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            ripple.className = 'ek-click-ripple';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);

            // Efek Transisi Halaman Keluar-Masuk
            const href = this.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || e.ctrlKey || e.metaKey || this.hasAttribute('data-bs-toggle')) {
                return;
            }

            e.preventDefault();
            document.body.classList.add('ek-navigating');
            setTimeout(() => {
                window.location.href = href;
            }, 220);
        });
    });

    window.addEventListener('pageshow', function () {
        document.body.classList.remove('ek-navigating');
    });
});
</script>