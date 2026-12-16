# Sistem Informasi Pendaftaran UKM Mahasiswa (SIM-UKM) — Kelompok 4

Aplikasi web portal kemahasiswaan berbasis **Laravel 12** untuk mengelola pendaftaran **Unit Kegiatan Mahasiswa (UKM)** dan **Lembaga (BEM)** secara daring, mulai dari autentikasi mahasiswa dengan Google reCAPTCHA v2, pencarian & filter UKM, pengawasan kuota real-time, pengajuan pendaftaran, pembatalan, hingga penerbitan Surat Keterangan Anggota Aktif siap cetak/PDF.

---

## Fitur Utama

- **Autentikasi Mahasiswa & Auto-Lookup**: Login menggunakan `NPM`, `Nama Lengkap`, dan `Program Studi` (dropdown tabel `prodi`) serta verifikasi **Google reCAPTCHA v2**, lengkap dengan pengisian otomatis dari `GET /api/mahasiswa/lookup`.
- **Daftar & Detail UKM**: Pencarian nama UKM, filter kategori (`Olahraga`, `Seni`, `Keilmuan`, `Alam`, `Lembaga`), perhitungan `sisa_kuota` real-time (`kuota - diterima`), serta penanda **Penuh** otomatis saat kuota habis.
- **Aturan Bisnis Pendaftaran**:
  - Validasi `alasan` bergabung **10–500 karakter** (sinkron frontend & backend).
  - Pencegahan pendaftaran duplikat pada UKM yang sama di periode aktif (`2026/2027`).
  - Batas maksimal **3 UKM aktif** (`menunggu`/`diterima`) dan **1 Lembaga (BEM) aktif** per mahasiswa per periode.
- **UKM Saya & Surat Keterangan (PDF)**:
  - Badge status berwarna (`menunggu`, `diterima`, `ditolak`, `dibatalkan`).
  - Pembatalan pengajuan (`menunggu`) yang langsung mengembalikan slot kuota mahasiswa.
  - Simulasi persetujuan pengurus (`PATCH /api/pendaftaran/{id}/status`) untuk pengujian status `diterima`/`ditolak`.
  - Pratinjau & unduh/cetak **Surat Keterangan Anggota Aktif** dengan `nomor_surat` unik yang dibuat sekali dan persisten.

---

## Arsitektur & Tech Stack

- **Backend**: Laravel 12 (`PHP ^8.2`), REST API (`routes/api.php`), `AuthController`, `UkmController`, `UkmValidationService`
- **Frontend**: Laravel Blade (`resources/views/`), CSS Design System terintegrasi (`partials/styles.blade.php`), Vanilla JavaScript (`partials/mock-api.blade.php`, `resources/js/ukm-helpers.cjs`)
- **Database**: MySQL (`db_kemahasiswaan_ukm`) atau SQLite — tabel `prodi`, `mahasiswa`, `ukm`, `pendaftaran_ukm`
- **Keamanan**: Google reCAPTCHA v2 (`siteverify`), Bearer Token (Laravel Cache) & Session
- **Pengujian**: PHPUnit 11 (Unit & Feature Tests), Node.js built-in Test Runner (`node --test`), Postman Collection v2.1

---

## Cara Instalasi & Menjalankan Aplikasi

1. **Clone repository & instal dependensi PHP**:
   ```bash
   composer install
   ```
2. **Siapkan file `.env`**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Atur koneksi database pada `.env` (contoh untuk MySQL):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_kemahasiswaan_ukm
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Lalu isi kredensial **Google reCAPTCHA v2 Checkbox** pada `.env`:
   ```env
   RECAPTCHA_SITE_KEY=site_key_anda
   RECAPTCHA_SECRET_KEY=secret_key_anda
   ```
3. **Jalankan migrasi & seeder database**:
   ```bash
   php artisan migrate
   php artisan db:seed --class=UkmSystemSeeder
   ```
4. **Jalankan server pengembangan**:
   ```bash
   php artisan optimize:clear
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Daftar Endpoint API (`/api`)

| Method | Endpoint | Keterangan | Auth |
| :--- | :--- | :--- | :---: |
| `GET` | `/api/prodi` | Daftar program studi resmi | - |
| `GET` | `/api/mahasiswa/lookup` | Pencarian mahasiswa berdasarkan `?npm=` atau `?nama=` | - |
| `POST` | `/api/login` | Login mahasiswa + verifikasi Google reCAPTCHA v2 | - |
| `POST` | `/api/logout` | Keluar & hapus token autentikasi | Bearer |
| `GET` | `/api/ukm` | Daftar UKM aktif + `sisa_kuota` (filter `?kategori=` & `?q=`) | Opsional/Bearer |
| `GET` | `/api/ukm/{id}` | Detail satu UKM + status pendaftaran mahasiswa | Opsional/Bearer |
| `POST` | `/api/pendaftaran` | Mengajukan pendaftaran UKM baru (`ukm_id`, `alasan`) | Bearer |
| `GET` | `/api/pendaftaran/saya` | Daftar pendaftaran milik mahasiswa + `quota_usage` | Bearer |
| `PATCH` / `DELETE` | `/api/pendaftaran/{id}/batal` | Membatalkan pendaftaran berstatus `menunggu` | Bearer |
| `PATCH` | `/api/pendaftaran/{id}/status` | Simulasi keputusan pengurus (`diterima` / `ditolak`) | - |
| `GET` | `/api/pendaftaran/{id}/surat` | Mengambil data & menerbitkan `nomor_surat` (status `diterima`) | Bearer |

---

## Cara Menjalankan Unit Test

1. **Backend Laravel (PHPUnit)**:
   ```bash
   php artisan test
   # atau langsung:
   php vendor/phpunit/phpunit/phpunit --testdox
   ```
2. **Frontend JavaScript (Node Test Runner)**:
   ```bash
   npm test
   # menjalankan: node --test tests/Frontend/*.test.js
   ```

---

## Dokumentasi Pengujian & Postman Collection

- **Postman Collection v2.1**: [postman/sistem-pendaftaran-ukm.postman_collection.json](./postman/sistem-pendaftaran-ukm.postman_collection.json)
- **Daftar Test Case (12 Skenario)**: [docs/TEST_CASES.md](./docs/TEST_CASES.md)
- **Laporan Hasil Pengujian & Defect Log**: [docs/TEST_REPORT.md](./docs/TEST_REPORT.md)
