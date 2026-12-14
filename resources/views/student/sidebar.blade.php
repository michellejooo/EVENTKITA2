<a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
    <i class="bi bi-speedometer2 me-2"></i> Dashboard
</a>
<a class="nav-link {{ request()->routeIs('student.my-events') ? 'active' : '' }}" href="{{ route('student.my-events') }}">
    <i class="bi bi-ticket-perforated-fill me-2"></i> Event Saya & E-Tiket
</a>
<a class="nav-link {{ request()->routeIs('student.calendar') ? 'active' : '' }}" href="{{ route('student.calendar') }}">
    <i class="bi bi-calendar3 me-2"></i> Kalender Jadwal
</a>
<a class="nav-link {{ request()->routeIs('student.history') ? 'active' : '' }}" href="{{ route('student.history') }}">
    <i class="bi bi-clock-history me-2"></i> Riwayat Partisipasi
</a>
<a class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}" href="{{ route('student.profile') }}">
    <i class="bi bi-person-circle me-2"></i> Profil Saya
</a>