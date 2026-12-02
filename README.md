# CafeVenue — Platform Booking Venue Cafe untuk Bazar & Event (Laravel + Laragon MySQL + PWA)

Platform web multi-cafe yang menghubungkan **Penyelenggara** (organisasi mahasiswa, komunitas, UMKM, panitia bazar) dengan **Pemilik / Pengelola Cafe** serta **Admin Platform**.

## Fitur Utama
- **PWA (Progressive Web App)**: Dilengkapi `manifest.webmanifest`, Service Worker (`sw.js`), ikon aplikasi, halaman offline (`/offline`), dan tombol instalasi PWA.
- **Tampilan Publik Sebelum Login**: Landing page, statistik kebutuhan, katalog pencarian & filter venue, detail area venue, menu & paket, kalender ketersediaan per area, dan ulasan organisasi lain.
- **3 Portal Login & Dashboard Terpisah**:
  1. **Penyelenggara**: `/login` & `/register` -> `/penyelenggara/dashboard` (Cari venue, ajukan booking, unggah bukti DP, pembatalan/refund, ulasan, pesan ke pengelola, unduh templat proposal).
  2. **Pemilik / Pengelola Cafe**: `/cafe/login` & `/cafe/register` -> `/cafe/dashboard` (Multi-cabang cafe, CRUD area venue, menu & paket, kalender blokir tanggal, setujui/tolak booking, tahan slot hingga tenggat DP, verifikasi bukti DP, proses refund manual, balas pesan).
  3. **Admin Platform**: `/admin/login` -> `/admin/dashboard` (CRUD & Verifikasi Cafe, CRUD Akun Pengguna, CRUD Data Master [Kategori, Tipe Area, Fasilitas], CRUD Templat Proposal, Moderasi Ulasan, Monitoring Booking/Pembayaran, Penanganan Laporan, dan Audit Log).

## Cara Menjalankan di Laragon + MySQL
1. Salin atau letakkan folder proyek `cafevenue` ke `D:\laragon\www\cafevenue` (atau arahkan Document Root Laragon ke `.../cafevenue/public`).
2. Pastikan **Apache/Nginx** dan **MySQL** di Laragon berjalan.
3. Siapkan database SQL:
   - **Cara A (Import SQL langsung)**: Buat database `cafevenue` di HeidiSQL / phpMyAdmin, lalu impor file `database/sql/cafevenue.sql`.
   - **Cara B (Artisan Migration & Seeder)**:
     ```bash
     php artisan migrate --seed
     ```
4. Pastikan file `.env` menggunakan konfigurasi MySQL Laragon:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cafevenue
   DB_USERNAME=root
   DB_PASSWORD=
   ```

## Akun Demo Bawaan
| Peran | URL Login | Email | Password |
| :--- | :--- | :--- | :--- |
| Penyelenggara | `/login` | `himatik@pnup.ac.id` | `password` |
| Pemilik Cafe | `/cafe/login` | `rahman@kopipelataran.id` | `password` |
| Admin Platform | `/admin/login` | `admin@cafevenue.id` | `admin123` |

## Deploy ke Cloudflare (Cloudflare Tunnel / Proxy)
- Middleware `trustProxies(at: '*')` sudah aktif di `bootstrap/app.php` agar header `X-Forwarded-Proto` dan `X-Forwarded-Host` dari Cloudflare terbaca dengan benar (HTTPS, CSRF, dan redirect tetap aman).
- Jika menggunakan **Cloudflare Tunnel (`cloudflared`)** ke Laragon:
  1. Jalankan Laragon (`http://cafevenue.test` atau `http://127.0.0.1:8000`).
  2. Arahkan `cloudflared tunnel` ke origin lokal Anda, lalu set `APP_URL=https://domain-anda.com` pada `.env`.


## Pembaruan UI dan Mode Tema
- Antarmuka baru menggunakan **Bootstrap 5.3.3** melalui CDN dan design system CafeVenue (custom CSS).
- **Dark Mode** menjadi tampilan awal; **Light Mode** dapat dipilih melalui tombol tema di navigasi. Pilihan disimpan di `localStorage` perangkat pengguna.
- Landing page memakai fotografi cafe realistis dan section Venue Pilihan Minggu Ini sebagai pengganti konten Ramadan yang musiman.
- Service worker versi `cafevenue-pwa-v2` tidak lagi menyimpan halaman publik yang dapat berisi informasi spesifik sesi pengguna; hanya halaman offline dan aset statis yang di-cache.

## Scheduler Otomatis Tenggat DP
Aplikasi menjadwalkan pelepasan hold DP yang kedaluwarsa setiap menit. Di server Linux, tambahkan satu cron entry berikut dengan user yang menjalankan aplikasi:

```cron
* * * * * cd /path/to/cafevenue && php artisan schedule:run >> /dev/null 2>&1
```

Di Windows, buat Task Scheduler yang menjalankan `php artisan schedule:run` setiap menit. Pastikan konfigurasi database/cache aktif dan tabel cache tersedia agar `withoutOverlapping()` dapat memakai lock. Scheduler hanya melepas booking berstatus Disetujui / Menunggu DP yang belum memiliki bukti valid atau bukti yang ditandai tidak valid; bukti yang sedang menunggu verifikasi tidak dibatalkan otomatis.

## Pengujian
Jalankan `php artisan test`. Pastikan PHP CLI mengaktifkan ekstensi `dom`, `mbstring`, `xmlwriter`, dan driver PDO MySQL/SQLite sesuai konfigurasi testing. Jika pengujian gagal karena ekstensi PHP tidak tersedia, aktifkan ekstensi tersebut pada `php.ini` CLI lalu ulangi.
