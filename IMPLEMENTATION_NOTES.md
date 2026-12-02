# CafeVenue — Catatan Implementasi Pembaruan

## Perubahan yang diterapkan

### Antarmuka
- Landing page diperbarui ke arah **Midnight Violet** dengan fotografi cafe realistis.
- Ramadan Fest diganti dengan konten evergreen **Venue Pilihan Minggu Ini**.
- Nama event demo di seeder dan SQL diganti menjadi **Campus Creative Market**.
- Bootstrap 5.3.3 ditambahkan melalui CDN; komponen yang sudah ada tetap memakai design system custom agar seluruh portal tetap kompatibel.
- Dark Mode menjadi mode awal. Light Mode dapat dipilih melalui tombol tema di navigasi dan preferensi disimpan di `localStorage`.
- Variabel warna tema diterapkan ke halaman publik, autentikasi, dan dashboard yang menggunakan layout utama.
- Ikon PWA diperbarui ke warna violet.

### Booking dan pembayaran DP
- `createBooking()` mengunci baris area dengan `lockForUpdate()` dan melakukan pemeriksaan konflik di dalam transaksi.
- `approveBooking()` juga mengunci area dan booking sebelum memeriksa konflik serta menetapkan hold.
- Pelepasan hold kedaluwarsa mencakup pembayaran belum dibayar dan bukti yang ditandai tidak valid.
- Upload bukti pembayaran memeriksa kedaluwarsa sebelum menerima berkas.
- Upload ulang ditolak ketika bukti sebelumnya masih menunggu verifikasi.
- Scheduler Laravel didaftarkan setiap menit dengan nama task dan `withoutOverlapping()`.

### PWA dan privasi
- Service worker dinaikkan ke `cafevenue-pwa-v2`.
- Cache navigasi tidak lagi menyimpan HTML halaman utama/katalog yang berpotensi berisi tampilan spesifik sesi pengguna.
- Cache offline difokuskan pada halaman offline dan aset statis.

## Validasi yang dilakukan
- 53 file PHP pada `app`, `bootstrap`, `config`, `database`, `routes`, dan `tests` lolos `php -l`.
- 29 template Blade berhasil dikompilasi melalui Blade Compiler.
- Inline JavaScript lolos `node --check`.
- `php artisan route:list --except-vendor` berhasil dan menampilkan 85 route.
- `CACHE_STORE=file php artisan schedule:list` berhasil menampilkan task `release-expired-booking-holds`.
- Feature test ditambahkan untuk pelepasan hold dengan bukti tidak valid dan penolakan upload DP setelah tenggat.

## Validasi yang belum dapat dijalankan di lingkungan build ini
`php artisan test` tidak dapat dijalankan karena PHP CLI yang tersedia tidak memiliki ekstensi `dom`, `mbstring`, `xmlwriter`, serta driver PDO database. Jalankan kembali test suite pada instalasi PHP lokal yang lengkap dan terhubung ke database testing.

## Catatan deployment
- File `.env` lokal sengaja tidak disertakan dalam ZIP. Buat `.env` dari `.env.example`, isi kredensial database sendiri, lalu jalankan `php artisan key:generate`.
- Jalankan migration dan seeder sesuai kebutuhan environment.
- Aktifkan Laravel Scheduler melalui cron setiap menit (Linux) atau Task Scheduler (Windows). Lihat README untuk contoh.
- Bootstrap dan foto fallback dimuat dari CDN; koneksi internet diperlukan untuk memuat aset eksternal tersebut.
- SRS memodelkan Cafe → Cabang → AreaVenue. Implementasi sumber saat ini masih merepresentasikan lokasi/cabang melalui record Cafe dan belum memisahkan entitas Cabang secara relasional. Normalisasi ini perlu menjadi pekerjaan lanjutan sebelum skala multi-cabang yang lebih kompleks.
