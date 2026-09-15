<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>The Wedding of {{ $setting->groom_nickname }} &amp; {{ $setting->bride_nickname }}</title>
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Google Fonts: Cormorant Garamond, Great Vibes, Plus Jakarta Sans, Cinzel, Alex Brush, Philosopher -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cinzel:wght@400;600;700;800&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400;1,600&family=Great+Vibes&family=Philosopher:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            serif: ['"Cormorant Garamond"', 'serif'],
            display: ['"Cinzel"', 'serif'],
            script: ['"Great Vibes"', 'cursive'],
            brush: ['"Alex Brush"', 'cursive'],
            philosopher: ['"Philosopher"', 'sans-serif'],
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <!-- Theme & Component Stylesheet (Modular SCSS Source: resources/scss/style.scss) -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  @php
    $isCustomBg = ($setting->background_type ?? 'preset') === 'custom' && !empty($setting->custom_bg_url);
    $customBgRaw = $setting->custom_bg_url ?? '';
    $customBgUrl = !empty($customBgRaw) ? (str_starts_with($customBgRaw, 'http') ? $customBgRaw : asset($customBgRaw)) : '';
    $customBgStyle = $setting->custom_bg_style ?? 'repeat';
    $rawBgOpacity = (int)($setting->custom_bg_opacity ?? 50);
    $bgOpacityPercent = $rawBgOpacity <= 10 ? 50 : $rawBgOpacity;
    $customBgOpacity = $bgOpacityPercent / 100;
    $isDarkTheme = in_array($setting->theme ?? 'gold', ['midnight', 'emerald', 'ruby-velvet', 'sapphire-starlight', 'forest-mist', 'monochrome-luxe', 'platinum-diamond', 'obsidian-gold', 'amethyst-vip', 'baroque-gold']);
    $tintColor = $isDarkTheme ? '15, 18, 27' : '255, 255, 255';
  @endphp
</head>
<body class="theme-{{ $setting->theme ?? 'gold' }} text-stone-200 font-sans min-h-screen flex items-center justify-center overflow-x-hidden select-none p-0 sm:p-4">

  <!-- ================= DESKTOP AMBIENT CORNER ORNAMENTS (WEDDING-INVITATION LUXURY FRAMING) ================= -->
  <div class="hidden lg:block">
    <!-- Top-Left Corner -->
    <svg class="corner-flourish top-4 left-4" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 0 L0 50 Q0 20 20 20 L50 20 Q10 20 10 10 L10 0 Z" fill="var(--primary-accent)" fill-opacity="0.6"/>
      <path d="M5 5 Q35 15 50 45 Q65 15 95 5 Q65 35 45 50 Q65 65 95 95 Q65 75 50 45 Q35 75 5 95 Q25 65 45 50 Q25 35 5 5 Z" fill="var(--primary-accent)" fill-opacity="0.3"/>
      <circle cx="20" cy="20" r="4" fill="var(--primary-accent)"/>
    </svg>
    <!-- Top-Right Corner -->
    <svg class="corner-flourish top-4 right-4 transform rotate-90" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 0 L0 50 Q0 20 20 20 L50 20 Q10 20 10 10 L10 0 Z" fill="var(--primary-accent)" fill-opacity="0.6"/>
      <path d="M5 5 Q35 15 50 45 Q65 15 95 5 Q65 35 45 50 Q65 65 95 95 Q65 75 50 45 Q35 75 5 95 Q25 65 45 50 Q25 35 5 5 Z" fill="var(--primary-accent)" fill-opacity="0.3"/>
      <circle cx="20" cy="20" r="4" fill="var(--primary-accent)"/>
    </svg>
    <!-- Bottom-Left Corner -->
    <svg class="corner-flourish bottom-4 left-4 transform -rotate-90" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 0 L0 50 Q0 20 20 20 L50 20 Q10 20 10 10 L10 0 Z" fill="var(--primary-accent)" fill-opacity="0.6"/>
      <path d="M5 5 Q35 15 50 45 Q65 15 95 5 Q65 35 45 50 Q65 65 95 95 Q65 75 50 45 Q35 75 5 95 Q25 65 45 50 Q25 35 5 5 Z" fill="var(--primary-accent)" fill-opacity="0.3"/>
      <circle cx="20" cy="20" r="4" fill="var(--primary-accent)"/>
    </svg>
    <!-- Bottom-Right Corner -->
    <svg class="corner-flourish bottom-4 right-4 transform rotate-180" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 0 L0 50 Q0 20 20 20 L50 20 Q10 20 10 10 L10 0 Z" fill="var(--primary-accent)" fill-opacity="0.6"/>
      <path d="M5 5 Q35 15 50 45 Q65 15 95 5 Q65 35 45 50 Q65 65 95 95 Q65 75 50 45 Q35 75 5 95 Q25 65 45 50 Q25 35 5 5 Z" fill="var(--primary-accent)" fill-opacity="0.3"/>
      <circle cx="20" cy="20" r="4" fill="var(--primary-accent)"/>
    </svg>
  </div>

  <!-- Audio Player (Auto Replay / Loop) -->
  <audio id="bg-audio-player" loop preload="auto" class="hidden" @if($setting->music_url && !str_contains($setting->music_url, 'youtu')) src="{{ $setting->music_url }}" @endif></audio>

  <!-- YouTube Hidden Background Audio Container -->
  <div id="yt-audio-container" style="position:fixed; top:-9999px; left:-9999px; width:1px; height:1px; opacity:0; pointer-events:none; z-index:-1;">
    <div id="yt-bg-player"></div>
  </div>

  <!-- ================= MAIN INVITATION FRAME (CENTERED MOBILE CANVAS) ================= -->
  <main class="relative w-full max-w-[450px] h-screen sm:h-[95vh] sm:max-h-[880px] sm:rounded-[40px] border-0 sm:border border-white/20 overflow-hidden flex flex-col z-20" style="box-shadow: 0 25px 80px -10px rgba(0,0,0,0.95), 0 0 45px var(--cover-glow);">

    <!-- FLOATING VINYL DISC MUSIC PLAYER (TOP-RIGHT) -->
    <div class="absolute top-4 right-4 z-50 flex items-center gap-2">
      <button onclick="toggleBackgroundAudio(event)" id="floating-music-btn" class="vinyl-disc group active:scale-95 transition" title="Putar / Jeda Musik">
        <span id="music-note-icon" class="absolute -top-1 -right-1 text-xs opacity-0 group-hover:opacity-100 transition">🎵</span>
      </button>
    </div>

    <!-- CANVAS 2D PARTICLE & FLORAL EFFECTS -->
    <canvas id="fx-canvas" class="absolute inset-0 pointer-events-none z-30 w-full h-full"></canvas>

    <!-- ================= FIXED BACKGROUND LAYER ================= -->
    <div id="invitation-bg-layer" class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
      @if($isCustomBg)
        @if($customBgStyle === 'cover')
          <img src="{{ $customBgUrl }}" alt="Wallpaper Undangan" class="w-full h-full object-cover object-center scale-100 transition duration-700">
          <div class="absolute inset-0" style="background: {{ $isDarkTheme ? 'rgba(15, 18, 27, ' . max(0.15, (1 - $customBgOpacity)) . ')' : 'rgba(255, 255, 255, ' . max(0.15, (1 - $customBgOpacity)) . ')' }};"></div>
        @elseif($customBgStyle === 'contain')
          <div class="w-full h-full" style="background-image: url('{{ $customBgUrl }}'); background-size: contain; background-repeat: no-repeat; background-position: center;"></div>
          <div class="absolute inset-0" style="background: {{ $isDarkTheme ? 'rgba(15, 18, 27, ' . max(0.15, (1 - $customBgOpacity)) . ')' : 'rgba(255, 255, 255, ' . max(0.15, (1 - $customBgOpacity)) . ')' }};"></div>
        @else
          <!-- repeat / pattern -->
          <div class="w-full h-full" style="background-image: url('{{ $customBgUrl }}'); background-size: 70px auto; background-repeat: repeat;"></div>
          <div class="absolute inset-0" style="background: {{ $isDarkTheme ? 'rgba(15, 18, 27, ' . max(0.12, (1 - $customBgOpacity)) . ')' : 'rgba(255, 255, 255, ' . max(0.12, (1 - $customBgOpacity)) . ')' }};"></div>
        @endif
      @else
        <!-- Theme Preset Floral SVG Pattern -->
        <div class="w-full h-full" style="background-color: var(--card-bg); background-image: var(--theme-bg-pattern); background-size: 64px 64px; background-repeat: repeat;"></div>
      @endif
      <!-- Subtle Paper Grain Overlay -->
      <div class="absolute inset-0 paper-texture opacity-30 pointer-events-none"></div>
    </div>

    <!-- ================= 💌 COVER / ENVELOPE OPENING SCREEN ================= -->
    <div id="invitation-cover" class="absolute inset-0 z-40 flex flex-col justify-between items-center p-6 sm:p-8 text-center text-stone-100 transition-all duration-700 overflow-hidden">
      
      <!-- FOTO SAMPUL FULL BLEED -->
      <img id="live-cover-photo" src="{{ !empty($setting->cover_photo_url) ? (str_starts_with($setting->cover_photo_url, 'http') ? $setting->cover_photo_url : asset($setting->cover_photo_url)) : '' }}" alt="Foto Pasangan Sampul" class="absolute inset-0 w-full h-full object-cover object-center z-0 transition duration-700">
      
      <!-- OVERLAY GRADIEN GELAP ELEGAN -->
      @php
        $factor = ($setting->cover_overlay ?? 50) / 100;
      @endphp
      <div id="cover-gradient-overlay" class="absolute inset-0 z-10 pointer-events-none transition-all duration-300" style="background: linear-gradient(to bottom, rgba(0,0,0,{{ $factor * 1.35 }}) 0%, rgba(0,0,0,{{ $factor * 0.7 }}) 45%, rgba(0,0,0,{{ $factor * 1.45 }}) 100%);"></div>
      
      <!-- Watermark Motif & Gold Inner Border -->
      <div class="absolute inset-0 z-10 pointer-events-none opacity-25" style="background-image: {{ $isCustomBg ? 'url(\'' . $customBgUrl . '\')' : 'var(--theme-bg-pattern)' }}; background-size: {{ $isCustomBg && $customBgStyle === 'cover' ? 'cover' : '64px 64px' }}; background-repeat: {{ $isCustomBg && $customBgStyle === 'cover' ? 'no-repeat' : 'repeat' }};"></div>
      <div class="absolute inset-3 sm:inset-4 rounded-[32px] z-10 pointer-events-none shadow-inner" style="border: 1px solid var(--cover-border-accent);"></div>

      <!-- KONTEN SAMPUL -->
      <div class="relative z-20 w-full h-full flex flex-col justify-between items-center py-3">
        
        <!-- Header Atas: Monogram & Badge -->
        <div class="space-y-2 pt-2">
          <div class="inline-flex items-center justify-center w-12 h-12 rounded-full border border-amber-300/40 bg-black/40 backdrop-blur-md shadow-lg text-lg">
            💍
          </div>
          <div class="flex items-center justify-center gap-2 drop-shadow">
            <span class="text-[11px] font-display font-semibold tracking-[0.35em] uppercase text-stone-200">The Wedding Of</span>
          </div>
          <div class="w-16 h-[1px] mx-auto" style="background: linear-gradient(to right, transparent, var(--cover-text-accent), transparent);"></div>
        </div>

        <!-- Tengah: Nama Mempelai Cursive Kaligrafi & Kartu Tamu -->
        <div class="space-y-5 my-auto w-full px-2">
          <div class="space-y-1.5">
            <div class="text-4xl sm:text-5xl font-script leading-tight" style="color: var(--cover-text-accent); text-shadow: 0 4px 22px var(--cover-glow), 0 2px 8px rgba(0,0,0,0.9);">
              <span>{{ $setting->groom_nickname }}</span>
              <span class="block text-2xl font-serif opacity-90 my-0.5">&amp;</span>
              <span>{{ $setting->bride_nickname }}</span>
            </div>
            <div class="inline-block px-4 py-1 rounded-full bg-black/40 backdrop-blur-sm border border-white/20">
              <p id="cover-sub-date" class="text-[11px] uppercase tracking-[0.25em] text-stone-200 font-display">
                {{ \Carbon\Carbon::parse($setting->wedding_date)->translatedFormat('l, d F Y') }}
              </p>
            </div>
          </div>

          <!-- Kartu Tamu Glassmorphism Ultra-Clean -->
          <div class="pt-2 max-w-[320px] mx-auto">
            <p class="text-[10px] tracking-[0.2em] uppercase text-stone-300/80 mb-1.5 drop-shadow font-sans">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
            <div class="px-5 py-2.5 rounded-2xl bg-black/60 backdrop-blur-md shadow-2xl border" style="border-color: var(--cover-border-accent); box-shadow: 0 6px 25px -3px var(--cover-glow);">
              <span class="font-semibold text-xs sm:text-sm text-stone-100 tracking-wide drop-shadow">{{ $guestName }}</span>
            </div>
          </div>
        </div>

        <!-- Bawah: Tombol Buka Undangan -->
        <div class="w-full space-y-2 pb-2">
          <button onclick="bukaUndangan()" class="btn-theme-cover w-full py-4 px-6 rounded-full font-semibold text-xs tracking-widest uppercase flex items-center justify-center gap-2 font-display">
            <span>💌</span> Buka Undangan
          </button>
          <p class="text-[10px] text-stone-300/80 italic drop-shadow">Sentuh untuk membuka lembaran undangan</p>
        </div>

      </div>

    </div>

    <!-- ================= 📜 ISI UTAMA UNDANGAN ================= -->
    <div id="invitation-body" class="relative z-10 w-full h-full overflow-y-auto invitation-theme-target bg-transparent scroll-smooth pb-10">
      
      <!-- 1. HERO SECTION -->
      <section id="hero" class="min-h-[500px] flex flex-col items-center justify-center text-center p-6 sm:p-8 border-b border-stone-200/20 relative">
        <!-- Monogram Wreath Emblem -->
        <div class="relative mb-4 flex items-center justify-center">
          <div class="w-20 h-20 rounded-full flex items-center justify-center shadow-lg card-luxury-subtle" style="border-color: var(--card-border);">
            <span class="text-2xl font-serif font-bold tracking-tighter" style="color: var(--primary-accent);">
              {{ mb_substr($setting->groom_nickname, 0, 1) }}&amp;{{ mb_substr($setting->bride_nickname, 0, 1) }}
            </span>
          </div>
        </div>

        <p class="text-[11px] uppercase tracking-[0.35em] font-display opacity-85 mb-1" style="color: var(--card-text);">Walimatul 'Ursy</p>
        
        <h1 class="text-4xl sm:text-5xl font-script my-2" style="color: var(--primary-accent); text-shadow: 0 2px 12px var(--cover-glow);">
          <span>{{ $setting->groom_nickname }}</span> &amp; <span>{{ $setting->bride_nickname }}</span>
        </h1>

        <div class="text-[11px] tracking-widest uppercase py-2 px-6 card-luxury-subtle font-display my-3 inline-block" style="color: var(--card-text);">
          <span>{{ \Carbon\Carbon::parse($setting->wedding_date)->translatedFormat('l, d F Y') }}</span>
        </div>

        <!-- Live Countdown Timer -->
        <div class="mt-6 grid grid-cols-4 gap-2 w-full max-w-[320px]">
          <div class="p-3 rounded-2xl text-center shadow-sm card-luxury-subtle" style="border-color: var(--card-border);">
            <span id="timer-hari" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider font-semibold" style="color: var(--card-muted);">Hari</span>
          </div>
          <div class="p-3 rounded-2xl text-center shadow-sm card-luxury-subtle" style="border-color: var(--card-border);">
            <span id="timer-jam" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider font-semibold" style="color: var(--card-muted);">Jam</span>
          </div>
          <div class="p-3 rounded-2xl text-center shadow-sm card-luxury-subtle" style="border-color: var(--card-border);">
            <span id="timer-menit" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider font-semibold" style="color: var(--card-muted);">Menit</span>
          </div>
          <div class="p-3 rounded-2xl text-center shadow-sm card-luxury-subtle" style="border-color: var(--card-border);">
            <span id="timer-detik" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider font-semibold" style="color: var(--card-muted);">Detik</span>
          </div>
        </div>
      </section>

      <!-- 2. KUTIPAN SUCI / AYAT SUCI -->
      @if($setting->quote)
      <section class="p-6 text-center">
        <div class="p-6 card-luxury space-y-3 relative overflow-hidden">
          <div class="w-9 h-9 mx-auto rounded-full bg-stone-500/10 flex items-center justify-center text-sm shadow-inner" style="color: var(--primary-accent);">
            ❦
          </div>
          <p class="text-xs sm:text-sm font-serif italic leading-relaxed opacity-95 px-2">
            "{{ $setting->quote }}"
          </p>
          @if($setting->quote_source)
          <div class="ornament-divider">
            <span class="text-[11px] font-display font-semibold tracking-widest uppercase" style="color: var(--primary-accent);">
              {{ $setting->quote_source }}
            </span>
          </div>
          @endif
        </div>
      </section>
      @endif

      <!-- 3. PASANGAN MEMPELAI (BRIDE & GROOM) -->
      <section id="mempelai" class="p-6 space-y-5">
        <div class="text-center space-y-1">
          <div class="text-[11px] font-display tracking-[0.25em] uppercase opacity-75">Bride &amp; Groom</div>
          <h2 class="text-2xl font-serif font-semibold tracking-wide" style="color: var(--primary-accent);">Mempelai Bahagia</h2>
          <p class="text-xs opacity-75">Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan</p>
        </div>

        <!-- Mempelai Wanita -->
        <div class="p-6 card-luxury text-center space-y-3.5 relative">
          <div class="w-24 h-24 mx-auto rounded-full p-1.5 shadow-xl bg-white/40 flex items-center justify-center ring-2" style="border-color: var(--primary-accent);">
            <div class="w-full h-full rounded-full bg-stone-100 flex items-center justify-center text-4xl shadow-inner">
              👰
            </div>
          </div>
          <div class="space-y-1">
            <h3 class="text-2xl font-serif font-bold tracking-wide" style="color: var(--primary-accent);">{{ $setting->bride_name }}</h3>
            <p class="text-[11px] opacity-75 font-medium">{{ $setting->bride_child_order ?? 'Putri tercinta dari' }}</p>
            <p class="text-xs font-semibold">{{ $setting->bride_parents }}</p>
          </div>
        </div>

        <div class="text-center text-3xl font-script py-1" style="color: var(--primary-accent);">&amp;</div>

        <!-- Mempelai Pria -->
        <div class="p-6 card-luxury text-center space-y-3.5 relative">
          <div class="w-24 h-24 mx-auto rounded-full p-1.5 shadow-xl bg-white/40 flex items-center justify-center ring-2" style="border-color: var(--primary-accent);">
            <div class="w-full h-full rounded-full bg-stone-100 flex items-center justify-center text-4xl shadow-inner">
              🤵
            </div>
          </div>
          <div class="space-y-1">
            <h3 class="text-2xl font-serif font-bold tracking-wide" style="color: var(--primary-accent);">{{ $setting->groom_name }}</h3>
            <p class="text-[11px] opacity-75 font-medium">{{ $setting->groom_child_order ?? 'Putra tercinta dari' }}</p>
            <p class="text-xs font-semibold">{{ $setting->groom_parents }}</p>
          </div>
        </div>
      </section>

      <!-- 4. RANGKAIAN ACARA (SAVE THE DATE) -->
      <section id="acara" class="p-6 space-y-4">
        <div class="text-center space-y-1">
          <div class="text-[11px] font-display tracking-[0.25em] uppercase opacity-75">Save The Date</div>
          <h2 class="text-2xl font-serif font-semibold tracking-wide" style="color: var(--primary-accent);">Rangkaian Acara</h2>
          <p class="text-xs opacity-75">Insya Allah akan diselenggarakan pada:</p>
        </div>

        <!-- Card Akad Nikah -->
        <div class="p-6 card-luxury space-y-3 relative">
          <div class="flex justify-between items-center border-b border-stone-400/20 pb-2.5">
            <span class="font-serif font-bold text-lg" style="color: var(--primary-accent);">{{ $setting->akad_title }}</span>
            <span class="text-[10px] px-3 py-0.5 rounded-full font-semibold" style="color: var(--primary-accent); background: var(--btn-secondary-bg); border: 1px solid var(--primary-accent);">Sakral</span>
          </div>
          <div class="text-xs space-y-2.5 opacity-95 pt-0.5">
            <div class="flex items-center gap-2.5">
              <span class="text-base">🗓️</span> <span class="font-medium">{{ \Carbon\Carbon::parse($setting->akad_date)->translatedFormat('l, d F Y') }}</span>
            </div>
            <div class="flex items-center gap-2.5">
              <span class="text-base">⏰</span> <span>{{ $setting->akad_time }}</span>
            </div>
            <div class="flex items-start gap-2.5">
              <span class="text-base">🏛️</span> <span>{{ $setting->akad_location }}</span>
            </div>
            @if(!empty($setting->akad_address))
            <p class="text-[11px] opacity-75 pl-6">{{ $setting->akad_address }}</p>
            @endif
          </div>
        </div>

        <!-- Card Resepsi Pernikahan -->
        <div class="p-6 card-luxury space-y-3 relative">
          <div class="flex justify-between items-center border-b border-stone-400/20 pb-2.5">
            <span class="font-serif font-bold text-lg" style="color: var(--primary-accent);">{{ $setting->reception_title }}</span>
            <span class="text-[10px] px-3 py-0.5 rounded-full font-semibold" style="color: var(--primary-accent); background: var(--btn-secondary-bg); border: 1px solid var(--primary-accent);">Perayaan</span>
          </div>
          <div class="text-xs space-y-2.5 opacity-95 pt-0.5">
            <div class="flex items-center gap-2.5">
              <span class="text-base">🗓️</span> <span class="font-medium">{{ \Carbon\Carbon::parse($setting->reception_date)->translatedFormat('l, d F Y') }}</span>
            </div>
            <div class="flex items-center gap-2.5">
              <span class="text-base">⏰</span> <span>{{ $setting->reception_time }}</span>
            </div>
            <div class="flex items-start gap-2.5">
              <span class="text-base">🏛️</span> <span>{{ $setting->reception_location }}</span>
            </div>
          </div>
        </div>

        <!-- Lokasi Peta & Tombol Interaktif -->
        <div class="p-6 card-luxury text-center space-y-3 relative">
          <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center text-lg shadow-inner card-luxury-subtle" style="color: var(--primary-accent);">
            🏛️
          </div>
          <h4 class="font-serif font-bold text-base" style="color: var(--primary-accent);">{{ $setting->reception_location }}</h4>
          <p class="text-xs opacity-85 leading-relaxed px-1">
            {{ $setting->reception_address }}
          </p>
          <div class="pt-2 flex flex-col gap-2.5">
            <button onclick="simpanKeKalender()" class="btn-theme-secondary w-full py-3 rounded-xl text-xs font-medium flex items-center justify-center gap-2 shadow-sm">
              <span>📅</span> Tambahkan ke Kalender (.ics)
            </button>
            <button onclick="bukaPetunjukMaps('{{ urlencode($setting->reception_location . ' ' . $setting->reception_address) }}', '{{ $setting->maps_url }}')" class="btn-theme-primary w-full py-3 rounded-xl text-xs font-semibold flex items-center justify-center gap-2 shadow">
              <span>📍</span> Buka Petunjuk Google Maps
            </button>
          </div>
        </div>
      </section>

      <!-- 5. LOVE STORY (KISAH PERJALANAN CINTA) -->
      <section id="kisah" class="p-6 space-y-5">
        <div class="text-center space-y-1">
          <div class="text-[11px] font-display tracking-[0.25em] uppercase opacity-75">Love Story</div>
          <h2 class="text-2xl font-serif font-semibold tracking-wide" style="color: var(--primary-accent);">Kisah Cinta Kami</h2>
          <p class="text-xs opacity-75">Untaian cerita perjalanan kasih hingga menuju pelaminan</p>
        </div>

        <div class="relative pl-8 space-y-5">
          <div class="timeline-line"></div>

          <!-- Step 1 -->
          <div class="relative card-luxury p-4 space-y-1">
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full flex items-center justify-center text-xs shadow" style="background: var(--card-bg); border: 2px solid var(--primary-accent); box-shadow: 0 0 10px var(--btn-primary-glow);">
              💫
            </div>
            <div class="flex items-center justify-between">
              <h4 class="font-serif font-bold text-sm" style="color: var(--primary-accent);">Pertama Bertemu</h4>
              <span class="text-[10px] font-mono opacity-60">Awal Kisah</span>
            </div>
            <p class="text-[11px] opacity-80 leading-relaxed">
              Takdir mempertemukan kami di sebuah momen sederhana yang tak pernah terduga, membuka pintu perkenalan dan percakapan manis pertama.
            </p>
          </div>

          <!-- Step 2 -->
          <div class="relative card-luxury p-4 space-y-1">
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full flex items-center justify-center text-xs shadow" style="background: var(--card-bg); border: 2px solid var(--primary-accent); box-shadow: 0 0 10px var(--btn-primary-glow);">
              💖
            </div>
            <div class="flex items-center justify-between">
              <h4 class="font-serif font-bold text-sm" style="color: var(--primary-accent);">Menjalin Komitmen</h4>
              <span class="text-[10px] font-mono opacity-60">Perjalanan</span>
            </div>
            <p class="text-[11px] opacity-80 leading-relaxed">
              Saling memahami, mendukung dalam suka dan duka, serta meyakini bahwa hati kami ditakdirkan untuk melangkah bersama.
            </p>
          </div>

          <!-- Step 3 -->
          <div class="relative card-luxury p-4 space-y-1">
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full flex items-center justify-center text-xs shadow" style="background: var(--card-bg); border: 2px solid var(--primary-accent); box-shadow: 0 0 10px var(--btn-primary-glow);">
              💍
            </div>
            <div class="flex items-center justify-between">
              <h4 class="font-serif font-bold text-sm" style="color: var(--primary-accent);">Hari Lamaran</h4>
              <span class="text-[10px] font-mono opacity-60">Khitbah</span>
            </div>
            <p class="text-[11px] opacity-80 leading-relaxed">
              Dengan restu kedua orang tua dan keluarga besar, ikatan suci lamaran diresmikan sebagai wujud keseriusan cinta kami.
            </p>
          </div>

          <!-- Step 4 -->
          <div class="relative card-luxury p-4 space-y-1">
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full flex items-center justify-center text-xs shadow" style="background: var(--card-bg); border: 2px solid var(--primary-accent); box-shadow: 0 0 10px var(--btn-primary-glow);">
              👰
            </div>
            <div class="flex items-center justify-between">
              <h4 class="font-serif font-bold text-sm" style="color: var(--primary-accent);">Menuju Pelaminan</h4>
              <span class="text-[10px] font-mono opacity-60">Hari Bahagia</span>
            </div>
            <p class="text-[11px] opacity-80 leading-relaxed">
              Memulai lembaran ibadah terpanjang seumur hidup, membangun keluarga yang sakinah, mawaddah, wa rahmah.
            </p>
          </div>
        </div>
      </section>

      <!-- 6. GALERI FOTO (GALLERY & LIGHTBOX) -->
      @if(!empty($setting->gallery_photos) && count($setting->gallery_photos) > 0)
      <section id="galeri" class="p-6 space-y-4">
        <div class="text-center space-y-1">
          <div class="text-[11px] font-display tracking-[0.25em] uppercase opacity-75">Our Memories</div>
          <h2 class="text-2xl font-serif font-semibold tracking-wide" style="color: var(--primary-accent);">Galeri Momen Bahagia</h2>
          <p class="text-xs opacity-75">Potret perjalanan cinta dan kebersamaan kami</p>
        </div>

        <!-- Grid Foto Masonry / Aesthetic -->
        <div class="grid grid-cols-2 gap-2.5">
          @foreach($setting->gallery_photos as $idx => $photo)
            <div onclick="openLightboxIndex({{ $idx }})" class="group relative rounded-2xl overflow-hidden border border-stone-400/25 bg-black/10 cursor-pointer shadow-sm hover:shadow-md transition duration-300 {{ ($idx % 3 === 0 && count($setting->gallery_photos) > 2) ? 'col-span-2 aspect-[16/10]' : 'aspect-square' }}">
              <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-3">
                <span class="text-[10px] text-white font-medium truncate drop-shadow">{{ $photo['caption'] ?? '' }}</span>
              </div>
            </div>
          @endforeach
        </div>
        <p class="text-[10px] text-center opacity-60 italic">Sentuh foto untuk memperbesar tampilan</p>
      </section>
      @endif

      <!-- 7. DIGITAL GIFT / AMPLOP CASHLESS & KADO FISIK -->
      @php
        $bankAccounts = $setting->bank_accounts_list;
        $hasGiftAddress = !empty(trim($setting->gift_recipient_address ?? ''));
        $hasAnyGift = (!empty($bankAccounts) && count($bankAccounts) > 0) || $hasGiftAddress;
      @endphp
      @if($hasAnyGift)
      <section id="kado" class="p-6 space-y-4">
        <div class="text-center space-y-1">
          <div class="text-[11px] font-display tracking-[0.25em] uppercase opacity-75">Wedding Gift</div>
          <h2 class="text-2xl font-serif font-semibold tracking-wide" style="color: var(--primary-accent);">Tanda Kasih</h2>
          <p class="text-xs opacity-75">Bagi keluarga dan sahabat yang ingin memberikan tanda kasih &amp; kado:</p>
        </div>

        <div class="space-y-3.5">
          <!-- 1. Rekening Bank & E-Wallet (Amplop Cashless) -->
          @foreach($bankAccounts as $idx => $acc)
            @php
              $bName = !empty($acc['bank_name']) ? $acc['bank_name'] : 'BCA';
              $bNorek = !empty($acc['bank_account']) ? $acc['bank_account'] : '-';
              $bHolder = !empty($acc['bank_holder']) ? $acc['bank_holder'] : '-';
            @endphp
            <div class="p-5 card-luxury space-y-3.5 relative overflow-hidden">
              <div class="flex justify-between items-center text-xs">
                <div class="flex items-center gap-2">
                  <span class="text-base">💳</span>
                  <span class="font-bold tracking-widest text-sm" style="color: var(--primary-accent);">{{ $bName }}</span>
                </div>
                <span class="text-[10px] px-2.5 py-0.5 rounded-full font-mono font-medium border border-current opacity-80" style="color: var(--primary-accent);">AMPLOP CASHLESS</span>
              </div>
              <div class="p-3.5 rounded-xl card-luxury-subtle">
                <span class="text-[9px] uppercase tracking-wider block opacity-75 mb-0.5" style="color: var(--card-muted);">Nomor Rekening / No. E-Wallet:</span>
                <span class="font-mono text-lg font-bold tracking-wider block select-all" style="color: var(--card-text);">{{ $bNorek }}</span>
              </div>
              <div class="flex justify-between items-center pt-0.5">
                <div>
                  <span class="text-[9px] uppercase tracking-wider block opacity-75" style="color: var(--card-muted);">Atas Nama:</span>
                  <span class="text-xs font-semibold" style="color: var(--card-text);">{{ $bHolder }}</span>
                </div>
                <button onclick="salinNomorRekening('{{ $bNorek }}')" class="btn-theme-secondary px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-1.5 shadow-sm">
                  <span>📋</span> Salin
                </button>
              </div>
            </div>
          @endforeach

          <!-- 2. Kartu Pengiriman Kado Fisik -->
          @if($hasGiftAddress)
            @php
              $recName = $setting->gift_recipient_name ?? ($setting->bride_nickname . ' / ' . $setting->groom_nickname);
              $recPhone = $setting->gift_recipient_phone ?? '';
              $recAddress = $setting->gift_recipient_address ?? '';
              $recNotes = $setting->gift_notes ?? '';
              $fullCopyText = "Penerima: {$recName}\nNo. HP: {$recPhone}\nAlamat: {$recAddress}" . (!empty($recNotes) ? "\nCatatan: {$recNotes}" : '');
              $cleanPhone = preg_replace('/[^0-9]/', '', $recPhone);
              if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62' . substr($cleanPhone, 1);
              }
              $waMessage = urlencode("Halo {$recName}, saya ingin konfirmasi pengiriman kado pernikahan untuk {$setting->groom_nickname} & {$setting->bride_nickname}.");
            @endphp
            <div class="p-5 card-luxury space-y-3.5 relative overflow-hidden">
              <div class="flex justify-between items-center text-xs">
                <div class="flex items-center gap-2">
                  <span class="text-base">🎁</span>
                  <span class="font-bold tracking-widest text-sm" style="color: var(--primary-accent);">Kirim Kado Fisik</span>
                </div>
                <span class="text-[10px] px-2.5 py-0.5 rounded-full font-mono font-medium" style="border: 1px solid var(--primary-accent); background: var(--btn-secondary-bg); color: var(--primary-accent);">ALAMAT PENGIRIMAN</span>
              </div>

              <!-- Box Informasi Alamat Lengkap -->
              <div class="p-3.5 rounded-xl card-luxury-subtle space-y-2">
                <div class="flex justify-between items-start gap-2 border-b border-stone-400/15 pb-2">
                  <div>
                    <span class="text-[9px] uppercase tracking-wider block opacity-75" style="color: var(--card-muted);">Penerima:</span>
                    <span class="text-xs font-bold" style="color: var(--primary-accent);">{{ $recName }}</span>
                  </div>
                  @if(!empty($recPhone))
                  <div class="text-right">
                    <span class="text-[9px] uppercase tracking-wider block opacity-75" style="color: var(--card-muted);">No. Telepon / WA:</span>
                    <span class="font-mono text-xs font-semibold" style="color: var(--card-text);">{{ $recPhone }}</span>
                  </div>
                  @endif
                </div>

                <div>
                  <span class="text-[9px] uppercase tracking-wider block opacity-75 mb-0.5" style="color: var(--card-muted);">Alamat Tujuan:</span>
                  <p class="text-xs leading-relaxed opacity-95 select-all font-sans" style="color: var(--card-text);">{{ $recAddress }}</p>
                </div>

                @if(!empty($recNotes))
                <div class="pt-1 border-t border-stone-400/15 text-[10px] opacity-80 flex items-start gap-1" style="color: var(--card-muted);">
                  <span>📍</span> <span><em>Patokan:</em> {{ $recNotes }}</span>
                </div>
                @endif
              </div>

              <!-- Tombol Aksi Kado -->
              <div class="flex flex-col sm:flex-row gap-2 pt-0.5">
                <button onclick="salinAlamatKado({{ json_encode($fullCopyText) }})" class="btn-theme-primary flex-1 py-2.5 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 shadow-sm">
                  <span>📋</span> Salin Alamat Lengkap
                </button>
                @if(!empty($cleanPhone))
                <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waMessage }}" target="_blank" class="btn-theme-secondary py-2.5 px-4 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 shadow-sm">
                  <span>💬</span> Konfirmasi via WA
                </a>
                @endif
              </div>
            </div>
          @endif
        </div>
      </section>
      @endif

      <!-- 8. RSVP & UCAPAN TAMU (GUESTBOOK & DOA RESTU) -->
      <section id="ucapan" class="p-6 space-y-4">
        <div class="text-center space-y-1">
          <div class="text-[11px] font-display tracking-[0.25em] uppercase opacity-75">RSVP &amp; Wishes</div>
          <h2 class="text-2xl font-serif font-semibold tracking-wide" style="color: var(--primary-accent);">Konfirmasi Kehadiran &amp; Doa</h2>
          <p class="text-xs opacity-75">Mohon konfirmasi kehadiran Bapak/Ibu/Saudara/i dan berikan doa restu</p>
        </div>

        @if($currentGuest && $currentGuest->status !== 'pending')
          <!-- Status RSVP Tamu Saat Ini -->
          <div class="p-4 card-luxury-subtle text-center space-y-1.5 relative">
            <p class="text-[10px] opacity-70 uppercase tracking-widest font-semibold">Status Konfirmasi Anda Saat Ini:</p>
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-semibold {{ $currentGuest->status === 'attending' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-400 border border-rose-500/40' }}">
              <span>{{ $currentGuest->status === 'attending' ? '✓ Hadir (' . ($currentGuest->actual_pax ?? $currentGuest->pax) . ' Orang)' : '✕ Tidak Bisa Hadir' }}</span>
            </div>
            <p class="text-[9px] opacity-60 italic">Anda dapat memperbarui konfirmasi kehadiran melalui form di bawah.</p>
          </div>
        @endif

        <form id="form-ucapan-tamu" onsubmit="handleKirimUcapan(event)" class="p-5 card-luxury space-y-4 relative">
          <!-- Input Nama Tamu -->
          <div class="space-y-1.5">
            <label class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider opacity-80">
              <span>👤</span> <span>Nama Tamu</span>
            </label>
            <input type="text" id="ucapan-pengirim" value="{{ $guestName !== 'Sahabat & Kerabat Tercinta' ? $guestName : '' }}" placeholder="Masukkan nama lengkap Anda..." required class="input-luxury placeholder:text-stone-400/50">
          </div>

          <!-- Pilihan Konfirmasi Kehadiran -->
          <div class="space-y-1.5">
            <label class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider opacity-80">
              <span>✨</span> <span>Konfirmasi Kehadiran</span>
            </label>
            <div class="grid grid-cols-2 gap-2.5">
              <label class="cursor-pointer border border-stone-400/30 rounded-xl p-3 flex items-center justify-center gap-2 text-xs transition bg-black/10 hover:bg-emerald-500/10 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-500/20 has-[:checked]:text-emerald-300 font-medium shadow-sm">
                <input type="radio" name="rsvp_status" value="attending" {{ (!$currentGuest || $currentGuest->status !== 'declined') ? 'checked' : '' }} class="hidden" onchange="togglePaxInput(true)">
                <span class="text-sm">🟢</span> <span class="font-semibold">Hadir</span>
              </label>
              <label class="cursor-pointer border border-stone-400/30 rounded-xl p-3 flex items-center justify-center gap-2 text-xs transition bg-black/10 hover:bg-rose-500/10 has-[:checked]:border-rose-500 has-[:checked]:bg-rose-500/20 has-[:checked]:text-rose-300 font-medium shadow-sm">
                <input type="radio" name="rsvp_status" value="declined" {{ ($currentGuest && $currentGuest->status === 'declined') ? 'checked' : '' }} class="hidden" onchange="togglePaxInput(false)">
                <span class="text-sm">🔴</span> <span class="font-semibold">Tidak Hadir</span>
              </label>
            </div>
          </div>

          <!-- Pilihan Jumlah Orang (Pax) -->
          <div id="pax-container" class="space-y-1.5 transition-all duration-300 {{ ($currentGuest && $currentGuest->status === 'declined') ? 'hidden' : 'block' }}">
            <label class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider opacity-80">
              <span>👥</span> <span>Jumlah Orang yang Hadir</span>
            </label>
            <div class="relative">
              <select id="ucapan-pax" class="input-luxury pr-8 appearance-none cursor-pointer">
                <option value="1" {{ ($currentGuest && ($currentGuest->actual_pax ?? $currentGuest->pax) == 1) ? 'selected' : '' }} class="bg-stone-900 text-white">1 Orang (Hadir Sendiri)</option>
                <option value="2" {{ ($currentGuest && ($currentGuest->actual_pax ?? $currentGuest->pax) == 2) ? 'selected' : '' }} class="bg-stone-900 text-white">2 Orang (Bersama Pasangan/Rekan)</option>
                <option value="3" {{ ($currentGuest && ($currentGuest->actual_pax ?? $currentGuest->pax) == 3) ? 'selected' : '' }} class="bg-stone-900 text-white">3 Orang</option>
                <option value="4" {{ ($currentGuest && ($currentGuest->actual_pax ?? $currentGuest->pax) >= 4) ? 'selected' : '' }} class="bg-stone-900 text-white">4 Orang atau Lebih</option>
              </select>
              <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none opacity-60 text-xs">▼</div>
            </div>
          </div>

          <!-- Input Doa & Ucapan -->
          <div class="space-y-1.5">
            <label class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider opacity-80">
              <span>✍️</span> <span>Ucapan &amp; Doa Restu</span>
            </label>
            <textarea id="ucapan-teks" rows="3" placeholder="Tuliskan ucapan selamat dan doa restu terbaik Anda untuk kedua mempelai..." required class="input-luxury placeholder:text-stone-400/50 resize-none leading-relaxed"></textarea>
          </div>

          <button type="submit" id="btn-submit-ucapan" class="btn-theme-primary w-full py-3.5 rounded-xl text-xs flex items-center justify-center gap-2 shadow-lg">
            <span class="text-sm">💌</span> <span>Kirim RSVP &amp; Doa Restu</span>
          </button>
        </form>

        <!-- List Ucapan Tamu Realtime dari Database -->
        <div class="space-y-2.5 pt-2">
          <div class="flex items-center justify-between px-1">
            <span class="text-[11px] font-display font-semibold uppercase tracking-wider opacity-75">Doa &amp; Ucapan Tamu</span>
            <span id="total-wishes-count" class="text-[10px] px-2.5 py-0.5 rounded-full bg-stone-500/10 font-medium opacity-80 border border-stone-400/20">{{ count($wishes) }} Doa</span>
          </div>

          <div id="daftar-ucapan-tamu" class="space-y-3 max-h-72 overflow-y-auto pr-1 text-xs">
            @forelse($wishes as $wish)
              @php
                $initial = !empty($wish->guest_name) ? mb_substr(trim($wish->guest_name), 0, 1) : 'U';
                $isHadir = $wish->relationship && str_contains(strtolower($wish->relationship), 'hadir') && !str_contains(strtolower($wish->relationship), 'tidak');
                $isTidakHadir = $wish->relationship && (str_contains(strtolower($wish->relationship), 'tidak') || str_contains(strtolower($wish->relationship), 'berhalangan'));
              @endphp
              <div class="wish-bubble space-y-2">
                <div class="flex items-center justify-between gap-2">
                  <div class="flex items-center gap-2.5 min-w-0">
                    <div class="wish-avatar uppercase">
                      {{ $initial }}
                    </div>
                    <div class="min-w-0">
                      <h5 class="font-semibold text-xs truncate" style="color: var(--primary-accent);">{{ $wish->guest_name }}</h5>
                      @if($isHadir)
                        <span class="inline-block text-[9px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 font-medium">{{ $wish->relationship }}</span>
                      @elseif($isTidakHadir)
                        <span class="inline-block text-[9px] px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-400 border border-rose-500/30 font-medium">Tidak Hadir</span>
                      @endif
                    </div>
                  </div>
                  <span class="text-[10px] opacity-60 flex-shrink-0">{{ $wish->created_at->diffForHumans() }}</span>
                </div>
                <p class="opacity-90 leading-relaxed text-[11px] pl-[46px]">{{ $wish->message }}</p>
              </div>
            @empty
              <div id="no-wishes-msg" class="p-6 text-center card-luxury-subtle space-y-1">
                <span class="text-2xl block mb-1">💌</span>
                <p class="font-medium text-xs opacity-80">Belum ada ucapan doa</p>
                <p class="text-[10px] opacity-60">Jadilah yang pertama mengirimkan doa restu untuk kedua mempelai!</p>
              </div>
            @endforelse
          </div>
        </div>
      </section>

      <!-- 9. PROTOKOL & DOA PENUTUP -->
      <footer class="p-8 text-center border-t border-stone-300/20 bg-black/10 space-y-3">
        <div class="w-12 h-12 mx-auto rounded-full flex items-center justify-center text-xl shadow-inner card-luxury-subtle" style="border-color: var(--card-border); color: var(--primary-accent);">
          🕊️
        </div>
        <div class="text-3xl font-script" style="color: var(--primary-accent);">
          <span>{{ $setting->groom_nickname }}</span> &amp; <span>{{ $setting->bride_nickname }}</span>
        </div>
        <p class="text-[11px] opacity-80 max-w-[320px] mx-auto leading-relaxed" style="color: var(--card-text);">
          Merupakan suatu kehormatan dan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
        </p>
        
        <div class="pt-4 flex items-center justify-center gap-4 text-[10px] opacity-60 font-sans" style="color: var(--card-muted);">
          <span>Copyright &copy; 2026 Wedding-Invitation. All Rights Reserved</span>
        </div>
      </footer>

    </div>

    <!-- ================= 📸 LIGHTBOX MODAL PERBESAR FOTO ================= -->
    <div id="gallery-lightbox" class="absolute inset-0 z-50 bg-black/95 backdrop-blur-md hidden flex-col items-center justify-between p-4 sm:p-6 transition-all select-none">
      
      <!-- Top Bar: Counter & Close Button -->
      <div class="w-full flex items-center justify-between z-10 pt-1">
        <span id="lightbox-counter" class="text-[11px] px-3 py-1 rounded-full bg-white/10 text-stone-200 border border-white/20 font-mono tracking-wider">
          1 / 1
        </span>
        <button onclick="closeLightbox()" class="w-9 h-9 rounded-full bg-white/10 text-white flex items-center justify-center hover:bg-white/25 active:scale-95 transition text-lg" title="Tutup">
          ✕
        </button>
      </div>

      <!-- Main Slider Area with Nav Buttons -->
      <div class="relative w-full flex-1 flex items-center justify-center my-auto overflow-hidden" id="lightbox-touch-area">
        <button onclick="prevLightboxImage()" class="absolute left-2 sm:left-4 z-20 w-10 h-10 rounded-full bg-black/50 text-white border border-white/20 flex items-center justify-center hover:bg-black/80 active:scale-90 transition backdrop-blur text-xl shadow-lg" title="Foto Sebelumnya">
          ❮
        </button>

        <div class="max-w-full max-h-[75vh] flex items-center justify-center p-1">
          <img id="lightbox-img" src="" alt="Foto Galeri" class="max-w-full max-h-[72vh] object-contain rounded-2xl shadow-2xl transition-all duration-300 transform">
        </div>

        <button onclick="nextLightboxImage()" class="absolute right-2 sm:right-4 z-20 w-10 h-10 rounded-full bg-black/50 text-white border border-white/20 flex items-center justify-center hover:bg-black/80 active:scale-90 transition backdrop-blur text-xl shadow-lg" title="Foto Selanjutnya">
          ❯
        </button>
      </div>

      <!-- Bottom Bar: Caption & Gesture Helper -->
      <div class="w-full text-center pb-2 z-10 space-y-1">
        <p id="lightbox-caption" class="text-stone-200 text-xs sm:text-sm font-medium tracking-wide drop-shadow"></p>
        <p class="text-[10px] text-stone-400/80 italic">👈 Geser layar atau sentuh panah untuk foto lainnya 👉</p>
      </div>
    </div>

  </main>

  <!-- TOAST NOTIFIKASI -->
  <div id="app-toast" class="btn-theme-primary fixed bottom-6 left-1/2 -translate-x-1/2 z-50 px-5 py-2.5 rounded-full text-xs font-semibold shadow-2xl transition-all duration-300 opacity-0 pointer-events-none translate-y-3">
    Notifikasi
  </div>

  <!-- ================= ⚙️ SCRIPT ENGINE ================= -->
  <script>
    const weddingConfig = {
      targetDate: "{{ $setting->wedding_date }}T08:00:00",
      groomName: "{{ $setting->groom_nickname }}",
      brideName: "{{ $setting->bride_nickname }}",
      activeEffect: "{{ $setting->animation_effect ?? 'petals' }}",
      particleDensity: {{ $setting->particle_density ?? 35 }},
      hasCustomAudio: {{ $setting->music_url ? 'true' : 'false' }},
    };

    /* Countdown Timer */
    function initCountdown() {
      const target = new Date(weddingConfig.targetDate).getTime();
      function update() {
        const now = new Date().getTime();
        const diff = target - now;
        if (diff <= 0) {
          document.getElementById('timer-hari').textContent = '00';
          document.getElementById('timer-jam').textContent = '00';
          document.getElementById('timer-menit').textContent = '00';
          document.getElementById('timer-detik').textContent = '00';
          return;
        }
        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((diff % (1000 * 60)) / 1000);

        document.getElementById('timer-hari').textContent = d < 10 ? '0' + d : d;
        document.getElementById('timer-jam').textContent = h < 10 ? '0' + h : h;
        document.getElementById('timer-menit').textContent = m < 10 ? '0' + m : m;
        document.getElementById('timer-detik').textContent = s < 10 ? '0' + s : s;
      }
      update();
      setInterval(update, 1000);
    }

    /* Buka & Tutup Sampul */
    function bukaUndangan() {
      document.getElementById('invitation-cover').classList.add('envelope-open-anim');
      if (!isAudioPlaying) {
        startAudioPlayback();
      }
      showToast("Selamat Datang!");
    }

    function kembaliKeSampul() {
      document.getElementById('invitation-cover').classList.remove('envelope-open-anim');
      document.getElementById('invitation-body').scrollTop = 0;
    }

    /* Scroll To Specific Section */
    function scrollToSection(id) {
      const el = document.getElementById(id);
      const container = document.getElementById('invitation-body');
      if (el && container) {
        const top = el.offsetTop - 20;
        container.scrollTo({ top: top, behavior: 'smooth' });
      }
    }

    /* Audio Engine (Supports YouTube IFrame API, HTML5 Audio & WebAudio Synth) */
    const rawMusicUrl = @json($setting->music_url ?? '');
    const audioPlayer = document.getElementById('bg-audio-player');
    let isAudioPlaying = false;
    let audioCtx = null;
    let synthInterval = null;
    let masterGainNode = null;
    const melodyNotes = [261.63, 293.66, 329.63, 392.00, 440.00, 523.25, 659.25, 587.33];

    function extractYouTubeVideoId(url) {
      if (!url) return null;
      url = url.trim();
      if (/^[a-zA-Z0-9_-]{11}$/.test(url)) return url;
      const match = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
      return match ? match[1] : null;
    }

    const ytVideoId = extractYouTubeVideoId(rawMusicUrl);
    let ytPlayer = null;
    let ytPlayerReady = false;
    let pendingAudioPlay = false;

    if (ytVideoId) {
      const tag = document.createElement('script');
      tag.src = "https://www.youtube.com/iframe_api";
      const firstScriptTag = document.getElementsByTagName('script')[0];
      firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
    }

    window.onYouTubeIframeAPIReady = function() {
      if (!ytVideoId) return;
      try {
        ytPlayer = new YT.Player('yt-bg-player', {
          height: '1',
          width: '1',
          videoId: ytVideoId,
          playerVars: {
            autoplay: 0,
            controls: 0,
            loop: 1,
            playlist: ytVideoId,
            playsinline: 1,
            enablejsapi: 1,
            origin: window.location.origin
          },
          events: {
            'onReady': function(event) {
              ytPlayerReady = true;
              try {
                event.target.setVolume(85);
              } catch(e) {}
              if (pendingAudioPlay) {
                startAudioPlayback();
              }
            },
            'onStateChange': function(event) {
              if (event.data === YT.PlayerState.PLAYING) {
                updateAudioUI(true);
              } else if (event.data === YT.PlayerState.PAUSED) {
                updateAudioUI(false);
              } else if (event.data === YT.PlayerState.ENDED) {
                if (ytPlayer && ytPlayer.seekTo) {
                  ytPlayer.seekTo(0);
                  ytPlayer.playVideo();
                }
              }
            },
            'onError': function(event) {
              console.warn("YouTube player restriction, fallback to synth:", event);
              startSynthMusic();
            }
          }
        });
      } catch(e) {
        console.warn("YouTube player init error:", e);
      }
    };

    function updateAudioUI(playing) {
      isAudioPlaying = playing;
      const floatBtn = document.getElementById('floating-music-btn');
      const musicNote = document.getElementById('music-note-icon');
      
      if (floatBtn) {
        if (playing) {
          floatBtn.classList.add('is-spinning');
          floatBtn.setAttribute('title', 'Jeda Musik');
          if (musicNote) musicNote.classList.remove('opacity-0');
        } else {
          floatBtn.classList.remove('is-spinning');
          floatBtn.setAttribute('title', 'Putar Musik');
          if (musicNote) musicNote.classList.add('opacity-0');
        }
      }
    }

    function initAudioContext() {
      if (!audioCtx) {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (AudioContextClass) {
          audioCtx = new AudioContextClass();
          masterGainNode = audioCtx.createGain();
          masterGainNode.gain.setValueAtTime(0.8, audioCtx.currentTime);
          masterGainNode.connect(audioCtx.destination);
        }
      }
      if (audioCtx && audioCtx.state === 'suspended') {
        audioCtx.resume();
      }
    }

    function playSynthTone(freq, duration = 2.5) {
      if (!audioCtx || audioCtx.state !== 'running' || !masterGainNode) return;
      try {
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(freq, audioCtx.currentTime);
        gain.gain.setValueAtTime(0.0001, audioCtx.currentTime);
        gain.gain.linearRampToValueAtTime(0.12, audioCtx.currentTime + 0.06);
        gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + duration);
        osc.connect(gain);
        gain.connect(masterGainNode);
        osc.start(audioCtx.currentTime);
        osc.stop(audioCtx.currentTime + duration);
      } catch (e) {}
    }

    function startSynthMusic() {
      try {
        initAudioContext();
        if (masterGainNode) {
          masterGainNode.gain.setValueAtTime(0.8, audioCtx.currentTime);
        }
        updateAudioUI(true);
        let step = 0;
        if (synthInterval) clearInterval(synthInterval);
        
        const firstNote = melodyNotes[0];
        playSynthTone(firstNote, 2.2);
        playSynthTone(firstNote * 0.5, 3.0);
        step = 1;

        synthInterval = setInterval(() => {
          if (!isAudioPlaying) {
            clearInterval(synthInterval);
            synthInterval = null;
            return;
          }
          const note = melodyNotes[step % melodyNotes.length];
          playSynthTone(note, 2.2);
          if (step % 2 === 0) playSynthTone(note * 0.5, 3.0);
          step++;
        }, 700);
      } catch (err) {
        console.warn("Could not start synth audio:", err);
      }
    }

    function stopSynthMusic() {
      if (synthInterval) {
        clearInterval(synthInterval);
        synthInterval = null;
      }
      if (audioCtx) {
        if (masterGainNode) {
          try {
            masterGainNode.gain.setValueAtTime(0.00001, audioCtx.currentTime);
          } catch (e) {}
        }
        if (audioCtx.state === 'running') {
          try {
            audioCtx.suspend();
          } catch (e) {}
        }
      }
    }

    function startAudioPlayback() {
      stopSynthMusic();

      if (ytVideoId) {
        if (ytPlayerReady && ytPlayer && ytPlayer.playVideo) {
          try {
            ytPlayer.playVideo();
            updateAudioUI(true);
            pendingAudioPlay = false;
          } catch(e) {
            console.warn("YouTube play error, fallback:", e);
            startSynthMusic();
          }
        } else {
          pendingAudioPlay = true;
          updateAudioUI(true);
        }
        return;
      }

      const audioSrc = audioPlayer ? audioPlayer.getAttribute('src') : null;
      if (audioSrc && audioSrc.trim() !== '') {
        const playPromise = audioPlayer.play();
        if (playPromise !== undefined) {
          playPromise.then(() => {
            updateAudioUI(true);
          }).catch((err) => {
            console.warn("HTML5 audio playback failed, fallback:", err);
            startSynthMusic();
          });
        } else {
          updateAudioUI(true);
        }
        return;
      }

      startSynthMusic();
    }

    function pauseAudioPlayback() {
      pendingAudioPlay = false;

      if (ytVideoId && ytPlayer && ytPlayerReady && ytPlayer.pauseVideo) {
        try {
          ytPlayer.pauseVideo();
        } catch (e) {}
      }

      if (audioPlayer) {
        try {
          audioPlayer.pause();
        } catch (e) {}
      }

      stopSynthMusic();
      updateAudioUI(false);
    }

    function toggleBackgroundAudio(e) {
      if (e) e.stopPropagation();

      const isYtPlaying = ytVideoId && ytPlayer && ytPlayerReady && ytPlayer.getPlayerState && ytPlayer.getPlayerState() === YT.PlayerState.PLAYING;
      const isHtmlAudioPlaying = audioPlayer && !audioPlayer.paused && audioPlayer.currentTime > 0;
      const isSynthPlaying = synthInterval !== null || (audioCtx && audioCtx.state === 'running' && isAudioPlaying);

      if (isAudioPlaying || isYtPlaying || isHtmlAudioPlaying || isSynthPlaying) {
        pauseAudioPlayback();
        showToast("Musik dijeda ⏸️");
      } else {
        startAudioPlayback();
        showToast("Alunan musik dimainkan 🎶");
      }
    }

    if (audioPlayer) {
      audioPlayer.addEventListener('play', () => updateAudioUI(true));
      audioPlayer.addEventListener('pause', () => updateAudioUI(false));
      audioPlayer.addEventListener('ended', () => {
        if (audioPlayer.loop) audioPlayer.play();
        else updateAudioUI(false);
      });
    }

    /* Canvas Multi-Effects Engine */
    const canvas = document.getElementById('fx-canvas');
    const ctx = canvas.getContext('2d');
    let activeEffect = weddingConfig.activeEffect;
    let particleCount = weddingConfig.particleDensity;
    let particles = [];
    let clickBursts = [];

    function resizeCanvas() {
      canvas.width = canvas.parentElement.clientWidth;
      canvas.height = canvas.parentElement.clientHeight;
    }

    class Particle {
      constructor(type) {
        this.type = type;
        this.init(true);
      }
      init(randomY = false) {
        this.type = activeEffect;
        this.x = Math.random() * canvas.width;
        this.y = randomY ? Math.random() * canvas.height : -20;
        this.angle = Math.random() * Math.PI * 2;
        this.spin = (Math.random() - 0.5) * 0.04;

        if (this.type === 'petals') {
          this.size = Math.random() * 8 + 6;
          this.speedY = Math.random() * 1.2 + 0.6;
          this.speedX = Math.random() * 1.2 - 0.6;
          this.opacity = Math.random() * 0.4 + 0.35;
          this.color = Math.random() > 0.5 ? '242, 187, 199' : '248, 215, 218';
        } else if (this.type === 'stardust') {
          this.size = Math.random() * 4 + 2;
          this.speedY = (Math.random() - 0.5) * 0.3;
          this.speedX = (Math.random() - 0.5) * 0.3;
          this.opacity = Math.random() * 0.6 + 0.2;
          this.pulse = Math.random() * 0.05 + 0.02;
          this.color = Math.random() > 0.3 ? '255, 215, 120' : '255, 255, 255';
          if (!randomY) this.y = Math.random() * canvas.height;
        } else if (this.type === 'fireflies') {
          this.size = Math.random() * 3.5 + 2;
          this.speedY = -(Math.random() * 0.7 + 0.3);
          this.speedX = (Math.random() - 0.5) * 0.8;
          this.opacity = Math.random() * 0.6 + 0.3;
          this.pulse = Math.random() * 0.04 + 0.02;
          this.pulseDir = 1;
          this.y = randomY ? Math.random() * canvas.height : canvas.height + 15;
          this.color = '245, 210, 80';
        } else if (this.type === 'hearts') {
          this.size = Math.random() * 7 + 6;
          this.speedY = -(Math.random() * 1.1 + 0.5);
          this.speedX = Math.sin(Math.random() * Math.PI) * 0.5;
          this.opacity = Math.random() * 0.4 + 0.3;
          this.y = randomY ? Math.random() * canvas.height : canvas.height + 20;
          this.color = Math.random() > 0.5 ? '236, 72, 153' : '244, 114, 182';
        } else if (this.type === 'bubbles') {
          this.size = Math.random() * 10 + 5;
          this.speedY = -(Math.random() * 1.0 + 0.4);
          this.speedX = (Math.random() - 0.5) * 0.5;
          this.opacity = Math.random() * 0.35 + 0.2;
          this.y = randomY ? Math.random() * canvas.height : canvas.height + 25;
        } else if (this.type === 'snow') {
          this.size = Math.random() * 4 + 1.5;
          this.speedY = Math.random() * 1.2 + 0.5;
          this.speedX = Math.random() * 0.8 - 0.2;
          this.opacity = Math.random() * 0.6 + 0.3;
        } else if (this.type === 'confetti') {
          this.size = Math.random() * 8 + 6;
          this.speedY = Math.random() * 1.5 + 0.8;
          this.speedX = (Math.random() - 0.5) * 1.5;
          this.flipAngle = Math.random() * Math.PI * 2;
          this.flipSpeed = Math.random() * 0.08 + 0.03;
          this.opacity = Math.random() * 0.5 + 0.4;
          const colors = ['218, 165, 32', '245, 215, 120', '255, 230, 160', '210, 130, 150'];
          this.color = colors[Math.floor(Math.random() * colors.length)];
        }
      }
      update() {
        if (this.type === 'none') return;
        this.angle += this.spin;
        if (this.type === 'petals') {
          this.y += this.speedY;
          this.x += Math.sin(this.y * 0.015) + this.speedX;
          if (this.y > canvas.height + 20) this.init();
        } else if (this.type === 'stardust') {
          this.x += this.speedX;
          this.y += this.speedY;
          this.opacity += this.pulse;
          if (this.opacity > 0.85 || this.opacity < 0.15) this.pulse = -this.pulse;
          if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) this.init();
        } else if (this.type === 'fireflies') {
          this.y += this.speedY;
          this.x += Math.sin(this.y * 0.02) * 0.8;
          this.opacity += this.pulse * this.pulseDir;
          if (this.opacity > 0.85) this.pulseDir = -1;
          if (this.opacity < 0.15) this.pulseDir = 1;
          if (this.y < -20) this.init();
        } else if (this.type === 'hearts') {
          this.y += this.speedY;
          this.x += Math.sin(this.y * 0.018) * 0.7;
          if (this.y < -30) this.init();
        } else if (this.type === 'bubbles') {
          this.y += this.speedY;
          this.x += Math.sin(this.y * 0.01) * 0.5;
          if (this.y < -30) this.init();
        } else if (this.type === 'snow') {
          this.y += this.speedY;
          this.x += Math.sin(this.y * 0.01) * 0.4;
          if (this.y > canvas.height + 15) this.init();
        } else if (this.type === 'confetti') {
          this.y += this.speedY;
          this.x += Math.sin(this.y * 0.02) * 1.2;
          this.flipAngle += this.flipSpeed;
          if (this.y > canvas.height + 25) this.init();
        }
      }
      draw() {
        if (this.type === 'none') return;
        ctx.save();
        ctx.translate(this.x, this.y);
        if (this.type === 'petals') {
          ctx.rotate(this.angle);
          ctx.beginPath();
          ctx.ellipse(0, 0, this.size, this.size * 0.55, Math.PI / 4, 0, Math.PI * 2);
          ctx.fillStyle = `rgba(${this.color}, ${this.opacity})`;
          ctx.fill();
        } else if (this.type === 'stardust') {
          ctx.rotate(this.angle);
          const s = this.size;
          ctx.fillStyle = `rgba(${this.color}, ${this.opacity})`;
          ctx.beginPath();
          ctx.moveTo(0, -s);
          ctx.quadraticCurveTo(0, 0, s, 0);
          ctx.quadraticCurveTo(0, 0, 0, s);
          ctx.quadraticCurveTo(0, 0, -s, 0);
          ctx.quadraticCurveTo(0, 0, 0, -s);
          ctx.closePath();
          ctx.fill();
        } else if (this.type === 'fireflies') {
          const glow = ctx.createRadialGradient(0, 0, 0, 0, 0, this.size * 2.8);
          glow.addColorStop(0, `rgba(255, 245, 140, ${this.opacity})`);
          glow.addColorStop(1, `rgba(235, 185, 40, 0)`);
          ctx.fillStyle = glow;
          ctx.beginPath();
          ctx.arc(0, 0, this.size * 2.8, 0, Math.PI * 2);
          ctx.fill();
        } else if (this.type === 'hearts') {
          ctx.rotate(this.angle * 0.2);
          const s = this.size;
          ctx.beginPath();
          ctx.moveTo(0, s * 0.35);
          ctx.bezierCurveTo(-s, -s * 0.4, -s * 0.8, -s * 1.1, 0, -s * 0.55);
          ctx.bezierCurveTo(s * 0.8, -s * 1.1, s, -s * 0.4, 0, s * 0.35);
          ctx.fillStyle = `rgba(${this.color}, ${this.opacity})`;
          ctx.fill();
        } else if (this.type === 'bubbles') {
          ctx.beginPath();
          ctx.arc(0, 0, this.size, 0, Math.PI * 2);
          ctx.strokeStyle = `rgba(220, 235, 255, ${this.opacity * 0.85})`;
          ctx.stroke();
        } else if (this.type === 'snow') {
          ctx.beginPath();
          ctx.arc(0, 0, this.size, 0, Math.PI * 2);
          ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
          ctx.fill();
        } else if (this.type === 'confetti') {
          ctx.rotate(this.angle);
          const scaleX = Math.cos(this.flipAngle);
          ctx.scale(scaleX, 1);
          ctx.fillStyle = `rgba(${this.color}, ${this.opacity})`;
          ctx.fillRect(-this.size / 2, -this.size / 4, this.size, this.size * 0.6);
        }
        ctx.restore();
      }
    }

    class ClickParticle {
      constructor(x, y) {
        this.x = x;
        this.y = y;
        this.size = Math.random() * 4 + 2;
        const angle = Math.random() * Math.PI * 2;
        const speed = Math.random() * 3.5 + 1.5;
        this.vx = Math.cos(angle) * speed;
        this.vy = Math.sin(angle) * speed;
        this.alpha = 1;
        this.decay = Math.random() * 0.03 + 0.02;
        this.color = Math.random() > 0.5 ? '245, 210, 80' : '255, 255, 255';
      }
      update() {
        this.x += this.vx;
        this.y += this.vy;
        this.vy += 0.05;
        this.alpha -= this.decay;
      }
      draw() {
        ctx.save();
        ctx.fillStyle = `rgba(${this.color}, ${this.alpha})`;
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      }
    }

    function initParticles() {
      resizeCanvas();
      particles = [];
      for (let i = 0; i < particleCount; i++) {
        particles.push(new Particle(activeEffect));
      }
    }

    function runAnimationLoop() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      if (activeEffect !== 'none') {
        particles.forEach(p => {
          p.update();
          p.draw();
        });
      }
      for (let i = clickBursts.length - 1; i >= 0; i--) {
        const cp = clickBursts[i];
        cp.update();
        cp.draw();
        if (cp.alpha <= 0) clickBursts.splice(i, 1);
      }
      requestAnimationFrame(runAnimationLoop);
    }

    window.addEventListener('pointerdown', (e) => {
      const rect = canvas.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      for (let i = 0; i < 12; i++) {
        clickBursts.push(new ClickParticle(x, y));
      }
    });

    window.addEventListener('resize', () => {
      resizeCanvas();
      initParticles();
    });

    /* Lightbox Modal Slider */
    const galleryItems = @json($setting->gallery_photos ?? []);
    let currentLightboxIdx = 0;
    let touchStartX = 0;
    let touchStartY = 0;

    function openLightboxIndex(idx) {
      if (!galleryItems || galleryItems.length === 0) return;
      currentLightboxIdx = idx;
      updateLightboxContent();
      const lightbox = document.getElementById('gallery-lightbox');
      lightbox.classList.remove('hidden');
      lightbox.classList.add('flex');
    }

    function updateLightboxContent() {
      if (!galleryItems || galleryItems.length === 0) return;
      if (currentLightboxIdx < 0) currentLightboxIdx = galleryItems.length - 1;
      if (currentLightboxIdx >= galleryItems.length) currentLightboxIdx = 0;

      const item = galleryItems[currentLightboxIdx];
      const img = document.getElementById('lightbox-img');
      const cap = document.getElementById('lightbox-caption');
      const counter = document.getElementById('lightbox-counter');

      img.style.opacity = '0.3';
      img.style.transform = 'scale(0.96)';

      setTimeout(() => {
        img.src = item.url;
        cap.textContent = item.caption || "Momen Bahagia";
        counter.textContent = `${currentLightboxIdx + 1} / ${galleryItems.length}`;
        img.style.opacity = '1';
        img.style.transform = 'scale(1)';
      }, 120);
    }

    function prevLightboxImage() {
      currentLightboxIdx--;
      updateLightboxContent();
    }

    function nextLightboxImage() {
      currentLightboxIdx++;
      updateLightboxContent();
    }

    function closeLightbox() {
      const lightbox = document.getElementById('gallery-lightbox');
      lightbox.classList.add('hidden');
      lightbox.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => {
      const lightbox = document.getElementById('gallery-lightbox');
      if (lightbox && !lightbox.classList.contains('hidden')) {
        if (e.key === 'ArrowLeft') prevLightboxImage();
        else if (e.key === 'ArrowRight') nextLightboxImage();
        else if (e.key === 'Escape') closeLightbox();
      }
    });

    const touchArea = document.getElementById('lightbox-touch-area');
    if (touchArea) {
      touchArea.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        touchStartY = e.changedTouches[0].screenY;
      }, { passive: true });

      touchArea.addEventListener('touchend', (e) => {
        const touchEndX = e.changedTouches[0].screenX;
        const touchEndY = e.changedTouches[0].screenY;
        const diffX = touchEndX - touchStartX;
        const diffY = touchEndY - touchStartY;

        if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
          if (diffX > 0) prevLightboxImage();
          else nextLightboxImage();
        }
      }, { passive: true });
    }

    /* Salin Norek */
    function salinNomorRekening(norek) {
      const tempInp = document.createElement('input');
      tempInp.value = norek;
      document.body.appendChild(tempInp);
      tempInp.select();
      document.execCommand('copy');
      document.body.removeChild(tempInp);
      showToast(`Nomor Rekening ${norek} berhasil disalin!`);
    }

    /* Salin Alamat Pengiriman Kado */
    function salinAlamatKado(text) {
      const tempInp = document.createElement('textarea');
      tempInp.value = text;
      document.body.appendChild(tempInp);
      tempInp.select();
      document.execCommand('copy');
      document.body.removeChild(tempInp);
      showToast("Alamat pengiriman kado berhasil disalin!");
    }

    /* Google Maps */
    function bukaPetunjukMaps(lokasi, mapsUrl) {
      if (mapsUrl && mapsUrl.startsWith('http') && mapsUrl !== 'https://maps.google.com') {
        window.open(mapsUrl, '_blank');
      } else {
        window.open(`https://www.google.com/maps/search/?api=1&query=${lokasi}`, '_blank');
      }
    }

    /* Calendar .ics */
    function simpanKeKalender() {
      const tgl = "{{ str_replace('-', '', $setting->wedding_date) }}";
      const icsData = [
        "BEGIN:VCALENDAR",
        "VERSION:2.0",
        "BEGIN:VEVENT",
        "SUMMARY:Pernikahan {{ $setting->groom_nickname }} & {{ $setting->bride_nickname }}",
        "DESCRIPTION:Walimatul 'Ursy {{ $setting->groom_name }} & {{ $setting->bride_name }}",
        "LOCATION:{{ $setting->reception_location }}",
        `DTSTART:${tgl}T080000Z`,
        `DTEND:${tgl}T140000Z`,
        "END:VEVENT",
        "END:VCALENDAR"
      ].join("\n");

      const blob = new Blob([icsData], { type: 'text/calendar;charset=utf-8' });
      const link = document.createElement('a');
      link.href = window.URL.createObjectURL(blob);
      link.setAttribute('download', `Wedding_{{ $setting->groom_nickname }}_{{ $setting->bride_nickname }}.ics`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      showToast("Undangan kalender (.ics) berhasil diunduh!");
    }

    /* Toggle Pax Container */
    function togglePaxInput(isAttending) {
      const paxBox = document.getElementById('pax-container');
      if (paxBox) {
        if (isAttending) {
          paxBox.classList.remove('hidden');
          paxBox.classList.add('block');
        } else {
          paxBox.classList.add('hidden');
          paxBox.classList.remove('block');
        }
      }
    }

    /* Kirim RSVP & Doa via AJAX ke Database */
    function handleKirimUcapan(e) {
      e.preventDefault();
      const inpNama = document.getElementById('ucapan-pengirim');
      const inpPesan = document.getElementById('ucapan-teks');
      const rsvpRadio = document.querySelector('input[name="rsvp_status"]:checked');
      const inpPax = document.getElementById('ucapan-pax');
      const btn = document.getElementById('btn-submit-ucapan');

      const nama = inpNama.value.trim();
      const pesan = inpPesan.value.trim();
      const rsvpStatus = rsvpRadio ? rsvpRadio.value : 'attending';
      const pax = inpPax ? inpPax.value : 1;

      if (!nama || !pesan) return;

      btn.disabled = true;
      btn.textContent = 'Mengirim...';

      fetch("{{ route('invitation.wish') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          "Accept": "application/json"
        },
        body: JSON.stringify({
          event_id: {{ $setting->id }},
          guest_name: nama,
          message: pesan,
          rsvp_status: rsvpStatus,
          pax: pax
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const container = document.getElementById('daftar-ucapan-tamu');
          const noMsg = document.getElementById('no-wishes-msg');
          if (noMsg) noMsg.remove();

          const initial = nama ? escapeHtml(nama.trim().charAt(0).toUpperCase()) : 'U';
          const isHadir = (data.rsvp_status === 'attending');
          const badgeHtml = isHadir 
            ? `<span class="inline-block text-[9px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 font-medium">Hadir (${data.pax} Orang)</span>`
            : `<span class="inline-block text-[9px] px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-400 border border-rose-500/30 font-medium">Tidak Hadir</span>`;

          const item = document.createElement('div');
          item.className = "wish-bubble space-y-2";
          item.innerHTML = `
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-2.5 min-w-0">
                <div class="wish-avatar uppercase">
                  ${initial}
                </div>
                <div class="min-w-0">
                  <h5 class="font-semibold text-xs truncate" style="color: var(--primary-accent);">${escapeHtml(data.wish.guest_name)}</h5>
                  ${badgeHtml}
                </div>
              </div>
              <span class="text-[10px] opacity-60 flex-shrink-0">Baru saja</span>
            </div>
            <p class="opacity-90 leading-relaxed text-[11px] pl-[46px]">${escapeHtml(data.wish.message)}</p>
          `;
          container.insertBefore(item, container.firstChild);
          inpPesan.value = '';

          const countBadge = document.getElementById('total-wishes-count');
          if (countBadge) {
            const currentCount = container.querySelectorAll('.wish-bubble').length;
            countBadge.textContent = `${currentCount} Doa`;
          }

          showToast(data.message);
        }
      })
      .catch(() => {
        showToast("Gagal mengirim ucapan & RSVP.");
      })
      .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<span class="text-sm">💌</span> <span>Kirim RSVP &amp; Doa Restu</span>';
      });
    }

    function escapeHtml(str) {
      return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    }

    function showToast(msg) {
      const toast = document.getElementById('app-toast');
      toast.textContent = msg;
      toast.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
      setTimeout(() => {
        toast.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
      }, 2600);
    }

    window.addEventListener('DOMContentLoaded', () => {
      initCountdown();
      initParticles();
      runAnimationLoop();
    });
  </script>
</body>
</html>
