@php
    $themeGroups = \App\Models\EventSetting::groupedThemeCatalog();
    $themeCount = array_sum(array_map('count', $themeGroups));
    $tiers = \App\Models\EventSetting::tierCatalog();
    $collections = collect(\App\Models\EventSetting::themeCatalog())->groupBy('tier');
    $collectionKeys = $packages->keys()->merge(array_keys($tiers))->unique();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Undangan Pernikahan Digital Elegan — Paket &amp; Harga | {{ config('app.name', 'Janjiarsa') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/janjiarsa-mark.svg') }}">

    <!-- Meta SEO -->
    <meta name="description" content="Layanan pembuatan undangan pernikahan digital yang tertata seperti kartu cetakan: {{ $themeCount }} tema dalam tiga kelas kualitas (Bronze, Silver, Gold), musik latar, amplop digital multi-rekening, RSVP & doa restu, galeri foto, dan generator link WhatsApp tanpa batas tamu.">

    <!-- Tipografi -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        const displayPreference = 'janjiara.promo.mode';
        let initialMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        try {
            const savedMode = localStorage.getItem(displayPreference);
            if (savedMode === 'light' || savedMode === 'dark') initialMode = savedMode;
        } catch {}
        document.documentElement.dataset.mode = initialMode;
    </script>
    <link rel="stylesheet" href="{{ asset('css/janjiarsa-logo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/gold-motion.css') }}">
    <link rel="stylesheet" href="{{ asset('css/collection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/portrait.css') }}">
</head>
<body>

    @php
        $waNumber = preg_replace('/[^0-9]/', '', $promoSettings->whatsapp_number ?? '6281234567890');
        $orn = '<svg width="60" height="14" viewBox="0 0 60 14" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M30 1.5C26.5 5 22.5 6 18 7c4.5 1 8.5 2 12 5.5 3.5-3.5 7.5-4.5 12-5.5-4.5-1-8.5-2-12-5.5z"/><circle cx="30" cy="7" r="1" fill="currentColor" stroke="none"/></svg>';
    @endphp

    {{-- 1. Pita promo --}}
    @if(!empty($promoSettings->promo_banner_text))
    <div class="promo-strip">
        <strong>{{ $promoSettings->promo_banner_text }}</strong>
        &nbsp;&middot;&nbsp;
        <a href="#packages">Lihat paket &amp; harga</a>
    </div>
    @endif

    {{-- 2. Header --}}
    <header class="site-header">
        <div class="container inner">
            <a href="{{ url('/') }}" class="brand">
                @include('janjiarsa-logo')
            </a>

            <nav class="main-nav">
                <a href="#features">Keunggulan</a>
                <a href="#themes">Tema</a>
                <a href="#packages">Paket &amp; Harga</a>
                <a href="#how-it-works">Cara Pesan</a>
                <a href="#testimonials">Ulasan</a>
                <a href="#faqs">FAQ</a>
            </nav>

            <div class="header-actions">
                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Admin Janjiarsa, saya ingin konsultasi pemesanan undangan digital.') }}" target="_blank" rel="noopener" class="btn btn-wa" id="contact-link" aria-label="WhatsApp">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                    <span>WhatsApp</span>
                </a>
                <button type="button" id="display-mode" aria-label="Mode gelap" aria-pressed="false">
                    <i class="fa-regular fa-moon" aria-hidden="true"></i>
                    <i class="fa-regular fa-sun" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </header>

    {{-- 3. Hero --}}
    <section class="hero">
        <div class="container">
            <div class="hero-copy">
                <p class="kicker">Undangan Pernikahan Digital</p>
                <h1>{{ $promoSettings->hero_headline ?? 'Satu undangan untuk hari istimewa kalian' }}</h1>
                <p class="sub">
                    {{ str_replace('{jumlah_tema}', (string) $themeCount, $promoSettings->hero_subtitle ?? '') }}
                </p>
                <div class="cta-row">
                    <a href="#themes" class="btn btn-solid">
                        <span>Jelajahi {{ $themeCount }} tema</span>
                        <i class="fa-solid fa-arrow-down"></i>
                    </a>
                    <a href="{{ route('invitation.demo') }}" target="_blank" rel="noopener" class="btn btn-ghost">
                        <i class="fa-regular fa-eye"></i>
                        <span>Contoh Undangan</span>
                    </a>
                </div>
            </div>
            <div class="hero-showcase" aria-hidden="true">
                <div class="hero-photo">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=900&amp;auto=format&amp;fit=crop&amp;q=80" alt="" fetchpriority="high">
                </div>
                <div class="hero-sample">
                    <span>Undangan<br><em>Pernikahan</em></span>
                    <img src="{{ asset('img/joglo-biru.svg') }}" alt="">
                    {!! $orn !!}
                </div>
            </div>
            <div class="proof">
                @if($averageRating !== null)
                    <a href="#testimonials" class="item">
                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                        <strong>{{ number_format($averageRating, 2, ',', '.') }} / 5</strong>
                        dari {{ $testimonials->count() }} ulasan
                    </a>
                    <span class="sep"></span>
                @endif
                @if($happyCouplesCount > 0)
                    <span class="item">
                        <i class="fa-regular fa-heart" aria-hidden="true"></i>
                        <strong>{{ number_format($happyCouplesCount, 0, ',', '.') }} pasangan</strong> terdaftar
                    </span>
                    <span class="sep"></span>
                @endif
                <span class="item">
                    <i class="fa-regular fa-clock"></i>
                    <strong>Proses 1&times;24 jam</strong> setelah data lengkap
                </span>
            </div>
        </div>
    </section>

    {{-- 4. Katalog tema --}}
    <section id="themes" class="section">
        <div class="container">
            <header class="section-head">
                <p class="kicker">Koleksi Tema Undangan</p>
                <h2 class="section-title">{{ $themeCount }} tema dalam {{ count($themeGroups) }} gaya</h2>
                <div class="ornament">{!! $orn !!}</div>
                <p class="lede">Pilih satu desain. Harga yang tertera berlaku untuk semua tema dalam koleksi yang sama.</p>
            </header>

            <div class="theme-filters" aria-label="Filter tema" role="group">
                <button type="button" data-tier="" aria-pressed="true">Semua koleksi</button>
                @foreach($collectionKeys as $key)
                    <button type="button" data-tier="{{ $key }}" aria-pressed="false">{{ ucfirst($key) }} · {{ $collections[$key]->count() }}</button>
                @endforeach
                <select id="theme-style" aria-label="Filter gaya tema">
                    <option value="">Semua gaya</option>
                    @foreach($themeGroups as $groupName => $themes)
                        <option value="{{ $groupName }}">{{ $groupName }}</option>
                    @endforeach
                </select>
            </div>
            <p id="theme-result" role="status">{{ $themeCount }} tema</p>
            @foreach($collectionKeys as $key)
                @php $package = $packages->get($key); @endphp
                <div class="theme-group" data-tier="{{ $key }}">
                    <h3>{{ $tiers[$key]['label'] }} <span>{{ $package?->formatted_promo_price ?? 'Pratinjau saja' }}</span></h3>
                    <p class="collection-note">{{ $tiers[$key]['note'] }} @if($key === 'gold')Setiap desain punya animasi khas di sampul dan halaman pembuka.@endif</p>
                    <div class="theme-grid">
                    @foreach($collections[$key] as $t)
                        <article class="theme-card" data-tier="{{ $key }}" data-style="{{ $t['group'] }}" data-design="{{ $t['key'] }}" data-cover="{{ $t['cover'] ?? '' }}">
                            <a href="{{ route('invitation.demo', ['theme' => $t['key']]) }}" target="_blank" rel="noopener" aria-label="Pratinjau {{ $t['name'] }}" class="banner" style="--swatch: {{ $t['bg'] }}; background-color: {{ $t['bg'] }}; color: {{ $t['ink'] }}; background-image: {{ $t['motif_svg'] }}; background-repeat: repeat; background-size: 44px 44px;">
                                @isset($t['preview_photo'])
                                    <img class="portrait-sample" src="{{ $t['preview_photo'] }}" alt="" loading="lazy">
                                @endisset
                                @if($key === 'gold')
                                    @include('gold-motion', ['design' => $t['key'], 'foil' => $t['accent']])
                                @endif
                                <span class="names" style="color: {{ $t['ink'] }};">Rizky <span class="amp" style="color: {{ $t['accent'] }};">&amp;</span> Dinda</span>
                                @if($key === 'gold' && $t['key'] !== 'pendopo')
                                    @include('gold-emblem', ['design' => $t['key'], 'placement' => 'catalog'])
                                @else
                                    {!! $t['card_ornament_svg'] !!}
                                @endif
                                <span class="label" style="color: {{ $t['ink'] }};">Undangan Pernikahan</span>
                            </a>
                            <div class="body">
                                <span class="tagline">{{ $t['tag'] }} · {{ $key === 'gold' ? 'Gold Animasi' : ucfirst($key) }}</span>
                                <h4>{{ $t['name'] }}</h4>
                                <p>{{ $t['desc'] }}</p>
                                <div class="design-actions">
                                    <a class="open" href="{{ route('invitation.demo', ['theme' => $t['key']]) }}" target="_blank" rel="noopener">Lihat demo <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                    @if($package)
                                        <button type="button" class="design-order" aria-haspopup="dialog"
                                            data-order-url="{{ $package->getWhatsAppUrl($promoSettings->whatsapp_number, $t['name']) }}"
                                            data-template="{{ $package->renderTemplate($orderTemplate, $t['name']) }}"
                                            data-package="{{ $t['name'] }} · {{ $package->name }} · {{ $package->formatted_promo_price }}"
                                            onclick="openOrderModal(this)">Pilih · {{ $package->formatted_promo_price }}</button>
                                    @else
                                        <span>Belum dijual</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 5. Keunggulan --}}
    <section id="features" class="section section-on-white">
        <div class="container">
            <header class="section-head">
                <p class="kicker">Yang Anda Dapatkan</p>
                <h2 class="section-title">Fitur lengkap, dieksekusi dengan rapi</h2>
                <div class="ornament">{!! $orn !!}</div>
            </header>

            <div class="feature-grid">
                <div class="feature-item">
                    <span class="num">01</span>
                    <div>
                        <h3><i class="fa-solid fa-music"></i>Musik Latar Pilihan Anda</h3>
                        <p>Gunakan lagu favorit dari YouTube atau berkas MP3. Musik berputar otomatis saat undangan dibuka, lengkap dengan tombol pemutar yang bisa dijeda.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="num">02</span>
                    <div>
                        <h3><i class="fa-solid fa-wallet"></i>Amplop Digital &amp; Kado</h3>
                        <p>Tampilkan banyak rekening bank, QRIS, atau e-wallet dengan tombol salin satu-klik — ditambah alamat pengiriman kado fisik.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="num">03</span>
                    <div>
                        <h3><i class="fa-brands fa-whatsapp"></i>Generator Link Tamu</h3>
                        <p>Buat ratusan link undangan bertamu perorangan dalam sekali klik — satuan maupun impor CSV — siap disebar lewat WhatsApp.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="num">04</span>
                    <div>
                        <h3><i class="fa-solid fa-palette"></i>{{ $themeCount }} Tema Undangan Digital</h3>
                        <p>Mulai dari Classic Ivory dan Sogan Keraton hingga Peach Blossom, Mocha Latte, dan Black Onyx — setiap tema punya palet warna, ornamen, dan tata letak tersendiri, disusun bertingkat Bronze, Silver, dan Gold.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="num">05</span>
                    <div>
                        <h3><i class="fa-regular fa-comments"></i>RSVP &amp; Doa Restu</h3>
                        <p>Tamu mengonfirmasi kehadiran beserta jumlah orang, lalu menuliskan doa yang langsung tampil di buku tamu secara real-time.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="num">06</span>
                    <div>
                        <h3><i class="fa-regular fa-images"></i>Galeri &amp; Kisah Kami</h3>
                        <p>Foto prewedding tampil dalam galeri lightbox yang nyaman dilihat, ditemani linimasa perjalanan kisah Anda berdua.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="num">07</span>
                    <div>
                        <h3><i class="fa-solid fa-location-dot"></i>Peta &amp; Simpan Tanggal</h3>
                        <p>Petunjuk lokasi Google Maps untuk akad dan resepsi, hitung mundur hari H, serta tombol simpan ke Google Calendar.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <span class="num">08</span>
                    <div>
                        <h3><i class="fa-solid fa-wand-magic-sparkles"></i>Efek Partikel Halus</h3>
                        <p>Kelopak bunga gugur, debu emas, kunang-kunang, atau salju — bisa dipilih dan disesuaikan intensitasnya saat mengatur undangan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Paket & harga --}}
    <section id="packages" class="section section-on-white">
        <div class="container">
            <header class="section-head">
                <p class="kicker">Pilihan Paket</p>
                <h2 class="section-title">Harga per koleksi desain</h2>
                <div class="ornament">{!! $orn !!}</div>
                <p class="lede">Semua paket mencakup fitur dan layanan yang sama. Harga mengikuti koleksi desain yang kamu pilih.</p>
            </header>

            <div class="package-grid">
                @forelse($packages as $pkg)
                @php $isPopular = $pkg->is_popular; @endphp
                <div class="package-card {{ $isPopular ? 'popular' : '' }}">
                    @if($isPopular)
                    <span class="popular-flag">Paling Populer</span>
                    @endif

                    <div>
                        <div class="package-heading">
                            <h3 class="p-name">{{ $pkg->name }}</h3>
                            <span class="p-period">{{ count($pkg->themeNames()) }} tema</span>
                        </div>

                        <div class="price-block">
                            @if($pkg->original_price > $pkg->promo_price)
                            <div class="price-old">{{ $pkg->formatted_original_price }}</div>
                            @endif
                            <span class="price-now">{{ $pkg->formatted_promo_price }}</span>
                            <span class="price-note">/ acara</span>
                        </div>

                        <p class="package-style">{{ $tiers[$pkg->theme_tiers[0]]['description'] }}</p>
                    </div>

                    <div class="order-zone">
                        <p class="p-desc"><i class="fa-solid fa-check" aria-hidden="true"></i> {{ \App\Models\PricingPackage::REVISION_POLICY }}</p>
                        <a class="btn {{ $isPopular ? 'btn-gold' : 'btn-solid' }}" href="#themes"
                            onclick="showCollection('{{ $pkg->theme_tiers[0] }}')">
                            Lihat tema {{ ucfirst($pkg->theme_tiers[0]) }}
                        </a>
                    </div>
                </div>
                @empty
                    <p class="empty-packages">Belum ada paket aktif. Hubungi kami lewat WhatsApp untuk informasi pemesanan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 7. Cara pesan --}}
    <section id="how-it-works" class="section">
        <div class="container">
            <header class="section-head">
                <p class="kicker">Alur Pemesanan</p>
                <h2 class="section-title">Empat langkah, selesai dalam sehari</h2>
                <div class="ornament">{!! $orn !!}</div>
            </header>

            <div class="steps-grid">
                <div class="step">
                    <span class="s-num">01</span>
                    <h4>Pilih desain</h4>
                    <p>Buka demo, lalu pilih desain favorit. Harga dan nama tema otomatis masuk ke pesan pesanan.</p>
                </div>
                <div class="step">
                    <span class="s-num">02</span>
                    <h4>Kirim data acara</h4>
                    <p>Nama mempelai, jadwal akad &amp; resepsi, link maps, foto, dan lagu — cukup lewat WhatsApp.</p>
                </div>
                <div class="step">
                    <span class="s-num">03</span>
                    <h4>Proses 1&times;24 jam</h4>
                    <p>Kami susun undangannya, Anda tinjau pratinjau dan ajukan revisi bila perlu.</p>
                </div>
                <div class="step">
                    <span class="s-num">04</span>
                    <h4>Sebar ke tamu</h4>
                    <p>Gunakan generator link WhatsApp untuk mengirim undangan personal ke semua tamu sekali jalan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. Testimoni --}}
    <section id="testimonials" class="section section-on-white">
        <div class="container">
            <div class="testi-head-row">
                <header class="section-head" style="margin: 0;">
                    <p class="kicker">Cerita Bahagia</p>
                    <h2 class="section-title">Apa kata para pasangan</h2>
                    <div class="ornament" style="justify-content:flex-start;">{!! $orn !!}</div>
                </header>
                <button type="button" onclick="openReviewModal()" class="btn btn-ghost">
                    <i class="fa-regular fa-pen-to-square"></i>
                    <span>Tulis Ulasan</span>
                </button>
            </div>

            <div class="testi-grid">
                @forelse($testimonials as $testi)
                <div class="testi-card">
                    <span class="qmark">&ldquo;</span>
                    <span class="stars" role="img" aria-label="{{ $testi->rating }} dari 5 bintang">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa-{{ $i <= $testi->rating ? 'solid' : 'regular' }} fa-star"></i>
                        @endfor
                    </span>
                    <p class="msg">{{ $testi->message }}</p>
                    <div class="who">
                        <div class="name">{{ $testi->names }}</div>
                        <div class="meta">{{ $testi->wedding_city ?? 'Indonesia' }} @if($testi->package_used)&middot; <em>{{ $testi->package_used }}</em>@endif</div>
                    </div>
                </div>
                @empty
                    <p class="empty-reviews">Belum ada ulasan. Jadilah yang pertama berbagi pengalaman.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 9. FAQ --}}
    <section id="faqs" class="section">
        <div class="container">
            <header class="section-head">
                <p class="kicker">Pertanyaan Umum</p>
                <h2 class="section-title">Hal yang sering ditanyakan</h2>
                <div class="ornament">{!! $orn !!}</div>
            </header>

            @php
                $faqsList = $promoSettings->faqs ?? [
                    [
                        'question' => 'Berapa lama proses pembuatan undangan digital?',
                        'answer' => 'Pengerjaan kilat hanya 1x24 jam setelah data acara lengkap (nama mempelai, tanggal & lokasi acara, foto prewedding, dan lagu pilihan) kami terima.'
                    ],
                    [
                        'question' => 'Apakah bisa menggunakan musik YouTube pilihan sendiri?',
                        'answer' => 'Tentu bisa. Cukup kirimkan link video YouTube yang Anda sukai, dan sistem kami akan memutarnya otomatis ketika tamu membuka undangan.'
                    ],
                    [
                        'question' => 'Apakah ada batas maksimal jumlah tamu?',
                        'answer' => 'Tidak ada batas. Anda bebas menyebarkan link undangan ke ratusan bahkan ribuan tamu tanpa biaya tambahan per tamu.'
                    ],
                    [
                        'question' => 'Bagaimana jika ada revisi perubahan jadwal atau lokasi?',
                        'answer' => \App\Models\PricingPackage::REVISION_ANSWER
                    ],
                    [
                        'question' => 'Apakah data rekening amplop digital saya aman?',
                        'answer' => 'Aman. Sistem hanya menampilkan nomor rekening Anda beserta tombol salin — transfer masuk langsung ke rekening pribadi tanpa perantara.'
                    ]
                ];
            @endphp

            <div class="faq-list">
                @foreach($faqsList as $idx => $faq)
                <div class="faq-item">
                    <button type="button" class="faq-q" onclick="toggleFaq({{ $idx }})">
                        <span>{{ $faq['question'] === 'Apa yang terjadi jika masa aktif undangan (3 bulan) telah habis?' ? 'Apa yang terjadi jika masa aktif undangan telah habis?' : $faq['question'] }}</span>
                        <i class="fa-solid fa-plus faq-icon" id="faq-icon-{{ $idx }}"></i>
                    </button>
                    <div class="faq-a" id="faq-ans-{{ $idx }}">
                        <p style="margin:0;">{{ $faq['answer'] === 'Hubungi kami jika jadwal atau lokasi berubah. Ketentuan revisi mengikuti paket yang dipilih.' ? \App\Models\PricingPackage::REVISION_ANSWER : $faq['answer'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10. Footer --}}
    <footer class="site-footer">
        <div class="container">
            <div class="top">
                <a href="{{ url('/') }}" class="brand" style="text-decoration:none;">
                    @include('janjiarsa-logo')
                </a>
                <nav>
                    <a href="#features">Keunggulan</a>
                    <a href="#themes">Tema</a>
                    <a href="#packages">Paket Harga</a>
                    <a href="#faqs">FAQ</a>
                </nav>
            </div>
            <div class="bottom">
                <span>&copy; {{ date('Y') }} Janjiarsa. Seluruh hak cipta dilindungi.</span>
                <span>Terima kasih telah mempercayakan momen bahagia Anda kepada kami.</span>
            </div>
        </div>
    </footer>

    {{-- Modal: format pemesanan --}}
    <div id="modal-order" class="modal" role="dialog" aria-modal="true" aria-label="Format pemesanan">
        <div class="modal-card">
            <button type="button" onclick="closeOrderModal()" class="modal-close" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
            <p class="kicker">Formulir Pemesanan</p>
            <h3>Format data pesanan</h3>
            <p class="modal-sub">Salin format di bawah ini, isi datanya, lalu kirimkan lewat WhatsApp.</p>

            <textarea id="order-template-textarea" rows="12" class="ro-template" readonly></textarea>

            <div class="modal-actions">
                <button type="button" onclick="copyOrderTemplate()" id="btn-copy-template" class="btn btn-solid">
                    <i class="fa-regular fa-copy"></i>
                    <span>Salin Format</span>
                </button>

            </div>
        </div>
    </div>

    {{-- Modal: tulis ulasan --}}
    <div id="modal-review" class="modal" role="dialog" aria-modal="true" aria-label="Tulis ulasan">
        <div class="modal-card">
            <button type="button" onclick="closeReviewModal()" class="modal-close" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
            <p class="kicker">Testimoni</p>
            <h3>Bagikan cerita bahagia Anda</h3>
            <p class="modal-sub">Ulasan Anda sangat berarti bagi calon pasangan lainnya.</p>

            <form id="form-review" onsubmit="submitReview(event)">
                @csrf
                <div class="field">
                    <label for="rv-names">Nama Pasangan</label>
                    <input type="text" id="rv-names" name="names" required placeholder="Contoh: Rizky & Dinda">
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="rv-city">Kota Pernikahan</label>
                        <input type="text" id="rv-city" name="wedding_city" placeholder="Contoh: Bandung">
                    </div>
                    <div class="field">
                        <label for="rv-pkg">Paket yang Digunakan</label>
                        <select name="package_used" id="rv-pkg">
                            <option value="">Tidak disebutkan</option>
                            @foreach($packages as $package)
                                <option value="{{ $package->name }}">{{ $package->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label>Rating Kepuasan</label>
                    <div class="star-picker" id="star-rating-picker">
                        @for($i = 1; $i <= 5; $i++)
                        <button type="button" onclick="setReviewRating({{ $i }})" class="star-btn on" data-val="{{ $i }}" aria-label="Rating {{ $i }} bintang">
                            <i class="fa-solid fa-star"></i>
                        </button>
                        @endfor
                        <input type="hidden" name="rating" id="review-rating-val" value="5">
                        <span class="rating-label" id="rating-text-label">5.0 (Sangat Puas)</span>
                    </div>
                </div>

                <div class="field">
                    <label for="rv-msg">Kesan &amp; Pengalaman</label>
                    <textarea name="message" id="rv-msg" rows="4" required placeholder="Ceritakan kesan Anda dan kerabat saat menggunakan undangan digital kami..."></textarea>
                </div>

                <button type="submit" id="btn-submit-review" class="btn btn-solid" style="width:100%;">
                    <i class="fa-regular fa-paper-plane"></i>
                    <span>Kirim Ulasan</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Toast --}}
    <div id="toast" role="status"><i class="fa-solid fa-circle-check"></i><span id="toast-msg">Notifikasi</span></div>

    <script>
        const modeButton = document.getElementById('display-mode');

        function updateDisplayMode(mode) {
            document.documentElement.dataset.mode = mode;
            modeButton.setAttribute('aria-pressed', String(mode === 'dark'));
            modeButton.title = mode === 'dark' ? 'Gunakan mode terang' : 'Gunakan mode gelap';
        }

        updateDisplayMode(initialMode);
        modeButton.addEventListener('click', () => {
            const mode = document.documentElement.dataset.mode === 'dark' ? 'light' : 'dark';
            updateDisplayMode(mode);
            try {
                localStorage.setItem(displayPreference, mode);
            } catch {}
        });

        /* FAQ accordion */
        function toggleFaq(idx) {
            const ans = document.getElementById(`faq-ans-${idx}`);
            const icon = document.getElementById(`faq-icon-${idx}`);
            const isOpen = ans.classList.contains('open');
            document.querySelectorAll('.faq-a.open').forEach(a => a.classList.remove('open'));
            document.querySelectorAll('.faq-icon.open').forEach(i => i.classList.remove('open'));
            if (!isOpen) {
                ans.classList.add('open');
                icon.classList.add('open');
            }
        }

        /* Modal format pemesanan */
        const orderDialog = document.getElementById('modal-order');
        const contactLink = document.getElementById('contact-link');
        const consultationUrl = contactLink.href;
        const headerActions = contactLink.parentElement;
        let selectedPackage;

        function openOrderModal(button) {
            selectedPackage = button;
            orderDialog.querySelector('h3').textContent = button.dataset.package;
            document.getElementById('order-template-textarea').value = button.dataset.template;
            contactLink.href = button.dataset.orderUrl;
            orderDialog.querySelector('.modal-actions').append(contactLink);
            orderDialog.classList.add('open');
            orderDialog.querySelector('.modal-card').scrollTop = 0;
            orderDialog.querySelector('.modal-close').focus();
        }

        function closeOrderModal() {
            orderDialog.classList.remove('open');
            contactLink.href = consultationUrl;
            headerActions.prepend(contactLink);
            selectedPackage?.focus();
        }

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && orderDialog.classList.contains('open')) closeOrderModal();
        });
        async function copyOrderTemplate() {
            const textarea = document.getElementById('order-template-textarea');
            textarea.select();
            try {
                await navigator.clipboard.writeText(textarea.value);
            } catch {
                if (!document.execCommand('copy')) {
                    showToast('Pilih dan salin teks pesanan secara manual.', true);
                    return;
                }
            }
            showToast('Format pemesanan berhasil disalin.');
        }

        /* Modal ulasan */
        function openReviewModal() {
            document.getElementById('modal-review').classList.add('open');
        }
        function closeReviewModal() {
            document.getElementById('modal-review').classList.remove('open');
        }

        function setReviewRating(rating) {
            document.getElementById('review-rating-val').value = rating;
            const labels = {
                5: '5.0 (Sangat Puas)',
                4: '4.0 (Puas)',
                3: '3.0 (Cukup Baik)',
                2: '2.0 (Kurang)',
                1: '1.0 (Kecewa)'
            };
            document.getElementById('rating-text-label').textContent = labels[rating] || `${rating}.0`;

            document.querySelectorAll('.star-btn').forEach(btn => {
                const val = parseInt(btn.dataset.val);
                btn.classList.toggle('on', val <= rating);
            });
        }

        async function submitReview(e) {
            e.preventDefault();
            const form = e.target;
            const btn = document.getElementById('btn-submit-review');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Mengirim...</span>';

            const formData = new FormData(form);

            try {
                const res = await fetch("{{ route('pricing.testimonial') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    showToast('Terima kasih! Testimoni Anda sedang kami tinjau.');
                    form.reset();
                    setReviewRating(5);
                    closeReviewModal();
                } else {
                    showToast(data.message || 'Ulasan belum terkirim. Coba lagi.', true);
                }
            } catch (err) {
                showToast('Pengiriman belum terkonfirmasi. Periksa koneksi dan coba lagi.', true);
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-regular fa-paper-plane"></i><span>Kirim Ulasan</span>';
            }
        }

        /* Toast */
        function showToast(msg, isError = false) {
            const toast = document.getElementById('toast');
            toast.querySelector('i').className = isError ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3500);
        }

        const tierButtons = document.querySelectorAll('.theme-filters button');
        const styleFilter = document.getElementById('theme-style');

        function filterThemes() {
            const tier = document.querySelector('.theme-filters [aria-pressed="true"]').dataset.tier;
            let total = 0;
            document.querySelectorAll('.theme-group').forEach(group => {
                let visible = 0;
                group.querySelectorAll('.theme-card').forEach(card => {
                    card.hidden = Boolean(styleFilter.value && card.dataset.style !== styleFilter.value);
                    if (!card.hidden) visible++;
                });
                group.hidden = !visible || Boolean(tier && group.dataset.tier !== tier);
                if (!group.hidden) total += visible;
            });
            document.getElementById('theme-result').textContent = total
                ? total + ' tema'
                : 'Belum ada tema yang cocok. Coba pilih Semua gaya.';
        }

        function showCollection(key, resetStyle = true) {
            if (resetStyle) styleFilter.value = '';
            tierButtons.forEach(item => item.setAttribute('aria-pressed', String(item.dataset.tier === key)));
            filterThemes();
        }
        tierButtons.forEach(button => button.addEventListener('click', () => showCollection(button.dataset.tier, false)));
        styleFilter.addEventListener('change', filterThemes);
        filterThemes();

        /* Tutup modal saat klik backdrop */
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target !== modal) return;
                if (modal === orderDialog) closeOrderModal();
                else closeReviewModal();
            });
        });
    </script>
</body>
</html>
