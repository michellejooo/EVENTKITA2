<footer class="text-white pt-5 pb-4" style="background-color: #29243A;">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-light border-opacity-10">
            <div class="col-lg-4">
                <a class="navbar-brand fw-extrabold fs-4 text-white d-flex align-items-center gap-2 mb-3" href="{{ route('home') }}">
                    <span class="rounded-3 px-2 py-1 d-inline-flex align-items-center" style="background-color: var(--ek-violet);">
                        <i class="bi bi-calendar2-event-fill"></i>
                    </span>
                    <span>EVENT<span style="color: var(--ek-accent);">.</span>KITA</span>
                </a>
                <p class="small text-white-50 mb-3">
                    Platform terpusat untuk penemuan, promosi, dan manajemen kegiatan kampus bagi mahasiswa, panitia organisasi, dan pihak kemahasiswaan.
                </p>
                <div class="d-flex gap-2">
                    <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(130, 56, 207, 0.35);">Kampus Terintegrasi</span>
                    <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(255, 107, 53, 0.25); color: #FFD1B8;">Real-Time Quota</span>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="fw-bold mb-3">Navigasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50">
                    <li><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('events.index') }}" class="text-white-50 text-decoration-none">Jelajah Event</a></li>
                    <li><a href="{{ route('home') }}#kategori" class="text-white-50 text-decoration-none">Kategori Event</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="text-white-50 text-decoration-none">Tentang Platform</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="fw-bold mb-3">Portal Pengguna</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50">
                    <li><a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Masuk Mahasiswa</a></li>
                    <li><a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Portal Panitia / UKM</a></li>
                    <li><a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Portal Administrator</a></li>
                    <li><a href="{{ route('register') }}" class="text-white-50 text-decoration-none">Registrasi Akun Baru</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6 class="fw-bold mb-3">Kontak Kemahasiswaan</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50">
                    <li><i class="bi bi-geo-alt-fill text-warning me-2"></i> Gedung Pusat Kegiatan Mahasiswa Lt. 1</li>
                    <li><i class="bi bi-envelope-fill text-warning me-2"></i> halo@eventkita.ac.id</li>
                    <li><i class="bi bi-telephone-fill text-warning me-2"></i> (021) 555-0192</li>
                </ul>
            </div>
        </div>

        <div class="pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center small text-white-50">
            <div>&copy; {{ date('Y') }} EVENT.KITA — Campus Event Discovery & Management Platform.</div>
            <div class="mt-2 mt-sm-0">Dibangun dengan Laravel 12 & Bootstrap 5</div>
        </div>
    </div>
</footer>