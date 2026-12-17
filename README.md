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

LINK YOUTUBE: 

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
1. *Clone* repositori:
   ```bash
   git clone [https://github.com/2025606601056-art/pbo-laravel-11-hidroponik.git](https://github.com/2025606601056-art/pbo-laravel-11-hidroponik.git)
   cd pbo-laravel-11-hidroponik