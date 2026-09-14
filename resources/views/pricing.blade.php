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

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;800;900&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .font-cinzel { font-family: 'Cinzel', serif; }
        .font-script { font-family: 'Great Vibes', cursive; }
        .font-sans { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .bg-dark-mesh {
            background-color: #07090e;
            background-image: 
                radial-gradient(at 0% 0%, rgba(217, 119, 6, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.12) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(217, 119, 6, 0.1) 0px, transparent 50%),
                radial-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 0);
            background-size: 100% 100%, 100% 100%, 100% 100%, 32px 32px;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
        }

        .glass-card-gold {
            background: rgba(20, 24, 38, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 2px solid rgba(245, 158, 11, 0.5);
            box-shadow: 0 25px 50px -12px rgba(245, 158, 11, 0.25), 0 0 30px rgba(245, 158, 11, 0.1);
        }

        .gold-gradient-text {
            background: linear-gradient(135deg, #fde68a 0%, #d97706 50%, #b45309 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gold-btn {
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 50%, #b45309 100%);
            box-shadow: 0 10px 25px -5px rgba(217, 119, 6, 0.5);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .gold-btn:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(217, 119, 6, 0.6);
        }

        @keyframes floatAnim {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .animate-float {
            animation: floatAnim 5s ease-in-out infinite;
        }

        .pricing-theme-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pricing-theme-card:hover {
            transform: translateY(-6px);
        }
    </style>
</head>
<body class="bg-dark-mesh text-slate-100 font-sans antialiased selection:bg-amber-500 selection:text-black">

    @php
        $demoSlug = $defaultEvent->slug ?? 'rizky-dinda';
        $demoUrl = url('/' . $demoSlug);
        $generatorUrl = url('/generator/' . $demoSlug);
        $adminPhone = $promoSettings->whatsapp_number ?? '6281234567890';
    @endphp

    <!-- ================= NAVBAR ================= -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-white/10 transition duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ url('/pricing') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-amber-600 flex items-center justify-center text-slate-950 text-xl font-bold shadow-lg shadow-amber-500/30">
                    💍
                </div>
                <div>
                    <span class="font-cinzel text-lg font-bold tracking-wider text-white block leading-tight">The Wedding</span>
                    <span class="text-[10px] uppercase tracking-widest text-amber-400 block">Digital Invitation Studio</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-300">
                <a href="#fitur" class="hover:text-amber-400 transition">Fitur Unggulan</a>
                <a href="#tema" class="hover:text-amber-400 transition">22 Tema Sultan</a>
                <a href="#pricing" class="hover:text-amber-400 transition text-amber-300 font-semibold">Paket Harga</a>
                <a href="#cara-pesan" class="hover:text-amber-400 transition">Cara Pesan</a>
                <a href="#faq" class="hover:text-amber-400 transition">FAQ</a>
            </nav>

            <!-- Actions CTA -->
            <div class="flex items-center gap-3">
                <a href="{{ $demoUrl }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-semibold text-slate-200 transition">
                    <span>👁️ Live Demo</span>
                </a>
                <a href="#pricing" class="gold-btn px-5 py-2.5 rounded-xl text-slate-950 font-bold text-xs tracking-wider uppercase inline-flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-xs"></i>
                    <span>Pesan Sekarang</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ================= HERO SECTION ================= -->
    <section class="pt-36 pb-20 md:pt-44 md:pb-28 relative overflow-hidden">
        <!-- Ambient Glow Backdrops -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-amber-500/15 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute top-1/3 right-10 w-[400px] h-[400px] bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <!-- Promo Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs font-semibold mb-6 animate-pulse">
                <span>✨</span>
                <span>{{ $promoSettings->promo_banner_text ?? 'PROMO SPESIAL BULAN INI — DISKON HINGGA 50%' }}</span>
                <span class="bg-amber-500 text-slate-950 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase">Hemat</span>
            </div>

            <!-- Main Heading -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-bold font-cinzel text-white leading-tight sm:leading-tight max-w-4xl mx-auto mb-6">
                {{ $promoSettings->hero_headline ?? 'Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim' }}
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg text-slate-300 font-light max-w-2xl mx-auto mb-10 leading-relaxed">
                {{ $promoSettings->hero_subtitle ?? 'Bagikan momen sakral pernikahan Anda dengan website undangan modern. Dilengkapi musik YouTube, 22 pilihan tema eksklusif (Platinum VIP, Gold Royal & Silver Edition), amplop digital multi-rekening, kirim kado fisik, dan generator link WhatsApp otomatis tanpa batas tamu.' }}
            </p>

            <!-- Dual Hero CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
                <a href="#pricing" class="w-full sm:w-auto gold-btn px-8 py-4 rounded-2xl text-slate-950 font-bold text-sm tracking-wider uppercase inline-flex items-center justify-center gap-3">
                    <i class="fa-solid fa-gift text-base"></i>
                    <span>Lihat Pilihan Paket Harga</span>
                </a>
                <a href="{{ $demoUrl }}" target="_blank" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-slate-900/80 hover:bg-slate-800 border border-white/20 text-slate-200 font-semibold text-sm inline-flex items-center justify-center gap-2.5 transition">
                    <i class="fa-solid fa-eye text-amber-400"></i>
                    <span>Coba Live Demo Undangan</span>
                </a>
            </div>

            <!-- Stats & Trust Badges -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 max-w-4xl mx-auto pt-8 border-t border-white/10">
                <div class="p-4 rounded-2xl bg-white/[0.02] border border-white/5">
                    <div class="text-2xl sm:text-3xl font-bold text-amber-400 font-cinzel mb-1">{{ number_format($happyCouplesCount ?? 500) }}+</div>
                    <div class="text-xs text-slate-400">Pasangan Berbahagia</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/[0.02] border border-white/5">
                    <div class="text-2xl sm:text-3xl font-bold text-amber-400 font-cinzel mb-1">22 Tema</div>
                    <div class="text-xs text-slate-400">Silver, Gold &amp; Platinum VIP</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/[0.02] border border-white/5">
                    <div class="text-2xl sm:text-3xl font-bold text-amber-400 font-cinzel mb-1">100%</div>
                    <div class="text-xs text-slate-400">WhatsApp &amp; HP Ready</div>
                </div>
                <div class="p-4 rounded-2xl bg-white/[0.02] border border-white/5">
                    <div class="text-2xl sm:text-3xl font-bold text-amber-400 font-cinzel mb-1">1x24 Jam</div>
                    <div class="text-xs text-slate-400">Proses Cepat &amp; Praktis</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FITUR UNGGULAN ================= -->
    <section id="fitur" class="py-20 relative border-t border-white/10 bg-slate-950/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold font-cinzel mb-2">Kenapa Memilih Kami?</p>
                <h2 class="text-2xl sm:text-4xl font-bold font-cinzel text-white mb-4">Fitur Terlengkap &amp; Paling Modern</h2>
                <p class="text-sm text-slate-400">Semua yang Anda butuhkan untuk membuat tamu terkesan sejak pertama kali membuka surat undangan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $featuresShowcase = $promoSettings->features_showcase ?? [];
                @endphp

                @foreach($featuresShowcase as $ft)
                    <div class="glass-card rounded-2xl p-6 hover:border-amber-500/40 transition group">
                        <div class="w-12 h-12 rounded-xl {{ $ft['bg_color'] ?? 'bg-amber-500/10 border border-amber-500/30' }} {{ $ft['icon_color'] ?? 'text-amber-400' }} flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition">
                            <i class="{{ $ft['icon'] ?? 'fa-solid fa-star' }}"></i>
                        </div>
                        <h3 class="text-base font-bold text-white mb-2">{{ $ft['title'] ?? '' }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            {{ $ft['desc'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= PAKET HARGA & PRICELIST (DATABASE DRIVEN) ================= -->
    <section id="pricing" class="py-24 relative overflow-hidden">
        <!-- Glow Backdrops -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-amber-500/10 rounded-full blur-[160px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold font-cinzel mb-2">Daftar Harga Transparan</p>
                <h2 class="text-3xl sm:text-5xl font-bold font-cinzel text-white mb-4">Pilihan Paket Hemat &amp; Eksklusif</h2>
                <p class="text-sm text-slate-300">Investasi terbaik untuk membagikan kebahagiaan pernikahan tanpa repot mencetak undangan kertas yang mahal.</p>
            </div>

            <!-- Pricing Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-{{ count($packages) > 0 ? min(count($packages), 3) : 3 }} gap-8 items-stretch justify-center max-w-6xl mx-auto">
                
                @foreach($packages as $pkg)
                    @php
                        $isPopular = $pkg->is_popular;
                        $pkgWaUrl = $pkg->getWhatsAppUrl($adminPhone);
                    @endphp

                    <div class="{{ $isPopular ? 'glass-card-gold rounded-3xl p-8 flex flex-col justify-between relative transform lg:-translate-y-3 z-20' : 'glass-card rounded-3xl p-8 flex flex-col justify-between hover:border-white/30 transition relative' }}">
                        
                        <!-- Popular Badge Ribbon -->
                        @if($isPopular)
                            <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 font-extrabold text-[11px] tracking-widest uppercase px-4 py-1.5 rounded-full shadow-lg flex items-center gap-1.5">
                                <i class="fa-solid fa-crown text-xs"></i>
                                <span>{{ $pkg->category_badge ?: 'Paling Populer ⭐ Best Seller' }}</span>
                            </div>
                        @endif

                        <div>
                            <div class="flex justify-between items-center mb-4 {{ $isPopular ? 'mt-2' : '' }}">
                                <span class="text-xs font-bold font-cinzel tracking-wider {{ $isPopular ? 'text-amber-400' : 'text-slate-400' }} uppercase">
                                    {{ $pkg->category_badge ?: 'Paket Undangan' }}
                                </span>
                                <span class="text-[11px] {{ $isPopular ? 'bg-amber-500/20 border border-amber-500/40 text-amber-300' : 'bg-slate-800 text-slate-300' }} px-3 py-1 rounded-full font-bold">
                                    {{ $pkg->active_period_months }} Bulan Aktif
                                </span>
                            </div>

                            <h3 class="text-2xl font-bold font-cinzel text-white mb-2">{{ $pkg->name }}</h3>
                            <p class="text-xs {{ $isPopular ? 'text-slate-300' : 'text-slate-400' }} mb-6">
                                {{ $pkg->description }}
                            </p>

                            <!-- Price Display -->
                            <div class="mb-8 pb-6 border-b {{ $isPopular ? 'border-amber-500/30' : 'border-white/10' }}">
                                @if($pkg->original_price > $pkg->promo_price)
                                    <span class="text-xs {{ $isPopular ? 'text-slate-400' : 'text-slate-500' }} line-through block">
                                        {{ $pkg->formatted_original_price }}
                                    </span>
                                @endif
                                <div class="flex items-baseline gap-1">
                                    <span class="text-3xl sm:text-4xl lg:text-5xl font-extrabold {{ $isPopular ? 'text-amber-400' : 'text-white' }} font-cinzel">
                                        {{ $pkg->formatted_promo_price }}
                                    </span>
                                    <span class="text-xs {{ $isPopular ? 'text-slate-300' : 'text-slate-400' }}">/ acara</span>
                                </div>
                            </div>

                            <!-- Feature List -->
                            <ul class="space-y-3.5 text-xs {{ $isPopular ? 'text-slate-200' : 'text-slate-300' }} mb-8">
                                @if(is_array($pkg->features))
                                    @foreach($pkg->features as $feat)
                                        @php
                                            $isIncluded = is_array($feat) ? ($feat['included'] ?? true) : true;
                                            $featText = is_array($feat) ? ($feat['text'] ?? '') : $feat;
                                        @endphp
                                        @if($isIncluded)
                                            <li class="flex items-center gap-3">
                                                <i class="fa-solid {{ $isPopular ? 'fa-circle-check text-amber-400' : 'fa-check text-emerald-400' }} text-sm"></i>
                                                <span>{!! $featText !!}</span>
                                            </li>
                                        @else
                                            <li class="flex items-center gap-3 text-slate-500">
                                                <i class="fa-solid fa-xmark text-slate-600 text-sm"></i>
                                                <span class="line-through">{!! $featText !!}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <!-- CTA Button -->
                        @if($isPopular)
                            <a href="{{ $pkgWaUrl }}" target="_blank" class="w-full py-4 px-6 rounded-2xl gold-btn text-slate-950 font-extrabold text-xs tracking-wider uppercase text-center transition flex items-center justify-center gap-2">
                                <i class="fa-brands fa-whatsapp text-base"></i>
                                <span>Pesan {{ $pkg->name }} Sekarang</span>
                            </a>
                        @else
                            <a href="{{ $pkgWaUrl }}" target="_blank" class="w-full py-3.5 px-6 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs tracking-wider uppercase text-center transition flex items-center justify-center gap-2">
                                <i class="fa-brands fa-whatsapp text-sm text-green-400"></i>
                                <span>Pilih {{ $pkg->name }}</span>
                            </a>
                        @endif

                    </div>
                @endforeach

            </div>

            <!-- Custom / Enterprise Banner -->
            <div class="mt-12 p-6 sm:p-8 rounded-3xl bg-white/[0.02] border border-white/10 flex flex-col sm:flex-row items-center justify-between gap-6 text-center sm:text-left max-w-6xl mx-auto">
                <div>
                    <h4 class="text-base sm:text-lg font-bold text-white mb-1">Butuh Custom Domain (.com) atau Paket Khusus Wedding Organizer?</h4>
                    <p class="text-xs text-slate-400">Kami menyediakan kemitraan khusus untuk Wedding Organizer, fotografer, atau paket multi-acara.</p>
                </div>
                <a href="https://wa.me/{{ $adminPhone }}?text=Halo%20Admin,%20saya%20ingin%20konsultasi%20paket%20Custom%20Domain%20/%20Kemitraan%20Wedding%20Organizer." target="_blank" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-xs font-semibold text-slate-200 whitespace-nowrap transition">
                    💬 Konsultasi Khusus WO ↗
                </a>
            </div>
        </div>
    </section>

    <!-- ================= KATALOG 22 TEMA SHOWCASE DENGAN 3 EDISI ================= -->
    <section id="tema" class="py-24 relative bg-slate-950/70 border-t border-white/10 overflow-hidden">
        <!-- Ambient Glow -->
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-amber-500/5 rounded-full blur-[160px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold font-cinzel mb-2">Desain Sultan &amp; Berkelas</p>
                <h2 class="text-3xl sm:text-5xl font-bold font-cinzel text-white mb-4">22 Pilihan Tema Visual Eksklusif</h2>
                <p class="text-sm text-slate-300">
                    Tersedia dalam 3 tingkatan edisi mewah: <span class="text-indigo-300 font-semibold">💎 Platinum Sultan VIP</span>, <span class="text-amber-300 font-semibold">👑 Gold Royal Luxury</span>, dan <span class="text-slate-300 font-semibold">🥈 Silver Minimalist</span>. Lengkap dengan motif ornamen kembang &amp; efek partikel animasi interaktif.
                </p>
            </div>

            <!-- Interactive Category Filter Tabs -->
            <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 mb-12">
                <button type="button" onclick="filterThemeEditions('all', this)" class="theme-filter-btn px-5 py-2.5 rounded-full text-xs font-bold transition bg-amber-500 text-slate-950 border border-amber-500 shadow-lg shadow-amber-500/30">
                    <span>✨ Semua Edisi (22 Tema)</span>
                </button>
                <button type="button" onclick="filterThemeEditions('platinum', this)" class="theme-filter-btn px-5 py-2.5 rounded-full text-xs font-bold transition bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 hover:border-indigo-400/40">
                    <span>💎 Platinum Sultan VIP (4 Pilihan)</span>
                </button>
                <button type="button" onclick="filterThemeEditions('gold', this)" class="theme-filter-btn px-5 py-2.5 rounded-full text-xs font-bold transition bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 hover:border-amber-400/40">
                    <span>👑 Gold Royal Luxury (11 Pilihan)</span>
                </button>
                <button type="button" onclick="filterThemeEditions('silver', this)" class="theme-filter-btn px-5 py-2.5 rounded-full text-xs font-bold transition bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 hover:border-slate-400/40">
                    <span>🥈 Silver Minimalist (7 Pilihan)</span>
                </button>
            </div>

            <!-- Theme Cards Responsive Grid (22 Pilihan) -->
            <div id="theme-cards-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @php
                    $allShowcaseThemes = [
                        // 💎 PLATINUM SULTAN VIP (4)
                        [
                            'edition' => 'platinum',
                            'key' => 'platinum-diamond',
                            'name' => 'Platinum Diamond VIP',
                            'badge' => '💎 PLATINUM VIP',
                            'badge_bg' => 'bg-indigo-500/20 text-indigo-200 border-indigo-500/40',
                            'tag' => '💎 Flagship Diamond',
                            'desc' => 'Gemerlap kristal berlian holografik & frosted glass ultra mewah berkelas tinggi.',
                            'motif' => 'Kristal Berlian Holografik',
                            'bg' => '#0b0f19',
                            'border' => '#818cf8',
                            'accent' => '#e0e7ff',
                            'swatches' => ['#e0e7ff', '#818cf8', '#0b0f19'],
                        ],
                        [
                            'edition' => 'platinum',
                            'key' => 'obsidian-gold',
                            'name' => 'Obsidian Gold Sultan VIP',
                            'badge' => '💎 PLATINUM VIP',
                            'badge_bg' => 'bg-amber-500/20 text-amber-200 border-amber-500/40',
                            'tag' => '👑 Sultan 24K Gold',
                            'desc' => 'Latar onyx pekat ningrat & lelehan emas murni 24K kilau abadi.',
                            'motif' => 'Bunga Damask Emas 24K',
                            'bg' => '#070709',
                            'border' => '#f59e0b',
                            'accent' => '#fbbf24',
                            'swatches' => ['#fbbf24', '#f59e0b', '#070709'],
                        ],
                        [
                            'edition' => 'platinum',
                            'key' => 'amethyst-vip',
                            'name' => 'Imperial Amethyst VIP',
                            'badge' => '💎 PLATINUM VIP',
                            'badge_bg' => 'bg-purple-500/20 text-purple-200 border-purple-500/40',
                            'tag' => '💜 Imperial Purple',
                            'desc' => 'Ungu beludru ningrat kerajaan & sulur emas arsitektur barok bangsawan.',
                            'motif' => 'Sulur Mawar Amethyst Barok',
                            'bg' => '#11071c',
                            'border' => '#c084fc',
                            'accent' => '#f3e8ff',
                            'swatches' => ['#f3e8ff', '#c084fc', '#11071c'],
                        ],
                        [
                            'edition' => 'platinum',
                            'key' => 'baroque-gold',
                            'name' => 'Grand Palace Baroque VIP',
                            'badge' => '💎 PLATINUM VIP',
                            'badge_bg' => 'bg-amber-500/20 text-amber-200 border-amber-500/40',
                            'tag' => '🏰 Grand Palace',
                            'desc' => 'Kemegahan istana Versailles Eropa & ornamen emas arsitektur barok klasik.',
                            'motif' => 'Ornamen Versailles Barok',
                            'bg' => '#140d05',
                            'border' => '#d97706',
                            'accent' => '#fef3c7',
                            'swatches' => ['#fef3c7', '#d97706', '#140d05'],
                        ],

                        // 👑 GOLD ROYAL LUXURY (11)
                        [
                            'edition' => 'gold',
                            'key' => 'gold',
                            'name' => 'Royal Gold Luxury',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                            'tag' => '👑 #1 Best Seller',
                            'desc' => 'Emas berkilau klasik & latar gading mewah — tema paling banyak disukai pengantin.',
                            'motif' => 'Bunga Mawar Damask Emas',
                            'bg' => '#1c170d',
                            'border' => '#c59d3f',
                            'accent' => '#f5df9a',
                            'swatches' => ['#f5df9a', '#c59d3f', '#282115'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'midnight',
                            'name' => 'Midnight Royal',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                            'tag' => '✨ Dark Luxury',
                            'desc' => 'Malam bertabur stardust emas bangsawan yang anggun, elegan dan memikat.',
                            'motif' => 'Melati Malam & Stardust',
                            'bg' => '#0f121b',
                            'border' => '#e6c35c',
                            'accent' => '#ffe082',
                            'swatches' => ['#ffe082', '#e6c35c', '#0f121b'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'emerald',
                            'name' => 'Emerald Grandeur',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                            'tag' => '💎 Sultan Emerald',
                            'desc' => 'Zamrud kerajaan megah berpadu kaligrafi arabesque emas yang berwibawa.',
                            'motif' => 'Teratai Zamrud Arabesque',
                            'bg' => '#0a1813',
                            'border' => '#10b981',
                            'accent' => '#6ee7b7',
                            'swatches' => ['#6ee7b7', '#10b981', '#0a1813'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'ruby-velvet',
                            'name' => 'Ruby Velvet',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-rose-500/20 text-rose-300 border-rose-500/40',
                            'tag' => '🌹 Imperial Red',
                            'desc' => 'Merah marun beludru romantis & kilau emas ningrat yang menyala penuh cinta.',
                            'motif' => 'Buket Mawar Victorian',
                            'bg' => '#18090f',
                            'border' => '#e11d48',
                            'accent' => '#fda4af',
                            'swatches' => ['#fda4af', '#e11d48', '#18090f'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'sapphire-starlight',
                            'name' => 'Celestial Sapphire',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-sky-500/20 text-sky-300 border-sky-500/40',
                            'tag' => '🌌 Starlight',
                            'desc' => 'Biru safir malam bertabur gemerlap bintang kosmik yang puitis dan dalam.',
                            'motif' => 'Lily Kosmik Safir',
                            'bg' => '#091322',
                            'border' => '#0284c7',
                            'accent' => '#7dd3fc',
                            'swatches' => ['#7dd3fc', '#0284c7', '#091322'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'rose',
                            'name' => 'Rose Velvet',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-pink-500/20 text-pink-300 border-pink-500/40',
                            'tag' => '💖 Romantis',
                            'desc' => 'Mawar merah muda lembut & puitis yang memancarkan kehangatan asmara.',
                            'motif' => 'Mawar Renda Mekar',
                            'bg' => '#2a141e',
                            'border' => '#db2777',
                            'accent' => '#fbcfe8',
                            'swatches' => ['#fbcfe8', '#db2777', '#fffafd'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'cherry-blossom',
                            'name' => 'Sakura Romance',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-pink-500/20 text-pink-300 border-pink-500/40',
                            'tag' => '🌸 Spring Blossom',
                            'desc' => 'Kelopak bunga sakura mekar di musim semi dengan sentuhan cinta murni.',
                            'motif' => 'Sakura Mekar & Kelopak',
                            'bg' => '#2b1420',
                            'border' => '#ec4899',
                            'accent' => '#fbcfe8',
                            'swatches' => ['#fbcfe8', '#ec4899', '#fff6f9'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'lavender',
                            'name' => 'Lavender Dream',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-purple-500/20 text-purple-300 border-purple-500/40',
                            'tag' => '💜 Poetic',
                            'desc' => 'Ungu lavender anggun, manis & syahdu khas perkebunan bunga Provence.',
                            'motif' => 'Lavender Provence',
                            'bg' => '#1d0e2c',
                            'border' => '#9333ea',
                            'accent' => '#d8b4fe',
                            'swatches' => ['#d8b4fe', '#9333ea', '#faf7ff'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'peach-sunset',
                            'name' => 'Peach Sunset',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-orange-500/20 text-orange-300 border-orange-500/40',
                            'tag' => '🌅 Golden Dusk',
                            'desc' => 'Kehangatan temaram senja peach & jingga keemasan yang menawan hati.',
                            'motif' => 'Dahlia Bohemian Senja',
                            'bg' => '#28150c',
                            'border' => '#ea580c',
                            'accent' => '#fed7aa',
                            'swatches' => ['#fed7aa', '#ea580c', '#fffaf5'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'sweet-magenta',
                            'name' => 'Orchid Magenta',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-fuchsia-500/20 text-fuchsia-300 border-fuchsia-500/40',
                            'tag' => '🌺 Cinta Abadi',
                            'desc' => 'Pesona anggrek magenta romantis lambang kesetiaan dan cinta abadi.',
                            'motif' => 'Anggrek Tropis Kasih',
                            'bg' => '#260d28',
                            'border' => '#c026d3',
                            'accent' => '#f0abfc',
                            'swatches' => ['#f0abfc', '#c026d3', '#fdf8ff'],
                        ],
                        [
                            'edition' => 'gold',
                            'key' => 'forest-mist',
                            'name' => 'Deep Forest & Pine',
                            'badge' => '👑 GOLD ROYAL',
                            'badge_bg' => 'bg-green-500/20 text-green-300 border-green-500/40',
                            'tag' => '🌲 Enchanted',
                            'desc' => 'Hutan pinus misterius & bias sinar emas alami yang menyejukkan mata.',
                            'motif' => 'Melati Hutan & Pakis Hijau',
                            'bg' => '#091711',
                            'border' => '#16a34a',
                            'accent' => '#86efac',
                            'swatches' => ['#86efac', '#16a34a', '#091711'],
                        ],

                        // 🥈 SILVER EDITION (7)
                        [
                            'edition' => 'silver',
                            'key' => 'silver',
                            'name' => 'Silver Monochrome Luxury',
                            'badge' => '🥈 SILVER EDITION',
                            'badge_bg' => 'bg-slate-500/20 text-slate-200 border-slate-400/40',
                            'tag' => '🥈 Modern Chrome',
                            'desc' => 'Perak chrome elegan & kristal frosted glass minimalis modern kontemporer.',
                            'motif' => 'Camellia Perak Chrome',
                            'bg' => '#181e28',
                            'border' => '#94a3b8',
                            'accent' => '#f1f5f9',
                            'swatches' => ['#f1f5f9', '#cbd5e1', '#64748b'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'classic-ivory',
                            'name' => 'Pure Minimalist Ivory',
                            'badge' => '🥈 SILVER EDITION',
                            'badge_bg' => 'bg-stone-500/20 text-stone-200 border-stone-400/40',
                            'tag' => '🕊️ Clean Luxury',
                            'desc' => 'Putih gading minimalis modern, anggun, bersih & bernuansa champagne.',
                            'motif' => 'Magnolia Line-Art Ivory',
                            'bg' => '#1e1c18',
                            'border' => '#b39050',
                            'accent' => '#f2ebd9',
                            'swatches' => ['#f2ebd9', '#c9a764', '#1f1d18'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'sage',
                            'name' => 'Botanical Sage',
                            'badge' => '🥈 SILVER EDITION',
                            'badge_bg' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/40',
                            'tag' => '🌿 Nature Fresh',
                            'desc' => 'Hijau zaitun segar menenangkan, sejuk & nuansa botanical alami.',
                            'motif' => 'Peony & Eukaliptus',
                            'bg' => '#152019',
                            'border' => '#628c74',
                            'accent' => '#eef4f0',
                            'swatches' => ['#eef4f0', '#628c74', '#273d30'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'ocean-breeze',
                            'name' => 'Ocean Pearl Azure',
                            'badge' => '🥈 SILVER EDITION',
                            'badge_bg' => 'bg-sky-500/20 text-sky-200 border-sky-400/40',
                            'tag' => '🌊 Coastal Breeze',
                            'desc' => 'Biru laut segar, kilau mutiara pesisir & hembusan angin sepoi pantai.',
                            'motif' => 'Kamboja & Teratai Laut',
                            'bg' => '#0d1e2b',
                            'border' => '#0284c7',
                            'accent' => '#e0f2fe',
                            'swatches' => ['#e0f2fe', '#38bdf8', '#0284c7'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'mocha-latte',
                            'name' => 'Vintage Mocha Latte',
                            'badge' => '🥈 SILVER EDITION',
                            'badge_bg' => 'bg-amber-700/20 text-amber-200 border-amber-600/40',
                            'tag' => '☕ Warm Classic',
                            'desc' => 'Cokelat espresso hangat & nostalgia manis bernuansa vintage bersahaja.',
                            'motif' => 'Camellia & Sulur Kopi',
                            'bg' => '#1e140d',
                            'border' => '#8d5b3b',
                            'accent' => '#f3ece3',
                            'swatches' => ['#f3ece3', '#b08968', '#59361e'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'terracotta',
                            'name' => 'Rustic Terracotta',
                            'badge' => '🥈 SILVER EDITION',
                            'badge_bg' => 'bg-rose-700/20 text-rose-200 border-rose-600/40',
                            'tag' => '🍂 Boho Earthy',
                            'desc' => 'Bata terakota hangat berbalut nuansa rustic & bohemian estetik masa kini.',
                            'motif' => 'Daisy & Matahari Boho',
                            'bg' => '#24120c',
                            'border' => '#c2593f',
                            'accent' => '#f8ede4',
                            'swatches' => ['#f8ede4', '#e07a5f', '#8c321c'],
                        ],
                        [
                            'edition' => 'silver',
                            'key' => 'monochrome-luxe',
                            'name' => 'Monochrome Noir',
                            'badge' => '🥈 SILVER EDITION',
                            'badge_bg' => 'bg-slate-500/20 text-slate-100 border-slate-300/40',
                            'tag' => '🖤 Haute Couture',
                            'desc' => 'Hitam putih modern editorial bergaya majalah fashion dan tipografi chic.',
                            'motif' => 'Lotus Art Deco Noir',
                            'bg' => '#121214',
                            'border' => '#ffffff',
                            'accent' => '#fafafa',
                            'swatches' => ['#ffffff', '#a1a1aa', '#121214'],
                        ],
                    ];
                @endphp

                @foreach($allShowcaseThemes as $st)
                    <div 
                        class="pricing-theme-card flex flex-col justify-between p-5 rounded-2xl border relative overflow-hidden backdrop-blur-md" 
                        data-edition="{{ $st['edition'] }}"
                        style="background-color: {{ $st['bg'] }}; border-color: {{ $st['border'] }}55; box-shadow: 0 10px 30px -10px {{ $st['border'] }}33;"
                    >
                        <div>
                            <!-- Header: Edition Badge & Swatches -->
                            <div class="flex items-center justify-between gap-2 mb-3.5">
                                <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border {{ $st['badge_bg'] }} tracking-wider">
                                    {{ $st['badge'] }}
                                </span>

                                <!-- 3 Color Swatches -->
                                <div class="flex items-center gap-1 bg-black/40 px-2 py-1 rounded-full border border-white/10">
                                    @foreach($st['swatches'] as $c)
                                        <span class="w-3 h-3 rounded-full border border-black/30 inline-block" style="background: {{ $c }};"></span>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Tag & Title -->
                            <div class="mb-2">
                                <span class="text-[11px] font-semibold text-amber-300/90 block mb-0.5">{{ $st['tag'] }}</span>
                                <h4 class="text-base font-bold text-white font-cinzel leading-snug tracking-wide" style="color: {{ $st['accent'] }};">
                                    {{ $st['name'] }}
                                </h4>
                            </div>

                            <!-- Description -->
                            <p class="text-xs text-slate-300/80 leading-relaxed mb-4">
                                {{ $st['desc'] }}
                            </p>
                        </div>

                        <div>
                            <!-- Motif Indicator -->
                            <div class="flex items-center gap-1.5 text-[11px] text-slate-300 bg-white/5 px-2.5 py-1.5 rounded-lg border border-white/5 mb-4">
                                <span>🌸</span>
                                <span class="truncate">Motif: <strong class="text-white">{{ $st['motif'] }}</strong></span>
                            </div>

                            <!-- Action Button -->
                            <a href="{{ $demoUrl }}?theme={{ $st['key'] }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-semibold text-white text-center transition flex items-center justify-center gap-2 hover:border-amber-400/50">
                                <span>👁️ Lihat Demo Tema</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-amber-400"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bottom CTA Banner -->
            <div class="mt-14 p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-amber-500/10 via-indigo-500/10 to-amber-500/10 border border-amber-500/30 flex flex-col sm:flex-row items-center justify-between gap-6 text-center sm:text-left">
                <div>
                    <h4 class="text-base sm:text-lg font-bold text-white mb-1 font-cinzel">Ingin Mencoba Tema Langsung di Handphone Anda?</h4>
                    <p class="text-xs text-slate-300">Buka live demo interaktif kami dan rasakan pengalaman alunan musik, efek stardust, dan animasi buka undangan secara nyata.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ $demoUrl }}" target="_blank" class="gold-btn px-6 py-3 rounded-xl text-slate-950 font-bold text-xs tracking-wider uppercase whitespace-nowrap inline-flex items-center gap-2">
                        <span>Buka Live Demo</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Theme Filter Tab Script -->
    <script>
        function filterThemeEditions(edition, btn) {
            const cards = document.querySelectorAll('.pricing-theme-card');
            const buttons = document.querySelectorAll('.theme-filter-btn');
            
            // Reset buttons styling
            buttons.forEach(b => {
                b.classList.remove('bg-amber-500', 'text-slate-950', 'border-amber-500', 'shadow-lg', 'shadow-amber-500/30');
                b.classList.add('bg-white/5', 'text-slate-300', 'border-white/10');
            });
            
            // Highlight active button
            btn.classList.add('bg-amber-500', 'text-slate-950', 'border-amber-500', 'shadow-lg', 'shadow-amber-500/30');
            btn.classList.remove('bg-white/5', 'text-slate-300', 'border-white/10');
            
            // Filter cards
            cards.forEach(card => {
                if (edition === 'all' || card.dataset.edition === edition) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>

    <!-- ================= CARA PEMESANAN MUDAH ================= -->
    <section id="cara-pesan" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold font-cinzel mb-2">Sangat Mudah &amp; Cepat</p>
                <h2 class="text-2xl sm:text-4xl font-bold font-cinzel text-white mb-4">3 Langkah Praktis Pesan Undangan</h2>
                <p class="text-sm text-slate-400">Tidak perlu keahlian teknis apapun. Tim kami siap membantu proses input data Anda sampai beres.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass-card rounded-3xl p-8 text-center relative">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 font-cinzel font-bold text-2xl flex items-center justify-center mx-auto mb-6">
                        1
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Pilih Paket &amp; Hubungi Kami</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Pilih paket yang sesuai kebutuhan Anda (Silver, Gold, atau Platinum), lalu klik tombol pesan untuk terhubung via WhatsApp.
                    </p>
                </div>

                <div class="glass-card rounded-3xl p-8 text-center relative">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 font-cinzel font-bold text-2xl flex items-center justify-center mx-auto mb-6">
                        2
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Kirim Data Acara &amp; Foto</h3>
                    <p class="text-xs text-slate-400 leading-relaxed mb-4">
                        Kirimkan detail nama kedua mempelai, tanggal &amp; lokasi akad/resepsi, lagu pilihan YouTube, foto prewedding, serta rekening bank.
                    </p>
                    <button type="button" onclick="openOrderTemplateModal()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500/20 text-amber-300 border border-amber-500/30 text-xs font-semibold transition">
                        <span>📋</span>
                        <span>Lihat Format Pesan WA</span>
                    </button>
                </div>

                <div class="glass-card rounded-3xl p-8 text-center relative">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 font-cinzel font-bold text-2xl flex items-center justify-center mx-auto mb-6">
                        3
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Undangan Siap Disebarkan!</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Dalam waktu 1x24 jam undangan Anda sudah online. Gunakan fitur Generator Link untuk langsung membagikan ke ribuan kontak WhatsApp.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= TESTIMONI PENGANTIN ================= -->
    <section id="testimonials" class="py-20 relative bg-slate-950/60 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6">
                <div class="max-w-2xl">
                    <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold font-cinzel mb-2">Kisah Bahagia &amp; Ulasan Klien</p>
                    <h2 class="text-2xl sm:text-4xl font-bold font-cinzel text-white mb-3">Apa Kata Pasangan yang Telah Menikah?</h2>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                        Pengalaman nyata dari pasangan yang telah mempercayakan pembuatan undangan pernikahan digital mereka bersama kami.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <button type="button" onclick="openTestimonialModal()" class="gold-btn px-6 py-3 rounded-xl text-slate-950 font-bold text-xs tracking-wider uppercase inline-flex items-center gap-2 shadow-lg shadow-amber-500/20 hover:scale-105 transition">
                        <span>✍️</span>
                        <span>Beri Ulasan / Testimoni</span>
                    </button>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-8 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs sm:text-sm flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="text-lg">🎉</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-white font-bold">&times;</button>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($testimonials as $testi)
                    <div class="glass-card rounded-2xl p-6 flex flex-col justify-between hover:border-amber-500/40 transition group">
                        <div>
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
                                    <span class="px-2 py-0.5 rounded-full bg-pink-500/10 border border-pink-500/30 text-pink-300 text-[10px] font-bold uppercase tracking-wider">
                                        ⭐ Sorotan
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-semibold">
                                        {{ $testi->package_used ?? 'Gold Edition' }}
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-6 italic">
                                "{{ $testi->message ?? '' }}"
                            </p>
                        </div>

                        <div class="flex items-center gap-3 pt-4 border-t border-white/10">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-amber-500/30 to-amber-600/20 border border-amber-500/30 text-amber-300 flex items-center justify-center font-bold text-xs flex-shrink-0 group-hover:scale-105 transition">
                                {{ $testi->initials ?? 'W' }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-xs font-bold text-white truncate">{{ $testi->names ?? 'Pasangan Bahagia' }}</div>
                                <div class="text-[10px] text-slate-400 flex items-center gap-1.5 truncate">
                                    <span>📍 {{ $testi->wedding_city ?? 'Indonesia' }}</span>
                                    <span>•</span>
                                    <span class="text-emerald-400">✓ Terverifikasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 p-6 glass-card rounded-2xl">
                        <div class="text-3xl mb-3">💬</div>
                        <h4 class="text-base font-bold text-white mb-1">Belum Ada Ulasan yang Ditampilkan</h4>
                        <p class="text-xs text-slate-400 mb-4">Jadilah pasangan pertama yang membagikan cerita dan pengalaman bahagia Anda bersama kami.</p>
                        <button type="button" onclick="openTestimonialModal()" class="gold-btn px-5 py-2.5 rounded-xl text-slate-950 font-bold text-xs tracking-wider uppercase">
                            Tulis Ulasan Sekarang
                        </button>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ================= FAQ ================= -->
    <section id="faq" class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <p class="text-xs uppercase tracking-widest text-amber-400 font-semibold font-cinzel mb-2">Punya Pertanyaan?</p>
                <h2 class="text-2xl sm:text-4xl font-bold font-cinzel text-white mb-4">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="space-y-4">
                @php
                    $faqs = $promoSettings->faqs ?? [];
                @endphp

                @foreach($faqs as $faq)
                    <details class="glass-card rounded-2xl p-6 cursor-pointer group">
                        <summary class="font-bold text-sm text-white flex justify-between items-center list-none">
                            <span>{{ $faq['question'] ?? '' }}</span>
                            <span class="text-amber-400 group-open:rotate-180 transition-transform">▼</span>
                        </summary>
                        <p class="text-xs text-slate-300 mt-4 leading-relaxed">
                            {!! $faq['answer'] ?? '' !!}
                        </p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= CTA BANNER ================= -->
    <section class="py-20 relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card-gold rounded-3xl p-8 sm:p-14 text-center relative overflow-hidden">
                <div class="max-w-2xl mx-auto relative z-10">
                    <span class="text-xs font-bold font-cinzel tracking-widest text-amber-300 uppercase block mb-3">Wujudkan Undangan Impian Anda</span>
                    <h2 class="text-3xl sm:text-4xl font-bold font-cinzel text-white mb-4">Siap Membagikan Kebahagiaan Anda?</h2>
                    <p class="text-sm text-slate-300 mb-8 leading-relaxed font-light">
                        Pesan undangan digital Anda sekarang juga dengan harga promo terbaik. Konsultasikan konsep dan tema pernikahan Anda dengan tim kami via WhatsApp.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="https://wa.me/{{ $adminPhone }}?text=Halo%20Admin,%20saya%20ingin%20konsultasi%20dan%20pesan%20undangan%20pernikahan%20digital." target="_blank" class="w-full sm:w-auto gold-btn px-8 py-4 rounded-2xl text-slate-950 font-bold text-xs tracking-wider uppercase inline-flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>Chat WhatsApp Admin Sekarang</span>
                        </a>
                        <a href="{{ $demoUrl }}" target="_blank" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-xs font-semibold text-white transition">
                            👁️ Lihat Live Demo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="py-12 border-t border-white/10 bg-slate-950 text-slate-400 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold">
                    💍
                </div>
                <div>
                    <strong class="text-white font-cinzel block">The Wedding Invitation Studio</strong>
                    <span class="text-[11px] text-slate-500">Platform Undangan Pernikahan Digital Elegan</span>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ $demoUrl }}" target="_blank" class="hover:text-amber-400 transition">Live Demo</a>
                <a href="{{ $generatorUrl }}" target="_blank" class="hover:text-amber-400 transition">Link Generator</a>
                <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-400 transition">Portal Admin</a>
            </div>

            <p class="text-slate-500 font-cinzel text-[11px]">
                &copy; {{ date('Y') }} The Wedding Invitation. All Rights Reserved.
            </p>
        </div>
    </footer>

    <!-- ================= FLOATING WHATSAPP BUTTON ================= -->
    <a href="https://wa.me/{{ $adminPhone }}?text=Halo%20Admin,%20saya%20tertarik%20dengan%20undangan%20digital%20pernikahan.%20Bisa%20info%20lebih%20lanjut?" target="_blank" class="fixed bottom-6 right-6 z-50 flex items-center gap-2.5 px-4 py-3 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs tracking-wide shadow-xl shadow-emerald-900/50 hover:scale-105 transition active:scale-95" title="Chat via WhatsApp">
        <i class="fa-brands fa-whatsapp text-lg"></i>
        <span class="hidden sm:inline">Tanya Kami di WhatsApp</span>
    </a>

    <!-- ================= MODAL: TULIS ULASAN / TESTIMONI KLIEN ================= -->
    <div id="testimonialModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300">
        <div class="glass-card rounded-3xl max-w-lg w-full p-6 sm:p-8 relative border border-amber-500/30 max-h-[90vh] overflow-y-auto shadow-2xl shadow-amber-500/10">
            <!-- Close Button -->
            <button type="button" onclick="closeTestimonialModal()" class="absolute top-5 right-5 text-slate-400 hover:text-white text-xl w-8 h-8 rounded-full bg-white/5 flex items-center justify-center transition">
                &times;
            </button>

            <!-- Modal Header -->
            <div class="mb-6 text-center">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-xl mx-auto mb-3">
                    ✍️
                </div>
                <h3 class="text-xl font-bold font-cinzel text-white">Bagikan Cerita Bahagia Anda</h3>
                <p class="text-xs text-slate-400 mt-1">Ulasan Anda sangat berarti bagi kami dan menjadi inspirasi bagi calon pengantin lainnya.</p>
            </div>

            <!-- Form -->
            <form action="{{ route('pricing.testimonial') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Nama Pasangan Pengantin <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" name="names" required placeholder="Contoh: Rian & Amanda" class="w-full px-4 py-3 rounded-xl bg-slate-900/80 border border-white/10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-amber-400 transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Kota / Domisili
                        </label>
                        <input type="text" name="wedding_city" placeholder="Contoh: Jakarta Selatan" class="w-full px-4 py-3 rounded-xl bg-slate-900/80 border border-white/10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-amber-400 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Pilihan Paket / Tema
                        </label>
                        <select name="package_used" class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400 transition">
                            <option value="Silver Edition">Silver Edition</option>
                            <option value="Gold Edition" selected>Gold Edition</option>
                            <option value="Platinum Sultan VIP">Platinum Sultan VIP</option>
                            <option value="Custom Exclusive">Custom Exclusive</option>
                        </select>
                    </div>
                </div>

                <!-- Rating Stars Selection -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Rating Kepuasan <span class="text-rose-400">*</span>
                    </label>
                    <div class="flex items-center gap-2 p-3 rounded-xl bg-slate-900/80 border border-white/10">
                        <div id="starContainer" class="flex text-amber-400 text-xl gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-star star-item" data-rating="1" onclick="setRating(1)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="2" onclick="setRating(2)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="3" onclick="setRating(3)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="4" onclick="setRating(4)"></i>
                            <i class="fa-solid fa-star star-item" data-rating="5" onclick="setRating(5)"></i>
                        </div>
                        <input type="hidden" id="ratingInput" name="rating" value="5">
                        <span id="ratingLabel" class="text-xs text-amber-300 font-semibold ml-2">Sangat Puas (5/5)</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Pesan Ulasan &amp; Pengalaman <span class="text-rose-400">*</span>
                    </label>
                    <textarea name="message" rows="4" required placeholder="Ceritakan kepuasan Anda dan tanggapan para tamu saat menerima undangan digital ini..." class="w-full px-4 py-3 rounded-xl bg-slate-900/80 border border-white/10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-amber-400 transition resize-none"></textarea>
                </div>

                <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-[11px] text-amber-300 flex items-start gap-2">
                    <span class="text-sm">🛡️</span>
                    <span>Testimoni yang Anda kirimkan akan ditinjau dan dimoderasi terlebih dahulu oleh admin kami sebelum ditayangkan secara publik.</span>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="closeTestimonialModal()" class="px-5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button type="submit" class="gold-btn px-6 py-2.5 rounded-xl text-slate-950 font-bold text-xs tracking-wider uppercase inline-flex items-center gap-2">
                        <span>🚀 Kirim Ulasan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL: FORMAT FORMULIR PEMESANAN WHATSAPP ================= -->
    <div id="orderTemplateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden transition-all duration-300">
        <div class="glass-card rounded-3xl max-w-xl w-full p-6 sm:p-8 relative border border-amber-500/30 max-h-[90vh] overflow-y-auto shadow-2xl shadow-amber-500/10">
            <!-- Close Button -->
            <button type="button" onclick="closeOrderTemplateModal()" class="absolute top-5 right-5 text-slate-400 hover:text-white text-xl w-8 h-8 rounded-full bg-white/5 flex items-center justify-center transition">
                &times;
            </button>

            <!-- Header -->
            <div class="mb-5">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-lg">
                        📋
                    </div>
                    <div>
                        <h3 class="text-lg font-bold font-cinzel text-white">Format Formulir Data Pemesanan</h3>
                        <p class="text-xs text-slate-400">Salin formulir ini, lengkapi datanya, lalu kirimkan ke WhatsApp Admin</p>
                    </div>
                </div>
            </div>

            <!-- Preformatted Text Box -->
            <div class="relative mb-5">
                <textarea 
                    id="clientTemplateText" 
                    rows="14" 
                    readonly 
                    class="w-full px-4 py-3 rounded-2xl bg-slate-900 border border-white/15 text-slate-200 font-mono text-[11px] leading-relaxed focus:outline-none select-all"
                >{{ $orderTemplate }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <button type="button" id="copyTemplateBtn" onclick="copyClientTemplate()" class="w-full sm:w-auto px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white text-xs font-bold inline-flex items-center justify-center gap-2 transition">
                    <span id="copyBtnIcon">📋</span>
                    <span id="copyBtnText">Salin Teks Format</span>
                </button>

                <a href="https://wa.me/{{ $adminPhone }}?text=Halo%20Admin,%20saya%20ingin%20mengirimkan%20data%20formulir%20pemesanan%20undangan%20pernikahan." target="_blank" class="w-full sm:w-auto gold-btn px-6 py-3 rounded-xl text-slate-950 font-bold text-xs tracking-wider uppercase inline-flex items-center justify-center gap-2">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Kirim ke WhatsApp Admin</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= JAVASCRIPT MODAL & RATING HANDLERS ================= -->
    <script>
        // Modal Handlers
        function openTestimonialModal() {
            const modal = document.getElementById('testimonialModal');
            modal.classList.remove('hidden');
        }

        function closeTestimonialModal() {
            const modal = document.getElementById('testimonialModal');
            modal.classList.add('hidden');
        }

        function openOrderTemplateModal() {
            const modal = document.getElementById('orderTemplateModal');
            modal.classList.remove('hidden');
        }

        function closeOrderTemplateModal() {
            const modal = document.getElementById('orderTemplateModal');
            modal.classList.add('hidden');
        }

        // Star Rating Selection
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

        // Copy Order Template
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

        // Close on backdrop click
        window.addEventListener('click', function(e) {
            const tModal = document.getElementById('testimonialModal');
            const oModal = document.getElementById('orderTemplateModal');
            if (e.target === tModal) closeTestimonialModal();
            if (e.target === oModal) closeOrderTemplateModal();
        });
    </script>
</body>
</html>
