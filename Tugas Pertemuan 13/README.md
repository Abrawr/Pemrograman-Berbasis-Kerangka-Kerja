# Tugas Pertemuan 13 — Pengenalan Laravel MVC & Latihan Halo, Bro!

**Nama:** Abrar Maulana  
**NRP:** 5025241125  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas C  

Proyek ini mengimplementasikan latihan pengenalan framework Laravel pada folder [`laravel-halo-bro/`](./laravel-halo-bro). Aplikasi mendemonstrasikan mekanisme routing closure, controller, model, serta rendering halaman menggunakan Blade template engine tanpa ketergantungan basis data eksternal.

## Struktur Proyek Utama

```text
Tugas Pertemuan 13/
├── laravel-halo-bro/
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   ├── ProductController.php
│   │   │   ├── SiteController.php
│   │   │   └── WelcomeController.php
│   │   └── Models/
│   │       └── Product.php
│   ├── public/css/
│   │   └── style.css
│   ├── resources/views/
│   │   ├── layouts/app.blade.php
│   │   ├── product/display.blade.php
│   │   ├── site/halo_juga.blade.php
│   │   ├── hello.blade.php
│   │   └── welcome.blade.php
│   ├── routes/web.php
│   └── .env.example
├── image-1.png
├── image-2.png
├── image-3.png
├── image-4.png
├── image-5.png
└── README.md
```

## Daftar Rute Aplikasi

| Method | URI | Handler / Controller | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | View `welcome` | Halaman beranda daftar rute dan ringkasan alur MVC |
| `GET` | `/helo` | Closure (`routes/web.php`) | Mengembalikan string teks langsung `Hello World` |
| `GET` | `/halo` | Closure (`routes/web.php`) | Mengembalikan string teks langsung `Halo, bro` |
| `GET` | `/hello` | `WelcomeController::beriSalam()` | Merender view Blade `resources/views/hello.blade.php` |
| `GET` | `/halo-juga` | `SiteController::haloJuga()` | Merender view Blade `resources/views/site/halo_juga.blade.php` |
| `GET` | `/product/display` | `ProductController::showAll()` | Mengambil data dari `App\Models\Product::sampleCatalog()` lalu merender `product/display.blade.php` |

## Cara Menjalankan Lokal

1. Masuk ke direktori proyek dan pasang dependensi Composer apabila folder `vendor/` belum tersedia:
   ```bash
   cd laravel-halo-bro
   composer install
   ```
2. Salin berkas environment bawaan dan buat kunci aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Konfigurasi `.env.example` memakai `SESSION_DRIVER=file` dan `CACHE_STORE=file`, sehingga aplikasi dapat langsung berjalan tanpa konfigurasi database tambahan.
3. Jalankan server lokal Laravel:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8087
   ```
4. Akses `http://127.0.0.1:8087/` melalui peramban web.

## Dokumentasi Antarmuka

### 1. Beranda Aplikasi (`/`)
![Beranda Aplikasi Laravel MVC](image-1.png)

### 2. Rute Closure (`/halo`)
![Output Route Closure Halo Bro](image-2.png)

### 3. Controller Salam (`WelcomeController::beriSalam()` di `/hello`)
![Halaman WelcomeController beriSalam](image-3.png)

### 4. Sub-view Site (`SiteController::haloJuga()` di `/halo-juga`)
![Halaman SiteController haloJuga](image-4.png)

### 5. Integrasi Model dan View (`ProductController::showAll()` di `/product/display`)
![Halaman ProductController showAll](image-5.png)
