<a class="nav-link {{ request()->routeIs('organizer.dashboard') ? 'active' : '' }}" href="{{ route('organizer.dashboard') }}">
    <i class="bi bi-speedometer2 me-2"></i> Dashboard Panitia
</a>
<a class="nav-link {{ request()->routeIs('organizer.proposals*') ? 'active' : '' }}" href="{{ route('organizer.proposals') }}">
    <i class="bi bi-file-earmark-text-fill me-2"></i> Pengajuan Proposal
</a>
<a class="nav-link {{ request()->routeIs('organizer.events*') ? 'active' : '' }}" href="{{ route('organizer.events') }}">
    <i class="bi bi-calendar-event-fill me-2"></i> Kelola Event
</a>
<a class="nav-link {{ request()->routeIs('organizer.participants*') ? 'active' : '' }}" href="{{ route('organizer.participants') }}">
    <i class="bi bi-people-fill me-2"></i> Peserta & Export CSV
</a>
<a class="nav-link {{ request()->routeIs('organizer.attendance*') ? 'active' : '' }}" href="{{ route('organizer.attendance') }}">
    <i class="bi bi-qr-code-scan me-2"></i> Presensi Kehadiran
</a>
<a class="nav-link {{ request()->routeIs('organizer.documentations*') ? 'active' : '' }}" href="{{ route('organizer.documentations') }}">
    <i class="bi bi-images me-2"></i> Dokumentasi
</a>
<a class="nav-link {{ request()->routeIs('organizer.reports*') ? 'active' : '' }}" href="{{ route('organizer.reports') }}">
    <i class="bi bi-journal-check me-2"></i> Laporan LPJ
</a>