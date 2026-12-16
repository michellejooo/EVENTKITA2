<div align="center">

# 🎟️ EVENT.KITA
### **Portal Manajemen Event & E-Ticketing Kampus Terintegrasi**

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)

*Platform digital modern dengan antarmuka Glassmorphism & Motion UI untuk menghubungkan Mahasiswa, Panitia/UKM, dan Administrator Kemahasiswaan dalam satu ekosistem terpadu.*

</div>

---

## 📖 Tentang Website Ini

**EVENT.KITA** adalah aplikasi web **Manajemen Kegiatan Kampus & E-Ticketing Resmi** yang dirancang untuk mendigitalisasi seluruh alur penyelenggaraan acara kemahasiswaan—mulai dari pengajuan proposal oleh panitia, verifikasi detail oleh administrator, pemesanan tiket dengan kode promo diskon oleh mahasiswa, pengiriman bukti pembayaran via email, hingga penerbitan E-Tiket QR siap pindai.

> 🎓 **Informasi Akademik:** Dikembangkan untuk memenuhi **Tugas Besar Mata Kuliah Pemrograman Web**.

---

## ✨ Fitur Utama

### 🌐 Pengunjung & Mahasiswa (Student Portal)
- **Auto-Slider Spotlight 5 Event:** Banner utama beranda yang bergeser otomatis setiap 3 detik dengan informasi kuota dan harga promo.
- **Simulasi & Penerapan Kode Diskon:** Mendukung kode promo aktif (`KAMPUS20` diskon 20%, `MHS10` diskon 10%, `HEMAT5K` potongan Rp 5.000) yang dapat dicoba langsung sejak mode Guest maupun saat checkout.
- **Pembayaran & Bukti Email Otomatis:** Konfirmasi pembayaran instan (QRIS, Virtual Account, E-Wallet) lengkap dengan pengiriman *invoice* dan E-Tiket ke email mahasiswa.
- **Notifikasi Real-Time & E-Tiket QR:** Lonceng notifikasi transaksi di navbar/dashboard, jadwal kalender event, serta E-Tiket digital dengan QR Code.

### 🎪 Panitia / UKM (Organizer Portal)
- **Dashboard Proposal & Event Terpadu:** Ajukan proposal kegiatan baru dan pantau status publikasi event dalam satu halaman terintegrasi.
- **Laporan Tiket & Keuangan:** Rekapitulasi otomatis penjualan tiket, total potongan diskon, pendapatan bersih, serta ekspor data peserta (CSV) dan presensi kehadiran.

### 🛡️ Administrator Kemahasiswaan (Admin Portal)
- **Verifikasi Detail Proposal:** Tinjau rincian lengkap proposal kegiatan (anggaran, venue, kuota, deskripsi) melalui modal detail sebelum menyetujui atau menolak publikasi.
- **Audit Pembayaran & LPJ:** Pantau laporan transaksi tiket lintas organisasi, verifikasi Laporan Pertanggungjawaban (LPJ), kelola venue/kategori, dan log aktivitas sistem.

---

## 🛠️ Bahasa Pemrograman & Tools yang Digunakan

| Kategori | Teknologi / Tools | Kegunaan dalam Proyek |
| :--- | :--- | :--- |
| **Backend & Framework** | **PHP 8.5 & Laravel 12** | Arsitektur MVC, Routing, Middleware Role-Based Access, Eloquent ORM, & Mailable |
| **Frontend & Styling** | **Blade, HTML5, CSS3, Bootstrap 5.3** | Desain *Glassmorphism*, responsif, serta sistem komponen UI modern |
| **Interaktivitas & Motion** | **Vanilla JavaScript (ES6+)** | Kalkulator diskon *real-time*, *IntersectionObserver* scroll-reveal, efek *floating* & *click-ripple* |
| **Database** | **MySQL & phpMyAdmin** | Penyimpanan relasional untuk pengguna, event, proposal, registrasi tiket, & notifikasi |
| **Development Tools** | **Visual Studio Code, Composer, Laragon/XAMPP, Git & GitHub** | Lingkungan pengembangan lokal, manajemen dependensi, dan kontrol versi |

---

## 🚀 Cara Menjalankan Proyek di Lokal

1. **Clone repositori ini:**
   ```bash
   git clone [https://github.com/michellejooo/EVENTKITA2.git](https://github.com/michellejooo/EVENTKITA2.git)
   cd EVENTKITA2