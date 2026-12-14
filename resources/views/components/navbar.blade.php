<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-extrabold fs-4 text-ek-primary d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="bg-ek-primary text-white rounded-3 px-2 py-1 d-inline-flex align-items-center shadow-sm">
                <i class="bi bi-calendar2-event-fill"></i>
            </span>
            <span>EVENT<span style="color: var(--ek-accent);">.</span>KITA</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active text-ek-primary fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('events*') ? 'active text-ek-primary fw-semibold' : '' }}" href="{{ route('events.index') }}">Jelajah Event</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#kategori">Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#tentang">Tentang Platform</a>
                </li>
            </ul>

            <div class="d-flex gap-2 align-items-center">
                @auth
                    @php
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'panitia' => route('organizer.dashboard'),
                            default => route('student.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="btn btn-ek-primary px-4 rounded-pill fw-semibold">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger px-3 rounded-pill fw-semibold">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-ek-primary px-4 rounded-pill">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-ek-accent px-4 rounded-pill shadow-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>