# CafeVenue — Paket Deploy InfinityFree

Paket ini disiapkan untuk Laravel 13 pada shared hosting InfinityFree. Tampilan memakai design system kustom "Violet Glass" (tanpa Bootstrap), dengan mode Gelap dan Terang.

## Isi paket

- Source Laravel lengkap dan folder `vendor/` (dependensi PHP sudah disertakan).
- Tema Dark (default) dan Light tersedia lewat tombol matahari/bulan di navigasi.
- `.env` produksi dengan `APP_KEY` yang sudah dibuat; kredensial database masih berupa placeholder dan WAJIB diganti.
- `.htaccess` root untuk mengarahkan request ke `public/` tanpa memindahkan source Laravel ke document root publik.
- SQL MySQL siap impor melalui phpMyAdmin.
- `public/.htaccess` bawaan Laravel.

## 1. Buat database MySQL di InfinityFree

1. Masuk ke Client Area InfinityFree.
2. Buka akun hosting → MySQL Databases.
3. Buat database baru.
4. Catat persis nilai **MySQL Hostname**, **Database Name**, **Username**, dan password database.
5. Buka phpMyAdmin dari panel hosting dan pilih database yang baru dibuat.
6. Pilih menu **Import**, unggah `database/sql/cafevenue.sql`, lalu jalankan impor.

PENTING: gunakan database baru yang masih kosong. File SQL ini tidak membuat database dan tidak menghapus tabel yang sudah ada. File ini juga memasukkan data demo.

## 2. Upload source ke htdocs

1. Ekstrak ZIP ini di komputer terlebih dahulu.
2. Buka folder hasil ekstrak `CafeVenue-InfinityFree`.
3. Upload **SELURUH ISI folder tersebut** ke folder `htdocs` domain kamu melalui FTP/FileZilla.
4. Jangan meng-upload folder pembungkus `CafeVenue-InfinityFree` sebagai satu subfolder. Isi folder harus langsung terlihat di `htdocs`, misalnya `htdocs/app`, `htdocs/bootstrap`, `htdocs/public`, `htdocs/vendor`, `htdocs/.env`, dan `htdocs/.htaccess`.
5. Pastikan FileZilla menampilkan hidden files agar `.env` dan `.htaccess` ikut ter-upload.
6. Jangan upload ZIP sebagai file ke `htdocs`; ekstrak secara lokal dahulu.

## 3. Atur file .env

Buka `.env` yang berada langsung di `htdocs`, lalu ubah setidaknya nilai berikut:

```dotenv
APP_URL=https://DOMAIN-KAMU
DB_HOST=HOST-MYSQL-DARI-PANEL
DB_DATABASE=NAMA-DATABASE-LENGKAP
DB_USERNAME=USERNAME-DATABASE
DB_PASSWORD=PASSWORD-DATABASE
```

Gunakan nama database dan username lengkap yang diberikan InfinityFree (sering kali memiliki prefix akun). `DB_HOST` bukan `localhost`; gunakan hostname MySQL yang tertera di panel.

`APP_DEBUG=false` dan `APP_ENV=production` harus tetap seperti adanya. Jangan membagikan `.env` kepada orang lain.

`SESSION_SECURE_COOKIE=null` sudah aman untuk HTTP maupun HTTPS. Setelah SSL aktif, boleh diubah ke `true`.

## 4. Versi PHP dan permission

- Pilih PHP 8.4 jika tersedia pada pengaturan PHP akun. Laravel 13 pada paket ini memerlukan PHP 8.3 atau lebih baru.
- Pastikan ekstensi umum Laravel seperti PDO MySQL, OpenSSL, Mbstring, Ctype, Fileinfo, Tokenizer, XML, dan cURL aktif.
- Jika File Manager menyediakan pengaturan permission, pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh PHP (umumnya 755/775 sesuai konfigurasi server).

## 5. Tes website

1. Buka domain HTTPS kamu.
2. Jika muncul error database, periksa kembali empat nilai database di `.env`.
3. Jika muncul HTTP 500, pastikan seluruh file `vendor/` ter-upload, folder `storage/` dan `bootstrap/cache/` writable, serta PHP 8.4 dipilih.
4. Untuk melihat error, periksa `storage/logs/laravel.log` melalui FTP. Jangan mengaktifkan `APP_DEBUG=true` di website publik.

## 6. Akun demo dari SQL

Data SQL berisi akun contoh berikut:

| Role | Email | Password awal |
|---|---|---|
| Admin | admin@cafevenue.id | admin123 |
| Penyelenggara | himatik@pnup.ac.id | password |
| Pemilik cafe | rahman@kopipelataran.id | password |

Akun demo lain juga tersedia di SQL. **Segera ganti password admin dan akun demo atau hapus akun demo sebelum website diumumkan ke publik.** Data cafe, nomor rekening, dan booking di SQL adalah data contoh, bukan data bisnis nyata.

## Batasan penting InfinityFree

- Tidak tersedia SSH/terminal; perintah `composer`, `npm`, dan `php artisan` tidak dapat dijalankan di server. Dependensi `vendor/` sudah disertakan dalam paket.
- Tidak tersedia cron job dan queue worker latar belakang. `QUEUE_CONNECTION=sync` dan cache/session menggunakan file agar sesuai shared hosting.
- Scheduler Laravel tidak dapat dijalankan secara terjadwal pada paket gratis. Proses pelepasan hold booking yang sudah dipanggil oleh halaman/controller akan berjalan ketika ada request website, bukan tepat pada detik tenggat saat website tidak menerima kunjungan.
- `MAIL_MAILER=log` adalah konfigurasi awal agar aplikasi tidak mencoba SMTP yang belum disiapkan. Email sungguhan memerlukan layanan SMTP eksternal dan konfigurasi kredensial sendiri.
- WebSocket/real-time server dan push notification yang membutuhkan proses server persisten tidak dijamin berjalan pada hosting ini.
- Backup database dan file upload secara berkala.

## Keamanan

- Jangan pernah mengaktifkan `APP_DEBUG=true` di hosting publik.
- Jangan mengunggah file `.env` ke repositori publik atau mengirimkannya melalui chat.
- Ganti semua password demo sebelum publikasi.
- Impor SQL hanya ke database baru/kosong. Jangan mengimpor ulang ke database produksi karena ada data demo dengan ID tetap.


## Pembaruan: katalog per cafe & foto area
- Katalog `/venues` kini menampilkan **daftar cafe** terlebih dahulu; setelah cafe dipilih, muncul halaman cafe berisi **area venue** (`/cafes/{id}`), lalu kalender & booking per area.
- Pemilik cafe dapat mengunggah **foto cafe** dan **foto tiap area** (JPG/PNG/WEBP maks. 4 MB) dari menu *Cabang, Area & Menu*. Foto disimpan di `storage/app/private/cafe-photos` (folder ini harus dapat ditulis).
- **Jika database sudah terlanjur diimpor sebelum pembaruan ini**, jalankan SEKALI file `database/sql/update-foto-area.sql` lewat tab SQL di phpMyAdmin (menambah kolom `photo_path` pada tabel `venue_areas`). Untuk instalasi baru, `cafevenue.sql` sudah memuat kolom tersebut.
