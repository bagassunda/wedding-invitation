# 💍 Wedding Invitation System & Multi-Client Studio Generator

A modern, luxury, and interactive **Digital Wedding Invitation Web Platform** built with **Laravel 12 / 13** & **Tailwind CSS**. Featuring **Multi-Client / Multi-Event** management, a **Guest & WhatsApp Invitation Link Studio Generator (Single & Batch)**, **Live Real-time AJAX RSVP & Wishes/Guestbook**, **YouTube & MP3 Background Audio Player**, **Multi-Bank Digital Envelope & Physical Gift Delivery**, **Auto-Delete & Expiration Lifecycle Management (3 Months / Custom)**, and an **Integrated Admin Visual Studio Builder** with **Account Security & Password Management**.

---

## 📑 Table of Contents
- [Core Features](#-core-features)
  - [1. Guest Invitation Experience (Public View)](#1-guest-invitation-experience-public-view)
  - [2. Multi-Bank Digital Envelope & Physical Gift Delivery](#2-multi-bank-digital-envelope--physical-gift-delivery)
  - [3. YouTube & MP3 Background Audio Engine](#3-youtube--mp3-background-audio-engine)
  - [4. Auto-Delete, Expiry & Lifecycle Management (3 Months)](#4-auto-delete-expiry--lifecycle-management-3-months)
  - [5. Guest & WhatsApp Link Studio Generator (Public Tool)](#5-guest--whatsapp-link-studio-generator-public-tool)
  - [6. Promotional & Database-Driven Pricing Landing Page (`/pricing`)](#6-promotional--database-driven-pricing-landing-page-pricing)
  - [7. Admin Dashboard, Visual Studio Builder & Security](#7-admin-dashboard-visual-studio-builder--security)
- [System Requirements](#-system-requirements)
- [Installation & Setup Guide](#-installation--setup-guide)
  - [Step 1: Clone / Prepare the Project](#step-1-clone--prepare-the-project)
  - [Step 2: Install Dependencies (Composer & NPM)](#step-2-install-dependencies-composer--npm)
  - [Step 3: Configure Environment File (.env)](#step-3-configure-environment-file-env)
  - [Step 4: Configure Database (SQLite / MySQL / PostgreSQL)](#step-4-configure-database)
  - [Step 5: Generate Application Key](#step-5-generate-application-key)
  - [Step 6: Run Database Migrations & Seeders](#step-6-run-database-migrations--seeders)
  - [Step 7: Start the Application Server](#step-7-start-the-application-server)
- [Default Admin Credentials](#-default-admin-credentials)
- [Scheduled Tasks & Cron Job (Auto-Delete)](#-scheduled-tasks--cron-job-auto-delete)
- [URL Routing & Navigation](#-url-routing--navigation)
- [Project Directory Structure](#-project-directory-structure)
- [Troubleshooting & FAQs](#-troubleshooting--faqs)
- [Support & Donations](#-support--donations)
- [License](#-license)

---

## ✨ Core Features

### 1. Guest Invitation Experience (Public View)
* **Automatic Guest Name Personalization**: Supports query parameter `?to=Guest+Name` to dynamically display personalized guest names on the opening cover and RSVP form.
* **Interactive Envelope Opening & Auto-Play Audio**: Elegant envelope cover animation with an **"Open Invitation" (💌 Buka Undangan)** trigger that smoothly unlocks the content and begins background music playback.
* **Wedding-Invitation Luxury UI & Desktop Ambient Framing**:
  * Centered mobile invitation canvas (`max-w-[450px]`) on desktop with dark ambient backdrop and floral corner filigrees.
  * Fullscreen opening cover with romantic typography (`Great Vibes`, `Cinzel`, `Plus Jakarta Sans`), guest greeting badge, and smooth envelope reveal animation.
  * **Rotating Vinyl Disc Music Player**: Realistic turntable vinyl disc that spins during playback and supports YouTube IFrame API, MP3, and WebAudio synth fallback.
  * **Love Story Timeline**: 4-phase romantic journey (*Pertama Bertemu*, *Menjalin Komitmen*, *Hari Lamaran*, *Menuju Pelaminan*).
* **22 Exclusive Themes across 3 Tiered Editions**:
  * 💎 **Platinum Sultan VIP**: *Platinum Diamond VIP*, *Obsidian Gold Sultan VIP*, *Imperial Amethyst VIP*, *Grand Palace Baroque VIP*.
  * 👑 **Gold Royal Luxury**: *Royal Gold*, *Midnight Royal*, *Emerald Grandeur*, *Ruby Velvet*, *Sapphire Starlight*, *Rose Velvet*, *Cherry Blossom*, *Lavender Dream*, *Peach Sunset*, *Sweet Magenta*, *Deep Forest*.
  * 🥈 **Silver & Minimalist**: *Silver Monochrome Luxury*, *Pure Minimalist Ivory*, *Botanical Sage*, *Ocean Pearl Azure*, *Vintage Mocha Latte*, *Rustic Terracotta*, *Monochrome Noir*.
* **Background Customizer**:
  * Preset romantic floral damask SVG patterns.
  * Custom background photo upload support.
  * Flexible display styles (*Repeat Tile*, *Full Cover*, *Contain*) and opacity transparency slider (*5% – 100%*).
* **8 Floating Particle Effects**: *Falling Petals* (sakura rose petals), *Stardust* (sparkles), *Fireflies*, *Hearts*, *Floating Bubbles*, *Snow Falling*, *Luxury Confetti*, or Disabled.
* **Bride & Groom Profiles**: Photos, full names, honorary titles, parents' names, family sibling order, and social media links.
* **Event Schedule & Countdown**: Details for Holy Matrimony / Akad Nikah and Reception, complete with **Live Countdown Timer** (Days, Hours, Minutes, Seconds), **Google Maps Directions**, and **Add to Calendar (.ics)**.
* **Photo Gallery Lightbox & Love Story**: Responsive photo gallery with romantic captions, touch/swipe gestures on mobile, and keyboard navigation.
* **Live RSVP & Wishes Guestbook via AJAX**:
  * Attendance confirmation form (*Attending* / *Declined*) with guest headcount (*pax*).
  * Real-time wish and prayer submission that displays immediately in the guestbook feed without refreshing the page.

---

### 2. Multi-Bank Digital Envelope & Physical Gift Delivery
* **Multiple Bank & E-Wallet Accounts**:
  * Clients can add multiple bank accounts and e-wallets (BCA, Mandiri, BRI, BNI, BSI, Bank Jago, SeaBank, QRIS, DANA, GoPay, ShopeePay, OVO).
  * Each card features bank branding, account number, account holder name, and a **1-Click Copy Account Number** button with toast notification.
* **Physical Gift Delivery Card (Kirim Kado Fisik)**:
  * Dedicated section for guests wishing to send physical wedding parcels/gifts.
  * Displays recipient name, phone number, complete delivery address, and shipping notes.
  * **1-Click Copy Address** button for easy delivery checkout in courier apps.

---

### 3. YouTube & MP3 Background Audio Engine
* **Direct YouTube Audio Support**:
  * Accepts any standard YouTube link (`https://www.youtube.com/watch?v=...`, `https://youtu.be/...`, YouTube Shorts, or 11-character video ID).
  * Bypasses modern browser autoplay restrictions naturally through the guest's **"💌 Buka Undangan"** click gesture.
  * Plays smoothly via hidden YouTube IFrame API in the background.
* **Synchronized Floating Music Controller**:
  * Floating vinyl record disc button on the top-right corner.
  * Rotates gracefully during playback; tap to Pause ⏸️ or Resume 🎶.
* **Auto-Loop & Fallback Synth Engine**:
  * Audio loops automatically when the track ends.
  * If a YouTube video is restricted or offline, the system automatically falls back to a harmonious WebAudio synth chime melody.
* **1-Click Wedding Music Presets**:
  * 🎹 *Kahitna - Janji Suci (Piano Instrumental)*
  * 🎻 *Christina Perri - A Thousand Years (Cello & Piano Cover)*
  * 🎼 *Yiruma - River Flows In You (Romantic Piano)*
  * 👰 *Johann Pachelbel - Canon in D (Royal Classic)*
  * 🎷 *Payung Teduh - Akad (Jazz Acoustic Cover)*
  * 🌿 *Ed Sheeran - Perfect (Violin & Piano Cover)*
* **Custom MP3 / WAV Upload**: Direct file upload to `public/uploads/music`.

---

### 4. Auto-Delete, Expiry & Lifecycle Management (3 Months)
* **Custom Active Duration**: Set invitation active periods to **1 Month**, **3 Months (Default Standard)**, **6 Months**, **12 Months**, or a custom expiration date.
* **Configurable Expiry Action Modes**:
  1. `deactivate` *(Recommended)*: Automatically closes the invitation and displays an aesthetic **"Masa Aktif Telah Berakhir"** notice page (`expired.blade.php`). Guest and wish archives remain safe in the admin panel.
  2. `delete`: Automatically purges the client event, guest list, wishes, and photo records from the database once expired (with single-event safety protection).
  3. `disabled`: Invitation remains active permanently.
* **Aesthetic Expired Notice Page (`expired.blade.php`)**:
  * Luxury glassmorphism design thanking guests for their prayers and presence, displaying event and closing dates.
  * Disables further RSVP and wish submissions.
* **Admin Live Test Lab (🧪 Laboratorium Pengujian Instan)**:
  * **⚡ Set Expired (Kemarin)**: Instantly backdates the expiry date to yesterday to preview the expired page in real-time.
  * **🔄 Reset Masa Aktif (+3 Bulan)**: Restores the invitation to +3 months from the wedding date and reactivates it online.
  * **🧹 Jalankan Pembersihan Sekarang**: Manually triggers the cleanup cron directly from the admin UI.
* **Artisan CLI Command**:
  ```bash
  php artisan events:cleanup
  ```

---

### 5. Guest & WhatsApp Link Studio Generator (Public Tool)
Access at `/generator` or `/generator/{event-slug}`:
* **Single Link Generator**: Create personalized invitation links for individual guests with WhatsApp numbers, guest groups, and pax counts.
* **Batch / Bulk Generator**:
  * Process dozens or hundreds of guests at once by pasting multi-line text or raw CSV input.
  * Supports uploading CSV / Excel guest lists with an official **Download CSV Template** feature.
* **1-Click Direct WhatsApp Share**: Directly opens WhatsApp (Web / Mobile) with the target phone number and a pre-formatted invitation message.
* **1-Click Copy Link & WhatsApp Text**: Quick-action buttons to copy raw invitation URLs or formatted WhatsApp drafts to clipboard.
* **Export to CSV**: Download the full list of guests along with their generated invitation links into a CSV file.

---

### 6. Promotional & Database-Driven Pricing Landing Page (`/pricing`)
Access at `/pricing` (with aliases: `/harga`, `/promo`, `/paket`):
* **100% Dynamic Database-Driven Architecture**:
  * All packages (*Silver*, *Gold Royal*, *Platinum Sultan VIP*, custom packages), prices, discount strikethrough prices, feature lists, promo banner ribbons, testimonials, and FAQs are loaded directly from the database (`pricing_packages`, `promo_settings`, & `testimonials`).
* **Dynamic "Pasangan Berbahagia" Metric**:
  * Calculates and displays the live count of happy couples based on events and client orders in the database.
* **Client Review Submission Form & Public Moderation Flow**:
  * Interactive modal on `/pricing` allowing married couples to submit star ratings, stories, and reviews.
  * Reviews are safely saved as pending moderation until reviewed and approved by the admin.
* **Standardized WhatsApp Onboarding Order Form**:
  * Pre-formatted questionnaire covering all event parameters (names, parents, akad, reception, maps, song link, bank accounts, gift address).
  * Direct 1-click clipboard copy modal for clients and WhatsApp redirect.
* **Direct 1-Click WhatsApp Order Automation**:
  * Each package dynamically constructs a pre-filled WhatsApp order URL with package name and price sent directly to the configured admin WhatsApp number.
* **Modern Luxury Design**:
  * Dark mesh ambient glow backdrops, 22 theme preview cards across 3 editions, step-by-step ordering guides, customer testimonials, and expandable interactive FAQ accordions.
* **Full Admin Management Panel (`/{ADMIN_PATH}/pricing`)**:
  * Create, edit, reorder, toggle visibility, mark as "Paling Populer ⭐ Best Seller", and delete pricing packages.
  * Update admin WhatsApp order destination number and promotional banner text dynamically.

---

### 7. Admin Dashboard, Visual Studio Builder & Security
Access at `/{ADMIN_PATH}` (Protected by authentication middleware):
* **Real-Time Analytics Dashboard**:
  * Metrics: Total Guests, Attending, Declined, Pending, Total Attending Pax, and Wishes received.
  * Filter statistics by individual client event or global summary.
* **Multi-Client Event Management (CRUD)**:
  * Create, edit, and delete multiple client wedding events with unique slugs (e.g., `/rizky-dinda`, `/john-jane`).
  * Strict data isolation for guests and wishes per event.
* **Client Testimonials Moderation Panel (`/{ADMIN_PATH}/testimonials`)**:
  * Summary metrics (*Total Reviews, Approved, Pending Moderation, Featured*).
  * 1-Click Toggle Approval (Show/Hide on public landing page) and Toggle Featured highlight status.
  * Manual review entry, inline edit modal, search and delete capabilities.
* **WhatsApp Order Message Template Manager (`/{ADMIN_PATH}/whatsapp-template`)**:
  * Customizable master WhatsApp onboarding form template matching the Admin Event Builder fields.
  * Live WhatsApp chat bubble preview with 1-click clipboard copy and reset to system default button.
* **Pricing & Promo Management (`/{ADMIN_PATH}/pricing`)**:
  * Control package items, prices, active duration, features, and marketing copy.
* **Guest Management (CRUD)**:
  * Filter by event, category (*VIP, Family, Close Friends, Colleagues, Besties, General*), and RSVP status.
  * Instant search by guest name or phone number.
* **Wishes & Prayers Moderation**:
  * *Toggle Approval* to display or hide specific messages on the public invitation; delete spam.
* **Visual Studio Builder (`/{ADMIN_PATH}/settings`)**:
  * Tabbed layout: *👰 Mempelai & Cover*, *📅 Waktu & Tempat*, *📸 Galeri Foto*, *📖 Kutipan & Amplop*, *🎨 Tema, Efek & Musik*, *⏳ Masa Aktif & Auto-Delete*.
* **Account Security & Change Password (`/{ADMIN_PATH}/password`)**:
  * Secure administrator password update with current password validation, new password confirmation, and real-time password strength meter.
  * Update admin name and login email.

---

## 🛠️ System Requirements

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

### Step 1: Clone / Prepare the Project
Open your terminal (PowerShell, Command Prompt, or Git Bash) and navigate to your web server root:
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
2. Create a database named `wedding_invitation`:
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

---

### Step 5: Generate Application Key
```bash
php artisan key:generate
```

---

### Step 6: Run Database Migrations & Seeders
Run database migrations along with initial sample seeders:
```bash
php artisan migrate --seed
```

For a new installation, run `php artisan admin:create` and enter the administrator email and password when prompted. Existing accounts are unchanged.

---

### Step 7: Start the Application Server

* **Method 1: Laravel Artisan Serve**:
  ```bash
  php artisan serve
  ```
  Access the app at: **`http://localhost:8000`**

* **Method 2: Laragon Virtual Host**:
  If using Laragon, the application is automatically accessible at: **`http://wedding-invitation.test`**

---

## Administrator access

| Resource | Value / URL | Notes |
| :--- | :--- | :--- |
| **Login URL** | `http://localhost:8000/{ADMIN_PATH}/login` | Replace `{ADMIN_PATH}` with the unique segment configured in `.env`. |
| **Account** | `php artisan admin:create` | The installer does not create a default login. |


---

## ⏰ Scheduled Tasks & Cron Job (Auto-Delete)

To automate the checking and deactivation/purging of expired invitations (e.g. after 3 months), add the Laravel scheduler or the direct cleanup command to your server's Cron Job:

### Option 1: Standard Laravel Scheduler (Recommended)
Add this entry to your server crontab (`crontab -e`):
```cron
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Option 2: Direct Daily Cleanup Command
Run every night at midnight (00:00):
```cron
0 0 * * * cd /path-to-your-project && php artisan events:cleanup >> /dev/null 2>&1
```

---

## 🧭 URL Routing & Navigation

| Route Path | Route Name | Description |
| :--- | :--- | :--- |
| `/` | `invitation.index` | Main wedding invitation page (first active client event). |
| `/{slug}` | `invitation.slug` | Specific wedding invitation by event slug (e.g., `/rizky-dinda`). |
| `/{slug}?to=Guest+Name` | `invitation.slug` | Personalized wedding invitation for a specific guest. |
| `/pricing` | `pricing` | Landing Page Promosi, Pricelist & Paket Harga Undangan Digital (Aliased: `/harga`, `/promo`, `/paket`). |
| `/generator` | `generator.index` | Public Guest Invitation & WhatsApp Link Studio Generator. |
| `/generator/{slug}` | `generator.index` | Guest Link Studio Generator scoped to a specific event. |
| `/{ADMIN_PATH}/login` | `login` | Administrator login page. |
| `/{ADMIN_PATH}` | `admin.dashboard` | Admin analytics dashboard & guest attendance overview. |
| `/{ADMIN_PATH}/events` | `admin.events.index` | Multi-client event management (CRUD). |
| `/{ADMIN_PATH}/pricing` | `admin.pricing.index` | Pricing packages & promotional landing page manager (CRUD). |
| `/{ADMIN_PATH}/guests` | `admin.guests.index` | Guest list management, categories, and RSVP tracking. |
| `/{ADMIN_PATH}/wishes` | `admin.wishes.index` | Wishes & prayers moderation (show/hide/delete). |
| `/{ADMIN_PATH}/settings` | `admin.settings.index` | Visual Studio Builder for design, theme, and media configuration. |
| `/{ADMIN_PATH}/password` | `admin.password.edit` | Admin account security, change password, and profile settings. |

---

## 📁 Project Directory Structure

```
wedding-invitation/
├── app/
│   ├── Console/Commands/
│   │   └── CleanupExpiredEvents.php      # Auto-delete & expiry scheduler command
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php   # Admin analytics & metrics
│   │   │   ├── EventController.php       # Multi-client event management
│   │   │   ├── GuestController.php       # Guest list management
│   │   │   ├── PasswordController.php    # Admin change password & profile settings
│   │   │   ├── SettingController.php     # Studio builder & theme settings
│   │   │   └── WishController.php        # Wishes & prayers moderation
│   │   ├── Auth/
│   │   │   └── LoginController.php       # Admin authentication
│   │   ├── GuestGeneratorController.php  # Public guest link & batch generator
│   │   └── InvitationController.php      # Public wedding invitation controller
│   └── Models/
│       ├── EventSetting.php              # Event settings, theme, expiry & music model
│       ├── Guest.php                     # Guest model & WhatsApp helper links
│       ├── User.php                      # Admin user model
│       └── Wish.php                      # Guest wishes & prayers model
├── database/
│   ├── migrations/                       # Database schema migrations
│   ├── seeders/DatabaseSeeder.php        # Seeders for admin, events, guests & wishes
│   ├── wedding_invitation_postgres.mysql # MySQL/MariaDB ready-to-import dump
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
│       ├── admin/
│       │   ├── auth/password.blade.php   # Admin change password & profile view
│       │   ├── dashboard.blade.php       # Admin dashboard view
│       │   ├── events/                   # Multi-client events views
│       │   ├── guests/                   # Guests management views
│       │   ├── settings/index.blade.php  # Visual Studio Builder view
│       │   └── wishes/                   # Wishes moderation views
│       ├── auth/login.blade.php          # Admin login Blade view
│       ├── generator/index.blade.php     # Guest link generator Blade view
│       ├── layouts/admin.blade.php       # Admin master layout
│       ├── expired.blade.php             # Aesthetic expired invitation notice view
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

### 3. Background Music Autoplay on Mobile Browsers
Mobile browsers strictly enforce autoplay policies. Background music (both YouTube and MP3) is designed to trigger seamlessly upon the guest's interaction with the **"💌 Buka Undangan"** button on the cover.

### 4. Resetting Database to Factory Defaults
To wipe all tables and re-populate with fresh initial sample data:
```bash
php artisan migrate:fresh --seed
```

### 5. Clearing Application Configuration & Cache
If changes to `.env` or routes are not reflecting immediately:
```bash
php artisan optimize:clear
```

---

## 💖 Support & Donations

If you find this project helpful, valuable for your workflow, or would like to support continuous improvements and new features, feel free to show some love or buy a coffee via:

[![Donate with PayPal](https://img.shields.io/badge/Donate-PayPal-00457C?style=for-the-badge&logo=paypal&logoColor=white)](https://www.paypal.com/paypalme/bgsprg)

* **PayPal Email**: `bgsprg@gmail.com`

Thank you very much for your generosity and support! 🙏✨

---

## 📄 License

This project is open-source software licensed under the [MIT License](LICENSE). You are free to modify, distribute, and use it for personal or commercial projects.
