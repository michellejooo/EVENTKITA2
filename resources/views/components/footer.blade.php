<hr class="ek-section-perforation">
<footer class="py-5 text-white" style="background: linear-gradient(180deg, #2B0F6B 0%, #190742 100%);">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 font-display fw-extrabold fs-4 mb-2">
                    <span class="rounded-3 px-2 py-1 d-inline-flex align-items-center" style="background: #FF6B2C;">
                        <i class="bi bi-ticket-perforated-fill text-white"></i>
                    </span>
                    <span>EVENT<span style="color: #FF844B;">.</span>KITA</span>
                </div>
                <p class="small text-white-50 mb-0" style="max-width: 420px;">
                    Platform penemuan, reservasi E-Tiket digital, dan manajemen kegiatan kampus terintegrasi untuk Mahasiswa, UKM/Himpunan, dan Kemahasiswaan.
                </p>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold mb-2">Navigasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-1 mb-0">
                    <li><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('events.index') }}" class="text-white-50 text-decoration-none">Jelajah Event</a></li>
                    <li><a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Portal Login</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4 text-lg-end">
                <span class="ek-ticket-badge text-warning mb-2">
                    <i class="bi bi-patch-check-fill"></i> OFFICIAL CAMPUS TICKETING
                </span>
                <div class="small text-white-50">&copy; {{ date('Y') }} EVENT.KITA. Hak cipta dilindungi.</div>
            </div>
        </div>
    </div>
</footer>