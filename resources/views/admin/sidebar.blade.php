<a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
    <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
</a>
<a class="nav-link {{ request()->routeIs('admin.proposals*') ? 'active' : '' }}" href="{{ route('admin.proposals') }}">
    <i class="bi bi-clipboard-check-fill me-2"></i> Review Proposal
</a>
<a class="nav-link {{ request()->routeIs('admin.events*') ? 'active' : '' }}" href="{{ route('admin.events') }}">
    <i class="bi bi-calendar-check-fill me-2"></i> Manajemen Event
</a>
<a class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories') }}">
    <i class="bi bi-tags-fill me-2"></i> Kategori Event
</a>
<a class="nav-link {{ request()->routeIs('admin.venues*') ? 'active' : '' }}" href="{{ route('admin.venues') }}">
    <i class="bi bi-geo-alt-fill me-2"></i> Lokasi & Venue
</a>
<a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
    <i class="bi bi-person-gear me-2"></i> Pengguna & Peran
</a>
<a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
    <i class="bi bi-file-earmark-check-fill me-2"></i> Verifikasi LPJ
</a>
<a class="nav-link {{ request()->routeIs('admin.documentations*') ? 'active' : '' }}" href="{{ route('admin.documentations') }}">
    <i class="bi bi-collection-play-fill me-2"></i> Arsip Dokumentasi
</a>
<a class="nav-link {{ request()->routeIs('admin.logs*') ? 'active' : '' }}" href="{{ route('admin.logs') }}">
    <i class="bi bi-activity me-2"></i> Log Aktivitas
</a>