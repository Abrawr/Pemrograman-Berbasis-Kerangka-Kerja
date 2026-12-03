# Tugas Pertemuan 14 — Aplikasi Pemesanan Tiket Online TIKETIN (CodeIgniter 4)

**Nama:** Abrar Maulana  
**NRP:** 5025241125  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK) Kelas C  

**TIKETIN** adalah aplikasi manajemen acara, pemesanan tiket online, penerbitan E-Ticket QR, serta verifikasi check-in berbasis **CodeIgniter 4.7.6**, **PHP 8.4**, dan **Bootstrap 5.3.3**. Spesifikasi ruang lingkup aplikasi terdokumentasi lengkap pada [PRD_TIKETIN_5025241125.md](./PRD_TIKETIN_5025241125.md).

## Struktur Proyek Utama

```text
Tugas Pertemuan 14/
├── Database/
│   └── db_tiketin.sql                # Skema & seed MySQL/MariaDB siap impor
├── TIKETIN/
│   ├── app/
│   │   ├── Config/                   # App, Autoload, Database, Filters, Routes
│   │   ├── Controllers/              # Auth, Booking, Event, Home, Panel
│   │   ├── Database/
│   │   │   ├── Migrations/           # 2026-12-03-000001_CreateTiketinTables.php
│   │   │   └── Seeds/                # TiketinSeeder.php
│   │   ├── Filters/                  # AuthFilter, GuestFilter
│   │   ├── Helpers/                  # tiketin_helper.php (format rupiah & QR SVG)
│   │   ├── Models/                   # User, Event, TicketType, Order, Ticket
│   │   └── Views/                    # Layout, Home, Events, Auth, Booking, Panel
│   ├── public/assets/                # Bootstrap 5.3.3 lokal, tiketin.css, 6 poster SVG
│   ├── .env.example
│   ├── composer.json
│   └── spark
├── PRD_TIKETIN_5025241125.md
├── image-1.png ... image-7.png
└── README.md
```

## Akun Demo Pengujian (4 Peran RBAC)

| Peran | Email | Kata Sandi | Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@tiketin.test` | `Admin123!` | Manajemen user/RBAC, seluruh event, transaksi, dan check-in gate |
| **Organizer** | `organizer@tiketin.test` | `Organizer123!` | CRUD event dan kategori tiket, laporan penjualan event sendiri |
| **Officer** | `officer@tiketin.test` | `Officer123!` | Dashboard ringkasan dan pemindaian/validasi tiket gate (`/panel/checkin`) |
| **Customer** | `customer@tiketin.test` | `Customer123!` | Pembelian tiket, pembayaran simulasi, dan akses E-Ticket QR |

## Cara Menjalankan Lokal

### Opsi A — Cepat dengan SQLite3 (Bawaan)

1. Masuk ke folder `TIKETIN/`, pasang dependensi jika folder `vendor/` belum ada, dan salin `.env`:
   ```bash
   cd TIKETIN
   composer install
   cp .env.example .env
   ```
2. Pastikan mode development aktif jika ingin melihat detail toolbar/debug, lalu jalankan migrasi dan seeder:
   ```bash
   php spark migrate --all
   php spark db:seed TiketinSeeder
   ```
3. Jalankan server CodeIgniter:
   ```bash
   php spark serve --host=127.0.0.1 --port=8088
   ```
4. Buka `http://127.0.0.1:8088/` pada peramban web.

### Opsi B — Menggunakan MySQL / MariaDB (XAMPP / Laragon)

1. Impor berkas [`Database/db_tiketin.sql`](./Database/db_tiketin.sql) melalui phpMyAdmin atau CLI MySQL.
2. Ubah pengaturan basis data pada `.env` agar mengarah ke driver `MySQLi` (`database = db_tiketin`, `hostname = 127.0.0.1`, `username = root`).
3. Jalankan `php spark serve --host=127.0.0.1 --port=8088`.

## Alur Fitur & Dokumentasi Tampilan

### 1. Halaman Beranda & Katalog Pilihan (`/`)
![Beranda TIKETIN](image-1.png)

### 2. Detail Event & Daftar Kuota Tiket (`/events/{slug}`)
![Detail Event dan Kategori Tiket](image-2.png)

### 3. Checkout & Konfirmasi Pembayaran Simulasi (`/booking/payment/{orderCode}`)
![Halaman Pembayaran Simulasi](image-3.png)

### 4. E-Ticket QR Terverifikasi & Siap Cetak (`/tickets/{orderCode}`)
![E-Ticket QR Code TIKETIN](image-4.png)

### 5. Dashboard Operasional Event Organizer (`/panel`)
![Dashboard Panel Organizer](image-5.png)

### 6. Validasi Gate & Proteksi Check-In Ganda (`/panel/checkin`)
![Verifikasi Check-In dan Proteksi Scan Ganda](image-6.png)

### 7. Manajemen Pengguna & Hak Akses Admin (`/panel/users`)
![Manajemen Pengguna dan RBAC Admin](image-7.png)
