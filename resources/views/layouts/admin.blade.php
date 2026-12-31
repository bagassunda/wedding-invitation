<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Janjiarsa</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/janjiarsa-mark.svg') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/janjiarsa-logo.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <div class="brand on-dark">
                    @include('janjiarsa-logo')
                </div>
            </div>

            <nav class="sidebar-menu">
                <span class="menu-label">Menu Utama</span>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.events.index') }}" class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                    <span>💍</span>
                    <span>Acara & Klien</span>
                </a>
                <a href="{{ route('admin.orders.import') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <span>📥</span>
                    <span>Impor Pesanan</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <span>📈</span>
                    <span>Laporan Pendapatan</span>
                </a>
                <a href="{{ route('admin.guests.index') }}" class="nav-link {{ request()->routeIs('admin.guests.*') ? 'active' : '' }}">
                    <span>👥</span>
                    <span>Daftar Tamu</span>
                </a>
                <a href="{{ route('admin.wishes.index') }}" class="nav-link {{ request()->routeIs('admin.wishes.*') ? 'active' : '' }}">
                    <span>💌</span>
                    <span>Ucapan & Doa</span>
                </a>

                <span class="menu-label" style="margin-top: 1rem;">Alat Publik</span>
                <a href="{{ route('pricing') }}" target="_blank" class="nav-link">
                    <span>🏷️</span>
                    <span>Web Promosi & Paket Harga</span>
                </a>

                <span class="menu-label" style="margin-top: 1rem;">Konfigurasi</span>
                <a href="{{ route('admin.pricing.index') }}" class="nav-link {{ request()->routeIs('admin.pricing.*') ? 'active' : '' }}">
                    <span>🏷️</span>
                    <span>Paket Harga & Promo</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <span>💬</span>
                    <span>Testimoni Klien</span>
                </a>
                <a href="{{ route('admin.whatsapp-template.index') }}" class="nav-link {{ request()->routeIs('admin.whatsapp-template.*') ? 'active' : '' }}">
                    <span>📋</span>
                    <span>Template Pesan WA</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <span>⚙️</span>
                    <span>Pengaturan Acara</span>
                </a>
                <a href="{{ route('admin.password.edit') }}" class="nav-link {{ request()->routeIs('admin.password.*') ? 'active' : '' }}">
                    <span>🔐</span>
                    <span>Ganti Password</span>
                </a>
            </nav>

            <div class="sidebar-footer" style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="{{ url('/' . (isset($setting) && $setting->slug ? $setting->slug : (rescue(fn() => \App\Models\EventSetting::first()->slug ?? '', '', false)))) }}" target="_blank" class="btn-public-view">
                    <span>🌐</span>
                    <span>Lihat Halaman Undangan</span>
                </a>
                
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                    @csrf
                    <button type="submit" class="btn-public-view" style="background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: none; width: 100%; cursor: pointer;">
                        <span>🚪</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Header -->
            <header class="admin-header">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <button id="mobileToggle" class="mobile-toggle" aria-label="Toggle Menu">☰</button>
                    <div class="header-title">
                        <h1>@yield('page-title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="header-actions" style="display: flex; align-items: center; gap: 1.25rem;">
                    <span style="font-size: 0.85rem; color: #64748b; font-weight: 500;">
                        🗓️ {{ date('d M Y') }}
                    </span>

                    <a href="{{ route('admin.password.edit') }}" style="display: flex; align-items: center; gap: 0.75rem; padding-left: 1rem; border-left: 1px solid #e2e8f0; text-decoration: none; color: inherit;" title="Klik untuk Pengaturan Profil & Ganti Password">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div style="font-size: 0.85rem; line-height: 1.2;">
                            <strong style="color: #1e293b; display: block;">{{ auth()->user()->name ?? 'Administrator' }}</strong>
                            <span style="color: #64748b; font-size: 0.75rem;">{{ auth()->user()->email ?? 'admin@wedding.com' }}</span>
                        </div>
                    </a>
                </div>
            </header>

            <!-- Body Content -->
            <main class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success">
                        <span><strong>Sukses!</strong> {{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:1.1rem;color:#065f46;">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        <span><strong>Error!</strong> {{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:1.1rem;color:#991b1b;">&times;</button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- jQuery 3.7.1 & Admin JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>
