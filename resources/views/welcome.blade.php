    @php
    // ------------------------------------------------------------------
    // Normalizer & katalog terpusat tema undangan dari EventSetting
    // ------------------------------------------------------------------
    $themeCatalog = \App\Models\EventSetting::themeCatalog();
    $activeThemeKey = \App\Models\EventSetting::normalizeTheme($setting->theme ?? 'gold');
    $activeThemeMeta = $themeCatalog[$activeThemeKey] ?? $themeCatalog['gold'];
    $isGold = $activeThemeMeta['tier'] === 'gold';
    $isSenja = $activeThemeKey === 'senja';
    $isIllustrated = isset($activeThemeMeta['font']);
    $coverStyle = $activeThemeMeta['cover'] ?? null;
    $isPortrait = $coverStyle === 'portrait';
    $portraitDemo = $isPortrait && request()->routeIs('invitation.demo');
    $withoutPhotos = $portraitDemo && request()->query('foto') === '0';
    $monogram = $isPortrait && ($portraitDemo ? $withoutPhotos : empty($setting->cover_photo_url));
    $gallery = $withoutPhotos ? [] : ($setting->gallery_photos ?? []);
    $usesCoverPhoto = $coverStyle !== null ? $coverStyle === 'photo' : !in_array($activeThemeKey, ['zaitun', 'pendopo', 'tenun', 'purnama', 'surat', 'pita'], true);

    $isDark = (bool) ($activeThemeMeta['is_dark'] ?? false);
    $ornamentSvg = $activeThemeMeta['ornament_svg'];
    $activeFontUrl = $activeThemeMeta['font_url'];
    $particlePalettes = array_map(static fn (array $item): array => $item['particles'], $themeCatalog);

    // Background kustom (unggahan user)
    $hasCustomBg = !$withoutPhotos && ($setting->background_type === 'custom' && !empty($setting->custom_bg_url));
    $customBgUrl = $hasCustomBg ? (str_starts_with($setting->custom_bg_url, 'http') ? $setting->custom_bg_url : asset(ltrim($setting->custom_bg_url, '/'))) : '';
    $customBgStyle = $setting->custom_bg_style ?? 'cover';
    $customBgOpacity = ($setting->custom_bg_opacity ?? 60) / 100;

    // Resolusi audio dengan fallback lagu populer
    $rawMusicUrl = trim($setting->music_url ?? '');
    $defaultMusicPreset = 'https://www.youtube.com/watch?v=kYV3Fw_8Q5U'; // Kahitna - Janji Suci (Piano Instrumental)
    $effectiveMusicUrl = !empty($rawMusicUrl) ? $rawMusicUrl : $defaultMusicPreset;
    $resolvedMusicUrl = str_starts_with($effectiveMusicUrl, 'http')
        ? $effectiveMusicUrl
        : asset(ltrim($effectiveMusicUrl, '/'));
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="{{ $activeThemeKey }}" class="cover-active" data-cover="{{ $coverStyle }}" data-collection="{{ $activeThemeMeta['tier'] }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Undangan Pernikahan {{ $setting->groom_nickname }} &amp; {{ $setting->bride_nickname }}</title>

    <!-- Meta SEO & OpenGraph -->
    <meta name="description" content="Undangan Pernikahan {{ $setting->groom_nickname }} &amp; {{ $setting->bride_nickname }} - {{ \Carbon\Carbon::parse($setting->wedding_date)->translatedFormat('l, d F Y') }}. Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Anda berkenan hadir dan memberikan doa restu.">
    <meta property="og:title" content="Undangan Pernikahan {{ $setting->groom_nickname }} &amp; {{ $setting->bride_nickname }}">
    <meta property="og:description" content="Kepada Yth: {{ $guestName }}. Buka undangan digital pernikahan kami di sini.">
    @if(!$monogram && !empty($setting->cover_photo_url))
        <meta property="og:image" content="{{ str_starts_with($setting->cover_photo_url, 'http') ? $setting->cover_photo_url : asset($setting->cover_photo_url) }}">
    @endif

    <!-- Tipografi: pasangan huruf khas tema aktif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $activeFontUrl }}" rel="stylesheet">

    <!-- Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/invitation.css') }}">
    @if($coverStyle)
        <link rel="stylesheet" href="{{ asset('css/collection.css') }}">
    @endif
    @if($isGold)
        <link rel="stylesheet" href="{{ asset('css/gold-motion.css') }}">
        @if($isPortrait)
            <link rel="stylesheet" href="{{ asset('css/portrait.css') }}">
        @endif
    @endif
    @if($isIllustrated)
        <style>
            html[data-theme="{{ $activeThemeKey }}"] {
                --paper: {{ $activeThemeMeta['bg'] }};
                --ink: {{ $activeThemeMeta['ink'] }};
                --accent: {{ $activeThemeMeta['accent'] }};
                --font-display: '{{ $activeThemeMeta['font'] }}', Georgia, serif;
                --motif: {{ $activeThemeMeta['motif_svg'] }};
            }
        </style>
    @endif
</head>
<body id="invitation-body">

    @if($hasCustomBg)
        <!-- Latar kustom unggahan user (fullscreen, di luar frame) -->
        <div id="screen-responsive-bg" aria-hidden="true" style="position: fixed; inset: 0; width: 100vw; height: 100vh; z-index: 0; pointer-events: none; overflow: hidden;">
            <div style="
                background-image: url('{{ $customBgUrl }}');
                background-repeat: {{ $customBgStyle === 'repeat' ? 'repeat' : 'no-repeat' }};
                background-size: {{ $customBgStyle === 'cover' ? 'cover' : ($customBgStyle === 'contain' ? 'contain' : 'auto') }};
                background-position: center center;
                opacity: {{ $customBgOpacity }};
                width: 100%;
                height: 100%;
            "></div>
        </div>
    @endif

    <!-- 1. SAMPUL PEMBUKA -->
    <section id="cover-screen" class="{{ $isIllustrated || $isSenja ? '' : 'photo-cover' }}">
        @php
            $rawCover = !empty($setting->cover_photo_url)
                ? $setting->cover_photo_url
                : ($hasCustomBg ? $setting->custom_bg_url : '');
            $coverPhoto = !empty($rawCover)
                ? (str_starts_with($rawCover, 'http') ? $rawCover : asset(ltrim($rawCover, '/')))
                : 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=800&auto=format&fit=crop&q=80';
            $portraitUrl = $portraitDemo ? $activeThemeMeta['preview_photo'] : $coverPhoto;
            $overlayOpacity = max(0.55, ($setting->cover_overlay ?? 50) / 100);
        @endphp
        @if($isIllustrated)
            <div class="illustrated-cover{{ $isPortrait ? ($monogram ? ' with-initials' : ' with-portrait') : '' }}">
                @if($isPortrait)
                    @if($monogram)
                        <div class="portrait-initials" aria-hidden="true">
                            <span>{{ mb_substr($setting->groom_nickname, 0, 1) }}</span>
                            <span>{{ mb_substr($setting->bride_nickname, 0, 1) }}</span>
                        </div>
                    @else
                        <div class="portrait-picture" style="--shade: {{ $overlayOpacity }}">
                            <img src="{{ $portraitUrl }}" alt="Foto mempelai" fetchpriority="high">
                        </div>
                    @endif
                @endif
        @else
            <img src="{{ $coverPhoto }}" alt="Foto Mempelai" class="cover-photo" fetchpriority="high">
            <div class="cover-overlay" style="--overlay-opacity: {{ $overlayOpacity }};"></div>
        @endif

        @if($isGold)
            @include('gold-motion', ['design' => $activeThemeKey, 'foil' => $activeThemeMeta['accent']])
        @endif
        <div class="cover-inner">
            <p class="cover-kicker">Undangan Pernikahan</p>
            @if($isGold && $activeThemeKey !== 'pendopo')
                @include('gold-emblem', ['design' => $activeThemeKey, 'placement' => 'cover'])
            @else
                <div class="cover-rule"></div>
            @endif
        </div>

        <div class="cover-inner">
            <h1 class="cover-names">{{ $setting->groom_nickname }} <span class="amp">&amp;</span> {{ $setting->bride_nickname }}</h1>
            <p class="cover-date">{{ \Carbon\Carbon::parse($setting->wedding_date)->translatedFormat('d . m . Y') }}</p>
        </div>

        @if($isIllustrated && !$isPortrait && $coverStyle !== 'emblem' && !in_array($activeThemeKey, ['purnama', 'tenun'], true))
            <div class="cover-art" aria-hidden="true">
                @if($usesCoverPhoto)
                    <img src="{{ $coverPhoto }}" alt="" fetchpriority="high">
                @elseif($activeThemeKey === 'pendopo')
                    <img src="{{ asset('img/joglo-biru.svg') }}" alt="" fetchpriority="high">
                @else
                    {!! $ornamentSvg !!}
                @endif
            </div>
        @endif

        <div class="cover-bottom">
            <div class="cover-recipient">
                <span class="to">Kepada Yth. Bapak/Ibu/Saudara/i</span>
                <h3 class="name">{{ $guestName }}</h3>
                @if($currentGuest && $currentGuest->group)
                    <span class="group">Tamu {{ $currentGuest->group }}</span>
                @endif
            </div>
            <button type="button" id="btn-open-invitation" class="btn-open-cover" onclick="openInvitation(event)">
                <i class="fa-regular fa-envelope-open"></i>
                <span>Buka Undangan</span>
            </button>
        </div>
        @if($isIllustrated)
            </div>
        @endif
    </section>

    <!-- 2. KONTROL MUSIK -->
    <aside id="music-controller">
        <button type="button" onclick="toggleAudio()" id="btn-toggle-music" title="Putar / Jeda Musik" aria-label="Putar atau jeda musik">
            <span id="vinyl-disc" class="spin-vinyl spin-paused" aria-hidden="true"></span>
            <i class="fa-solid fa-play" id="music-icon-state"></i>
        </button>
    </aside>

    <!-- MESIN AUDIO (YOUTUBE & MP3) -->
    <div id="audio-engine-container">
        <div id="yt-player-frame"></div>
        <audio id="native-audio" loop preload="auto" playsinline @if(!empty($resolvedMusicUrl) && !str_contains($resolvedMusicUrl, 'youtube') && !str_contains($resolvedMusicUrl, 'youtu.be')) src="{{ $resolvedMusicUrl }}" @endif></audio>
    </div>

    <noscript>
        <style>
            #main-invitation-wrapper { display: flex !important; }
            #cover-screen { display: none !important; }
            html.cover-active, body.cover-active { overflow: auto !important; height: auto !important; position: static !important; }
        </style>
    </noscript>

    <div class="desktop-canvas-container" id="main-invitation-wrapper" style="display: none;">
        @if($isSenja)
            <aside class="senja-portrait" aria-hidden="true">
                <img src="{{ $coverPhoto }}" alt="">
                <p>{{ $setting->groom_nickname }} <i>&amp;</i> {{ $setting->bride_nickname }}</p>
            </aside>
        @endif
        <main class="mobile-invitation-frame" id="invitation-main">

            <canvas id="particle-canvas" aria-hidden="true"></canvas>

            <div id="invitation-content">

                <!-- SALAM PEMBUKA -->
                <section class="inv-section inv-hero">
                    @if($isPortrait && !$monogram)
                        <img class="portrait-opening" src="{{ $portraitUrl }}" alt="Foto mempelai">
                    @elseif($isSenja)
                        <img class="senja-photo" src="{{ $coverPhoto }}" alt="Foto mempelai">
                    @endif
                    @if($isGold)
                        @include('gold-motion', ['design' => $activeThemeKey, 'foil' => $activeThemeMeta['accent']])
                    @endif
                    <p class="kicker">Walimatul &lsquo;Ursy</p>
                    <h2 class="hero-names">{{ $setting->groom_nickname }} <span class="amp">&amp;</span> {{ $setting->bride_nickname }}</h2>
                    @if($isGold && $activeThemeKey !== 'pendopo')
                        @include('gold-emblem', ['design' => $activeThemeKey, 'placement' => 'opening'])
                    @else
                        <div class="ornament">{!! $ornamentSvg !!}</div>
                    @endif
                    <p class="lede">Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Dengan memohon rahmat dan ridho-Nya, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri hari bahagia kami.</p>
                    @if($isSenja || $isIllustrated)
                        <div class="invitation-links">
                            <a href="#sec-acara">{{ \Carbon\Carbon::parse($setting->wedding_date)->translatedFormat('d F Y') }}</a>
                            <a href="#sec-ucapan">Konfirmasi hadir</a>
                        </div>
                    @endif
                </section>

                <!-- KUTIPAN SUCI -->
                @if(!empty($setting->quote))
                    <section class="inv-section">
                        <div class="quote-block reveal">
                            <blockquote>&ldquo;{{ $setting->quote }}&rdquo;</blockquote>
                            @if(!empty($setting->quote_source))
                                <cite>{{ $setting->quote_source }}</cite>
                            @endif
                        </div>
                    </section>
                @endif

                <!-- PROFIL MEMPELAI -->
                <section class="inv-section" id="sec-mempelai">
                    <header class="sec-head reveal">
                        <p class="kicker">Mempelai</p>
                        <h3 class="title">Pasangan Berbahagia</h3>
                        <div class="ornament">{!! $ornamentSvg !!}</div>
                    </header>

                    <div class="person reveal">
                        <div class="initial">{{ strtoupper(substr($setting->groom_nickname, 0, 1)) }}</div>
                        <h4 class="full-name">{{ $setting->groom_name }}</h4>
                        <p class="nick">&ldquo; {{ $setting->groom_nickname }} &rdquo;</p>
                        <p class="parents">{{ $setting->groom_child_order }}<br><strong>{{ $setting->groom_parents }}</strong></p>
                    </div>

                    <div class="person-divider reveal" aria-hidden="true">
                        <span class="mini-rule"></span>
                        <span class="amp-big">&amp;</span>
                        <span class="mini-rule"></span>
                    </div>

                    <div class="person reveal">
                        <div class="initial">{{ strtoupper(substr($setting->bride_nickname, 0, 1)) }}</div>
                        <h4 class="full-name">{{ $setting->bride_name }}</h4>
                        <p class="nick">&ldquo; {{ $setting->bride_nickname }} &rdquo;</p>
                        <p class="parents">{{ $setting->bride_child_order }}<br><strong>{{ $setting->bride_parents }}</strong></p>
                    </div>
                </section>

                <!-- HITUNG MUNDUR -->
                <section class="inv-section">
                    <header class="sec-head reveal">
                        <p class="kicker">Hitung Mundur</p>
                        <h3 class="title">Menuju Hari Bahagia</h3>
                        <div class="ornament">{!! $ornamentSvg !!}</div>
                    </header>

                    <div class="countdown-wrap reveal">
                        <div class="countdown-row" id="countdown-grid">
                            <div class="countdown-cell">
                                <span class="num" id="cd-days">00</span>
                                <span class="unit">Hari</span>
                            </div>
                            <div class="countdown-cell">
                                <span class="num" id="cd-hours">00</span>
                                <span class="unit">Jam</span>
                            </div>
                            <div class="countdown-cell">
                                <span class="num" id="cd-minutes">00</span>
                                <span class="unit">Menit</span>
                            </div>
                            <div class="countdown-cell">
                                <span class="num" id="cd-seconds">00</span>
                                <span class="unit">Detik</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- RANGKAIAN ACARA -->
                <section class="inv-section" id="sec-acara">
                    <header class="sec-head reveal">
                        <p class="kicker">Rangkaian Acara</p>
                        <h3 class="title">Akad &amp; Resepsi</h3>
                        <div class="ornament">{!! $ornamentSvg !!}</div>
                    </header>

                    @php
                        $locations = [
                            'akad' => $setting->invitationLocation('akad'),
                            'reception' => $setting->invitationLocation('reception'),
                        ];
                    @endphp
                    @foreach($locations as $ceremony => $location)
                        <div class="event-card reveal">
                            <p class="event-eyebrow">{{ $loop->first ? 'Acara Pertama' : 'Acara Kedua' }}</p>
                            <h4 class="event-name">{{ $setting->{$ceremony.'_title'} ?? ($loop->first ? 'Akad Nikah' : 'Resepsi Pernikahan') }}</h4>
                            <div class="event-rows">
                                <p><i class="fa-regular fa-calendar"></i><span>{{ \Carbon\Carbon::parse($setting->{$ceremony.'_date'} ?? $setting->wedding_date)->translatedFormat('l, d F Y') }}</span></p>
                                <p><i class="fa-regular fa-clock"></i><span>{{ $setting->{$ceremony.'_time'} ?? ($loop->first ? '08:00 - 10:00 WIB' : '11:00 - 14:00 WIB') }}</span></p>
                            </div>
                            @if($location['place'] !== '' || $location['address'] !== '')
                                <div class="event-place">
                                    @if($location['place'] !== '')
                                        <p class="place">{{ $location['place'] }}</p>
                                    @endif
                                    @if($location['address'] !== '')
                                        <p class="addr">{{ $location['address'] }}</p>
                                    @endif
                                </div>
                            @endif
                            @if($location['url'])
                                <a href="{{ $location['url'] }}" target="_blank" rel="noopener" class="link-maps">
                                    <i class="fa-solid fa-location-dot"></i><span>Lihat Lokasi</span>
                                </a>
                            @endif
                        </div>
                    @endforeach

                    <div class="calendar-cta reveal">
                        <button type="button" onclick="addToCalendar()" class="btn btn-ghost btn-full">
                            <i class="fa-regular fa-calendar-plus"></i>
                            <span>Simpan ke Kalender</span>
                        </button>
                    </div>
                </section>

                <!-- KISAH CINTA -->
                <section class="inv-section" id="sec-story">
                    <header class="sec-head reveal">
                        <p class="kicker">Perjalanan</p>
                        <h3 class="title">Kisah Kami</h3>
                        <div class="ornament">{!! $ornamentSvg !!}</div>
                    </header>

                    <ol class="timeline reveal">
                        <li>
                            <p class="tl-label">Awal Perjumpaan</p>
                            <h5>Pertama Kali Bertemu</h5>
                            <p>Pertemuan pertama yang sederhana, berawal dari ketidaksengajaan yang mempertemukan dua insan menjadi awal dari rangkaian cerita tak terduga.</p>
                        </li>
                        <li>
                            <p class="tl-label">Menjalin Komitmen</p>
                            <h5>Saling Menemukan Arah</h5>
                            <p>Melewati berbagai cerita bersama, belajar saling memahami kekurangan, dan memutuskan untuk melangkah bersama dengan niat yang tulus.</p>
                        </li>
                        <li>
                            <p class="tl-label">Hari Lamaran</p>
                            <h5>Janji Menuju Jenjang Suci</h5>
                            <p>Di hadapan kedua keluarga besar, kami mengikrarkan janji suci untuk saling menjaga dan melangkah ke ikatan pernikahan.</p>
                        </li>
                    </ol>
                </section>

                <!-- GALERI FOTO -->
                @if(!empty($gallery) && is_array($gallery))
                    <section class="inv-section" id="sec-galeri">
                        <header class="sec-head reveal">
                            <p class="kicker">Momen Bahagia</p>
                            <h3 class="title">Galeri Kami</h3>
                            <div class="ornament">{!! $ornamentSvg !!}</div>
                        </header>

                        <div class="gallery-grid reveal" id="gallery-grid">
                            @foreach($gallery as $gIdx => $photo)
                                @php
                                    $imgUrl = is_array($photo) ? ($photo['url'] ?? '') : $photo;
                                    $caption = is_array($photo) ? ($photo['caption'] ?? 'Momen Bahagia') : 'Momen Bahagia';
                                    $imgSrc = str_starts_with($imgUrl, 'http') ? $imgUrl : asset($imgUrl);
                                @endphp
                                <button type="button" onclick="openLightbox({{ $gIdx }})" aria-label="Perbesar foto: {{ $caption }}">
                                    <img src="{{ $imgSrc }}" alt="{{ $caption }}" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if(!empty($setting->bank_accounts_list) || !empty($setting->gift_recipient_address))
                <!-- AMPLOP DIGITAL & KADO -->
                <section class="inv-section" id="sec-amplop">
                    <header class="sec-head reveal">
                        <p class="kicker">Tanda Kasih</p>
                        <h3 class="title">Amplop &amp; Kado</h3>
                        <div class="ornament">{!! $ornamentSvg !!}</div>
                    </header>

                    <p class="lede reveal">Doa restu Anda merupakan karunia terindah bagi kami. Namun jika ingin memberikan tanda kasih, Anda dapat mengirimkannya melalui:</p>

                    @if(!empty($setting->bank_accounts_list))
                        <div class="gift-card reveal">
                            @foreach($setting->bank_accounts_list as $bIdx => $bank)
                                <div class="bank-row">
                                    <p class="bank-name">{{ $bank['bank_name'] }}</p>
                                    <p class="acc-no" id="bank-acc-{{ $bIdx }}">{{ $bank['bank_account'] }}</p>
                                    <p class="acc-holder">a.n. {{ $bank['bank_holder'] }}</p>
                                    <button type="button" onclick="copyAccountNumber(@js($bank['bank_account']), @js($bank['bank_name']))" class="btn btn-ghost">
                                        <i class="fa-regular fa-copy"></i>
                                        <span>Salin Nomor</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if(!empty($setting->gift_recipient_address))
                        <div class="gift-card gift-addr reveal">
                            <p class="label"><i class="fa-solid fa-gift"></i> Kirim Kado</p>
                            <dl>
                                <span class="pair"><dt>Penerima</dt><dd>{{ $setting->gift_recipient_name ?? ($setting->bride_nickname . ' & ' . $setting->groom_nickname) }}</dd></span>
                                @if(!empty($setting->gift_recipient_phone))
                                    <span class="pair"><dt>No. HP</dt><dd>{{ $setting->gift_recipient_phone }}</dd></span>
                                @endif
                                <span class="pair"><dt>Alamat</dt><dd>{{ $setting->gift_recipient_address }}</dd></span>
                            </dl>
                            @if(!empty($setting->gift_notes))
                                <p class="gift-note">&ldquo;{{ $setting->gift_notes }}&rdquo;</p>
                            @endif
                            <button type="button" onclick="copyText(@js($setting->gift_recipient_address), 'Alamat pengiriman kado')" class="btn btn-ghost btn-full">
                                <i class="fa-regular fa-copy"></i>
                                <span>Salin Alamat</span>
                            </button>
                        </div>
                    @endif
                </section>

                @endif

                <!-- RSVP & UCAPAN DOA -->
                <section class="inv-section" id="sec-ucapan">
                    <header class="sec-head reveal">
                        <p class="kicker">Buku Tamu</p>
                        <h3 class="title">Ucapan &amp; Doa Restu</h3>
                        <div class="ornament">{!! $ornamentSvg !!}</div>
                    </header>

                    <div class="form-card reveal">
                        <form id="form-wish" onsubmit="submitWish(event)">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $setting->id }}">

                            <div class="field">
                                <label for="wish-name">Nama Anda</label>
                                <input type="text" id="wish-name" name="guest_name" value="{{ $guestName !== 'Sahabat & Kerabat Tercinta' ? $guestName : '' }}" required placeholder="Nama lengkap / panggilan">
                            </div>

                            <div class="field">
                                <label>Konfirmasi Kehadiran</label>
                                <div class="rsvp-options">
                                    <label>
                                        <input type="radio" name="rsvp_status" value="attending" checked onchange="togglePaxInput('attending')">
                                        <span>Hadir</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="rsvp_status" value="declined" onchange="togglePaxInput('declined')">
                                        <span>Berhalangan</span>
                                    </label>
                                </div>
                            </div>

                            <div class="field" id="wrapper-pax">
                                <label for="wish-pax">Jumlah Tamu Hadir</label>
                                <select name="pax" id="wish-pax">
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3">3 Orang</option>
                                    <option value="4">4 Orang</option>
                                </select>
                            </div>

                            <div class="field">
                                <label for="wish-message">Untaian Doa &amp; Ucapan</label>
                                <textarea name="message" id="wish-message" rows="3" required placeholder="Tuliskan ucapan selamat dan doa restu terbaik untuk kedua mempelai..."></textarea>
                            </div>

                            <button type="submit" id="btn-submit-wish" class="btn btn-solid btn-full">
                                <i class="fa-regular fa-paper-plane"></i>
                                <span>Kirim Ucapan</span>
                            </button>
                        </form>
                    </div>

                    <div class="reveal">
                        <div class="wishes-head">
                            <span>Doa &amp; Ucapan (<span id="wishes-count">{{ $wishes->count() }}</span>)</span>
                            <span class="sort">Terbaru</span>
                        </div>

                        <div class="wishes-list" id="wishes-list">
                            @forelse($wishes as $wish)
                                <div class="wish-card">
                                    <div class="wish-top">
                                        <span class="who">{{ $wish->guest_name }}</span>
                                        <span class="rsvp-tag">{{ $wish->relationship }}</span>
                                    </div>
                                    <p class="msg">{{ $wish->message }}</p>
                                    <span class="when">{{ $wish->created_at ? $wish->created_at->diffForHumans() : 'Baru saja' }}</span>
                                </div>
                            @empty
                                <p class="empty-wishes" id="empty-wishes-msg">Belum ada doa restu. Jadilah yang pertama memberikan ucapan bahagia.</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <!-- PENUTUP -->
                <footer class="inv-footer">
                    <p class="thanks">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.</p>
                    <h3 class="foot-names">{{ $setting->groom_nickname }} <span class="amp">&amp;</span> {{ $setting->bride_nickname }}</h3>
                    <p class="families">Beserta Keluarga Besar Kedua Mempelai</p>
                    <p class="credit">Made with love &mdash; Wedding Atelier</p>
                </footer>

            </div>
        </main>
    </div>

    <!-- NAVIGASI BAWAH -->
    <nav id="floating-navbar" aria-label="Navigasi undangan">
        <a href="#invitation-main"><i class="fa-solid fa-house"></i><span>Beranda</span></a>
        <a href="#sec-mempelai"><i class="fa-solid fa-user-group"></i><span>Mempelai</span></a>
        <a href="#sec-acara"><i class="fa-regular fa-calendar"></i><span>Acara</span></a>
        @if(!empty($gallery) && is_array($gallery))
            <a href="#sec-galeri"><i class="fa-regular fa-image"></i><span>Galeri</span></a>
        @endif
        <a href="#sec-ucapan"><i class="fa-regular fa-comment"></i><span>{{ $isSenja ? 'RSVP' : 'Ucapan' }}</span></a>
    </nav>

    <!-- MODAL LIGHTBOX -->
    <div id="gallery-lightbox" role="dialog" aria-modal="true" aria-label="Galeri foto">
        <button type="button" onclick="closeLightbox()" class="lb-btn lb-close" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        <button type="button" onclick="prevLightbox()" class="lb-btn lb-prev" aria-label="Foto sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" onclick="nextLightbox()" class="lb-btn lb-next" aria-label="Foto berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
        <div style="max-width: min(92vw, 560px);">
            <img id="lightbox-img" src="" alt="Galeri">
            <p class="lb-caption" id="lightbox-caption"></p>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toast"><span id="toast-msg">Teks berhasil disalin</span></div>

    <!-- MESIN LOGIKA -->
    <script>
        const activeTheme = "{{ $activeThemeKey }}";
        const animEffect = "{{ $setting->animation_effect ?? 'petals' }}";
        const particleDensity = {{ $setting->particle_density ?? 35 }};
        const weddingDateStr = "{{ $setting->wedding_date }}";
        const musicUrl = @json($resolvedMusicUrl);
        const galleryItems = @json($gallery);
        let activeGalleryIndex = 0;
        let isAudioPlaying = false;
        let isYtReady = false;
        let userHasOpenedInvitation = false;
        let ytPlayer = null;
        let audioContext = null;
        let ambientSynthTimer = null;
        let audioPausedByUser = false; // true hanya jika user sengaja menjeda via tombol musik

        /* ===== YOUTUBE ID EXTRACTOR & API LOADER ===== */
        function extractYouTubeId(url) {
            if (!url || typeof url !== 'string') return '';
            const cleanUrl = url.trim();
            const regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i;
            const match = cleanUrl.match(regExp);
            return match ? match[1] : '';
        }

        function loadYouTubeApiIfNeeded(callback) {
            if (window.YT && window.YT.Player) {
                if (typeof callback === 'function') callback();
                return;
            }
            const existingReady = window.onYouTubeIframeAPIReady;
            window.onYouTubeIframeAPIReady = function() {
                if (typeof existingReady === 'function') existingReady();
                if (typeof callback === 'function') callback();
            };
            if (!document.getElementById('yt-iframe-api-tag')) {
                const tag = document.createElement('script');
                tag.id = 'yt-iframe-api-tag';
                tag.src = "https://www.youtube.com/iframe_api";
                const firstScript = document.getElementsByTagName('script')[0];
                if (firstScript && firstScript.parentNode) {
                    firstScript.parentNode.insertBefore(tag, firstScript);
                } else {
                    document.head.appendChild(tag);
                }
            }
        }

        function initYTPlayerImmediately(videoId) {
            if (!videoId || ytPlayer) return;
            try {
                ytPlayer = new YT.Player('yt-player-frame', {
                    height: '200',
                    width: '200',
                    videoId: videoId,
                    playerVars: {
                        autoplay: 0,
                        loop: 1,
                        playlist: videoId,
                        controls: 0,
                        showinfo: 0,
                        modestbranding: 1,
                        playsinline: 1,
                        enablejsapi: 1,
                        origin: window.location.origin
                    },
                    events: {
                        onReady: (e) => {
                            isYtReady = true;
                            try {
                                e.target.unMute();
                                e.target.setVolume(85);
                            } catch(err) {}
                            if (userHasOpenedInvitation) {
                                try {
                                    e.target.playVideo();
                                    setAudioPlaying(true);
                                } catch(err) {}
                            }
                        },
                        onStateChange: (e) => {
                            if (e.data === YT.PlayerState.PLAYING) {
                                setAudioPlaying(true);
                                // Beberapa browser memaksa mulai dalam kondisi mute
                                // (autoplay policy). Selalu coba kembalikan suaranya.
                                try {
                                    if (typeof ytPlayer.isMuted === 'function' && ytPlayer.isMuted() && !audioPausedByUser) {
                                        ytPlayer.unMute();
                                        ytPlayer.setVolume(85);
                                    }
                                } catch (err) {}
                            } else if (e.data === YT.PlayerState.PAUSED || e.data === YT.PlayerState.ENDED) {
                                if (!userHasOpenedInvitation) {
                                    setAudioPlaying(false);
                                }
                            }
                        },
                        onError: (e) => {
                            console.warn("YouTube player error:", e.data);
                            if (userHasOpenedInvitation) {
                                playSynthAmbientLoop();
                                setAudioPlaying(true);
                            }
                        }
                    }
                });
            } catch (err) {
                console.warn("YouTube player initialization failed:", err);
            }
        }

        // Preload YouTube player saat masih di sampul
        const initialVideoId = extractYouTubeId(musicUrl);
        if (initialVideoId) {
            loadYouTubeApiIfNeeded(() => {
                initYTPlayerImmediately(initialVideoId);
            });
        }

        /* ===== 1. PEMBUKAAN SAMPUL ===== */
        function openInvitation(event) {
            if (userHasOpenedInvitation) return;
            userHasOpenedInvitation = true;

            const mainWrapper = document.getElementById('main-invitation-wrapper');
            if (mainWrapper) {
                mainWrapper.style.display = 'flex';
            }

            initAndPlayAudio();

            const cover = document.getElementById('cover-screen');
            if (cover) cover.classList.add('opened');

            setTimeout(() => {
                if (cover) {
                    cover.style.display = 'none';
                }

                document.documentElement.classList.remove('cover-active');
                document.body.classList.remove('cover-active');

                window.scrollTo(0, 0);

                const nav = document.getElementById('floating-navbar');
                if (nav) nav.classList.add('visible');
                const music = document.getElementById('music-controller');
                if (music) music.classList.add('visible');

                initParticleCanvas();
                initRevealObserver();
                initNavScrollspy();
            }, 850);
        }

        /* ===== 2. MESIN AUDIO (YOUTUBE, MP3, SYNTH FALLBACK) ===== */
        function playSynthAmbientLoop() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                if (!audioContext) audioContext = new AudioCtx();
                if (audioContext.state === 'suspended') audioContext.resume();

                const chords = [
                    [261.63, 329.63, 392.00, 523.25],
                    [220.00, 261.63, 329.63, 440.00],
                    [174.61, 220.00, 261.63, 349.23],
                    [196.00, 246.94, 293.66, 392.00]
                ];
                let idx = 0;

                function step() {
                    if (!isAudioPlaying) return;
                    const now = audioContext.currentTime;
                    const curChord = chords[idx % chords.length];
                    curChord.forEach((f, i) => {
                        const osc = audioContext.createOscillator();
                        const gain = audioContext.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(f, now + i * 0.08);
                        gain.gain.setValueAtTime(0, now + i * 0.08);
                        gain.gain.linearRampToValueAtTime(0.04, now + i * 0.08 + 0.4);
                        gain.gain.exponentialRampToValueAtTime(0.0001, now + i * 0.08 + 3.4);
                        osc.connect(gain);
                        gain.connect(audioContext.destination);
                        osc.start(now + i * 0.08);
                        osc.stop(now + i * 0.08 + 3.5);
                    });
                    idx++;
                    ambientSynthTimer = setTimeout(step, 3600);
                }
                step();
            } catch(e) {}
        }

        function initAndPlayAudio() {
            setAudioPlaying(true);
            audioPausedByUser = false;
            const videoId = extractYouTubeId(musicUrl);

            if (videoId) {
                if (ytPlayer && typeof ytPlayer.playVideo === 'function') {
                    try {
                        ytPlayer.unMute();
                        ytPlayer.setVolume(85);
                        ytPlayer.playVideo();
                    } catch(err) {
                        console.warn("Direct playVideo failed:", err);
                    }
                } else {
                    loadYouTubeApiIfNeeded(() => {
                        initYTPlayerImmediately(videoId);
                    });
                }
            } else if (musicUrl) {
                const audio = document.getElementById('native-audio');
                if (audio) {
                    if (!audio.src || audio.src === window.location.href) {
                        audio.src = musicUrl;
                    }
                    audio.currentTime = 0;
                    const playPromise = audio.play();
                    if (playPromise !== undefined) {
                        playPromise.then(() => {
                            setAudioPlaying(true);
                        }).catch(err => {
                            console.warn("Audio autoplay blocked or failed:", err);
                            playSynthAmbientLoop();
                            setAudioPlaying(true);
                        });
                    }
                }
            } else {
                playSynthAmbientLoop();
                setAudioPlaying(true);
            }
        }

        function toggleAudio() {
            const videoId = extractYouTubeId(musicUrl);
            if (videoId && ytPlayer && typeof ytPlayer.getPlayerState === 'function') {
                const state = ytPlayer.getPlayerState();
                if (state === YT.PlayerState.PLAYING) {
                    audioPausedByUser = true;
                    ytPlayer.pauseVideo();
                    setAudioPlaying(false);
                } else {
                    audioPausedByUser = false;
                    // Selalu unmute saat user memutar manual — beberapa browser
                    // memulai pemutaran pertama dalam kondisi mute.
                    try {
                        ytPlayer.unMute();
                        ytPlayer.setVolume(85);
                    } catch (err) {}
                    ytPlayer.playVideo();
                    setAudioPlaying(true);
                }
            } else {
                const audio = document.getElementById('native-audio');
                if (audio && audio.src && audio.src !== window.location.href) {
                    if (audio.paused) {
                        audioPausedByUser = false;
                        audio.play().then(() => setAudioPlaying(true)).catch(() => setAudioPlaying(false));
                    } else {
                        audioPausedByUser = true;
                        audio.pause();
                        setAudioPlaying(false);
                    }
                } else {
                    if (isAudioPlaying) {
                        audioPausedByUser = true;
                        if (ambientSynthTimer) clearTimeout(ambientSynthTimer);
                        setAudioPlaying(false);
                    } else {
                        audioPausedByUser = false;
                        setAudioPlaying(true);
                        playSynthAmbientLoop();
                    }
                }
            }
        }

        // Jalan otomatis bila pemutaran pertama GAGAL karena autoplay policy —
        // tetapi tidak boleh melawan tombol musik yang sengaja dijeda user.
        function resumeAudioOnFirstUserTouch() {
            if (!userHasOpenedInvitation || audioPausedByUser) return;
            const videoId = extractYouTubeId(musicUrl);

            // Kasus khusus: video sedang berputar namun masih mute (autoplay
            // policy browser) — pakai gesture ini untuk mengembalikan suara.
            if (videoId && ytPlayer && typeof ytPlayer.isMuted === 'function' && isAudioPlaying) {
                try {
                    if (ytPlayer.isMuted()) {
                        ytPlayer.unMute();
                        ytPlayer.setVolume(85);
                    }
                } catch (e) {}
                return;
            }

            if (isAudioPlaying) return;

            if (videoId && ytPlayer && typeof ytPlayer.playVideo === 'function') {
                try {
                    ytPlayer.unMute();
                    ytPlayer.setVolume(85);
                    ytPlayer.playVideo();
                    setAudioPlaying(true);
                } catch(e) {}
            } else {
                const audio = document.getElementById('native-audio');
                if (audio && audio.src && audio.src !== window.location.href && audio.paused) {
                    audio.play().then(() => setAudioPlaying(true)).catch(() => {});
                }
            }
        }
        window.addEventListener('touchstart', resumeAudioOnFirstUserTouch, { passive: true });
        window.addEventListener('click', resumeAudioOnFirstUserTouch, { passive: true });

        function setAudioPlaying(playing) {
            isAudioPlaying = playing;
            const vinyl = document.getElementById('vinyl-disc');
            const icon = document.getElementById('music-icon-state');
            if (vinyl) {
                if (playing) {
                    vinyl.classList.remove('spin-paused');
                } else {
                    vinyl.classList.add('spin-paused');
                }
            }
            if (icon) {
                icon.className = playing ? 'fa-solid fa-music' : 'fa-solid fa-play';
            }
        }

        /* ===== 3. HITUNG MUNDUR ===== */
        function initCountdown() {
            if (!weddingDateStr) return;
            const target = new Date(weddingDateStr + 'T08:00:00').getTime();

            function update() {
                const now = new Date().getTime();
                const diff = target - now;

                if (diff <= 0) {
                    document.getElementById('cd-days').textContent = '00';
                    document.getElementById('cd-hours').textContent = '00';
                    document.getElementById('cd-minutes').textContent = '00';
                    document.getElementById('cd-seconds').textContent = '00';
                    return;
                }

                const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                document.getElementById('cd-days').textContent = String(d).padStart(2, '0');
                document.getElementById('cd-hours').textContent = String(h).padStart(2, '0');
                document.getElementById('cd-minutes').textContent = String(m).padStart(2, '0');
                document.getElementById('cd-seconds').textContent = String(s).padStart(2, '0');
            }
            update();
            setInterval(update, 1000);
        }
        initCountdown();

        /* ===== 4. KANVAS PARTIKEL (EFEK PILIHAN ADMIN) ===== */
        // Palet warna menyesuaikan tema aktif, diredam agar tidak mencolok.
        const themePalette = @json($particlePalettes);
        const isDarkTheme = @json($isDark);
        const palette = themePalette[activeTheme] || themePalette.gold;

        function initParticleCanvas() {
            if (animEffect === 'none' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const canvas = document.getElementById('particle-canvas');
            const ctx = canvas.getContext('2d');
            let width = canvas.width = canvas.parentElement.offsetWidth;
            let height = canvas.height = canvas.parentElement.offsetHeight;

            window.addEventListener('resize', () => {
                width = canvas.width = canvas.parentElement.offsetWidth;
                height = canvas.height = canvas.parentElement.offsetHeight;
            });

            let mouse = { x: -1000, y: -1000, active: false };
            window.addEventListener('mousemove', (e) => {
                const r = canvas.getBoundingClientRect();
                mouse.x = e.clientX - r.left;
                mouse.y = e.clientY - r.top;
                mouse.active = true;
            });
            window.addEventListener('touchmove', (e) => {
                if (e.touches.length > 0) {
                    const r = canvas.getBoundingClientRect();
                    mouse.x = e.touches[0].clientX - r.left;
                    mouse.y = e.touches[0].clientY - r.top;
                    mouse.active = true;
                }
            });

            const particles = [];
            const meteors = [];
            const density = Math.min(particleDensity, 24); // jaga tetap halus

            if (animEffect === 'stardust') {
                for (let i = 0; i < density; i++) {
                    particles.push({
                        x: Math.random() * width, y: Math.random() * height,
                        size: Math.random() * 3.2 + 1.6,
                        speedX: (Math.random() - 0.5) * 0.6,
                        speedY: Math.random() * 0.7 + 0.3,
                        twinkle: Math.random() * Math.PI * 2,
                        twinkleSpeed: Math.random() * 0.05 + 0.02,
                        opacity: Math.random() * 0.4 + 0.25,
                    });
                }
            } else if (animEffect === 'fireflies') {
                for (let i = 0; i < Math.min(density, 22); i++) {
                    particles.push({
                        x: Math.random() * width, y: Math.random() * height,
                        radius: Math.random() * 2.6 + 1.6,
                        vx: (Math.random() - 0.5) * 0.7,
                        vy: (Math.random() - 0.5) * 0.7,
                        pulse: Math.random() * Math.PI * 2,
                        pulseSpeed: Math.random() * 0.04 + 0.02,
                        color: palette.spark
                    });
                }
            } else if (animEffect === 'hearts') {
                for (let i = 0; i < density; i++) {
                    particles.push({
                        x: Math.random() * width, y: Math.random() * height,
                        size: Math.random() * 8 + 6,
                        speedY: -(Math.random() * 0.9 + 0.5),
                        oscillation: Math.random() * Math.PI * 2,
                        oscillationSpeed: Math.random() * 0.03 + 0.02,
                        opacity: Math.random() * 0.3 + 0.25,
                        color: activeTheme === 'botanical-sage' ? palette.petal : palette.spark
                    });
                }
            } else if (animEffect === 'bubbles') {
                for (let i = 0; i < density; i++) {
                    particles.push({
                        x: Math.random() * width, y: Math.random() * height,
                        radius: Math.random() * 5 + 2,
                        speedY: -(Math.random() * 1.0 + 0.4),
                        speedX: (Math.random() - 0.5) * 0.4,
                        oscillation: Math.random() * Math.PI * 2,
                        opacity: Math.random() * 0.3 + 0.18
                    });
                }
            } else if (animEffect === 'snow') {
                for (let i = 0; i < density; i++) {
                    particles.push({
                        x: Math.random() * width, y: Math.random() * height,
                        radius: Math.random() * 2.2 + 1,
                        speedY: Math.random() * 0.9 + 0.4,
                        speedX: (Math.random() - 0.5) * 0.6,
                        oscillation: Math.random() * Math.PI * 2,
                        opacity: Math.random() * 0.45 + 0.25
                    });
                }
            } else if (animEffect === 'confetti') {
                const confettiColors = [palette.spark, palette.sparkSoft, palette.petal, palette.petalDeep];
                for (let i = 0; i < density; i++) {
                    particles.push({
                        x: Math.random() * width, y: Math.random() * height,
                        width: Math.random() * 6 + 4,
                        height: Math.random() * 4 + 2.5,
                        speedY: Math.random() * 1.3 + 0.7,
                        speedX: (Math.random() - 0.5) * 1.0,
                        pitch: Math.random() * Math.PI,
                        pitchSpeed: (Math.random() - 0.5) * 0.06,
                        rotation: Math.random() * 360,
                        color: confettiColors[i % confettiColors.length],
                        opacity: Math.random() * 0.4 + 0.3
                    });
                }
            } else {
                // Default: kelopak / dedaunan gugur per tema
                for (let i = 0; i < density; i++) {
                    particles.push({
                        type: (activeTheme === 'botanical-sage' && i % 2 === 0) ? 'leaf' : 'petal',
                        x: Math.random() * width, y: Math.random() * height,
                        size: Math.random() * 8 + 5,
                        speedX: (Math.random() - 0.5) * 0.9,
                        speedY: Math.random() * 1.0 + 0.5,
                        oscillation: Math.random() * Math.PI * 2,
                        oscillationSpeed: Math.random() * 0.03 + 0.015,
                        rotation: Math.random() * 360,
                        pitch: Math.random() * Math.PI,
                        pitchSpeed: (Math.random() - 0.5) * 0.04,
                        opacity: Math.random() * 0.3 + 0.25,
                    });
                }
            }

            function drawSparkles() {
                particles.forEach(p => {
                    p.twinkle += p.twinkleSpeed;
                    p.x += p.speedX;
                    p.y += p.speedY;

                    if (mouse.active) {
                        const dx = mouse.x - p.x;
                        const dy = mouse.y - p.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 80) {
                            p.x += (dx / dist) * 1.4;
                            p.y += (dy / dist) * 1.4;
                        }
                    }

                    const sparkle = Math.sin(p.twinkle) * 0.4 + 0.6;
                    ctx.save();
                    ctx.globalAlpha = sparkle * p.opacity * 0.8;
                    ctx.fillStyle = palette.spark;
                    ctx.translate(p.x, p.y);
                    ctx.beginPath();
                    const r = p.size;
                    ctx.moveTo(0, -r);
                    ctx.lineTo(r * 0.22, -r * 0.22);
                    ctx.lineTo(r, 0);
                    ctx.lineTo(r * 0.22, r * 0.22);
                    ctx.lineTo(0, r);
                    ctx.lineTo(-r * 0.22, r * 0.22);
                    ctx.lineTo(-r, 0);
                    ctx.lineTo(-r * 0.22, -r * 0.22);
                    ctx.closePath();
                    ctx.fill();
                    ctx.restore();

                    if (p.y > height + 60) { p.y = -60; p.x = Math.random() * width; }
                    if (p.x > width + 20) p.x = -10;
                    if (p.x < -20) p.x = width + 10;
                });
            }

            function drawConstellation() {
                // Garis rasi tipis antar titik
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 90) {
                            ctx.save();
                            ctx.strokeStyle = 'rgba(' + palette.line + ', 0.22)';
                            ctx.globalAlpha = (1 - dist / 90) * 0.5;
                            ctx.lineWidth = 0.7;
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                            ctx.restore();
                        }
                    }
                }

                particles.forEach(p => {
                    p.x += p.vx;
                    p.y += p.vy;
                    p.pulse += 0.03;

                    if (p.x < 0 || p.x > width) p.vx *= -1;
                    if (p.y < 0 || p.y > height) p.vy *= -1;

                    const br = Math.sin(p.pulse) * 0.4 + 0.6;
                    ctx.save();
                    ctx.globalAlpha = br * 0.8;
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius * (0.8 + br * 0.4), 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                });

                // Bintang jatuh sesekali
                if (Math.random() < 0.012 && meteors.length < 2) {
                    meteors.push({
                        x: Math.random() * width,
                        y: Math.random() * (height * 0.4),
                        len: Math.random() * 70 + 40,
                        speed: Math.random() * 10 + 8,
                        angle: Math.PI / 4 + (Math.random() - 0.5) * 0.2,
                        alpha: 0.8
                    });
                }

                for (let i = meteors.length - 1; i >= 0; i--) {
                    const m = meteors[i];
                    m.x += Math.cos(m.angle) * m.speed;
                    m.y += Math.sin(m.angle) * m.speed;
                    m.alpha -= 0.02;

                    ctx.save();
                    ctx.globalAlpha = Math.max(m.alpha, 0) * 0.7;
                    ctx.strokeStyle = 'rgba(236, 230, 217, 0.8)';
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(m.x, m.y);
                    ctx.lineTo(m.x - Math.cos(m.angle) * m.len, m.y - Math.sin(m.angle) * m.len);
                    ctx.stroke();
                    ctx.restore();

                    if (m.alpha <= 0) meteors.splice(i, 1);
                }
            }

            function drawPetals() {
                particles.forEach(p => {
                    p.oscillation += p.oscillationSpeed;
                    p.pitch += p.pitchSpeed;
                    p.x += Math.sin(p.oscillation) * 0.9 + p.speedX;
                    p.y += p.speedY;

                    const scaleY = Math.cos(p.pitch);

                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.scale(1, Math.abs(scaleY) > 0.1 ? scaleY : 0.1);
                    ctx.rotate(p.oscillation);
                    ctx.globalAlpha = p.opacity;

                    if (p.type === 'leaf') {
                        ctx.fillStyle = scaleY > 0 ? palette.spark : palette.petalDeep;
                        ctx.beginPath();
                        ctx.ellipse(0, 0, p.size * 0.4, p.size * 1.3, 0, 0, Math.PI * 2);
                        ctx.fill();
                    } else {
                        ctx.fillStyle = scaleY > 0 ? palette.petal : palette.petalDeep;
                        ctx.beginPath();
                        ctx.arc(0, 0, p.size * 0.55, 0, Math.PI * 2);
                        ctx.fill();
                    }
                    ctx.restore();

                    if (p.y > height + 60) { p.y = -60; p.x = Math.random() * width; }
                    if (p.x > width + 25) p.x = -15;
                    if (p.x < -25) p.x = width + 15;
                });
            }

            function drawFireflies() {
                particles.forEach(p => {
                    p.x += p.vx;
                    p.y += p.vy;
                    p.pulse += p.pulseSpeed;

                    if (mouse.active) {
                        const dx = mouse.x - p.x;
                        const dy = mouse.y - p.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 80) {
                            p.x -= (dx / dist) * 1.2;
                            p.y -= (dy / dist) * 1.2;
                        }
                    }

                    if (p.x < 0) p.x = width;
                    if (p.x > width) p.x = 0;
                    if (p.y < 0) p.y = height;
                    if (p.y > height) p.y = 0;

                    const glow = Math.sin(p.pulse) * 0.4 + 0.6;
                    ctx.save();
                    ctx.globalAlpha = glow * 0.6;
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius * glow, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                });
            }

            function drawHearts() {
                particles.forEach(p => {
                    p.oscillation += p.oscillationSpeed;
                    p.x += Math.sin(p.oscillation) * 0.7;
                    p.y += p.speedY;

                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.globalAlpha = p.opacity;
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    const s = p.size;
                    ctx.moveTo(0, s * 0.3);
                    ctx.bezierCurveTo(0, 0, -s / 2, 0, -s / 2, s * 0.3);
                    ctx.bezierCurveTo(-s / 2, s * 0.7, 0, s * 0.9, 0, s);
                    ctx.bezierCurveTo(0, s * 0.9, s / 2, s * 0.7, s / 2, s * 0.3);
                    ctx.bezierCurveTo(s / 2, 0, 0, 0, 0, s * 0.3);
                    ctx.closePath();
                    ctx.fill();
                    ctx.restore();

                    if (p.y < -30) { p.y = height + 20; p.x = Math.random() * width; }
                });
            }

            function drawBubbles() {
                particles.forEach(p => {
                    p.oscillation += 0.02;
                    p.x += Math.sin(p.oscillation) * 0.5 + p.speedX;
                    p.y += p.speedY;

                    ctx.save();
                    ctx.globalAlpha = p.opacity;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                    ctx.strokeStyle = 'rgba(180, 175, 160, 0.55)';
                    ctx.lineWidth = 1;
                    ctx.stroke();
                    ctx.restore();

                    if (p.y < -20) { p.y = height + 20; p.x = Math.random() * width; }
                });
            }

            function drawSnow() {
                particles.forEach(p => {
                    p.oscillation += 0.02;
                    p.x += Math.sin(p.oscillation) * 0.6 + p.speedX;
                    p.y += p.speedY;

                    ctx.save();
                    ctx.globalAlpha = p.opacity;
                    ctx.fillStyle = isDarkTheme ? (palette.sparkSoft || '#ECE6D9') : '#FFFFFF';
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();

                    if (p.y > height + 10) { p.y = -10; p.x = Math.random() * width; }
                });
            }

            function drawConfetti() {
                particles.forEach(p => {
                    p.pitch += p.pitchSpeed;
                    p.y += p.speedY;
                    p.x += p.speedX;

                    const scaleY = Math.cos(p.pitch);
                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.rotate((p.rotation += 2) * Math.PI / 180);
                    ctx.scale(1, Math.abs(scaleY) > 0.1 ? scaleY : 0.1);
                    ctx.globalAlpha = p.opacity;
                    ctx.fillStyle = p.color;
                    ctx.fillRect(-p.width / 2, -p.height / 2, p.width, p.height);
                    ctx.restore();

                    if (p.y > height + 20) { p.y = -20; p.x = Math.random() * width; }
                });
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);

                if (animEffect === 'stardust') {
                    drawSparkles();
                } else if (animEffect === 'fireflies') {
                    drawFireflies();
                } else if (animEffect === 'hearts') {
                    drawHearts();
                } else if (animEffect === 'bubbles') {
                    drawBubbles();
                } else if (animEffect === 'snow') {
                    drawSnow();
                } else if (animEffect === 'confetti') {
                    drawConfetti();
                } else {
                    if (activeTheme === 'midnight') {
                        drawConstellation();
                    } else {
                        drawPetals();
                    }
                }

                requestAnimationFrame(animate);
            }
            animate();
        }

        /* ===== 5. REVEAL SECTION SAAT SCROLL ===== */
        // Gabungan IO + listener scroll agar tahan di semua browser/webview.
        function initRevealObserver() {
            const els = [...document.querySelectorAll('.reveal')];
            if (els.length === 0) return;

            const reveal = (el) => el.classList.add('revealed');

            function checkViewport() {
                const vh = window.innerHeight || 800;
                for (const el of els) {
                    if (el.classList.contains('revealed')) continue;
                    const rect = el.getBoundingClientRect();
                    if (rect.top < vh * 0.9 && rect.bottom > 0) reveal(el);
                }
            }

            let ticking = false;
            function onScroll() {
                if (ticking) return;
                ticking = true;
                (window.requestAnimationFrame || setTimeout)(() => {
                    ticking = false;
                    checkViewport();
                }, 16);
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll, { passive: true });
            checkViewport();

            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            reveal(entry.target);
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });
                els.forEach(el => io.observe(el));
            }
        }

        /* ===== 5. SCROLLSPY NAV BAWAH ===== */
        function initNavScrollspy() {
            const navLinks = [...document.querySelectorAll('#floating-navbar a')];
            const map = navLinks
                .map(a => ({ link: a, el: document.querySelector(a.getAttribute('href')) }))
                .filter(x => x.el);
            if (map.length === 0) return;

            function update() {
                const y = window.scrollY + window.innerHeight * 0.35;
                let current = map[0];
                for (const m of map) {
                    if (m.el.offsetTop <= y) current = m;
                }
                map.forEach(m => m.link.classList.toggle('active', m === current));
            }
            window.addEventListener('scroll', update, { passive: true });
            update();
        }

        /* ===== 6. RSVP & UCAPAN (AJAX) ===== */
        function togglePaxInput(status) {
            const wrapper = document.getElementById('wrapper-pax');
            wrapper.style.display = (status === 'declined') ? 'none' : 'block';
        }

        async function submitWish(e) {
            e.preventDefault();
            const form = e.target;
            const btn = document.getElementById('btn-submit-wish');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Mengirim...</span>';

            const formData = new FormData(form);

            try {
                const res = await fetch("{{ route('invitation.wish') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();
                if (data.success && data.wish) {
                    showToast('Terima kasih! Doa restu Anda berhasil dikirim.');
                    form.querySelector('textarea[name="message"]').value = '';

                    const wishesList = document.getElementById('wishes-list');
                    const emptyMsg = document.getElementById('empty-wishes-msg');
                    if (emptyMsg) emptyMsg.remove();

                    const newCard = document.createElement('div');
                    newCard.className = 'wish-card';
                    newCard.innerHTML = `
                        <div class="wish-top">
                            <span class="who">${escapeHtml(data.wish.guest_name)}</span>
                            <span class="rsvp-tag">${escapeHtml(data.wish.relationship || 'Hadir')}</span>
                        </div>
                        <p class="msg">${escapeHtml(data.wish.message)}</p>
                        <span class="when">Baru saja</span>
                    `;
                    wishesList.insertBefore(newCard, wishesList.firstChild);

                    const counter = document.getElementById('wishes-count');
                    if (counter) counter.textContent = parseInt(counter.textContent || '0') + 1;
                } else {
                    showToast(data.message || 'Gagal mengirim ucapan.');
                }
            } catch(err) {
                showToast('Terima kasih! Konfirmasi dan doa restu Anda berhasil dikirim.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-regular fa-paper-plane"></i><span>Kirim Ucapan</span>';
            }
        }

        /* ===== 7. LIGHTBOX GALERI ===== */
        function openLightbox(idx) {
            activeGalleryIndex = idx;
            const modal = document.getElementById('gallery-lightbox');
            updateLightboxContent();
            modal.classList.add('open');
        }

        function closeLightbox() {
            document.getElementById('gallery-lightbox').classList.remove('open');
        }

        function prevLightbox() {
            if (galleryItems.length === 0) return;
            activeGalleryIndex = (activeGalleryIndex - 1 + galleryItems.length) % galleryItems.length;
            updateLightboxContent();
        }

        function nextLightbox() {
            if (galleryItems.length === 0) return;
            activeGalleryIndex = (activeGalleryIndex + 1) % galleryItems.length;
            updateLightboxContent();
        }

        function updateLightboxContent() {
            const item = galleryItems[activeGalleryIndex];
            if (!item) return;
            const url = typeof item === 'string' ? item : (item.url || '');
            const caption = typeof item === 'string' ? '' : (item.caption || '');
            document.getElementById('lightbox-img').src = url.startsWith('http') ? url : '/' + url;
            document.getElementById('lightbox-caption').textContent = caption;
        }

        /* ===== 8. CLIPBOARD & TOAST ===== */
        function copyAccountNumber(accNo, bankName) {
            copyText(accNo, 'Nomor rekening ' + bankName);
        }

        function copyText(text, label = 'Teks') {
            if (!text) return;
            navigator.clipboard.writeText(text).then(() => {
                showToast(label + ' berhasil disalin.');
            }).catch(() => {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                showToast(label + ' berhasil disalin.');
            });
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            t.classList.add('show');
            setTimeout(() => {
                t.classList.remove('show');
            }, 3000);
        }

        /* ===== 9. EKSPOR KALENDER ===== */
        function addToCalendar() {
            const title = "Pernikahan {{ $setting->groom_nickname }} & {{ $setting->bride_nickname }}";
            const location = @js($locations['akad']['place'] ?: $locations['akad']['address']);
            const details = "Acara Pernikahan {{ $setting->groom_name }} & {{ $setting->bride_name }}";
            const dateStr = "{{ $setting->wedding_date }}".replace(/-/g, '');
            const gCalUrl = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(title)}&dates=${dateStr}T080000/${dateStr}T140000&details=${encodeURIComponent(details)}&location=${encodeURIComponent(location)}`;
            window.open(gCalUrl, '_blank');
        }

        function escapeHtml(str) {
            return (str || '').toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
        }
    </script>
</body>
</html>
