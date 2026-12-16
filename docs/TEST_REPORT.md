# Laporan Pengujian Perangkat Lunak (Test Report) — Pertemuan 10

## 1. Identitas Proyek & Tim Pengembang

| Informasi | Detail |
| :--- | :--- |
| **Nama Proyek** | Sistem Informasi Pendaftaran Unit Kegiatan Mahasiswa (SIM-UKM) |
| **Kelompok** | Kelompok 4 |
| **Teknologi Utama** | Laravel 12 (PHP 8.2), Blade, Vanilla JavaScript, MySQL / SQLite, Google reCAPTCHA v2 |
| **Periode Uji** | Desember 2026 (Periode Akademik Aktif `2026/2027`) |
| **Lingkungan Pengujian** | Windows, PHP 8.2.12, PHPUnit 11.5.58, Node.js v22.21.0 (`node --test`), Postman Collection v2.1 |

### Anggota Tim Pengembang (3 Anggota)
1. **Tesa Sulistia** (`11523026`) — Backend API & Integrasi Layanan (`AuthController`, `UkmController`, reCAPTCHA)
2. **Feny Widianti** (`11523029`) — Frontend & Antarmuka Pengguna (Halaman Login, Daftar UKM, Detail, Form Pendaftaran, UKM Saya, Surat Keterangan)
3. **Azra Deliana Pratiwi** (`11523050`) — Perancangan Database & Migrasi (`prodi`, `mahasiswa`, `ukm`, `pendaftaran_ukm`, `UkmSystemSeeder`)

---

## 2. Ringkasan Eksekusi Pengujian

### A. Ringkasan Test Case Fungsional ([TEST_CASES.md](./TEST_CASES.md))

| Metrik | Jumlah | Persentase |
| :--- | :---: | :---: |
| **Total Test Case** | 12 | 100% |
| **Pass** | 12 | 100% |
| **Fail** | 0 | 0% |
| **Blocked** | 0 | 0% |

### B. Hasil Eksekusi Automated Unit Test

1. **Backend Laravel (PHPUnit — `php vendor/phpunit/phpunit/phpunit --testdox`)**:
   - **Total:** `14 tests, 68 assertions` — **PASS (100%)**
   - `Tests\Unit\UkmValidationServiceTest` (4 tests): perhitungan sisa kuota, validasi panjang alasan 10–500 karakter setelah trim, batas kategori UKM vs Lembaga, normalisasi teks nama.
   - `Tests\Feature\UkmRegistrationTest` (8 tests): pendaftaran valid (`201`, status `menunggu`), validasi `alasan` kosong/`< 10`/`> 500` (`422`), pencegahan duplikat (`422`), batas maksimal 3 UKM aktif (`422`), pengecualian Lembaga BEM (`201` saat 3 UKM aktif & `422` pada Lembaga ke-2), login valid/invalid/reCAPTCHA (`200`/`401`/`422`), serta pembatalan & simulasi persetujuan admin + surat keterangan.
   - `Tests\Feature\ExampleTest` (1 test) & `Tests\Unit\ExampleTest` (1 test).

2. **Frontend JavaScript (`npm test` / `node --test tests/Frontend/*.test.js`)**:
   - **Total:** `5 tests, 5 pass, 0 fail` — **PASS (100%)**
   - Menguji `validateAlasan`, `calculateSisaKuota`, dan `checkQuotaLimit` pada `resources/js/ukm-helpers.cjs`.

3. **API Contract Collection (Postman v2.1)**:
   - Seluruh 21 request pada `postman/sistem-pendaftaran-ukm.postman_collection.json` telah divalidasi struktur JSON dan skrip `pm.test(...)`-nya (status code, struktur JSON, field wajib, serta `responseTime < 1000` ms).

---

## 3. Daftar Bug / Defect Log

Berikut adalah temuan bug selama proses integrasi dan pengujian beserta status perbaikannya:

| Defect ID | Modul | Deskripsi Masalah | Tingkat Keparahan | Perbaikan yang Dilakukan | Status |
| :--- | :--- | :--- | :---: | :--- | :---: |
| **DEF-01** | Backend & Frontend (`POST /api/pendaftaran`) | Input `alasan` berupa spasi berlebih (misal `"   abc   "`) berpotensi lolos validasi panjang mentah di backend sebelum `trim()`, sementara frontend mengecek setelah `.trim()`. | Medium | Menambahkan `$request->merge(['alasan' => trim(...)])` sebelum validasi `min:10\|max:500` di `UkmController::storePendaftaran` dan menyamakan helper `validateAlasan` di `resources/js/ukm-helpers.cjs`. | **Fixed** |
| **DEF-02** | Backend (`UkmController` & DB Constraint) | Pembatalan pendaftaran mengubah status menjadi `dibatalkan`, namun constraint unik `uq_mhs_ukm_periode` pada `(npm, ukm_id, periode)` menyebabkan error saat mahasiswa mencoba mendaftar ulang UKM yang sama. | High | Memeriksa duplikasi hanya pada status aktif (`menunggu`/`diterima`), serta memperbarui baris `dibatalkan` yang ada menjadi `menunggu` saat mendaftar ulang. | **Fixed** |
| **DEF-03** | Autentikasi & reCAPTCHA | Ketidakcocokan nama field (`token_captcha` vs `captcha_token`), tipe key reCAPTCHA v3 vs v2 Checkbox (`Invalid key type`), dan salah baca 1 karakter pada `RECAPTCHA_SITE_KEY` (`I` vs `l`). | High | Menyelaraskan widget Google reCAPTCHA v2 Checkbox di `login.blade.php`, menerima `captcha_token`/`token_captcha` di `AuthController`, dan memperbarui key v2 Checkbox pada `.env`. | **Fixed** |
| **DEF-04** | Routing & Controller (`routes/api.php`) | Ditemukan duplikasi rute di `routes/api.php` dan sisa *merge conflict marker* (`<<<<<<< HEAD`) pada controller, seeder, dan partial Blade pasca penggabungan branch. | Critical | Membersihkan seluruh penanda konflik merge, menghapus duplikasi rute di `routes/api.php`, dan menambahkan rute `PATCH /api/pendaftaran/{id}/status` untuk simulasi admin. | **Fixed** |

---

## 4. Kesimpulan Kesiapan Rilis

Berdasarkan hasil pengujian fungsional (**12/12 Test Case Pass**), unit test otomatis (**14 PHPUnit tests & 5 Frontend JS tests Pass**), serta verifikasi kontrak API Postman v2.1 tanpa ada defect berstatus *Open*, aplikasi **Sistem Pendaftaran UKM Mahasiswa (SIM-UKM)** dinyatakan **SIAP RILIS (Ready for Release)** untuk lingkungan akademik/demo dengan catatan konfigurasi `.env` (`DB_CONNECTION` dan `RECAPTCHA_SITE_KEY`/`RECAPTCHA_SECRET_KEY`) disesuaikan pada mesin target.
