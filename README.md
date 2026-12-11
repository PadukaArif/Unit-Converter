# Unit Converter — Aplikasi Konversi Satuan Berbasis Laravel

Aplikasi web konversi satuan untuk kategori **Panjang (Length)**, **Berat (Weight)**, dan **Suhu (Temperature)** yang dibangun menggunakan framework Laravel dengan pemrosesan sisi server (*server-side processing*), arsitektur berlapis (*Route-Controller-Service-Blade*), validasi fisika ketat, serta pengujian otomatis.

- **Referensi Spesifikasi Proyek**: [roadmap.sh Unit Converter](https://roadmap.sh/projects/unit-converter)
- **URL Aplikasi Publik**: `https://unit-converter-production-26a6eb5e.up.railway.app`
- **Repositori Kode Sumber**: `https://github.com/PadukaArif/Unit-Converter`

## Tangkapan Layar Aplikasi

![Halaman Utama Unit Converter](docs/home-page.png)
![Halaman Konversi Panjang](docs/page-length.png)
![Halaman Konversi Berat](docs/page-weight.png)
![Halaman Konversi Suhu](docs/page-temperature.png)

## 1. Tujuan Pembelajaran dan Ruang Lingkup Fitur

Proyek ini dirancang untuk mengimplementasikan pola rekayasa perangkat lunak web modern tanpa bergantung pada basis data (*stateless web application*):

### Ruang Lingkup Fitur Utama
- **Navigasi Multi-Kategori**: Perpindahan mulus antara halaman beranda dan tiga kategori konversi (`/converter/length`, `/converter/weight`, `/converter/temperature`).
- **Pemrosesan Sisi Server**: Seluruh kalkulasi dieksekusi di server melalui pengiriman formulir HTTP `POST` dengan pola *Post-Redirect-Get* (PRG).
- **Validasi Input dan Batas Fisik**:
  - Menolak input kosong, teks non-numerik, dan angka melampaui batas presisi ganda IEEE 754 (`INF`).
  - Menolak nilai negatif (`< 0`) pada besaran fisik panjang dan berat, sementara tetap menerima nilai nol (`0`).
  - Menerima suhu negatif yang valid dan menolak suhu di bawah batas **nol mutlak** (`-273,15°C`, `-459,67°F`, dan `0 K`).
- **Retensi State dan Perlindungan CSRF**: Mempertahankan nilai input (`old()`) dan pilihan satuan setelah pengiriman formulir, serta melindungi setiap permintaan `POST` menggunakan token `@csrf`.
- **Antarmuka Responsif**: Tata letak *mobile-first* berbasis CSS murni yang terkompilasi melalui Vite tanpa dependensi framework CSS/JS tambahan.

## 2. Daftar Satuan yang Didukung

| Kategori | Parameter URL | Satuan yang Didukung |
|---|---|---|
| **Panjang (Length)** | `length` | Millimeter (`mm`), Centimeter (`cm`), Meter (`m`), Kilometer (`km`), Inch (`inch`), Foot (`foot`), Yard (`yard`), Mile (`mile`) |
| **Berat (Weight)** | `weight` | Milligram (`mg`), Gram (`g`), Kilogram (`kg`), Ounce (`ounce`), Pound (`pound`) |
| **Suhu (Temperature)** | `temperature` | Celsius (`celsius`), Fahrenheit (`fahrenheit`), Kelvin (`kelvin`) |

## 3. Teknologi yang Digunakan

| Komponen | Teknologi | Persyaratan Minimum | Versi Aktual Terverifikasi |
|---|---|---|---|
| **Bahasa Pemrograman** | PHP | `>= 8.2.0` | `8.5.0` |
| **Backend Framework** | Laravel | `11.x / 12.x` | `13.46.0` |
| **Manajer Paket PHP** | Composer | `>= 2.2.0` | `2.11.4` |
| **Templating Engine** | Laravel Blade | Bawaan Laravel | Bawaan Laravel |
| **Frontend Asset Bundler** | Vite + CSS Murni | Node.js `>= 18.x` | `v26.5.1` |
| **Automated Testing** | PHPUnit | Bawaan Laravel | Bawaan Laravel |
| **Penyimpanan Sesi** | File / Cookie Session | Tanpa Database | Tanpa Database |

## 4. Prasyarat Instalasi

Pastikan perangkat lunak berikut telah terinstal dan terdaftar di *PATH* sistem operasi Anda:
1. **PHP** versi `8.2` atau lebih baru (dengan ekstensi standar Laravel: `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`).
2. **Composer** versi `2.2` atau lebih baru.
3. **Node.js** versi `18` LTS atau lebih baru beserta **NPM**.
4. **Git** untuk kloning repositori.

## 5. Instalasi, Konfigurasi, dan Menjalankan Aplikasi Lokal

1. **Unduh repositori proyek**:
   ```bash
   git clone [https://github.com/PadukaArif/Unit-Converter.git](https://github.com/PadukaArif/Unit-Converter.git) unit-converter
   cd unit-converter

Pasang dependensi PHP dan frontend:

Bash
composer install
npm install
Siapkan berkas konfigurasi lingkungan (.env):

Bash
cp .env.example .env
php artisan key:generate
(Pada Windows PowerShell, gunakan perintah Copy-Item .env.example .env sebagai pengganti cp).

Pastikan konfigurasi sesi tanpa database pada .env: Buka file .env dan pastikan nilai driver sesi tidak bergantung pada tabel database:

Cuplikan kode
APP_NAME="Unit Converter"
APP_ENV=local
APP_DEBUG=true
SESSION_DRIVER=file
CACHE_STORE=file
Kompilasi aset CSS melalui Vite:

Bash
npm run build
Jalankan server pengembang lokal:

Bash
php artisan serve
Buka browser dan akses http://127.0.0.1:8000.

6. Struktur Direktori dan Penjelasan File Penting
Plaintext
unit-converter/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── UnitConverterController.php  # Mengatur alur request GET/POST, memanggil service, dan mengirim data ke view
│   │   └── Requests/
│   │       └── ConvertRequest.php           # Validasi tipe angka, keterbatasan float, keanggotaan satuan, dan batas fisik
│   └── Services/
│       └── UnitConverterService.php       # Layanan inti kalkulasi matematis konversi dan sumber daftar kategori
├── docs/
│   ├── home-page.png                        # Tangkapan layar halaman utama aplikasi
│   ├── page-length.png                      # Tangkapan layar kategori konversi panjang
│   ├── page-weight.png                      # Tangkapan layar kategori konversi berat
│   └── page-temperature.png                 # Tangkapan layar kategori konversi suhu
├── resources/
│   ├── css/
│   │   └── app.css                          # Stylesheet responsif mobile-first berbasis CSS custom properties
│   └── views/
│       ├── components/
│       │   └── category-nav.blade.php       # Komponen navigasi antar-kategori
│       ├── converter/
│       │   └── partials/
│       │       ├── conversion-result.blade.php # Komponen tampilan hasil konversi & kondisi awal kosong
│       │       └── category-form.blade.php  # Formulir input konversi per kategori dengan @csrf, old(), dan @error
│       ├── home.blade.php                   # Konten halaman beranda dan kartu pemilihan kategori
│       ├── index.blade.php                  # Titik masuk view yang mewarisi layout utama
│       └── layouts/
│           └── app.blade.php                # Kerangka HTML bersama (header, navigasi, konten utama, footer)
├── routes/
│   └── web.php                              # Pendaftaran named routes dengan parameter constraint
└── tests/
    ├── Feature/
    │   └── UnitConverterFeatureTest.php     # Pengujian integrasi HTTP, validasi formulir, dan rendering HTML
    └── Unit/
        └── UnitConverterServiceTest.php     # Pengujian unit terisolasi untuk rumus dan faktor konversi
7. Arsitektur Aplikasi (Route - Controller - Service - Blade)
Aplikasi menerapkan pemisahan tanggung jawab (Separation of Concerns) tanpa menggunakan lapisan Model/Database:

Route (routes/web.php):

GET / (converter.index) -> UnitConverterController@index

GET /converter/{category} (converter.show) -> UnitConverterController@show

POST /converter/{category} (converter.convert) -> UnitConverterController@convert

Parameter {category} dibatasi di tingkat rute menggunakan ->whereIn('category', UnitConverterService::CATEGORIES).

Form Request (app/Http/Requests/ConvertRequest.php):

Memvalidasi permintaan sebelum masuk ke controller dan memastikan pengalihan gagal validasi selalu kembali ke converter.show.

Controller (app/Http/Controllers/UnitConverterController.php):

Menerima UnitConverterService melalui Dependency Injection, memanggil perhitungan, lalu menerapkan pola Post-Redirect-Get (PRG) dengan menyimpan hasil ke flash session (conversionResult).

Service (app/Services/UnitConverterService.php):

Berisi logika matematika murni yang bebas dari ketergantungan HTTP sehingga dapat diuji secara terisolasi.

Blade View (resources/views/):

Merender antarmuka HTML dengan pewarisan templat (@extends('layouts.app')) dan perlindungan cross-site scripting otomatis melalui sintaks {{ ... }}.

8. Penjelasan Algoritma Konversi dan Validasi
A. Konversi Panjang dan Berat (Metode Satuan Dasar)
Untuk mencegah penulisan rumus terpisah bagi setiap kombinasi pasangan satuan, kategori panjang menggunakan Meter (m) sebagai satuan dasar dan kategori berat menggunakan Kilogram (kg) sebagai satuan dasar:

V_dasar = V_input * F_asal

V_tujuan = V_dasar / F_tujuan

Contoh konstanta standar yang digunakan:

Panjang: 1 inch = 0,0254 m, 1 foot = 0,3048 m, 1 yard = 0,9144 m, 1 mile = 1609,344 m.

Berat: 1 ounce = 0,028349523125 kg, 1 pound = 0,45359237 kg.

B. Konversi Suhu (Transformasi Affine Melalui Celsius)
Karena skala suhu memiliki titik nol (offset) yang berbeda, seluruh suhu diubah terlebih dahulu ke Celsius (T_C) sebelum dikonversi ke satuan tujuan:

Fahrenheit ke Celsius: T_C = (T_F - 32) * 5 / 9 | Celsius ke Fahrenheit: T_F = (T_C * 9 / 5) + 32

Kelvin ke Celsius: T_C = T_K - 273,15 | Celsius ke Kelvin: T_K = T_C + 273,15

C. Kebijakan Presisi dan Pembulatan
Jika satuan asal dan tujuan identik ($fromUnit === $toUnit), service langsung mengembalikan nilai input asli tanpa operasi perkalian/pembagian.

Perhitungan internal mempertahankan presisi penuh tipe float PHP. Pembulatan tampilan dilakukan terpisah oleh UnitConverterService::formatResult($value, 6) dengan perlindungan pada komponen tampilan agar hasil non-nol yang sangat kecil tidak dibulatkan menjadi 0.

9. Menjalankan Automated Test
Pastikan aset frontend telah dibangun (npm run build) agar Feature Test dapat merender templat Blade dengan direktif @vite, kemudian jalankan seluruh pengujian:

Bash
php artisan test
Untuk menjalankan berkas pengujian spesifik secara terpisah:

Bash
php artisan test tests/Unit/UnitConverterServiceTest.php
php artisan test tests/Feature/UnitConverterFeatureTest.php
10. Build Frontend dan Konfigurasi Deployment Produksi
Build Aset Produksi
Bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
Variabel Lingkungan Produksi Wajib
Atur variabel berikut pada dasbor platform hosting (jangan menyimpannya di repositori Git):

Cuplikan kode
APP_NAME="Unit Converter"
APP_ENV=production
APP_KEY=<KUNCI_PRODUKSI_DARI_php_artisan_key_generate_--show>
APP_DEBUG=false
APP_URL=[https://unit-converter-production-26a6eb5e.up.railway.app](https://unit-converter-production-26a6eb5e.up.railway.app)
SESSION_DRIVER=cookie
CACHE_STORE=file
LOG_CHANNEL=stderr
Optimasi Cache Produksi
Bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
11. Keterbatasan Aplikasi dan Pengembangan Lanjutan
Keterbatasan Versi Saat Ini (v1.0)
Stateless Tanpa Basis Data: Riwayat konversi sebelumnya tidak disimpan secara permanen di server dan hanya menampilkan hasil konversi terakhir dalam satu siklus sesi.

Pemisah Desimal Titik: Validasi numerik sisi server mengikuti standar internasional menggunakan tanda titik (.) sebagai pemisah desimal.

Cakupan Tiga Kategori Inti: Mendukung kategori Panjang, Berat, dan Suhu sesuai ruang lingkup spesifikasi awal.


Setelah di-save (`Ctrl + S`), pastikan file gambar di folder `docs/` bernama persis `h