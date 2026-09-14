# 💍 Wedding Invitation System & Multi-Client Studio Generator

A modern, elegant, and interactive **Digital Wedding Invitation Web Platform** built with **Laravel 12 / 13** & **Tailwind CSS**. Featuring **Multi-Client / Multi-Event** management, a **Guest & WhatsApp Invitation Link Studio Generator (Single & Batch)**, **Live Real-time AJAX RSVP & Wishes/Guestbook**, and an **Integrated Admin Visual Studio Builder** for instant customization of themes, floating particle effects, background music, and photo galleries.

---

## 📑 Table of Contents
- [Core Features](#-core-features)
  - [1. Guest Invitation Experience (Public View)](#1-guest-invitation-experience-public-view)
  - [2. Guest & WhatsApp Link Studio Generator (Public Tool)](#2-guest--whatsapp-link-studio-generator-public-tool)
  - [3. Admin Dashboard & Visual Studio Builder](#3-admin-dashboard--visual-studio-builder)
- [System Requirements](#-system-requirements)
- [Installation & Setup Guide](#-installation--setup-guide)
  - [Step 1: Clone / Prepare the Project](#step-1-clone--prepare-the-project)
  - [Step 2: Install Dependencies (Composer & NPM)](#step-2-install-dependencies-composer--npm)
  - [Step 3: Configure Environment File (.env)](#step-3-configure-environment-file-env)
  - [Step 4: Configure Database](#step-4-configure-database)
    - [Option A: SQLite (Default & Fastest Zero-Config)](#option-a-sqlite-default--fastest-zero-config)
    - [Option B: MySQL / MariaDB (Laragon / XAMPP)](#option-b-mysql--mariadb-laragon--xampp)
    - [Option C: PostgreSQL](#option-c-postgresql)
  - [Step 5: Generate Application Key](#step-5-generate-application-key)
  - [Step 6: Run Database Migrations & Seeders](#step-6-run-database-migrations--seeders)
  - [Step 7: Start the Application Server](#step-7-start-the-application-server)
- [Default Admin Credentials](#-default-admin-credentials)
- [URL Routing & Navigation](#-url-routing--navigation)
- [Project Directory Structure](#-project-directory-structure)
- [Troubleshooting & FAQs](#-troubleshooting--faqs)
- [Support & Donations](#-support--donations)
- [License](#-license)

---

## ✨ Core Features

### 1. Guest Invitation Experience (Public View)
* **Automatic Guest Name Personalization**: Supports query parameter `?to=Guest+Name` to dynamically display personalized guest names on the cover and greeting cards.
* **Interactive Opening Cover & Auto-Play Audio**: Elegant envelope cover animation with an **"Open Invitation"** trigger that smoothly unlocks the content and begins background music playback.
* **17 Exclusive Color Themes**:
  * *Royal Gold*, *Midnight Royal*, *Sage Garden*, *Rose Quartz*, *Emerald Luxe*, *Ruby Velvet*, *Sapphire Starlight*, *Cherry Blossom*, *Lavender Dream*, *Peach Sunset*, *Sweet Magenta*, *Terracotta Chic*, *Forest Mist*, *Mocha Latte*, *Classic Ivory*, *Ocean Breeze*, *Monochrome Luxe*.
* **Background Customizer**:
  * Preset romantic floral damask SVG patterns.
  * Custom background photo upload support.
  * Flexible display styles (*Repeat Tile*, *Full Cover*, *Contain*) and opacity transparency slider (*5% – 100%*).
* **8 Floating Particle Effects**: *Falling Petals* (rose petals), *Stardust* (sparkles), *Fireflies*, *Hearts*, *Floating Bubbles*, *Snow Falling*, *Confetti*, or Disabled.
* **Bride & Groom Profiles**: Photos, full names, honorary titles, parents' names, family sibling order, and social media links.
* **Event Schedule & Countdown**: Details for Holy Matrimony / Akad Nikah and Reception, complete with **Live Countdown Timer** (Days, Hours, Minutes, Seconds), **Google Maps Directions**, and **Add to Calendar**.
* **Photo Gallery & Love Story**: Responsive photo gallery with romantic captions and interactive views.
* **Digital Envelope / Cashless Gifts**: Primary & secondary bank accounts with a **1-Click Copy Account Number** button and toast notifications.
* **Live RSVP & Wishes Guestbook via AJAX**:
  * Attendance confirmation form (*Attending* / *Declined*) with guest headcount (*pax*).
  * Real-time wish and prayer submission that displays immediately in the guestbook feed without refreshing the page.
* **Floating Music Player**: Floating controller to play, pause, and toggle the background wedding soundtrack at any time.

---

### 2. Guest & WhatsApp Link Studio Generator (Public Tool)
Access at `/generator` or `/generator/{event-slug}`:
* **Single Link Generator**: Create personalized invitation links for individual guests with WhatsApp numbers, guest groups, and pax counts.
* **Batch / Bulk Generator**:
  * Process dozens or hundreds of guests at once by pasting multi-line text or raw CSV input.
  * Supports uploading CSV / Excel guest lists.
  * Official **Download CSV Template** feature included.
* **1-Click Direct WhatsApp Share**: Directly opens WhatsApp (Web / Mobile) with the target phone number and a pre-formatted invitation message (bride & groom names, personalized link, and greetings).
* **1-Click Copy Link & WhatsApp Text**: Quick-action buttons to copy raw invitation URLs or formatted WhatsApp drafts to clipboard.
* **Export to CSV**: Download the full list of guests along with their generated invitation links into a CSV file.

---

### 3. Admin Dashboard & Visual Studio Builder
Access at `/admin` (Protected by authentication middleware):
* **Real-Time Analytics Dashboard**:
  * Summary metrics: Total Guests, Attending, Declined, Pending, and Total Attending Pax.
  * Total Wishes & Prayers received.
  * Filter statistics by individual client event or view a global overview.
* **Multi-Client Event Management (CRUD)**:
  * Create, edit, and delete multiple client wedding events with unique slugs (e.g., `/rizky-dinda`, `/john-jane`).
  * Strict data isolation for guests and wishes per event.
* **Guest Management (CRUD)**:
  * Add, edit, and delete guests.
  * Filter by event, category (*VIP, Family, Close Friends, Colleagues, Besties, General*), and RSVP status.
  * Instant search by guest name or phone number.
  * Quick RSVP status toggle directly from the table.
* **Wishes & Prayers Moderation**:
  * Filter wishes per event.
  * *Toggle Approval* to display or hide specific messages on the public invitation.
  * Delete inappropriate messages or spam.
* **Visual Studio Builder & Event Settings (`/admin/settings`)**:
  * Manage bride & groom details, event dates, venues, Quranic/quote verses, and digital envelope accounts.
  * Live theme and particle animation selector.
  * Upload cover photos, custom backgrounds, multiple gallery photos, and MP3 background audio files directly to `public/uploads/`.

---

## 🛠️ System Requirements

Ensure your environment meets the following requirements:

| Component | Recommended Minimum Version |
| :--- | :--- |
| **PHP** | `^8.2` or `^8.3` (PHP 8.3+ recommended) |
| **PHP Extensions** | `pdo`, `pdo_sqlite`, `pdo_mysql` / `pdo_pgsql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd` / `imagick` |
| **Composer** | `v2.x` |
| **Node.js & NPM** | Node.js `v18+` / `v20+` & NPM `v9+` *(Optional for frontend asset rebuilds)* |
| **Database** | **SQLite** (Default, zero configuration needed), **MySQL 5.7+ / 8.0+ / MariaDB**, or **PostgreSQL 13+** |
| **Web Server** | Laragon, XAMPP, Apache, Nginx, or PHP Built-in Server (`php artisan serve`) |

---

## 🚀 Installation & Setup Guide

Follow these steps sequentially to set up and run the application locally:

### Step 1: Clone / Prepare the Project
Open your terminal (PowerShell, Command Prompt, or Git Bash) and navigate to your web server root (e.g., `C:\laragon\www\`):
```bash
cd C:\laragon\www\wedding-invitation
```

---

### Step 2: Install Dependencies (Composer & NPM)
1. Install backend PHP dependencies via Composer:
   ```bash
   composer install
   ```
2. *(Optional)* Install frontend dependencies and build assets:
   ```bash
   npm install
   npm run build
   ```

---

### Step 3: Configure Environment File (`.env`)
Copy `.env.example` to create your `.env` file:

* **Windows PowerShell:**
  ```powershell
  Copy-Item .env.example .env
  ```
* **Linux / macOS / Git Bash:**
  ```bash
  cp .env.example .env
  ```

---

### Step 4: Configure Database

Choose one of the database options below:

#### Option A: SQLite (Default & Fastest Zero-Config)
SQLite requires no database server setup.
1. Verify the `.env` file contains:
   ```env
   DB_CONNECTION=sqlite
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=laravel
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```
2. Ensure the SQLite file exists in the `database/` folder:
   * **PowerShell:**
     ```powershell
     if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite }
     ```
   * **Linux / macOS / Git Bash:**
     ```bash
     touch database/database.sqlite
     ```

---

#### Option B: MySQL / MariaDB (Laragon / XAMPP)
1. Start the **MySQL** service in Laragon / XAMPP.
2. Create a new database named `wedding_invitation` (via HeidiSQL, phpMyAdmin, or MySQL CLI):
   ```sql
   CREATE DATABASE wedding_invitation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Update your `.env` configuration:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=wedding_invitation
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. *(Optional Manual SQL Dump Import)*:
   * You can import the pre-built schema from `database/wedding_invitation.sql` via phpMyAdmin or HeidiSQL.

---

#### Option C: PostgreSQL
1. Create a PostgreSQL database named `wedding_invitation`.
2. Update your `.env` configuration:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=wedding_invitation
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```
3. *(Optional Manual SQL Dump Import)*:
   * You can import `database/wedding_invitation_postgres.sql`.

---

### Step 5: Generate Application Key
Generate the unique application encryption key:
```bash
php artisan key:generate
```

---

### Step 6: Run Database Migrations & Seeders
Run database migrations along with initial sample seeders (sample client event, administrator account, mock guests, and sample wishes):
```bash
php artisan migrate:fresh --seed
```

> 💡 **Seeder Info:** This creates the default admin user, an active wedding event (*Pernikahan Rizky & Dinda* with slug `rizky-dinda`), 5 sample guests, and initial wishes.

---

### Step 7: Start the Application Server

Choose your preferred method to serve the application:

* **Method 1: Laravel Artisan Serve**:
  ```bash
  php artisan serve
  ```
  Access the app at: **`http://localhost:8000`**

* **Method 2: Laragon Virtual Host**:
  If using Laragon, the application is automatically accessible at: **`http://wedding-invitation.test`**

---

## 🔐 Default Admin Credentials

After running database seeders, log in to the administrative panel using:

| Resource | Value / URL | Notes |
| :--- | :--- | :--- |
| **Login URL** | `http://localhost:8000/login` | Administrator login portal |
| **Email** | `admin@wedding.com` | Default admin email |
| **Password** | `password` | Default admin password |

---

## 🧭 URL Routing & Navigation

| Route Path | Route Name | Description |
| :--- | :--- | :--- |
| `/` | `invitation.index` | Main wedding invitation page (first active client event). |
| `/{slug}` | `invitation.slug` | Specific wedding invitation by event slug (e.g., `/rizky-dinda`). |
| `/{slug}?to=John+Doe` | `invitation.slug` | Personalized wedding invitation for a specific guest. |
| `/generator` | `generator.index` | Public Guest Invitation & WhatsApp Link Studio Generator. |
| `/generator/{slug}` | `generator.index` | Guest Link Studio Generator scoped to a specific event. |
| `/login` | `login` | Administrator login page. |
| `/admin` | `admin.dashboard` | Admin analytics dashboard & guest attendance overview. |
| `/admin/events` | `admin.events.index` | Multi-client event management (CRUD). |
| `/admin/guests` | `admin.guests.index` | Guest list management, categories, and RSVP tracking. |
| `/admin/wishes` | `admin.wishes.index` | Wishes & prayers moderation (show/hide/delete). |
| `/admin/settings` | `admin.settings.index` | Visual Studio Builder for design, theme, and media configuration. |

---

## 📁 Project Directory Structure

```
wedding-invitation/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php   # Admin analytics & metrics
│   │   │   ├── EventController.php       # Multi-client event management
│   │   │   ├── GuestController.php       # Guest list management
│   │   │   ├── SettingController.php     # Studio builder & theme settings
│   │   │   └── WishController.php        # Wishes & prayers moderation
│   │   ├── Auth/
│   │   │   └── LoginController.php       # Admin authentication
│   │   ├── GuestGeneratorController.php  # Public guest link & batch generator
│   │   └── InvitationController.php      # Public wedding invitation controller
│   └── Models/
│       ├── EventSetting.php              # Event settings, theme & design model
│       ├── Guest.php                     # Guest model & WhatsApp helper links
│       ├── User.php                      # Admin user model
│       └── Wish.php                      # Guest wishes & prayers model
├── database/
│   ├── migrations/                       # Database schema migrations
│   ├── seeders/DatabaseSeeder.php        # Seeders for admin, events, guests & wishes
│   ├── wedding_invitation.sql            # MySQL/MariaDB ready-to-import dump
│   └── wedding_invitation_postgres.sql   # PostgreSQL ready-to-import dump
├── public/
│   ├── css/admin.css                     # Custom stylesheet for admin panel
│   ├── js/admin.js                       # Interactive JS for admin panel
│   └── uploads/                          # Media uploads storage directory
│       ├── backgrounds/                  # Custom uploaded backgrounds
│       ├── covers/                       # Opening cover images
│       ├── gallery/                      # Pre-wedding photo gallery
│       └── music/                        # Background wedding audio files (MP3)
├── resources/
│   └── views/
│       ├── admin/                        # Admin panel Blade views
│       ├── auth/login.blade.php          # Admin login Blade view
│       ├── generator/index.blade.php     # Guest link generator Blade view
│       ├── layouts/admin.blade.php       # Admin master layout
│       └── welcome.blade.php             # Main aesthetic wedding invitation view
├── routes/
│   └── web.php                           # Application web routes
├── .env.example                          # Environment configuration template
├── composer.json                         # PHP package dependencies
└── package.json                          # Frontend package dependencies & Vite
```

---

## ❓ Troubleshooting & FAQs

### 1. Uploaded Images or Audio Files Not Appearing / 404 Error
* The application includes built-in fallback routing for `/uploads/` and `/storage/`.
* Ensure that the `public/uploads/` directory has proper read and write permissions:
  * On Linux/macOS: `chmod -R 775 public/uploads storage`
  * On Windows: Ensure folders are not set to *Read-Only*.

### 2. File Upload Exceeds Size Limit (*Max Upload Size*)
If uploading large MP3 tracks or high-resolution gallery photos fails, adjust your `php.ini` directives:
```ini
upload_max_filesize = 25M
post_max_size = 30M
memory_limit = 256M
```
After saving `php.ini`, restart your web server (Laragon / Apache / Nginx / PHP service).

### 3. Resetting Database to Factory Defaults
To wipe all tables and re-populate with fresh initial sample data:
```bash
php artisan migrate:fresh --seed
```

### 4. Clearing Application Configuration & Cache
If changes to `.env` or routes are not reflecting immediately:
```bash
php artisan optimize:clear
```

---

## 💖 Support & Donations

If you find this project helpful, valuable for your workflow, or would like to support continuous improvements and new features, feel free to show some love or buy a coffee via:

[![Donate with PayPal](https://img.shields.io/badge/Donate-PayPal-00457C?style=for-the-badge&logo=paypal&logoColor=white)](https://www.paypal.com/paypalme/bgsprg)

* **PayPal Email**: `bgsprg@gmail.com`
* **Direct Link**: [paypal.me/bgsprg](https://www.paypal.com/paypalme/bgsprg)

Thank you very much for your generosity and support! 🙏✨

---

## 📄 License

This project is open-source software licensed under the [MIT License](LICENSE). You are free to modify, distribute, and use it for personal or commercial projects.
