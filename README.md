# Sistem Manajemen Hidroponik & Greenhouse Cerdas — HANJANI HYDROPONICS

## Deskripsi Program
**HANJANI HYDROPONICS (Sistem Manajemen Hidroponik & Greenhouse Cerdas)** adalah aplikasi web berbasis arsitektur **Pemrograman Berorientasi Objek (PBO)** yang dirancang untuk mengelola operasional budidaya hidroponik dan *greenhouse* secara terstruktur. Sistem ini mencakup pengelolaan instalasi hidroponik (seperti sistem **NFT** dan **DUTCH_BUCKET**), penjadwalan semai hingga pencatatan hasil panen per *batch* tanaman, manajemen stok serta penerapan dosis nutrisi **AB Mix** berdasarkan target PPM dan volume tangki, pencatatan serta validasi pembacaan sensor **pH** dan **PPM**, simulasi kalkulator dosis nutrisi serta estimasi hasil panen harian secara polimorfik melalui domain PBO, hingga rekapitulasi laporan operasional per instalasi.

## Identitas & Informasi Akademik
- **Nama:** Hanjani Mufaidah
- **NPM:** 2025606601056
- **Program Studi:** SISTEM TEKNOLOGI DAN INFORMASI
- **Fakultas:** FAKULTAS ILMU KOMPUTER
- **Perguruan Tinggi:** UNIVERSITAS MUHAMMADIYYAH PRINGSEWU LAMPUNG
- **Mata Kuliah:** Pemrograman Berorientasi Objek
- **Dosen Pengampu:** Bp. Baskoro S.T. M.T.I.

LINK GITHUB: https://github.com/2025606601056-art/pbo-laravel-11-hidroponik

LINK YOUTUBE: https://youtu.be/e-hVgQUxQio

## Teknologi yang Digunakan
- **Bahasa Pemrograman:** PHP 8.2
- **Framework Web:** Laravel 11
- **Database:** MySQL
- **Arsitektur & Paradigma:** Pemrograman Berorientasi Objek (PBO / OOP) dengan pemisahan logika domain hidroponik (`app/Domain/Hydroponics/`), *polymorphism* antar tipe sistem hidroponik (`NFT` dan `DUTCH_BUCKET`), validasi rentang sensor, serta penanganan *exception* stok nutrisi.
- **Pengujian Otomatis:** PHPUnit & Collision (`php artisan test`) untuk *unit test* dan *feature test*.

## Pemetaan Implementasi 14 Materi PBO
1. **Class & Object**: `app/Domain/Hydroponics/DutchBucketSystem.php` & class sistem hidroponik lainnya di `app/Domain/Hydroponics/`.
2. **Encapsulation (Enkapsulasi)**: `app/Domain/Hydroponics/HydroponicSystem.php` (pembungkusan properti seperti `$activePlants` dan konstruktor).
3. **Inheritance (Pewarisan)**: `app/Domain/Hydroponics/DutchBucketSystem.php` (`extends HydroponicSystem`) serta class sistem `NFT` di `app/Domain/Hydroponics/`.
4. **Polymorphism (Polimorfisme)**: Implementasi `systemType()`, `calculateAbMixMl()`, dan `estimateDailyYieldKg()` pada `DutchBucketSystem.php` dan class sistem `NFT`.
5. **Abstraction & Abstract Class / Interface**: `app/Domain/Hydroponics/HydroponicSystem.php` (serta kontrak/interface di `app/Domain/Hydroponics/`).
6. **Method Overriding & Type Declarations**: Penimpaan method dan deklarasi tipe parameter/`return type` (`: string`, `: float`) pada class di `app/Domain/Hydroponics/`.
7. **Composition & Dependency Injection**: Class layanan dan *controller* pada `app/Services/` dan `app/Http/Controllers/`.
8. **Service Layer & Separation of Concerns**: Pemisahan aturan bisnis pada `app/Services/` dan `app/Http/Controllers/NutrientController.php`.
9. **Exception Handling & Custom Exception**: `app/Exceptions/` serta penanganan *exception* saat rentang sensor tidak valid atau stok nutrisi kurang.
10. **Eloquent Model & Relasi**: Class model instalasi, *batch*, nutrisi, sensor, dan panen di `app/Models/`.
11. **Validation & Guard Clauses**: Validasi input & batas aman sensor/stok pada *controller*, *service*, atau domain.
12. **Namespace & PSR-4 Autoloading**: Pemetaan `"App\\"` dan `"Tests\\"` di `composer.json` serta deklarasi `namespace` di tiap file.
13. **Automated Testing (Unit & Feature Test)**: `tests/Unit/HydroponicPboTest.php` dan `tests/Feature/ExampleTest.php` (`php artisan test`).
14. **Kesiapan Perubahan Kebutuhan (Live Challenge)**: Struktur kode yang modular memudahkan penambahan *child class*, perubahan kalkulasi, penanganan *custom exception*, atau pemindahan logika ke *Service* lalu di-*push* ke GitHub.

## Panduan Instalasi & Konfigurasi Database dari Awal
1. Clone repositori dan masuk ke folder proyek:
   git clone https://github.com/2025606601056-art/pbo-laravel-11-hidroponik.git
   cd pbo-laravel-11-hidroponik
2. Pasang dependensi PHP menggunakan Composer:
   composer install
3. Salin file .env.example menjadi .env dan buat application key:
   cp .env.example .env
   php artisan key:generate
4. Buat database MySQL (misalnya melalui phpMyAdmin / XAMPP), lalu sesuaikan pengaturan DB_CONNECTION=mysql, DB_DATABASE, DB_USERNAME, dan DB_PASSWORD pada file .env.
5. Jalankan migrasi basis data, pengujian otomatis, dan server lokal Laravel:
   php artisan migrate
   php artisan test
   php artisan serve

## Deskripsi Isi Website & Dokumentasi Tangkapan Layar

### 1. Pengujian Otomatis (`php artisan test`)
Sebelum masuk ke alur penggunaan halaman aplikasi, pengujian otomatis dijalankan melalui perintah `php artisan test` di terminal untuk memastikan logika domain PBO (perhitungan dosis polimorfik, estimasi hasil, validasi rentang sensor, dan *exception* ketika stok nutrisi tidak mencukupi) serta respons halaman utama berjalan dengan baik dan berstatus **PASS**.

![Pengujian Otomatis php artisan test](screenshots/01-artisan-test-pass.png)

### 2. Halaman Landing Page (`127.0.0.1:8000`)
Halaman beranda menampilkan identitas **HANJANI HYDROPONICS / ANJANI**, judul **Sistem Manajemen Hidroponik & Greenhouse Cerdas**, ringkasan fitur utama (instalasi NFT & Dutch Bucket, kontrol sensor pH & PPM, jadwal semai & panen, serta arsitektur PBO & laporan), tombol navigasi menuju sistem dan fitur utama, serta informasi identitas pengembang di bagian bawah.

![Halaman Landing Page HANJANI Hydroponics](screenshots/02-landing-page.png)

### 3. Halaman Login (`127.0.0.1:8000/login`)
Halaman autentikasi **Masuk ke Sistem Hidroponik** menyediakan form input **Email** dan **Kata Sandi** beserta informasi akun bawaan (`admin@hanjanihydro.id` untuk *Admin* atau `operator@hanjanihydro.id` untuk *User* dengan *password* `password123`) untuk masuk ke area pengelolaan operasional.

![Halaman Login Sistem Hidroponik](screenshots/03-login.png)

### 4. Halaman Dashboard (`127.0.0.1:8000/dashboard`)
Setelah masuk, halaman *dashboard* menyajikan ringkasan metrik utama (**Total Instalasi**, **Populasi Tanaman Aktif**, **Total Stok AB Mix**, dan **Total Panen Tercatat**), **Kalkulator Dosis Nutrisi AB Mix & Estimasi Produksi (Domain PBO)** untuk menyimulasikan rekomendasi dosis (ml) dan estimasi hasil harian (kg) per sistem (`NFT` maupun `DUTCH_BUCKET`), serta tabel **Log Sensor pH & PPM Terbaru** dan **Jadwal Semai & Panen Terbaru**.

![Halaman Dashboard dan Kalkulator Domain PBO](screenshots/04-dashboard.png)

### 5. Halaman Instalasi Hidroponik (`127.0.0.1:8000/installations`)
Halaman ini memungkinkan pengguna melakukan pencarian dan filter instalasi berdasarkan kode, nama, zona *greenhouse*, atau tipe sistem, menambahkan instalasi baru (kode instalasi, nama instalasi, tipe sistem `NFT`/`DUTCH_BUCKET`, zona *greenhouse*, kapasitas lubang tanam, tanaman aktif, volume tangki liter, dan status), serta memperbarui populasi tanaman aktif atau menghapus data instalasi yang terdaftar.

![Halaman Manajemen Instalasi Hidroponik](screenshots/05-installations.png)

### 6. Halaman Jadwal Semai & Panen (`127.0.0.1:8000/batches`)
Halaman ini menyediakan fitur pencarian dan filter *batch* tanaman per instalasi, form **Tambah Jadwal Semai & Panen** (instalasi, kode *batch*, jenis tanaman, jumlah tanaman, tanggal semai, estimasi tanggal panen, dan fase pertumbuhan), serta form **Catat Hasil Panen** (*batch* tanaman, tanggal panen, berat panen dalam kg, *grade* kualitas, dan catatan kondisi).

![Halaman Jadwal Semai dan Pencatatan Hasil Panen](screenshots/06-batches.png)

### 7. Halaman Nutrisi AB Mix (`127.0.0.1:8000/nutrients`)
Halaman ini mengelola inventaris pekatan **AB Mix** melalui fitur pencarian, form **Tambah Stok Nutrisi AB Mix** (kode, nama nutrisi, stok dalam ml, target PPM, instalasi terkait, dan formula), serta **Daftar Inventaris & Penerapan Dosis Nutrisi** untuk menyalurkan dosis ke instalasi tertentu dan memperbarui sisa stok secara otomatis.

![Halaman Stok dan Penerapan Dosis Nutrisi AB Mix](screenshots/07-nutrients.png)

### 8. Halaman Sensor pH & PPM (`127.0.0.1:8000/sensors`)
Halaman ini digunakan untuk mencatat pembacaan **Sensor pH & PPM** per instalasi beserta batas aman acuan (pH aman `5.50 - 6.80` dan PPM aman `400 - 1400`) serta catatan operasional, memfilter riwayat sensor berdasarkan status atau instalasi, dan meninjau tabel **Riwayat Pembacaan Sensor pH & PPM**.

![Halaman Pencatatan dan Riwayat Sensor pH dan PPM](screenshots/08-sensors.png)

### 9. Halaman Laporan Rekapitulasi (`127.0.0.1:8000/reports`)
Halaman ini merangkum total *batch* tanaman, total *log* sensor, total stok AB Mix, dan total hasil panen pada kartu statistik bagian atas, diikuti tabel **Laporan Rekapitulasi Per Instalasi Hidroponik** yang menampilkan tipe sistem, jumlah *batch* aktif, jumlah *log* sensor, dosis AB Mix rekomendasi, dan estimasi panen per hari untuk tiap instalasi.

![Halaman Laporan Rekapitulasi Per Instalasi Hidroponik](screenshots/09-reports.png)