# 💍 Wedding Invitation System & Multi-Client Studio Generator

Aplikasi web **Undangan Pernikahan Digital (Digital Wedding Invitation)** modern, elegan, dan interaktif berbasis **Laravel 12 / 13** & **Tailwind CSS**. Dilengkapi dengan sistem **Multi-Client / Multi-Event**, **Studio Generator Link Tamu & WhatsApp Massal (Batch)**, **Live RSVP & Buku Tamu (Wishes)** real-time via AJAX, serta **Panel Admin Studio Builder** untuk kustomisasi tema, efek animasi partikel, musik latar, dan galeri foto secara instan.

---

## 📑 Daftar Isi
- [Fitur Utama](#-fitur-utama)
  - [1. Halaman Undangan Tamu (Public View)](#1-halaman-undangan-tamu-public-view)
  - [2. Studio Generator Link Tamu & WhatsApp (Public Tool)](#2-studio-generator-link-tamu--whatsapp-public-tool)
  - [3. Panel Admin & Studio Builder](#3-panel-admin--studio-builder)
- [Kebutuhan Sistem](#-kebutuhan-sistem)
- [Panduan Instalasi & Konfigurasi](#-panduan-instalasi--konfigurasi)
  - [Langkah 1: Clone / Persiapkan Proyek](#langkah-1-clone--persiapkan-proyek)
  - [Langkah 2: Instalasi Dependensi (Composer & NPM)](#langkah-2-instalasi-dependensi-composer--npm)
  - [Langkah 3: Konfigurasi File Environment (.env)](#langkah-3-konfigurasi-file-environment-env)
  - [Langkah 4: Konfigurasi Database](#langkah-4-konfigurasi-database)
    - [Opsi A: Menggunakan SQLite (Paling Cepat & Default)](#opsi-a-menggunakan-sqlite-paling-cepat--default)
    - [Opsi B: Menggunakan MySQL / MariaDB (Laragon / XAMPP)](#opsi-b-menggunakan-mysql--mariadb-laragon--xampp)
    - [Opsi C: Menggunakan PostgreSQL](#opsi-c-menggunakan-postgresql)
  - [Langkah 5: Generate Application Key](#langkah-5-generate-application-key)
  - [Langkah 6: Menjalankan Migrasi & Database Seeder](#langkah-6-menjalankan-migrasi--database-seeder)
  - [Langkah 7: Menjalankan Server Aplikasi](#langkah-7-menjalankan-server-aplikasi)
- [Kredensial Default Admin](#-kredensial-default-admin)
- [Struktur URL & Navigasi Rute](#-struktur-url--navigasi-rute)
- [Struktur Direktori Proyek](#-struktur-direktori-proyek)
- [Panduan Troubleshooting & Tips](#-panduan-troubleshooting--tips)
- [Dukungan & Donasi](#-dukungan--donasi)
- [Lisensi](#-lisensi)

---

## ✨ Fitur Utama

### 1. Halaman Undangan Tamu (Public View)
* **Personalisasi Nama Tamu Otomatis**: Mendukung parameter query URL `?to=Nama+Tamu` untuk menampilkan nama tamu secara khusus di cover dan pesan sambutan.
* **Cover Interaktif & Auto-Play Musik**: Layar pembuka dengan animasi anggun, tombol *Buka Undangan*, serta pemutar musik latar pengiring otomatis setelah dibuka.
* **17 Pilihan Tema Warna Eksklusif**:
  * *Royal Gold*, *Midnight Royal*, *Sage Garden*, *Rose Quartz*, *Emerald Luxe*, *Ruby Velvet*, *Sapphire Starlight*, *Cherry Blossom*, *Lavender Dream*, *Peach Sunset*, *Sweet Magenta*, *Terracotta Chic*, *Forest Mist*, *Mocha Latte*, *Classic Ivory*, *Ocean Breeze*, *Monochrome Luxe*.
* **Kustomisasi Latar Belakang (Background Customizer)**:
  * Preset motif bunga floral damask SVG.
  * Opsi unggah foto latar belakang sendiri (*custom background upload*).
  * Pengaturan display mode (*Repeat Tile*, *Full Cover*, *Contain*) dan slider transparansi (*opacity 5% – 100%*).
* **8 Efek Animasi Melayang (Particle Effects)**: *Falling Petals* (kelopak mawar), *Stardust* (kilau bintang), *Fireflies* (kunang-kunang), *Hearts* (hati), *Floating Bubbles*, *Snow Falling*, *Confetti*, atau Nonaktif.
* **Profil Kedua Mempelai**: Foto mempelai pria & wanita, nama lengkap, gelar, nama orang tua, urutan anak dalam keluarga, dan tautan sosial media.
* **Informasi Akad & Resepsi**: Tanggal, waktu, nama lokasi, alamat lengkap, integrasi tombol **Google Maps**, dan **Countdown Timer** (Hari, Jam, Menit, Detik).
* **Galeri Foto & Love Story**: Grid foto momen pre-wedding yang responsif dengan caption.
* **Amplop Digital (Cashless Gift)**: Nomor rekening bank utama & sekunder dengan tombol **1-Klik Salin Nomor Rekening** (*copy to clipboard*) dilengkapi notifikasi toast.
* **Live RSVP & Buku Tamu (Wishes & Prayers) via AJAX**:
  * Form konfirmasi kehadiran (*Hadir* / *Tidak Bisa Hadir*) dan jumlah orang (*pax*).
  * Pengiriman ucapan & doa restu yang langsung muncul di feed ucapan tanpa me-refresh halaman.
* **Floating Music Player**: Tombol melayang di pojok layar untuk memutar atau menjeda audio musik pernikahan kapan saja.

---

### 2. Studio Generator Link Tamu & WhatsApp (Public Tool)
Akses di `/generator` atau `/generator/{slug_acara}`:
* **Single Link Generator**: Membuat link undangan personal untuk 1 orang tamu secara instan lengkap dengan nomor WhatsApp, kategori, dan jumlah pax.
* **Batch / Massal Generator**:
  * Memproses puluhan hingga ratusan nama tamu sekaligus hanya dengan menempelkan teks daftar nama (1 nama per baris atau format CSV).
  * Mendukung unggah file CSV / Excel data tamu.
  * Tersedia fitur **Download Template CSV** resmi.
* **1-Klik Kirim WhatsApp Direct**: Tombol langsung membuka aplikasi WhatsApp (Web / Mobile) dengan nomor tujuan dan pesan template undangan yang sudah diformat rapi (nama pengantin, tautan khusus, dan salam pembuka).
* **1-Klik Salin Link & Teks WhatsApp**: Tombol instan untuk menyalin link URL atau salin draft pesan WA ke clipboard.
* **Export ke CSV**: Unduh seluruh daftar nama tamu beserta tautan undangannya ke dalam file CSV kapan saja.

---

### 3. Panel Admin & Studio Builder
Akses di `/admin` (Terlindungi middleware otentikasi):
* **Dashboard Statistik Real-Time**:
  * Ringkasan Total Tamu, Tamu Hadir, Tamu Tidak Hadir, Tamu Pending, dan Total Pax (jumlah orang hadir).
  * Total Ucapan & Doa yang masuk.
  * Filter statistik per acara/klien atau ringkasan global seluruh klien.
* **Manajemen Acara & Klien (Multi-Client Events CRUD)**:
  * Tambah, edit, dan hapus acara pernikahan klien yang berbeda dengan slug unik (misal: `/rizky-dinda`, `/adam-hawa`).
  * Isolasi data tamu dan ucapan untuk setiap acara secara terpisah.
* **Manajemen Tamu Undangan (Guests CRUD)**:
  * Tambah, ubah, dan hapus tamu.
  * Filter berdasarkan acara, kategori (*VIP, Keluarga, Teman Dekat, Teman Kantor, Sahabat, Umum*), dan status kehadiran.
  * Pencarian cepat berdasarkan nama atau nomor telepon.
  * Tombol *quick update* status RSVP langsung dari tabel.
* **Moderasi Ucapan & Doa (Wishes Moderation)**:
  * Filter ucapan per acara.
  * Fitur *Toggle Approval* untuk menyembunyikan atau menampilkan ucapan tertentu di halaman publik.
  * Hapus ucapan spam / yang tidak pantas.
* **Visual Studio Builder & Pengaturan Acara (`/admin/settings`)**:
  * Ubah data kedua mempelai, tanggal & sesi acara, kutipan ayat/mutiara, dan data rekening amplop digital.
  * Pemilihan tema warna dan efek partikel secara langsung.
  * Unggah foto cover, foto latar kustom, banyak foto galeri, hingga file musik latar MP3 yang langsung tersimpan di direktori `public/uploads/`.

---

## 🛠️ Kebutuhan Sistem

Pastikan server atau komputer lokal Anda telah memenuhi persyaratan berikut:

| Komponen | Versi Minimal yang Disarankan |
| :--- | :--- |
| **PHP** | `^8.2` atau `^8.3` (Disarankan PHP 8.3+) |
| **Ekstensi PHP** | `pdo`, `pdo_sqlite`, `pdo_mysql` / `pdo_pgsql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd` / `imagick` |
| **Composer** | `v2.x` |
| **Node.js & NPM** | Node.js `v18+` / `v20+` & NPM `v9+` *(Opsional jika ingin rebuild CSS/Vite)* |
| **Database** | **SQLite** (Bawaan, tanpa install database server), **MySQL 5.7+ / 8.0+ / MariaDB**, atau **PostgreSQL 13+** |
| **Web Server** | Laragon, XAMPP, Apache, Nginx, atau PHP Built-in Server (`php artisan serve`) |

---

## 🚀 Panduan Instalasi & Konfigurasi

Ikuti langkah-langkah berikut secara berurutan untuk menjalankan proyek di komputer lokal:

### Langkah 1: Clone / Persiapkan Proyek
Buka terminal (PowerShell, Command Prompt, atau Git Bash) dan arahkan ke direktori web server Anda (misal `C:\laragon\www\`):
```bash
cd C:\laragon\www\wedding-invitation
```

---

### Langkah 2: Instalasi Dependensi (Composer & NPM)
1. Install dependensi backend PHP via Composer:
   ```bash
   composer install
   ```
2. *(Opsional)* Install dependensi frontend dan kompilasi asset:
   ```bash
   npm install
   npm run build
   ```

---

### Langkah 3: Konfigurasi File Environment (`.env`)
Salin file `.env.example` menjadi `.env`:

* **Windows PowerShell:**
  ```powershell
  Copy-Item .env.example .env
  ```
* **Linux / macOS / Git Bash:**
  ```bash
  cp .env.example .env
  ```

---

### Langkah 4: Konfigurasi Database

Pilih salah satu jenis database yang ingin Anda gunakan:

#### Opsi A: Menggunakan SQLite (Paling Cepat & Default)
SQLite tidak memerlukan konfigurasi server database tambahan.
1. Pastikan konfigurasi di file `.env` adalah:
   ```env
   DB_CONNECTION=sqlite
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=laravel
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```
2. Buat file `database.sqlite` di folder `database/` jika belum ada:
   * **PowerShell:**
     ```powershell
     if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite }
     ```
   * **Linux / macOS / Git Bash:**
     ```bash
     touch database/database.sqlite
     ```

---

#### Opsi B: Menggunakan MySQL / MariaDB (Laragon / XAMPP)
1. Nyalakan layanan **MySQL** di Laragon / XAMPP.
2. Buat database baru bernama `wedding_invitation` (melalui HeidiSQL, phpMyAdmin, atau MySQL CLI):
   ```sql
   CREATE DATABASE wedding_invitation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Sesuaikan konfigurasi di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=wedding_invitation
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. *(Alternatif Import Manual)*: Anda juga dapat langsung mengimpor file dump SQL yang telah disediakan:
   * Buka phpMyAdmin / HeidiSQL, lalu import file `database/wedding_invitation.sql`.

---

#### Opsi C: Menggunakan PostgreSQL
1. Buat database PostgreSQL bernama `wedding_invitation`.
2. Sesuaikan konfigurasi di file `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=wedding_invitation
   DB_USERNAME=postgres
   DB_PASSWORD=password_anda
   ```
3. *(Alternatif Import Manual)*: Anda dapat mengimpor file `database/wedding_invitation_postgres.sql`.

---

### Langkah 5: Generate Application Key
Jalankan perintah berikut untuk membuat encryption key aplikasi:
```bash
php artisan key:generate
```

---

### Langkah 6: Menjalankan Migrasi & Database Seeder
Jalankan migrasi database beserta data awal (sample event, akun administrator, data tamu contoh, dan ucapan contoh):
```bash
php artisan migrate:fresh --seed
```

> 💡 **Info Seeder:** Perintah ini akan membuat akun admin, acara default (*Pernikahan Rizky & Dinda* dengan slug `rizky-dinda`), 5 data tamu contoh, dan ucapan doa awal.

---

### Langkah 7: Menjalankan Server Aplikasi

Pilih salah satu cara menjalankan aplikasi:

* **Cara 1: Menggunakan Artisan Serve (Bawaan Laravel)**:
  ```bash
  php artisan serve
  ```
  Aplikasi akan berjalan di: **`http://localhost:8000`**

* **Cara 2: Menggunakan Laragon Virtual Host**:
  Jika menggunakan Laragon, aplikasi langsung dapat diakses di: **`http://wedding-invitation.test`**

---

## 🔐 Kredensial Default Admin

Setelah proses database seeder dijalankan, Anda dapat login ke panel administrator dengan akun berikut:

| Halaman | URL | Keterangan |
| :--- | :--- | :--- |
| **Login Admin** | `http://localhost:8000/login` | Form login administrator |
| **Email** | `admin@wedding.com` | Email login default |
| **Password** | `password` | Password login default |

---

## 🧭 Struktur URL & Navigasi Rute

| URL Path | Nama Rute | Deskripsi |
| :--- | :--- | :--- |
| `/` | `invitation.index` | Undangan pernikahan utama (acara aktif pertama). |
| `/{slug}` | `invitation.slug` | Undangan pernikahan spesifik berdasarkan slug acara (contoh: `/rizky-dinda`). |
| `/{slug}?to=Bpk.+Ahmad` | `invitation.slug` | Undangan pernikahan dengan personalisasi nama tamu yang dituju. |
| `/generator` | `generator.index` | Studio pembuat link undangan & pesan WhatsApp publik. |
| `/generator/{slug}` | `generator.index` | Studio pembuat link undangan untuk acara tertentu. |
| `/login` | `login` | Halaman login admin. |
| `/admin` | `admin.dashboard` | Dashboard analitik & ringkasan kehadiran tamu. |
| `/admin/events` | `admin.events.index` | Manajemen multi-klien / daftar acara pernikahan. |
| `/admin/guests` | `admin.guests.index` | Manajemen daftar tamu undangan, grup, dan status RSVP. |
| `/admin/wishes` | `admin.wishes.index` | Moderasi ucapan & doa restu dari pengunjung. |
| `/admin/settings` | `admin.settings.index` | Visual Studio Builder untuk pengaturan desain, tema, dan media. |

---

## 📁 Struktur Direktori Proyek

```
wedding-invitation/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php   # Analisis statistik admin
│   │   │   ├── EventController.php       # Kelola multi-klien acara
│   │   │   ├── GuestController.php       # Kelola data tamu
│   │   │   ├── SettingController.php     # Studio builder & pengaturan tema
│   │   │   └── WishController.php        # Moderasi ucapan
│   │   ├── Auth/
│   │   │   └── LoginController.php       # Otentikasi admin
│   │   ├── GuestGeneratorController.php  # Generator link tamu & batch import
│   │   └── InvitationController.php      # Controller halaman undangan publik
│   └── Models/
│       ├── EventSetting.php              # Model konfigurasi acara & desain
│       ├── Guest.php                     # Model tamu undangan & helper link WA
│       ├── User.php                      # Model administrator
│       └── Wish.php                      # Model ucapan & doa
├── database/
│   ├── migrations/                       # Skema database tabel
│   ├── seeders/DatabaseSeeder.php        # Data awal admin, acara, tamu & ucapan
│   ├── wedding_invitation.sql            # Dump database MySQL/MariaDB siap import
│   └── wedding_invitation_postgres.sql   # Dump database PostgreSQL siap import
├── public/
│   ├── css/admin.css                     # Gaya CSS khusus panel admin
│   ├── js/admin.js                       # Skrip JS interaktif admin
│   └── uploads/                          # Direktori penyimpanan unggahan media
│       ├── backgrounds/                  # Foto latar belakang kustom
│       ├── covers/                       # Foto sampul cover pembuka
│       ├── gallery/                      # Foto-foto galeri pre-wedding
│       └── music/                        # File lagu/audio pengiring (MP3)
├── resources/
│   └── views/
│       ├── admin/                        # View blade untuk panel admin
│       ├── auth/login.blade.php          # View blade login admin
│       ├── generator/index.blade.php     # View blade studio generator link
│       ├── layouts/admin.blade.php       # Layout master panel admin
│       └── welcome.blade.php             # View blade undangan pernikahan utama
├── routes/
│   └── web.php                           # Definisi rute web aplikasi
├── .env.example                          # Template konfigurasi environment
├── composer.json                         # Dependensi library PHP
└── package.json                          # Dependensi frontend & Vite
```

---

## ❓ Panduan Troubleshooting & Tips

### 1. Gambar atau File Audio Musik yang Diunggah Tidak Muncul / Error 404
* Sistem telah dilengkapi *fallback router* otomatis untuk folder `/uploads/` dan `/storage/`.
* Pastikan direktori `public/uploads/` memiliki izin baca dan tulis (*writable*):
  * Pada Linux/macOS: `chmod -R 775 public/uploads storage`
  * Pada Windows: Pastikan folder tidak berstatus *Read-Only*.

### 2. Ukuran File Upload Melebihi Batas (*Max Upload Size*)
Jika Anda mengunggah lagu MP3 atau foto galeri berukuran besar dan mengalami kegagalan, sesuaikan pengaturan pada file `php.ini` Anda:
```ini
upload_max_filesize = 25M
post_max_size = 30M
memory_limit = 256M
```
Setelah mengubah `php.ini`, restart web server (Laragon / Apache / Nginx / PHP service).

### 3. Mereset / Mengosongkan Data Kembali ke Pengaturan Pabrik
Untuk mengembalikan seluruh database ke kondisi awal bersih beserta data contoh:
```bash
php artisan migrate:fresh --seed
```

### 4. Membersihkan Cache Aplikasi Saat Terjadi Perubahan Konfigurasi
Jika terjadi perubahan pada file `.env` atau rute yang tidak langsung terbaca:
```bash
php artisan optimize:clear
```

---

## 💖 Dukungan & Donasi

Jika Anda merasa proyek ini bermanfaat, membantu kebutuhan Anda, atau ingin mendukung pengembangan fitur-fitur baru ke depannya, Anda dapat memberikan apresiasi / traktiran kopi / donasi melalui:

[![Donate with PayPal](https://img.shields.io/badge/Donate-PayPal-00457C?style=for-the-badge&logo=paypal&logoColor=white)](https://www.paypal.com/paypalme/bgsprg)

* **PayPal Email**: `bgsprg@gmail.com`
* **Direct Link**: [paypal.me/bgsprg](https://www.paypal.com/paypalme/bgsprg)

Terima kasih banyak atas setiap dukungan, apresiasi, dan kebaikan Anda! Semoga berkah dan bermanfaat selalu. 🙏✨

---

## 📄 Lisensi

Proyek ini bersifat *open-source* dan dirilis di bawah lisensi [MIT License](LICENSE). Anda bebas memodifikasi dan mengembangkannya untuk keperluan pribadi maupun komersial.
