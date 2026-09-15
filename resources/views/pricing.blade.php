<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Harga & Promo Undangan Pernikahan Digital | The Wedding Invitation</title>
    <meta name="description" content="Pilihan paket harga undangan pernikahan digital website terlengkap, mewah, dan elegan. Dilengkapi musik YouTube, 22 tema eksklusif (Silver, Gold & Platinum VIP), multi-rekening amplop digital, dan generator link WhatsApp tanpa batas.">
    
    <!-- Open Graph / SEO -->
    <meta property="og:title" content="Paket Harga & Promo Undangan Pernikahan Digital">
    <meta property="og:description" content="Undangan pernikahan digital mewah dengan 22 pilihan tema eksklusif (Silver, Gold, Platinum VIP), musik YouTube, multi-rekening, dan kirim WhatsApp otomatis.">
    <meta property="og:type" content="website">

    <!-- Google Fonts: Editorial Serif & Contemporary Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Great+Vibes&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            dark: '#0c0d12',
                            darker: '#07080b',
                            card: '#12141c',
                            border: 'rgba(255, 255, 255, 0.08)',
                            primary: '#ffffff',
                            slate: '#64748b',
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', '"Cormorant Garamond"', 'Georgia', 'serif'],
                        editorial: ['"Playfair Display"', '"Cormorant Garamond"', 'Georgia', 'serif'],
                        cormorant: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        script: ['"Great Vibes"', 'cursive'],
                    }
                }
            }
        }
    </script>

    <!-- Early Theme Initializer to Prevent Flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('pricing_theme') || 'dark';
            if (savedTheme === 'light') {
                document.documentElement.classList.add('theme-light');
            } else {
                document.documentElement.classList.remove('theme-light');
            }
        })();
    </script>

    <!-- Master Stylesheet (Modular SCSS Source: resources/scss/style.scss) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="antialiased selection:bg-white selection:text-slate-950 bg-[#07080b] text-slate-100 transition-colors duration-300">

    @php
        $demoSlug = $defaultEvent->slug ?? 'rizky-dinda';
        $demoUrl = url('/' . $demoSlug);
        $generatorUrl = url('/generator/' . $demoSlug);
        $adminPhone = $promoSettings->whatsapp_number ?? '6281234567890';
    @endphp

    <!-- ================= MODERN NAVIGATION ================= -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-[#0a0b0f]/80 backdrop-blur-xl border-b border-white/[0.06] transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Identity -->
            <a href="{{ url('/pricing') }}" class="flex items-center gap-3.5 group">
                <div class="brand-logo-box w-10 h-10 rounded-xl bg-white/[0.08] border border-white/20 flex items-center justify-center text-white shadow-sm transition-transform duration-300 group-hover:scale-105">
                    <span class="font-cormorant text-xl font-bold tracking-tight">W</span>
                </div>
                <div>
                    <span class="font-editorial brand-name text-lg font-semibold tracking-wide text-white block leading-tight">The Wedding</span>
                    <span class="brand-sub text-[10px] tracking-[0.2em] uppercase text-slate-400 font-medium block">Digital Invitation</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-[13px] font-medium text-slate-300/90">
                <a href="#fitur" class="hover:text-white transition-colors">Fitur</a>
                <a href="#tema" class="hover:text-white transition-colors">22 Tema Pilihan</a>
                <a href="#pricing" class="hover:text-white transition-colors font-semibold text-slate-100">Paket Harga</a>
                <a href="#cara-pesan" class="hover:text-white transition-colors">Cara Pesan</a>
                <a href="#testimonials" class="hover:text-white transition-colors">Ulasan</a>
                <a href="#faq" class="hover:text-white transition-colors">FAQ</a>
            </nav>

            <!-- Quick Action CTA & Theme Toggle -->
            <div class="flex items-center gap-2.5">
                <!-- Dark / Light Mode Switcher -->
                <button 
                    type="button" 
                    id="themeToggleBtn" 
                    onclick="togglePricingTheme()" 
                    class="theme-toggle-btn px-3 py-2 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 text-xs font-medium text-slate-200 transition flex items-center gap-1.5" 
                    title="Ganti Mode Gelap / Terang"
                >
                    <span id="themeToggleIcon" class="text-sm">🌙</span>
                    <span id="themeToggleText" class="hidden sm:inline text-xs font-semibold">Mode Gelap</span>
                </button>

                <a href="{{ $demoUrl }}" target="_blank" class="live-demo-nav-btn hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 text-xs font-medium text-slate-200 transition">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Live Demo</span>
                </a>
                <a href="#pricing" class="btn-primary-action px-4 sm:px-5 py-2 rounded-xl text-xs tracking-wider uppercase inline-flex items-center gap-2">
                    <span>Pilih Paket</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- ================= CANVAS ATMOSPHERIC BACKGROUND SYSTEM ================= -->
    <div class="pricing-canvas-wrap overflow-hidden">
        <div class="bg-canvas-pattern"></div>
        <div class="bg-canvas-grid-lines"></div>

        <!-- ================= HERO SECTION ================= -->
        <section class="pt-32 pb-20 md:pt-40 md:pb-28 relative overflow-hidden pricing-section-base">
            <!-- Background Editorial Watermark -->
            <div class="editorial-bg-watermark top-16 left-1/2 -translate-x-1/2 opacity-35">ATELIER</div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                    
                    <!-- Left Column: Copywriting -->
                    <div class="lg:col-span-7 text-center lg:text-left">
                        <!-- Bespoke Section Tag Pill -->
                        <div class="section-tag-pill mb-6">
                            <span>✨</span>
                            <span>{{ $promoSettings->promo_banner_text ?? 'Penawaran Spesial Bulan Ini — Diskon Hingga 50%' }}</span>
                        </div>

                        <!-- Headline with Editorial Typography -->
                        <h1 class="font-editorial text-3xl sm:text-5xl lg:text-6xl font-semibold text-white leading-[1.15] mb-6">
                            {{ $promoSettings->hero_headline ?? 'Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim' }}
                        </h1>

                        <!-- Subtitle -->
                        <p class="text-sm sm:text-base text-slate-300/80 font-normal max-w-xl mx-auto lg:mx-0 mb-8 leading-relaxed">
                            {{ $promoSettings->hero_subtitle ?? 'Bagikan momen sakral pernikahan Anda dengan website undangan modern. Dilengkapi musik latar YouTube, 22 pilihan tema estetis, amplop digital multi-rekening, kirim kado fisik, dan generator link WhatsApp otomatis tanpa batas tamu.' }}
                        </p>

                        <!-- Trust Metrics -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-8 border-t border-white/[0.08]">
                            <div>
                                <div class="font-editorial text-2xl font-bold text-white">{{ number_format($happyCouplesCount ?? 500) }}+</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Pasangan Pengantin</div>
                            </div>
                            <div>
                                <div class="font-editorial text-2xl font-bold text-white">22 Tema</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Visual Eksklusif</div>
                            </div>
                            <div>
                                <div class="font-editorial text-2xl font-bold text-white">100%</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Responsif Smartphone</div>
                            </div>
                            <div>
                                <div class="font-editorial text-2xl font-bold text-white">1x24 Jam</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Proses Cepat &amp; Rapi</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Interactive Phone Preview Mockup -->
                    <div class="lg:col-span-5 flex justify-center relative">
                        <!-- Phone Frame -->
                        <div class="phone-mockup-frame w-[280px] sm:w-[320px] rounded-[40px] p-3 shadow-2xl relative z-10 animate-float-subtle">
                            <!-- Dynamic Island -->
                            <div class="w-24 h-4 bg-stone-950 rounded-full mx-auto mb-2 flex items-center justify-center">
                                <div class="w-2.5 h-2.5 rounded-full bg-stone-900 border border-stone-800 mr-2"></div>
                                <div class="w-8 h-1 rounded-full bg-stone-800"></div>
                            </div>

                            <!-- Inner Screen Content Mockup -->
                            <div class="phone-mockup-screen rounded-[30px] overflow-hidden p-5 text-center relative">
                                <!-- Monogram & Header -->
                                <div class="phone-screen-tag text-[10px] tracking-[0.25em] uppercase mb-1 font-medium">The Wedding Celebration</div>
                                <div class="phone-screen-title font-script text-3xl my-1">Rizky &amp; Dinda</div>
                                <p class="phone-screen-date text-[10px] mb-4">Minggu, 20 Oktober 2026</p>

                                <!-- Mini Countdown Box -->
                                <div class="phone-countdown-box grid grid-cols-4 gap-1.5 p-2 rounded-xl mb-4 text-[10px]">
                                    <div><span class="phone-cd-number font-bold block text-xs">120</span><span class="phone-cd-label text-[8px]">Hari</span></div>
                                    <div><span class="phone-cd-number font-bold block text-xs">14</span><span class="phone-cd-label text-[8px]">Jam</span></div>
                                    <div><span class="phone-cd-number font-bold block text-xs">35</span><span class="phone-cd-label text-[8px]">Menit</span></div>
                                    <div><span class="phone-cd-number font-bold block text-xs">50</span><span class="phone-cd-label text-[8px]">Detik</span></div>
                                </div>

                                <!-- Mini Interactive Features Pill -->
                                <div class="space-y-2 mb-4 text-left">
                                    <div class="phone-feature-pill flex items-center gap-2 p-2 rounded-lg text-[11px]">
                                        <span>🎵</span>
                                        <span class="phone-feat-text truncate">Musik Latar YouTube Otomatis</span>
                                    </div>
                                    <div class="phone-feature-pill flex items-center gap-2 p-2 rounded-lg text-[11px]">
                                        <span class="text-emerald-400">💳</span>
                                        <span class="phone-feat-text truncate">Amplop Digital &amp; QRIS / Bank</span>
                                    </div>
                                    <div class="phone-feature-pill flex items-center gap-2 p-2 rounded-lg text-[11px]">
                                        <span class="text-sky-400">📍</span>
                                        <span class="phone-feat-text truncate">Peta Navigasi Google Maps</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Hairline Section Divider -->
        <div class="section-hairline-divider"></div>

        <!-- ================= FITUR UNGGULAN (BENTO GRID MODERN) ================= -->
        <section id="fitur" class="py-24 relative pricing-section-alt overflow-hidden">
            <!-- Background Editorial Watermark -->
            <div class="editorial-bg-watermark -top-8 -right-12 opacity-25">CRAFT</div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="section-tag-pill mb-3">Segala Keunggulan</span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-white mb-4">Fitur Lengkap &amp; Teruji</h2>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Dirancang dengan teliti agar setiap tamu merasakan kemewahan dan kemudahan saat mengakses undangan pernikahan Anda.
                    </p>
                </div>

            <!-- Bento Grid of Features -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $featuresShowcase = $promoSettings->features_showcase ?? [];
                @endphp

                @foreach($featuresShowcase as $ft)
                    <div class="luxury-card rounded-2xl p-6 flex flex-col justify-between group">
                        <div>
                            <div class="feature-icon-box w-11 h-11 rounded-xl flex items-center justify-center text-lg mb-5 transition-transform group-hover:scale-110">
                                <i class="{{ $ft['icon'] ?? 'fa-solid fa-star' }}"></i>
                            </div>
                            <h3 class="text-base font-semibold text-white mb-2 tracking-wide">{{ $ft['title'] ?? '' }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                {{ $ft['desc'] ?? '' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Hairline Section Divider -->
    <div class="section-hairline-divider"></div>

    <!-- ================= PAKET HARGA & PRICELIST ================= -->
    <section id="pricing" class="py-24 relative pricing-section-base overflow-hidden">
        <!-- Background Editorial Watermark -->
        <div class="editorial-bg-watermark top-12 -left-10 opacity-25">EDITIONS</div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="section-tag-pill mb-3">Investasi Bahagia</span>
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-white mb-4">Pilihan Paket Transparan</h2>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Satu kali bayar untuk masa aktif leluasa. Tanpa biaya tersembunyi, tanpa batasan kirim jumlah tamu.
                </p>
            </div>

            <!-- Pricing Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-{{ count($packages) > 0 ? min(count($packages), 3) : 3 }} gap-8 items-stretch justify-center max-w-6xl mx-auto">
                
                @foreach($packages as $pkg)
                    @php
                        $isPopular = $pkg->is_popular;
                        $pkgWaUrl = $pkg->getWhatsAppUrl($adminPhone);
                    @endphp

                    <div class="{{ $isPopular ? 'luxury-card-featured rounded-3xl p-8 flex flex-col justify-between lg:-translate-y-2 z-20' : 'luxury-card rounded-3xl p-8 flex flex-col justify-between' }}">
                        
                        <!-- Ribbon for Popular Package -->
                        @if($isPopular)
                            <div class="featured-ribbon absolute -top-3.5 left-1/2 -translate-x-1/2 font-bold text-[10px] tracking-widest uppercase px-4 py-1 rounded-full shadow-md flex items-center gap-1.5">
                                <i class="fa-solid fa-crown text-[10px]"></i>
                                <span>{{ $pkg->category_badge ?: 'Paling Diminati ⭐' }}</span>
                            </div>
                        @endif

                        <div>
                            <!-- Header: Badge & Duration -->
                            <div class="flex justify-between items-center mb-4 {{ $isPopular ? 'mt-2' : '' }}">
                                <span class="text-xs font-semibold tracking-wider {{ $isPopular ? 'text-white' : 'text-slate-400' }} uppercase">
                                    {{ $pkg->category_badge ?: 'Paket Undangan' }}
                                </span>
                                <span class="duration-pill text-[11px] px-3 py-1 rounded-full font-medium">
                                    {{ $pkg->active_period_months }} Bulan Aktif
                                </span>
                            </div>

                            <!-- Package Title & Desc -->
                            <h3 class="font-editorial text-2xl font-bold text-white mb-2">{{ $pkg->name }}</h3>
                            <p class="text-xs {{ $isPopular ? 'text-slate-300' : 'text-slate-400' }} mb-6 leading-relaxed">
                                {{ $pkg->description }}
                            </p>

                            <!-- Price Block -->
                            <div class="price-divider mb-8 pb-6 border-b {{ $isPopular ? 'border-white/15' : 'border-white/[0.08]' }}">
                                @if($pkg->original_price > $pkg->promo_price)
                                    <span class="text-xs {{ $isPopular ? 'text-slate-400' : 'text-slate-500' }} line-through block mb-1">
                                        {{ $pkg->formatted_original_price }}
                                    </span>
                                @endif
                                <div class="flex items-baseline gap-1.5">
                                    <span class="font-editorial text-3xl sm:text-4xl font-bold text-white">
                                        {{ $pkg->formatted_promo_price }}
                                    </span>
                                    <span class="text-xs text-slate-400">/ acara</span>
                                </div>
                            </div>

                            <!-- Features List -->
                            <ul class="space-y-3.5 text-xs mb-8">
                                @if(is_array($pkg->features))
                                    @foreach($pkg->features as $feat)
                                        @php
                                             $isIncluded = is_array($feat) ? ($feat['included'] ?? true) : true;
                                            $featText = is_array($feat) ? ($feat['text'] ?? '') : $feat;
                                        @endphp
                                        @if($isIncluded)
                                            <li class="flex items-start gap-3 {{ $isPopular ? 'text-slate-200' : 'text-slate-300' }}">
                                                <i class="fa-solid fa-check text-emerald-400 text-xs mt-0.5"></i>
                                                <span class="leading-tight">{!! $featText !!}</span>
                                            </li>
                                        @else
                                            <li class="flex items-start gap-3 text-slate-500">
                                                <i class="fa-solid fa-xmark text-slate-600 text-xs mt-0.5"></i>
                                                <span class="line-through leading-tight">{!! $featText !!}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <!-- CTA Action -->
                        @if($isPopular)
                            <a href="{{ $pkgWaUrl }}" target="_blank" class="w-full py-3.5 px-6 rounded-xl btn-primary-action text-xs tracking-wider uppercase text-center flex items-center justify-center gap-2">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>Pesan {{ $pkg->name }}</span>
                            </a>
                        @else
                            <a href="{{ $pkgWaUrl }}" target="_blank" class="w-full py-3.5 px-6 rounded-xl btn-secondary-action pricing-card-btn-sec text-xs tracking-wider uppercase text-center transition flex items-center justify-center gap-2">
                                <i class="fa-brands fa-whatsapp text-xs text-emerald-400"></i>
                                <span>Pilih {{ $pkg->name }}</span>
                            </a>
                        @endif

                    </div>
                @endforeach

            </div>

            <!-- Concierge WO / Custom Domain Banner -->
            <div class="wo-partner-banner mt-14 p-6 sm:p-8 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-6 text-center sm:text-left max-w-6xl mx-auto">
                <div class="flex items-center gap-4">
                    <div class="feature-icon-box w-12 h-12 rounded-xl flex items-center justify-center text-lg flex-shrink-0">
                        🤝
                    </div>
                    <div>
                        <h4 class="text-sm sm:text-base font-semibold text-white mb-0.5">Kemitraan Wedding Organizer &amp; Custom Domain (.com)</h4>
                        <p class="text-xs text-slate-400">Tersedia paket multi-acara, reseller khusus WO, dan fasilitas domain khusus pernikahan Anda.</p>
                    </div>
                </div>
                <a href="https://wa.me/{{ $adminPhone }}?text=Halo%20Admin,%20saya%20ingin%20konsultasi%20paket%20Custom%20Domain%20/%20Kemitraan%20Wedding%20Organizer." target="_blank" class="btn-secondary-action px-5 py-2.5 rounded-xl text-xs font-medium whitespace-nowrap transition">
                    Konsultasi Kemitraan ↗
                </a>
            </div>
        </div>
    </section>

    <!-- Hairline Section Divider -->
    <div class="section-hairline-divider"></div>

    <!-- ================= 22 TEMA SHOWCASE KATALOG ================= -->
    <section id="tema" class="py-24 relative pricing-section-alt overflow-hidden">
        <!-- Background Editorial Watermark -->
        <div class="editorial-bg-watermark top-16 -right-10 opacity-25">GALLERY</div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="section-tag-pill mb-3">Katalog Visual</span>
                <h2 class="font-editorial text-3xl sm:text-5xl font-semibold text-white mb-4">22 Pilihan Tema Visual Eksklusif</h2>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Tersedia dalam 3 kategori edisi: <strong class="text-slate-300">💎 Platinum VIP</strong>, <strong class="text-slate-300">👑 Gold Royal</strong>, dan <strong class="text-slate-300">🥈 Silver Minimalist</strong>.
                </p>
            </div>

            <!-- Filter Pills -->
            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-12">
                <button type="button" onclick="filterThemeEditions('all', this)" class="theme-filter-btn active-filter-btn">
                    Semua Tema (22)
                </button>
                <button type="button" onclick="filterThemeEditions('platinum', this)" class="theme-filter-btn">
                    💎 Platinum VIP (4)
                </button>
                <button type="button" onclick="filterThemeEditions('gold', this)" class="theme-filter-btn">
                    👑 Gold Royal (11)
                </button>
                <button type="button" onclick="filterThemeEditions('silver', this)" class="theme-filter-btn">
                    🥈 Silver Minimalist (7)
                </button>
            </div>

            <!-- Theme Cards Responsive Grid -->
            <div id="theme-cards-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @php
                    $allShowcaseThemes = [
                        // 💎 PLATINUM SULTAN VIP (4)
                        [
                            'edition' => 'platinum',
                            'key' => 'platinum-diamond',
                            'name' => 'Platinum Diamond VIP',
                            'badge' => '💎 Platinum VIP',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '💎 Flagship Diamond',
                            'desc' => 'Gemerlap kristal berlian holografik & frosted glass ultra mewah berkelas tinggi.',
                            'motif' => 'Kristal Berlian Holografik',
                            'border' => '#818cf8',
                            'accent' => '#e0e7ff',
                            'swatches' => ['#e0e7ff', '#818cf8', '#0b0f19'],
                        ],
                        [
                            'edition' => 'platinum',
                            'key' => 'obsidian-gold',
                            'name' => 'Obsidian Gold VIP',
                            'badge' => '💎 Platinum VIP',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '👑 Sultan 24K Gold',
                            'desc' => 'Latar onyx pekat ningrat & lelehan emas murni 24K kilau abadi.',
                            'motif' => 'Bunga Damask Emas 24K',
                            'border' => '#f59e0b',
                            'accent' => '#fbbf24',
                            'swatches' => ['#fbbf24', '#f59e0b', '#070709'],
                        ],
                        [
                            'edition' => 'platinum',
                            'key' => 'amethyst-vip',
                            'name' => 'Imperial Amethyst VIP',
                            'badge' => '💎 Platinum VIP',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '💜 Imperial Purple',
                            'desc' => 'Ungu beludru ningrat kerajaan & sulur emas arsitektur barok bangsawan.',
                            'motif' => 'Sulur Mawar Amethyst Barok',
                            'border' => '#c084fc',
                            'accent' => '#f3e8ff',
                            'swatches' => ['#f3e8ff', '#c084fc', '#11071c'],
                        ],
                        [
                            'edition' => 'platinum',
                            'key' => 'baroque-gold',
                            'name' => 'Grand Palace Baroque VIP',
                            'badge' => '💎 Platinum VIP',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '🏰 Grand Palace',
                            'desc' => 'Kemegahan istana Versailles Eropa & ornamen emas arsitektur barok klasik.',
                            'motif' => 'Ornamen Versailles Barok',
                            'border' => '#d97706',
                            'accent' => '#fef3c7',
                            'swatches' => ['#fef3c7', '#d97706', '#140d05'],
                        ],

                        // 👑 GOLD ROYAL LUXURY (11)
                        [
                            'edition' => 'gold',
                            'key' => 'gold',
                            'name' => 'Royal Gold Luxury',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '👑 #1 Paling Diminati',
                            'desc' => 'Emas berkilau klasik & latar gading mewah — tema paling banyak disukai pengantin.',
                            'motif' => 'Bunga Mawar Damask Emas',
                            'border' => '#c59d3f',
                            'accent' => '#f5df9a',
                            'swatches' => ['#f5df9a', '#c59d3f', '#282115'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'midnight',
                            'name' => 'Midnight Royal',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '✨ Dark Luxury',
                            'desc' => 'Malam bertabur stardust emas bangsawan yang anggun, elegan dan memikat.',
                            'motif' => 'Melati Malam & Stardust',
                            'border' => '#e6c35c',
                            'accent' => '#ffe082',
                            'swatches' => ['#ffe082', '#e6c35c', '#0f121b'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'emerald',
                            'name' => 'Emerald Grandeur',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '💎 Sultan Emerald',
                            'desc' => 'Zamrud kerajaan megah berpadu kaligrafi arabesque emas yang berwibawa.',
                            'motif' => 'Teratai Zamrud Arabesque',
                            'border' => '#10b981',
                            'accent' => '#6ee7b7',
                            'swatches' => ['#6ee7b7', '#10b981', '#0a1813'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'ruby-velvet',
                            'name' => 'Ruby Velvet',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '🌹 Imperial Red',
                            'desc' => 'Merah marun beludru romantis & kilau emas ningrat yang menyala penuh cinta.',
                            'motif' => 'Buket Mawar Victorian',
                            'border' => '#e11d48',
                            'accent' => '#fda4af',
                            'swatches' => ['#fda4af', '#e11d48', '#18090f'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'sapphire-starlight',
                            'name' => 'Celestial Sapphire',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '🌌 Starlight',
                            'desc' => 'Biru safir malam bertabur gemerlap bintang kosmik yang puitis dan dalam.',
                            'motif' => 'Lily Kosmik Safir',
                            'border' => '#0284c7',
                            'accent' => '#7dd3fc',
                            'swatches' => ['#7dd3fc', '#0284c7', '#091322'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'rose',
                            'name' => 'Rose Velvet',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '💖 Romantis',
                            'desc' => 'Mawar merah muda lembut & puitis yang memancarkan kehangatan asmara.',
                            'motif' => 'Mawar Renda Mekar',
                            'border' => '#db2777',
                            'accent' => '#fbcfe8',
                            'swatches' => ['#fbcfe8', '#db2777', '#fffafd'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'cherry-blossom',
                            'name' => 'Sakura Romance',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '🌸 Spring Blossom',
                            'desc' => 'Kelopak bunga sakura mekar di musim semi dengan sentuhan cinta murni.',
                            'motif' => 'Sakura Mekar & Kelopak',
                            'border' => '#ec4899',
                            'accent' => '#fbcfe8',
                            'swatches' => ['#fbcfe8', '#ec4899', '#fff6f9'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'lavender',
                            'name' => 'Lavender Dream',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '💜 Poetic',
                            'desc' => 'Ungu lavender anggun, manis & syahdu khas perkebunan bunga Provence.',
                            'motif' => 'Lavender Provence',
                            'border' => '#9333ea',
                            'accent' => '#d8b4fe',
                            'swatches' => ['#d8b4fe', '#9333ea', '#faf7ff'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'peach-sunset',
                            'name' => 'Peach Sunset',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '🌅 Golden Dusk',
                            'desc' => 'Kehangatan temaram senja peach & jingga keemasan yang menawan hati.',
                            'motif' => 'Dahlia Bohemian Senja',
                            'border' => '#ea580c',
                            'accent' => '#fed7aa',
                            'swatches' => ['#fed7aa', '#ea580c', '#fffaf5'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'sweet-magenta',
                            'name' => 'Orchid Magenta',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '🌺 Cinta Abadi',
                            'desc' => 'Pesona anggrek magenta romantis lambang kesetiaan dan cinta abadi.',
                            'motif' => 'Anggrek Tropis Kasih',
                            'border' => '#c026d3',
                            'accent' => '#f0abfc',
                            'swatches' => ['#f0abfc', '#c026d3', '#fdf8ff'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'forest-mist',
                            'name' => 'Deep Forest & Pine',
                            'badge' => '👑 Gold Royal',
                            'badge_bg' => 'bg-white/10 text-white border-white/20',
                            'tag' => '🌲 Enchanted',
                            'desc' => 'Hutan pinus misterius & bias sinar emas alami yang menyejukkan mata.',
                            'motif' => 'Melati Hutan & Pakis Hijau',
                            'border' => '#16a34a',
                            'accent' => '#86efac',
                            'swatches' => ['#86efac', '#16a34a', '#091711'],
                        ],

                        // 🥈 SILVER EDITION (7)
                        [
                            'edition' => 'silver',
                            'key' => 'silver',
                            'name' => 'Silver Monochrome',
                            'badge' => '🥈 Silver Edition',
                            'badge_bg' => 'bg-white/5 text-slate-300 border-white/10',
                            'tag' => '🥈 Modern Chrome',
                            'desc' => 'Perak chrome elegan & kristal frosted glass minimalis modern kontemporer.',
                            'motif' => 'Camellia Perak Chrome',
                            'border' => '#94a3b8',
                            'accent' => '#f1f5f9',
                            'swatches' => ['#f1f5f9', '#cbd5e1', '#64748b'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'classic-ivory',
                            'name' => 'Pure Minimalist Ivory',
                            'badge' => '🥈 Silver Edition',
                            'badge_bg' => 'bg-white/5 text-slate-300 border-white/10',
                            'tag' => '🕊️ Clean Luxury',
                            'desc' => 'Putih gading minimalis modern, anggun, bersih & bernuansa champagne.',
                            'motif' => 'Magnolia Line-Art Ivory',
                            'border' => '#b39050',
                            'accent' => '#f2ebd9',
                            'swatches' => ['#f2ebd9', '#c9a764', '#1f1d18'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'sage',
                            'name' => 'Botanical Sage',
                            'badge' => '🥈 Silver Edition',
                            'badge_bg' => 'bg-white/5 text-slate-300 border-white/10',
                            'tag' => '🌿 Nature Fresh',
                            'desc' => 'Hijau zaitun segar menenangkan, sejuk & nuansa botanical alami.',
                            'motif' => 'Peony & Eukaliptus',
                            'border' => '#628c74',
                            'accent' => '#eef4f0',
                            'swatches' => ['#eef4f0', '#628c74', '#273d30'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'ocean-breeze',
                            'name' => 'Ocean Pearl Azure',
                            'badge' => '🥈 Silver Edition',
                            'badge_bg' => 'bg-white/5 text-slate-300 border-white/10',
                            'tag' => '🌊 Coastal Breeze',
                            'desc' => 'Biru laut segar, kilau mutiara pesisir & hembusan angin sepoi pantai.',
                            'motif' => 'Kamboja & Teratai Laut',
                            'border' => '#0284c7',
                            'accent' => '#e0f2fe',
                            'swatches' => ['#e0f2fe', '#38bdf8', '#0284c7'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'mocha-latte',
                            'name' => 'Vintage Mocha Latte',
                            'badge' => '🥈 Silver Edition',
                            'badge_bg' => 'bg-white/5 text-slate-300 border-white/10',
                            'tag' => '☕ Warm Classic',
                            'desc' => 'Cokelat espresso hangat & nostalgia manis bernuansa vintage bersahaja.',
                            'motif' => 'Camellia & Sulur Kopi',
                            'border' => '#8d5b3b',
                            'accent' => '#f3ece3',
                            'swatches' => ['#f3ece3', '#b08968', '#59361e'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'terracotta',
                            'name' => 'Rustic Terracotta',
                            'badge' => '🥈 Silver Edition',
                            'badge_bg' => 'bg-white/5 text-slate-300 border-white/10',
                            'tag' => '🍂 Boho Earthy',
                            'desc' => 'Bata terakota hangat berbalut nuansa rustic & bohemian estetik masa kini.',
                            'motif' => 'Daisy & Matahari Boho',
                            'border' => '#c2593f',
                            'accent' => '#f8ede4',
                            'swatches' => ['#f8ede4', '#e07a5f', '#8c321c'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'monochrome-luxe',
                            'name' => 'Monochrome Noir',
                            'badge' => '🥈 Silver Edition',
                            'badge_bg' => 'bg-white/5 text-slate-300 border-white/10',
                            'tag' => '🖤 Haute Couture',
                            'desc' => 'Hitam putih modern editorial bergaya majalah fashion dan tipografi chic.',
                            'motif' => 'Lotus Art Deco Noir',
                            'border' => '#ffffff',
                            'accent' => '#fafafa',
                            'swatches' => ['#ffffff', '#a1a1aa', '#121214'],
                        ],
                    ];
                @endphp

                @foreach($allShowcaseThemes as $st)
                    <div 
                        class="pricing-theme-card luxury-card flex flex-col justify-between p-5 rounded-2xl relative overflow-hidden transition-all duration-300" 
                        data-edition="{{ $st['edition'] }}"
                    >
                        <div>
                            <!-- Header: Badge & Color Swatches -->
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="theme-card-badge text-[10px] font-bold px-2.5 py-0.5 rounded-full tracking-wide">
                                    {{ $st['badge'] }}
                                </span>

                                <div class="theme-swatches-box flex items-center gap-1 px-2 py-1 rounded-full">
                                    @foreach($st['swatches'] as $c)
                                        <span class="w-2.5 h-2.5 rounded-full border border-black/30 inline-block" style="background: {{ $c }};"></span>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Tag & Title -->
                            <div class="mb-2">
                                <span class="theme-card-tag text-[11px] font-semibold block mb-0.5">{{ $st['tag'] }}</span>
                                <h4 class="font-editorial theme-card-title text-base font-semibold leading-snug tracking-wide mb-2">
                                    {{ $st['name'] }}
                                </h4>
                            </div>

                            <!-- Description -->
                            <p class="theme-card-desc text-xs leading-relaxed mb-4">
                                {{ $st['desc'] }}
                            </p>
                        </div>

                        <div>
                            <!-- Motif Indicator -->
                            <div class="theme-motif-box flex items-center gap-1.5 text-[11px] px-2.5 py-1.5 rounded-lg mb-3.5">
                                <span>🌸</span>
                                <span class="truncate">Motif: <strong>{{ $st['motif'] }}</strong></span>
                            </div>

                            <!-- Action Button -->
                            <a href="{{ $demoUrl }}?theme={{ $st['key'] }}" target="_blank" class="theme-demo-btn w-full py-2 px-3 rounded-xl text-xs font-medium text-center transition flex items-center justify-center gap-2 group/btn">
                                <span>Lihat Demo Tema</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] transition-transform group-hover/btn:translate-x-0.5"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Theme Filter Tab Script -->
    <script>
        function filterThemeEditions(edition, btn) {
            const cards = document.querySelectorAll('.pricing-theme-card');
            const buttons = document.querySelectorAll('.theme-filter-btn');
            
            buttons.forEach(b => b.classList.remove('active-filter-btn'));
            btn.classList.add('active-filter-btn');
            
            cards.forEach(card => {
                if (edition === 'all' || card.dataset.edition === edition) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>

    <!-- Hairline Section Divider -->
    <div class="section-hairline-divider"></div>

    <!-- ================= CARA PEMESANAN MUDAH ================= -->
    <section id="cara-pesan" class="py-24 relative pricing-section-base overflow-hidden">
        <!-- Background Editorial Watermark -->
        <div class="editorial-bg-watermark top-10 left-1/2 -translate-x-1/2 opacity-25">PROCESS</div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="section-tag-pill mb-3">Proses Praktis</span>
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-white mb-4">3 Langkah Mudah &amp; Cepat</h2>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Kami mendampingi proses dari persiapan data hingga undangan siap Anda sebar ke seluruh tamu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                <!-- Step 1 -->
                <div class="luxury-card rounded-3xl p-8 text-center relative">
                    <div class="step-badge w-12 h-12 rounded-2xl font-editorial font-bold text-xl flex items-center justify-center mx-auto mb-6">
                        1
                    </div>
                    <h3 class="text-base font-semibold text-white mb-2">Pilih Paket &amp; Konsultasi</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Tentukan paket yang sesuai impian Anda, lalu klik tombol pesan untuk langsung terhubung dengan tim admin kami via WhatsApp.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="luxury-card rounded-3xl p-8 text-center relative">
                    <div class="step-badge w-12 h-12 rounded-2xl font-editorial font-bold text-xl flex items-center justify-center mx-auto mb-6">
                        2
                    </div>
                    <h3 class="text-base font-semibold text-white mb-2">Kirim Data &amp; Foto Acara</h3>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Isi form detail nama mempelai, tanggal &amp; lokasi acara, lagu pilihan, foto galeri, serta nomor rekening digital gift.
                    </p>
                    <button type="button" onclick="openOrderTemplateModal()" class="step-action-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                        <span>📋</span>
                        <span>Lihat Format Pesan WA</span>
                    </button>
                </div>

                <!-- Step 3 -->
                <div class="luxury-card rounded-3xl p-8 text-center relative">
                    <div class="step-badge w-12 h-12 rounded-2xl font-editorial font-bold text-xl flex items-center justify-center mx-auto mb-6">
                        3
                    </div>
                    <h3 class="text-base font-semibold text-white mb-2">Siap Dibagikan Seketika!</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Dalam waktu 1x24 jam website undangan Anda live. Buat link undangan berlabel nama tamu otomatis lewat fitur generator link.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Hairline Section Divider -->
    <div class="section-hairline-divider"></div>

    <!-- ================= TESTIMONI PENGANTIN ================= -->
    <section id="testimonials" class="py-24 relative pricing-section-alt overflow-hidden">
        <!-- Background Editorial Watermark -->
        <div class="editorial-bg-watermark top-10 -right-8 opacity-25">STORIES</div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6">
                <div class="max-w-xl">
                    <span class="section-tag-pill mb-3">Kisah Bahagia</span>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-white mb-3">Apa Kata Pasangan Pengantin?</h2>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                        Ulasan asli dari pasangan yang telah mempercayakan undangan pernikahan digital mereka bersama kami.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <button type="button" onclick="openTestimonialModal()" class="btn-primary-action px-5 py-2.5 rounded-xl text-xs tracking-wider uppercase inline-flex items-center gap-2">
                        <span>✍️</span>
                        <span>Beri Ulasan / Testimoni</span>
                    </button>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-xs sm:text-sm flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span>🎉</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white font-bold">&times;</button>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($testimonials as $testi)
                    <div class="luxury-card rounded-2xl p-6 flex flex-col justify-between">
                        <div>
                            <!-- Stars & Package Pill -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex text-amber-400 text-xs gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= ($testi->rating ?? 5))
                                            <i class="fa-solid fa-star"></i>
                                        @else
                                            <i class="fa-regular fa-star text-slate-600"></i>
                                        @endif
                                    @endfor
                                </div>
                                @if($testi->is_featured ?? false)
                                    <span class="testi-badge px-2 py-0.5 rounded-full text-[10px] font-semibold text-pink-400 border-pink-500/30">
                                        ⭐ Sorotan
                                    </span>
                                @else
                                    <span class="testi-badge px-2 py-0.5 rounded-full text-[10px] font-medium">
                                        {{ $testi->package_used ?? 'Gold Edition' }}
                                    </span>
                                @endif
                            </div>

                            <p class="testi-message text-xs sm:text-sm leading-relaxed mb-6 italic">
                                "{{ $testi->message ?? '' }}"
                            </p>
                        </div>

                        <div class="flex items-center gap-3 pt-4 border-t border-white/[0.08]">
                            <div class="client-avatar w-9 h-9 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0">
                                {{ $testi->initials ?? 'W' }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="client-name text-xs font-semibold truncate">{{ $testi->names ?? 'Pasangan Bahagia' }}</div>
                                <div class="client-meta text-[10px] flex items-center gap-1.5 truncate">
                                    <span>📍 {{ $testi->wedding_city ?? 'Indonesia' }}</span>
                                    <span>•</span>
                                    <span class="text-emerald-500 font-medium">✓ Terverifikasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 p-6 luxury-card rounded-2xl">
                        <div class="text-2xl mb-2">💬</div>
                        <h4 class="text-sm font-semibold text-white mb-1">Belum Ada Ulasan Ditampilkan</h4>
                        <p class="text-xs text-slate-400 mb-4">Jadilah pasangan pertama yang membagikan cerita dan pengalaman bahagia Anda bersama kami.</p>
                        <button type="button" onclick="openTestimonialModal()" class="btn-primary-action px-4 py-2 rounded-xl text-xs tracking-wider uppercase">
                            Tulis Ulasan Sekarang
                        </button>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Hairline Section Divider -->
    <div class="section-hairline-divider"></div>

    <!-- ================= FAQ ACCORDION ================= -->
    <section id="faq" class="py-24 relative pricing-section-base overflow-hidden">
        <!-- Background Editorial Watermark -->
        <div class="editorial-bg-watermark top-8 -left-8 opacity-25">QUESTIONS</div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-14">
                <span class="section-tag-pill mb-3">Bantuan &amp; Info</span>
                <h2 class="font-editorial text-3xl sm:text-4xl font-semibold text-white mb-3">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="space-y-3.5">
                @php
                    $faqs = $promoSettings->faqs ?? [];
                @endphp

                @foreach($faqs as $faq)
                    <details class="luxury-card rounded-xl p-5 cursor-pointer group">
                        <summary class="faq-summary font-medium text-sm flex justify-between items-center list-none select-none">
                            <span>{{ $faq['question'] ?? '' }}</span>
                            <span class="text-slate-400 group-open:rotate-180 transition-transform duration-200 text-xs">▼</span>
                        </summary>
                        <p class="faq-answer text-xs mt-3.5 leading-relaxed">
                            {!! $faq['answer'] ?? '' !!}
                        </p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    </div> <!-- End .pricing-canvas-wrap -->

    <!-- ================= FOOTER ================= -->
    <footer class="py-12 border-t border-white/[0.06] bg-[#07080b] pricing-footer text-slate-400 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-white/[0.06] text-white flex items-center justify-center font-bold">
                    💍
                </div>
                <div>
                    <strong class="text-white font-editorial block">The Wedding Invitation</strong>
                    <span class="text-[11px] text-slate-500">Curated Digital Wedding Studio</span>
                </div>
            </div>

            <p class="text-slate-500 text-[11px]">
                &copy; {{ date('Y') }} The Wedding Invitation. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- ================= FLOATING WHATSAPP BUTTON ================= -->
    <a href="https://wa.me/{{ $adminPhone }}?text=Halo%20Admin,%20saya%20tertarik%20dengan%20undangan%20digital%20pernikahan.%20Bisa%20info%20lebih%20lanjut?" target="_blank" class="floating-whatsapp-btn fixed bottom-6 right-6 z-50 flex items-center gap-2.5 px-4 py-3 rounded-full font-medium text-xs tracking-wide" title="Chat via WhatsApp">
        <i class="fa-brands fa-whatsapp text-lg"></i>
        <span class="hidden sm:inline font-semibold">Tanya Kami di WhatsApp</span>
    </a>

    <!-- ================= MODAL: TULIS ULASAN / TESTIMONI ================= -->
    <div id="testimonialModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md hidden transition-all duration-300">
        <div class="luxury-card rounded-3xl max-w-lg w-full p-6 sm:p-8 relative border border-white/10 max-h-[90vh] overflow-y-auto shadow-2xl">
            <!-- Close Button -->
            <button type="button" onclick="closeTestimonialModal()" class="absolute top-5 right-5 text-slate-400 hover:text-white text-xl w-8 h-8 rounded-full bg-white/5 flex items-center justify-center transition">
                &times;
            </button>

            <!-- Modal Header -->
            <div class="mb-6 text-center">
                <div class="w-10 h-10 rounded-xl bg-white/[0.08] text-white border border-white/15 flex items-center justify-center text-lg mx-auto mb-3">
                    ✍️
                </div>
                <h3 class="font-editorial text-xl font-semibold text-white">Bagikan Cerita Bahagia Anda</h3>
                <p class="text-xs text-slate-400 mt-1">Ulasan Anda menjadi inspirasi berharga bagi calon pengantin lainnya.</p>
            </div>

            <!-- Form -->
            <form action="{{ route('pricing.testimonial') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">
                        Nama Pasangan Pengantin <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" name="names" required placeholder="Contoh: Rian & Amanda" class="w-full px-4 py-2.5 rounded-xl bg-white/[0.04] border border-white/10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-white/40 transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">
                            Kota / Domisili
                        </label>
                        <input type="text" name="wedding_city" placeholder="Contoh: Jakarta Selatan" class="w-full px-4 py-2.5 rounded-xl bg-white/[0.04] border border-white/10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-white/40 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1.5">
                            Pilihan Paket
                        </label>
                        <select name="package_used" class="w-full px-4 py-2.5 rounded-xl bg-[#181a24] border border-white/10 text-white text-xs focus:outline-none focus:border-white/40 transition">
                            <option value="Silver Edition">Silver Edition</option>
                            <option value="Gold Edition" selected>Gold Edition</option>
                            <option value="Platinum Sultan VIP">Platinum Sultan VIP</option>
                            <option value="Custom Exclusive">Custom Exclusive</option>
                        </select>
                    </div>
                </div>

                <!-- Rating Stars Selection -->
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">
                        Rating Kepuasan <span class="text-rose-400">*</span>
                    </label>
                    <div class="flex items-center gap-2 p-2.5 rounded-xl bg-white/[0.04] border border-white/10">
                        <div id="starContainer" class="flex text-amber-400 text-lg gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-star star-item" data-rating="1" onclick="setRating(1)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="2" onclick="setRating(2)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="3" onclick="setRating(3)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="4" onclick="setRating(4)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="5" onclick="setRating(5)"></i>
                        </div>
                        <input type="hidden" id="ratingInput" name="rating" value="5">
                        <span id="ratingLabel" class="text-xs text-white font-medium ml-2">Sangat Puas (5/5)</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">
                        Pesan Ulasan &amp; Pengalaman <span class="text-rose-400">*</span>
                    </label>
                    <textarea name="message" rows="3" required placeholder="Ceritakan kepuasan Anda dan tanggapan para tamu saat menerima undangan digital ini..." class="w-full px-4 py-2.5 rounded-xl bg-white/[0.04] border border-white/10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-white/40 transition resize-none"></textarea>
                </div>

                <div class="p-3 rounded-xl bg-white/[0.04] border border-white/10 text-[11px] text-slate-300 flex items-start gap-2">
                    <span class="text-xs">🛡️</span>
                    <span>Testimoni Anda akan dimoderasi oleh admin kami sebelum ditayangkan secara publik.</span>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="closeTestimonialModal()" class="btn-secondary-action px-4 py-2 rounded-xl text-xs font-medium transition">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary-action px-5 py-2 rounded-xl text-xs tracking-wider uppercase">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL: FORMAT FORMULIR PEMESANAN WHATSAPP ================= -->
    <div id="orderTemplateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md hidden transition-all duration-300">
        <div class="luxury-card rounded-3xl max-w-xl w-full p-6 sm:p-8 relative border border-white/10 max-h-[90vh] overflow-y-auto shadow-2xl">
            <!-- Close Button -->
            <button type="button" onclick="closeOrderTemplateModal()" class="absolute top-5 right-5 text-slate-400 hover:text-white text-xl w-8 h-8 rounded-full bg-white/5 flex items-center justify-center transition">
                &times;
            </button>

            <!-- Header -->
            <div class="mb-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-9 h-9 rounded-xl bg-white/[0.08] text-white flex items-center justify-center text-base">
                        📋
                    </div>
                    <div>
                        <h3 class="font-editorial text-lg font-semibold text-white">Format Data Pemesanan</h3>
                        <p class="text-xs text-slate-400">Salin formulir ini, lengkapi datanya, lalu kirimkan ke WhatsApp Admin</p>
                    </div>
                </div>
            </div>

            <!-- Preformatted Text Box -->
            <div class="relative mb-5">
                <textarea 
                    id="clientTemplateText" 
                    rows="12" 
                    readonly 
                    class="w-full px-4 py-3 rounded-2xl bg-black/50 border border-white/10 text-slate-200 font-mono text-[11px] leading-relaxed focus:outline-none select-all"
                >{{ $orderTemplate }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" id="copyTemplateBtn" onclick="copyClientTemplate()" class="btn-secondary-action w-full sm:w-auto px-4 py-2.5 rounded-xl text-xs font-medium inline-flex items-center justify-center gap-2 transition">
                    <span id="copyBtnIcon">📋</span>
                    <span id="copyBtnText">Salin Teks Format</span>
                </button>

                <a href="https://wa.me/{{ $adminPhone }}?text=Halo%20Admin,%20saya%20ingin%20mengirimkan%20data%20formulir%20pemesanan%20undangan%20pernikahan." target="_blank" class="w-full sm:w-auto btn-primary-action px-5 py-2.5 rounded-xl text-xs tracking-wider uppercase inline-flex items-center justify-center gap-2">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Kirim ke WhatsApp</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= JAVASCRIPT MODAL & RATING HANDLERS ================= -->
    <script>
        function updateThemeToggleUI(theme) {
            const icon = document.getElementById('themeToggleIcon');
            const text = document.getElementById('themeToggleText');
            if (!icon) return;
            if (theme === 'light') {
                icon.textContent = '☀️';
                if (text) text.textContent = 'Mode Terang';
            } else {
                icon.textContent = '🌙';
                if (text) text.textContent = 'Mode Gelap';
            }
        }

        function togglePricingTheme() {
            const isLight = document.documentElement.classList.contains('theme-light');
            if (isLight) {
                document.documentElement.classList.remove('theme-light');
                localStorage.setItem('pricing_theme', 'dark');
                updateThemeToggleUI('dark');
            } else {
                document.documentElement.classList.add('theme-light');
                localStorage.setItem('pricing_theme', 'light');
                updateThemeToggleUI('light');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('pricing_theme') || 'dark';
            updateThemeToggleUI(savedTheme);
        });

        function openTestimonialModal() {
            document.getElementById('testimonialModal').classList.remove('hidden');
        }

        function closeTestimonialModal() {
            document.getElementById('testimonialModal').classList.add('hidden');
        }

        function openOrderTemplateModal() {
            document.getElementById('orderTemplateModal').classList.remove('hidden');
        }

        function closeOrderTemplateModal() {
            document.getElementById('orderTemplateModal').classList.add('hidden');
        }

        const ratingLabels = {
            1: 'Kecewa (1/5)',
            2: 'Kurang (2/5)',
            3: 'Cukup (3/5)',
            4: 'Puas (4/5)',
            5: 'Sangat Puas (5/5)'
        };

        function setRating(rating) {
            document.getElementById('ratingInput').value = rating;
            document.getElementById('ratingLabel').textContent = ratingLabels[rating] || (rating + '/5');
            
            const stars = document.querySelectorAll('.star-item');
            stars.forEach((star, index) => {
                const r = index + 1;
                if (r <= rating) {
                    star.className = 'fa-solid fa-star star-item';
                } else {
                    star.className = 'fa-regular fa-star text-slate-600 star-item';
                }
            });
        }

        function copyClientTemplate() {
            const text = document.getElementById('clientTemplateText').value;
            navigator.clipboard.writeText(text).then(() => {
                const btnText = document.getElementById('copyBtnText');
                const btnIcon = document.getElementById('copyBtnIcon');
                
                const originalText = btnText.textContent;
                const originalIcon = btnIcon.textContent;
                
                btnText.textContent = 'Berhasil Disalin!';
                btnIcon.textContent = '✅';
                
                setTimeout(() => {
                    btnText.textContent = originalText;
                    btnIcon.textContent = originalIcon;
                }, 2500);
            }).catch(() => {
                alert('Gagal menyalin teks. Silakan salin manual dari kotak formulir.');
            });
        }

        window.addEventListener('click', function(e) {
            const tModal = document.getElementById('testimonialModal');
            const oModal = document.getElementById('orderTemplateModal');
            if (e.target === tModal) closeTestimonialModal();
            if (e.target === oModal) closeOrderTemplateModal();
        });
    </script>
</body>
</html>
