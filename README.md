# Website & CMS PT Petrokopindo Cipta Selaras

Laravel 12, PHP 8.2 ke atas. Tidak perlu Node.js atau proses build: CSS dan JavaScript sudah siap pakai di `public/assets`.

## Menjalankan di komputer sendiri (Git Bash)

Yang dibutuhkan: PHP 8.2+, Composer, dan ekstensi PHP `gd`, `fileinfo`, `mbstring`, `pdo_sqlite` (atau `pdo_mysql`).

```bash
cd /d/petrokopindo-web
composer install
cp .env.example .env
php artisan key:generate
php artisan app:setup
php artisan serve
```

- Situs: http://localhost:8000
- CMS: http://localhost:8000/admin

`app:setup` membuat tabel, mengisi seluruh konten, dan menampilkan **email dan password** dua akun awal satu kali saja. Catat saat muncul.

### Kalau ada kendala

| Pesan | Solusi |
|---|---|
| `php: command not found` | Tambahkan PHP ke PATH. Laragon: buka lewat tombol Terminal. XAMPP: `export PATH="/c/xampp/php:$PATH"` |
| `ext-gd * is missing` atau `could not find driver` | Jalankan `php --ini`, buka php.ini itu, hapus `;` di depan `extension=gd`, `extension=fileinfo`, `extension=pdo_sqlite`, simpan, ulangi |
| `requires php ^8.2` | Versi PHP terlalu lama, cek dengan `php -v` |
| Halaman terasa lambat di laptop | Selalu jalankan lewat `php artisan serve`. Perintah ini menyalakan OPcache dan cache berkas sendiri. Kalau muncul peringatan OPcache tidak ditemukan, pasang ulang PHP dengan `php_opcache.dll` di folder `ext` |
| Port 8000 terpakai | `php artisan serve --port=8001` |
| Lupa password | `php artisan app:password admin@petrokopindo.com` |
| Mulai dari awal | `php artisan app:setup --fresh` (menghapus semua data) |
| Menerapkan isi dan gambar halaman terbaru setelah `git pull` | `php artisan app:sync-content` (mengganti isi halaman; akun, artikel, dan pesan tidak berubah) |
| Unggahan besar gagal | Naikkan `upload_max_filesize` dan `post_max_size` di php.ini |

### Memakai MySQL atau MariaDB (phpMyAdmin)

Nyalakan MySQL/MariaDB, lalu:

```bash
php artisan app:pindah-database
```

Perintah ini membuat database `petrokopindo`, menyalin semua data dari SQLite, mencocokkan jumlah baris, lalu mengubah `.env`. Database lain di server tidak disentuh, dan berkas SQLite lama tetap ada sebagai cadangan. Pilihan lain: `--database=nama --host=127.0.0.1 --port=3306 --username=root`.

Kalau muncul pesan tentang `pdo_mysql`, hapus `;` di depan `extension=pdo_mysql` pada php.ini.

## Bahasa

Indonesia adalah bahasa utama (`/`). Inggris ada di `/en`, Mandarin di `/zh`. Semua terjemahan ada di CMS, menu **Terjemahan**. Teks baru yang belum diterjemahkan tampil dalam bahasa Indonesia dan muncul paling atas di menu itu.

## Peran pengguna

| Peran | Bisa |
|---|---|
| Administrator | Semua konten, menu, pengguna, pengaturan, lamaran |
| Editor konten | Halaman, artikel, layanan, katalog, dokumen, gambar, pesan masuk |
| Auditor internal | Hanya laporan pelanggaran (WBS) |

Administrator sengaja tidak bisa membuka laporan WBS. Isi laporan dienkripsi dengan `APP_KEY`: **kalau `APP_KEY` hilang atau diganti, laporan lama tidak bisa dibaca lagi**, jadi cadangkan kuncinya.

## Struktur

| Lokasi | Isi |
|---|---|
| `app/Admin` | Definisi tiap menu CMS: isian, kolom, aturan |
| `app/Admin/Sections.php` | Jenis bagian halaman yang bisa disusun |
| `app/Http/Controllers` | Situs publik (`SiteController`), HaloPCS (`AssistantController`), CMS (`Admin/`) |
| `resources/views` | Tampilan: `templates`, `sections`, `partials`, `admin` |
| `public/assets/css/site.css` | Gaya situs, warna merek di bagian `:root` |
| `public/media`, `public/documents` | Gambar dan dokumen |
| `database/seeders/data` | Konten awal hasil pindahan dari WordPress |
| `referensi/` | Arsip gambar WordPress, tidak dipakai aplikasi |

Menambah jenis bagian baru: tambahkan definisinya di `Sections.php`, lalu buat `resources/views/sections/<nama>.blade.php`.

### Animasi

Semua gerak ada di `public/assets/js/site.js` (bagian "Gerak") tanpa pustaka luar. Pengunjung yang mengaktifkan "kurangi gerakan" di perangkatnya melihat versi diam. Unit di pemilih forklift (halaman katalog) diambil dari isian **Beban aman untuk pemilih unit** di Katalog alat berat.

### Gambar dan ikon

Font: Poppins untuk judul (sama dengan unggahan Instagram) dan Manrope untuk teks (lisensi OFL) di `public/assets/fonts`. Setiap gambar punya versi kecil (480 dan 960 px) di `public/media/_w` yang dibuat otomatis saat diunggah, saat `app:setup`, dan saat `app:sync-content`. Buat ulang kapan saja dengan `php artisan app:thumbs`. Ikon memakai Phosphor dua nada (lisensi MIT) ditambah ikon kendaraan buatan sendiri, semuanya di `resources/icons`.

## Pengujian

```bash
php artisan test
```

## Memasang di server

1. Arahkan document root ke folder `public`, jangan ke folder proyek.
2. `composer install --no-dev --optimize-autoloader`
3. Di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://petrokopindo.com`, `SESSION_SECURE_COOKIE=true`, data MySQL, dan SMTP.
4. `php artisan key:generate && php artisan app:setup`
5. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
   Aktifkan juga OPcache di php.ini server (`opcache.enable=1`). Tanpa itu halaman bisa beberapa kali lebih lambat. Di Apache, nyalakan `mod_headers` dan `mod_deflate` supaya aturan cache di `public/.htaccess` berlaku.
6. Pastikan `storage`, `bootstrap/cache`, `public/media`, dan `public/documents` bisa ditulis.
7. Cadangkan rutin: database, `.env`, `storage/app/private`, `public/media`, `public/documents`.

Untuk Nginx, tolak eksekusi PHP di folder unggahan dan simpan berkas di browser:

```nginx
location /assets/ { add_header Cache-Control "public, max-age=604800"; }
location ~ ^/(media|documents)/.*\.(php|phtml|phar|html?|svg)$ { deny all; }
```

## Versi Laravel

`composer.lock` mengunci Laravel 12 agar jalan di PHP 8.2. Kode ini juga mendukung Laravel 13 (PHP 8.3+): hapus `config.platform` di `composer.json`, lalu jalankan `composer update -W` dan `php artisan test`. Lakukan sebelum Februari 2027, saat dukungan keamanan Laravel 12 berakhir.

## HaloPCS

Pengunjung masuk lewat satu pintu: asisten chat. Tidak ada formulir atau nomor kontak di halaman publik.

- Jawaban diambil dari isi halaman, katalog, artikel, dan dokumen (`app/Support/Knowledge.php`), tanpa layanan luar atau biaya per pesan.
- Jawaban khusus ditulis di CMS: **Jawaban HaloPCS**. Pertanyaan yang belum terjawab tercatat di **Belum terjawab**, dengan email dan nomor telepon disamarkan.
- Kontak WhatsApp diatur di **Pengaturan > Kontak**. Isi kolom *Bidang* supaya kontak hanya muncul untuk topik tertentu.
- Tautan apa pun ke `/hubungi-pcs?tanya=Pertanyaan` membuka asisten dengan pertanyaan itu.
