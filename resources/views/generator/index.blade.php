<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Generator Link Undangan - {{ $setting->groom_nickname }} &amp; {{ $setting->bride_nickname }}</title>

  <link rel="icon" type="image/svg+xml" href="{{ asset('img/janjiarsa-mark.svg') }}">
  <link rel="stylesheet" href="{{ asset('css/janjiarsa-logo.css') }}">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            serif: ['"Cormorant Garamond"', 'serif'],
            display: ['"Cinzel"', 'serif'],
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#fbf8f1',
              100: '#f5efdf',
              200: '#ebdebe',
              300: '#dfca97',
              400: '#d2b170',
              500: '#c59b4e',
              600: '#b4853e',
              700: '#966a33',
              800: '#7a542e',
              900: '#644528',
              950: '#382513',
            }
          }
        }
      }
    }
  </script>

  <!-- Font Awesome Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body.generator-page {
      background: radial-gradient(ellipse at top right, #1a342d, transparent 42rem), #0c1816;
      color: #f7f4ec;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color-scheme: dark;
    }
    .glass-card {
      background: #152522;
      border: 1px solid #30423d;
      box-shadow: 0 12px 30px #07141133;
    }
    .gold-border { border-color: #ffffff24 !important; }
    .gold-btn { background: #e5c794; color: #182521; font-weight: 700; transition: background .2s; }
    .gold-btn:hover { background: #f5dfb9; }
    .gold-btn:disabled { opacity: .7; cursor: wait; }
    .method { color: #c2cfc8; }
    .method:hover { background: #ffffff0d; }
    .method[aria-pressed="true"] { background: #335247; color: #fff7e7; }
    .method i { display: none; }
    @media (min-width: 640px) { .method i { display: inline; } }
    input[type="text"], input[type="number"], select, textarea {
      background-color: #0f1d1a !important;
      border: 1px solid #40534b !important;
      color: #faf9f4;
      min-width: 0;
    }
    input::placeholder, textarea::placeholder { color: #98a8a0 !important; }
    :is(input,select,textarea,button,a):focus-visible {
      outline: 2px solid #dfca97 !important;
      outline-offset: 2px;
    }
    @media (max-width: 639px) {
      #form-single-generator :is(input,select), #form-batch-text :is(input,select,textarea) { font-size: 16px; }
    }

    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
      background: rgba(0, 0, 0, 0.3);
      border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: rgba(197, 155, 78, 0.4);
      border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: rgba(197, 155, 78, 0.7);
    }

    /* Table Styling */
    #guests-table th {
      letter-spacing: 0.1em;
      font-family: 'Cinzel', serif;
    }
    #guests-table tr:hover {
      background-color: rgba(255, 255, 255, 0.04);
    }
  </style>
</head>
<body class="min-h-screen flex flex-col antialiased generator-page">

  <header class="border-b gold-border bg-[#101e1c]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
      <div class="brand on-dark">
        @include('janjiarsa-logo')
      </div>
      @if($allEvents !== null)
        <label class="flex items-center gap-3 text-xs text-brand-200 order-last sm:order-none w-full sm:w-auto">
          Pilih acara
          <select id="event-switcher" class="min-w-0 flex-1 sm:max-w-64 rounded-lg px-3 py-2" onchange="window.location.assign(this.value)">
            @foreach($allEvents as $ev)
              <option value="{{ route('admin.generator.index', $ev->slug) }}" @selected($ev->is($setting))>
                {{ $ev->client_name ?: $ev->groom_nickname . ' & ' . $ev->bride_nickname }}
              </option>
            @endforeach
          </select>
        </label>
      @endif
      <a href="{{ route('invitation.slug', $setting->slug) }}" target="_blank" rel="noopener" class="flex items-center gap-2 text-xs font-semibold text-brand-200 rounded-lg border gold-border px-3 py-2 hover:bg-white/5">
        Lihat Undangan <i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
      </a>
    </div>
  </header>

  <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 pb-10">
    <section class="flex items-center justify-between gap-5 py-7 sm:py-10">
      <div class="min-w-0">
        <p class="flex items-center gap-3 text-[11px] font-semibold tracking-[0.2em] uppercase text-brand-300">
          <span class="w-7 h-px bg-brand-400"></span> Generator Undangan
        </p>
        <h1 class="font-serif font-semibold text-[2.6rem] sm:text-6xl text-brand-50 leading-tight my-2 break-words">
          {{ $setting->groom_nickname }} <span class="italic text-brand-300">&amp;</span> {{ $setting->bride_nickname }}
        </h1>
        <p class="text-sm leading-relaxed text-stone-300 max-w-xl">Masukkan nama tamu untuk membuat tautan undangan pribadi, lalu bagikan lewat WhatsApp.</p>
        <p class="text-xs mt-3 text-brand-200">Tema: {{ $setting->theme_label }}</p>
      </div>
      <svg class="hidden sm:block w-52 shrink-0 text-brand-300" viewBox="0 0 216 158" fill="none" stroke="currentColor" aria-hidden="true">
        <g transform="rotate(-8 108 80)" stroke-linejoin="round">
          <path d="M36 65 108 13l72 52v77H36Z" fill="#253e36"/>
          <path d="M49 76V34h118v42l-59 37Z" fill="#f5efdf" stroke="#f5efdf"/>
          <path d="M55 80V40h106v40" stroke="#c5a972"/>
          <path d="M36 65l72 48 72-48v77H36Z" fill="#1a302a"/>
          <path d="m36 142 63-45q9-7 18 0l63 45Z" fill="#234238"/>
          <circle cx="108" cy="99" r="11" fill="#d2b170"/>
          <path d="M108 92q0 6 6 7-6 1-6 7-1-6-6-7 5-1 6-7" fill="#795429" stroke="none"/>
          <path d="M108 76c-23-14-7-23 0-14 7-9 23 0 0 14Z" stroke="#966a33" stroke-width="1.6"/>
        </g>
        <path d="M23 30v22M12 41h22m155-26v14m-7-7h14m4 65v18m-9-9h18"/>
      </svg>
    </section>

    <section class="glass-card rounded-2xl p-4 sm:p-7 space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <h2 class="font-serif font-bold text-2xl text-brand-50">Tambah tamu</h2>
        <a href="{{ route('generator.template', ['slug' => $setting->slug, 'format' => 'xlsx']) }}" class="text-xs font-semibold flex items-center gap-2 text-emerald-200 border border-emerald-200/25 bg-emerald-300/5 hover:bg-emerald-300/10 px-3 py-2 rounded-lg">
          <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Download Template Excel
        </a>
      </div>
      <div class="grid grid-cols-3 gap-1 rounded-xl bg-black/25 p-1 sm:w-fit">
        @foreach(['single' => ['user-plus', 'Satu tamu'], 'batch-text' => ['list', 'Banyak nama'], 'batch-file' => ['file-excel', 'Excel / CSV']] as $key => [$icon, $label])
          <button type="button" onclick="switchTab('{{ $key }}')" id="tab-btn-{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-controls="tab-content-{{ $key }}" class="method flex items-center justify-center gap-2 rounded-lg text-[11px] sm:text-sm font-semibold py-2.5 sm:px-5">
            <i class="fa-solid fa-{{ $icon }} hidden sm:inline" aria-hidden="true"></i>{{ $label }}
          </button>
        @endforeach
      </div>

      <!-- TAB 1: SINGLE GENERATOR -->
      <div id="tab-content-single" class="space-y-6">
        <form id="form-single-generator" onsubmit="handleSingleGenerate(event)" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="lg:col-span-2">
            <label for="single-name" class="block text-sm font-medium text-stone-200 mb-1.5">
              Nama tamu <span class="text-rose-400">*</span>
            </label>
            <input type="text" id="single-name" required placeholder="Contoh: Bpk. Bambang &amp; Keluarga" class="w-full bg-black/40 border gold-border rounded-xl px-4 py-2.5 text-sm text-stone-100 placeholder-stone-500 focus:outline-none focus:border-brand-400 focus:ring-1 focus:ring-brand-400">
          </div>

          <div>
            <label for="single-phone" class="block text-sm font-medium text-stone-200 mb-1.5">
              Nomor WhatsApp <span class="text-stone-400 text-xs font-normal">(opsional)</span>
            </label>
            <input type="text" id="single-phone" placeholder="08123456789" class="w-full bg-black/40 border gold-border rounded-xl px-4 py-2.5 text-sm text-stone-100 placeholder-stone-500 focus:outline-none focus:border-brand-400 focus:ring-1 focus:ring-brand-400">
          </div>

          <div>
            <label for="single-group" class="block text-sm font-medium text-stone-200 mb-1.5">
              Kategori tamu
            </label>
            <select id="single-group" class="w-full bg-black/40 border gold-border rounded-xl px-4 py-2.5 text-sm text-stone-100 focus:outline-none focus:border-brand-400 focus:ring-1 focus:ring-brand-400">
              @foreach($groups as $grp)
                <option value="{{ $grp }}" class="bg-stone-900 text-white">{{ $grp }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label for="single-pax" class="block text-sm font-medium text-stone-200 mb-1.5">
              Jumlah orang
            </label>
            <input type="number" id="single-pax" value="2" min="1" max="10" class="w-full bg-black/40 border gold-border rounded-xl px-4 py-2.5 text-sm text-stone-100 focus:outline-none focus:border-brand-400 focus:ring-1 focus:ring-brand-400">
          </div>

          <div class="sm:col-span-2">
            <label for="single-notes" class="block text-sm font-medium text-stone-200 mb-1.5">
              Catatan <span class="text-stone-400 text-xs font-normal">(opsional)</span>
            </label>
            <input type="text" id="single-notes" placeholder="Contoh: Sahabat SMP / Teman Kantor" class="w-full bg-black/40 border gold-border rounded-xl px-4 py-2.5 text-sm text-stone-100 placeholder-stone-500 focus:outline-none focus:border-brand-400">
          </div>

          <div class="sm:col-span-2 lg:col-span-1 flex items-end">
            <button type="submit" id="btn-single-submit" class="w-full gold-btn py-2.5 px-4 rounded-xl text-sm flex items-center justify-center gap-2">
              <i class="fa-solid fa-link"></i> Buat tautan
            </button>
          </div>
        </form>

        <!-- HASIL SINGLE CARD -->
        <div id="single-result-box" class="hidden p-5 rounded-2xl bg-black/60 border border-brand-500/40 space-y-4 shadow-xl">
          <div class="flex items-center justify-between border-b gold-border pb-3">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center text-sm">
                <i class="fa-solid fa-check"></i>
              </div>
              <div>
                <h4 id="res-guest-name" class="font-serif font-bold text-base text-brand-300">Nama Tamu</h4>
                <p id="res-guest-meta" class="text-xs text-stone-400">Kategori: Umum | Pax: 2 Orang</p>
              </div>
            </div>
            <span class="text-[10px] px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-medium border border-emerald-500/30">Siap Dibagikan</span>
          </div>

          <!-- Link Output Bar -->
          <div class="space-y-1.5">
            <label class="text-[11px] font-semibold text-stone-300 uppercase tracking-wider">Tautan Undangan Khusus:</label>
            <div class="flex items-center gap-2">
              <input type="text" id="res-invitation-url" readonly class="flex-1 bg-black/60 border gold-border rounded-xl px-3.5 py-2 text-xs text-brand-200 font-mono focus:outline-none">
              <button type="button" onclick="copyToClipboard(document.getElementById('res-invitation-url').value, 'Link undangan')" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-stone-200 text-xs font-semibold transition flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                <i class="fa-regular fa-copy"></i> <span>Salin Link</span>
              </button>
            </div>
          </div>

          <!-- Preview WhatsApp Text -->
          <div class="space-y-1.5">
            <label class="text-[11px] font-semibold text-stone-300 uppercase tracking-wider">Format Teks WhatsApp:</label>
            <textarea id="res-whatsapp-text" rows="4" readonly class="w-full bg-black/60 border gold-border rounded-xl p-3 text-xs text-stone-300 font-mono focus:outline-none custom-scrollbar"></textarea>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-wrap gap-2.5 pt-1">
            <button type="button" onclick="copyToClipboard(document.getElementById('res-whatsapp-text').value, 'Teks pesan WhatsApp')" class="px-4 py-2.5 rounded-xl bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/40 text-emerald-300 text-xs font-semibold transition flex items-center gap-2 cursor-pointer">
              <i class="fa-brands fa-whatsapp"></i> <span>Salin Format WA</span>
            </button>
            <a id="res-btn-whatsapp" href="#" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-stone-950 text-xs font-bold transition flex items-center gap-2 shadow-lg cursor-pointer">
              <i class="fa-solid fa-paper-plane"></i> <span>Buka WhatsApp &amp; Kirim</span>
            </a>
            <a id="res-btn-preview" href="#" target="_blank" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border gold-border text-stone-200 text-xs font-semibold transition flex items-center gap-2 cursor-pointer">
              <i class="fa-regular fa-eye"></i> <span>Buka Halaman Undangan</span>
            </a>
          </div>
        </div>
      </div>

      <!-- TAB 2: BATCH TEXT INPUT -->
      <div id="tab-content-batch-text" class="hidden space-y-5">
        <div class="p-4 rounded-2xl bg-brand-500/10 border gold-border text-xs text-brand-200 space-y-1">
          <p class="font-bold flex items-center gap-1.5">
            <span>💡</span> Panduan Format Batch Teks:
          </p>
          <p class="text-stone-300">
            Ketik atau tempel (paste) daftar nama tamu Anda. Anda bisa mengetik <strong>1 nama per baris</strong>, atau dengan format koma: <code class="bg-black/50 px-1 py-0.5 rounded text-brand-300">Nama, No WhatsApp, Kategori, Pax, Catatan</code>
          </p>
        </div>

        <form id="form-batch-text" onsubmit="handleBatchTextGenerate(event)" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="batch-default-group" class="block text-sm font-medium text-stone-200 mb-1">
                Kategori Default <span class="text-stone-500 font-normal">(Jika baris tidak mencantumkan kategori)</span>
              </label>
              <select id="batch-default-group" class="w-full bg-black/40 border gold-border rounded-xl px-4 py-2 text-sm text-stone-100">
                @foreach($groups as $grp)
                  <option value="{{ $grp }}" {{ $grp === 'Umum' ? 'selected' : '' }}>{{ $grp }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="batch-default-pax" class="block text-sm font-medium text-stone-200 mb-1">
                Jumlah Pax Default
              </label>
              <input type="number" id="batch-default-pax" value="2" min="1" max="10" class="w-full bg-black/40 border gold-border rounded-xl px-4 py-2 text-sm text-stone-100">
            </div>
          </div>

          <div>
            <label for="raw-batch-text" class="block text-sm font-medium text-stone-200 mb-1.5">
              Daftar Tamu Undangan (1 Baris per Tamu)
            </label>
            <textarea id="raw-batch-text" rows="7" required placeholder="Contoh:
Bpk. Ahmad Dahlan &amp; Keluarga, 081234567890, VIP, 2
Siti Nurhaliza &amp; Partner, 081987654321, Sahabat, 2
Budi Santoso, 085712345678, Teman Kantor, 1
Keluarga Besar Bpk. Hendra
dr. Rian Pratama" class="w-full bg-black/40 border gold-border rounded-xl p-3.5 text-xs text-stone-100 font-mono placeholder-stone-500 focus:outline-none focus:border-brand-400 focus:ring-1 focus:ring-brand-400 custom-scrollbar"></textarea>
          </div>

          <div class="flex flex-wrap gap-3 items-center justify-between pt-2">
            <p class="text-xs text-stone-400 italic">
              Data tamu otomatis tersimpan setelah tautan dibuat.
            </p>
            <button type="submit" id="btn-batch-text-submit" class="gold-btn py-2.5 px-6 rounded-xl text-sm flex items-center gap-2">
              Buat semua tautan
            </button>
          </div>
        </form>
      </div>

      <!-- TAB 3: BATCH FILE UPLOAD (EXCEL/CSV) -->
      <div id="tab-content-batch-file" class="hidden space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          
          <!-- Download Template Card -->
          <div class="p-6 rounded-2xl bg-black/40 border gold-border space-y-3 flex flex-col justify-between">
            <div class="space-y-2">
              <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-xl">
                📊
              </div>
              <h4 class="font-serif font-bold text-base text-stone-100">1. Isi template Excel (.xlsx)</h4>
              <p class="text-xs text-stone-400 leading-relaxed">
                Klik <strong>Download Template Excel</strong> di atas. Isi lembar <strong>Daftar Tamu</strong> mulai baris 2, lalu simpan sebagai .xlsx. Lembar <strong>Contoh</strong> tidak ikut diimpor.
              </p>
              <p class="text-xs text-stone-400 leading-relaxed">
                Hanya nama yang wajib diisi. Nama yang sama akan memperbarui tamu di acara ini. Jumlah Pax boleh diisi 1–10 orang.
              </p>
            </div>

            <details class="text-xs text-stone-300 leading-relaxed">
              <summary class="cursor-pointer">Pakai CSV?</summary>
              <p class="mt-2"><a href="{{ route('generator.template', ['slug' => $setting->slug, 'format' => 'csv']) }}" class="underline underline-offset-4 hover:text-white">Unduh template CSV</a> lalu ganti semua baris contoh dengan data tamu Anda sebelum mengunggah.</p>
            </details>
          </div>

          <!-- Upload Dropzone Card -->
          <div class="md:col-span-2 p-6 rounded-2xl bg-black/40 border gold-border space-y-4">
            <h4 class="font-serif font-bold text-base text-stone-100">2. Unggah daftar tamu</h4>
            
            <form id="form-batch-file" onsubmit="handleBatchFileGenerate(event)" class="space-y-4">
              <div class="border-2 border-dashed gold-border rounded-2xl p-6 text-center hover:bg-white/5 transition cursor-pointer relative">
                <input type="file" id="batch-file-input" accept=".xlsx,.csv,.txt" aria-label="Pilih daftar tamu" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="updateFileLabel(this)">
                <div class="space-y-2 pointer-events-none">
                  <div class="text-3xl">📁</div>
                  <p id="file-chosen-label" class="text-xs font-medium text-stone-300">
                    Klik atau tarik file Excel, CSV, atau TXT ke sini
                  </p>
                  <p class="text-xs text-stone-400">.xlsx, .csv, .txt · Maksimal 2 MB</p>
                </div>
              </div>

              <p id="batch-file-error" role="alert" class="text-sm text-rose-300 empty:hidden"></p>
              <div class="flex items-center justify-end">
                <button type="submit" id="btn-batch-file-submit" class="gold-btn py-2.5 px-6 rounded-xl text-sm flex items-center gap-2">
                  Impor daftar tamu
                </button>
              </div>
            </form>
          </div>

        </div>
      </div>

    </section>

    <!-- DAFTAR HASIL GENERATE & TOOLBAR MASSAL -->
    <div class="glass-card rounded-2xl mt-6 p-4 sm:p-7 space-y-5">
      
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b gold-border pb-5">
        <div>
          <h3 class="text-xl font-serif font-bold text-stone-100 flex items-center gap-2">
            <i class="fa-solid fa-users-viewfinder text-brand-400"></i> <span>Daftar tamu</span>
          </h3>
          <p class="text-xs text-stone-400">
            <strong class="text-brand-300" id="total-guest-counter">{{ $totalGuests }}</strong> tamu terdaftar
          </p>
        </div>

        <!-- BATCH TOOLBAR ACTIONS -->
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" onclick="copyAllLinks()" class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 border gold-border text-xs font-semibold text-stone-200 transition flex items-center gap-2 cursor-pointer" title="Salin semua URL undangan">
            <i class="fa-regular fa-copy"></i> <span>Salin tautan</span>
          </button>
          <button type="button" onclick="copyAllWhatsappTexts()" class="px-3.5 py-2 rounded-xl bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/40 text-xs font-semibold text-emerald-300 transition flex items-center gap-2 cursor-pointer" title="Salin semua format broadcast pesan WhatsApp">
            <i class="fa-brands fa-whatsapp"></i> <span>Salin pesan WA</span>
          </button>
          <a href="{{ route('generator.export', $setting->slug) }}" class="px-3.5 py-2 rounded-xl bg-brand-500/20 hover:bg-brand-500/30 border gold-border text-xs font-semibold text-brand-300 transition flex items-center gap-2 cursor-pointer" title="Export seluruh daftar ke CSV">
            <i class="fa-solid fa-file-arrow-down"></i> <span>Ekspor CSV</span>
          </a>
        </div>
      </div>

      <!-- FILTER & SEARCH BAR -->
      <div class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
          <input type="text" id="live-search-input" onkeyup="handleLiveSearch()" placeholder="Cari nama tamu / no WhatsApp di tabel..." class="w-full bg-black/40 border gold-border rounded-xl pl-9 pr-4 py-2 text-xs text-stone-100 placeholder-stone-500 focus:outline-none focus:border-brand-400">
          <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-stone-500 text-xs"></i>
        </div>
        <select id="live-group-filter" onchange="handleLiveFilter()" class="bg-black/40 border gold-border rounded-xl px-3.5 py-2 text-xs text-stone-100 focus:outline-none cursor-pointer">
          <option value="">Semua Kategori</option>
          @foreach($groups as $grp)
            <option value="{{ $grp }}">{{ $grp }}</option>
          @endforeach
        </select>
      </div>

      <!-- TABEL DAFTAR TAMU -->
      <div class="overflow-x-auto custom-scrollbar rounded-2xl border gold-border">
        <table class="w-full text-left text-xs border-collapse" id="guests-table">
          <thead>
            <tr class="bg-black/60 text-stone-300 uppercase tracking-wider text-[10px] border-b gold-border">
              <th class="py-3 px-4">Nama Tamu</th>
              <th class="py-3 px-3">Kategori</th>
              <th class="py-3 px-3">WhatsApp</th>
              <th class="py-3 px-2 text-center">Pax</th>
              <th class="py-3 px-3">Status RSVP</th>
              <th class="py-3 px-4">Link Undangan</th>
              <th class="py-3 px-4 text-right">Aksi Cepat</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/5" id="guests-tbody">
            @forelse($guests as $guest)
              <tr id="guest-row-{{ $guest->id }}" class="hover:bg-white/5 transition guest-row" data-name="{{ strtolower($guest->name) }}" data-phone="{{ $guest->phone ?? '' }}" data-group="{{ $guest->group }}">
                <td class="py-3 px-4">
                  <div class="font-semibold text-stone-100">{{ $guest->name }}</div>
                  @if($guest->notes)
                    <div class="text-[10px] text-stone-400 italic">"{{ $guest->notes }}"</div>
                  @endif
                </td>
                <td class="py-3 px-3">
                  <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-medium border {{ $guest->group === 'VIP' ? 'bg-amber-500/20 text-amber-300 border-amber-500/40' : 'bg-white/10 text-stone-300 border-white/20' }}">
                    {{ $guest->group }}
                  </span>
                </td>
                <td class="py-3 px-3 font-mono text-stone-300">{{ $guest->phone ?? '-' }}</td>
                <td class="py-3 px-2 text-center font-semibold text-stone-200">{{ $guest->pax }}</td>
                <td class="py-3 px-3">
                  @if($guest->status === 'attending')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                      <i class="fa-solid fa-check text-[9px]"></i> Hadir ({{ $guest->actual_pax ?? $guest->pax }})
                    </span>
                  @elseif($guest->status === 'declined')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] bg-rose-500/20 text-rose-400 border border-rose-500/30">
                      <i class="fa-solid fa-xmark text-[9px]"></i> Tidak Hadir
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] bg-amber-500/10 text-amber-300 border border-amber-500/20">
                      <i class="fa-regular fa-clock text-[9px]"></i> Belum Konfirmasi
                    </span>
                  @endif
                </td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-1.5 max-w-xs">
                    <input type="text" readonly value="{{ $guest->invitation_url }}" class="bg-black/50 border gold-border rounded-lg px-2.5 py-1 text-[11px] font-mono text-brand-200 w-44 truncate focus:outline-none">
                    <button type="button" onclick="copyToClipboard('{{ $guest->invitation_url }}', 'Link {{ addslashes($guest->name) }}')" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-stone-200 transition cursor-pointer" title="Salin Link">
                      <i class="fa-regular fa-copy text-xs"></i>
                    </button>
                  </div>
                </td>
                <td class="py-3 px-4 text-right">
                  <div class="flex items-center justify-end gap-1.5">
                    <button type="button" onclick="copyToClipboard(@js($guest->whatsapp_share_text), 'Teks WA {{ addslashes($guest->name) }}')" class="p-1.5 rounded-lg bg-emerald-600/20 hover:bg-emerald-600/40 text-emerald-300 transition cursor-pointer" title="Salin Teks WhatsApp">
                      <i class="fa-brands fa-whatsapp text-xs"></i>
                    </button>
                    <a href="{{ $guest->whatsapp_direct_link }}" target="_blank" class="p-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-stone-950 font-bold transition cursor-pointer" title="Buka WhatsApp">
                      <i class="fa-solid fa-paper-plane text-xs"></i>
                    </a>
                    <a href="{{ $guest->invitation_url }}" target="_blank" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/25 text-stone-200 transition cursor-pointer" title="Preview Undangan">
                      <i class="fa-regular fa-eye text-xs"></i>
                    </a>
                    <button type="button" onclick="handleDeleteGuest({{ $guest->id }}, '{{ addslashes($guest->name) }}')" class="p-1.5 rounded-lg bg-rose-600/20 hover:bg-rose-600/40 text-rose-300 transition cursor-pointer" title="Hapus Tamu">
                      <i class="fa-regular fa-trash-can text-xs"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr id="empty-row">
                <td colspan="7" class="py-8 text-center text-stone-300">
                  Daftar masih kosong. Tambahkan tamu di atas untuk membuat undangan pertama.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($guests->hasPages())
        <div class="pt-2">
          {{ $guests->links() }}
        </div>
      @endif

    </div>

  </main>

  <!-- FOOTER -->
  <footer class="border-t gold-border bg-[#101e1c] py-6 text-center text-xs text-stone-500">
    <div class="max-w-7xl mx-auto px-4">
      <p>Janjiarsa &copy; {{ date('Y') }} — {{ $setting->groom_nickname }} &amp; {{ $setting->bride_nickname }}</p>
    </div>
  </footer>

  <!-- TOAST NOTIFIKASI -->
  <div id="generator-toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 px-5 py-2.5 rounded-full text-stone-950 font-semibold text-xs shadow-2xl transition-all duration-300 opacity-0 pointer-events-none translate-y-3" style="background: linear-gradient(135deg, #dfca97 0%, #c59b4e 100%);">
    Notifikasi
  </div>

  <!-- SCRIPT LOGIC -->
  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    /* Tab Switching Logic */
    function switchTab(tabId) {
      const tabs = ['single', 'batch-text', 'batch-file'];
      tabs.forEach(t => {
        const btn = document.getElementById(`tab-btn-${t}`);
        const content = document.getElementById(`tab-content-${t}`);
        btn.setAttribute('aria-pressed', String(t === tabId));
        content.classList.toggle('hidden', t !== tabId);
      });
    }

    /* Single Guest Generator */
    function handleSingleGenerate(e) {
      e.preventDefault();
      const btn = document.getElementById('btn-single-submit');
      const name = document.getElementById('single-name').value.trim();
      const phone = document.getElementById('single-phone').value.trim();
      const group = document.getElementById('single-group').value;
      const pax = document.getElementById('single-pax').value;
      const notes = document.getElementById('single-notes').value.trim();

      if (!name) return;

      btn.disabled = true;
      btn.innerHTML = '<span>⏳</span> Memproses...';

      fetch("{{ route('generator.single', $setting->slug) }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ 
          event_id: {{ $setting->id }},
          name, 
          phone, 
          group, 
          pax, 
          notes 
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message);
          renderSingleResultBox(data.guest);
          prependGuestToTable(data.guest);
          updateTotalCounter(1);
          document.getElementById('single-name').value = '';
          document.getElementById('single-phone').value = '';
          document.getElementById('single-notes').value = '';
        } else {
          showToast(data.message || 'Gagal membuat tamu.');
        }
      })
      .catch(() => showToast('Terjadi kesalahan koneksi.'))
      .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-link"></i> Buat tautan';
      });
    }

    /* Render Single Result Card */
    function renderSingleResultBox(guest) {
      const box = document.getElementById('single-result-box');
      document.getElementById('res-guest-name').textContent = guest.name;
      document.getElementById('res-guest-meta').textContent = `Kategori: ${guest.group} | Kuota: ${guest.pax} Orang | Telp: ${guest.phone}`;
      document.getElementById('res-invitation-url').value = guest.invitation_url;
      document.getElementById('res-whatsapp-text').value = guest.whatsapp_text;
      document.getElementById('res-btn-whatsapp').href = guest.whatsapp_link;
      document.getElementById('res-btn-preview').href = guest.invitation_url;

      box.classList.remove('hidden');
      box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    /* Batch Text Generator */
    function handleBatchTextGenerate(e) {
      e.preventDefault();
      const btn = document.getElementById('btn-batch-text-submit');
      const rawText = document.getElementById('raw-batch-text').value.trim();
      const defaultGroup = document.getElementById('batch-default-group').value;
      const defaultPax = document.getElementById('batch-default-pax').value;

      if (!rawText) return;

      btn.disabled = true;
      btn.innerHTML = '<span>⏳</span> Memproses Data Batch...';

      fetch("{{ route('generator.batch', $setting->slug) }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          event_id: {{ $setting->id }},
          raw_batch_text: rawText,
          default_group: defaultGroup,
          default_pax: defaultPax
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message);
          data.guests.forEach(g => prependGuestToTable(g));
          updateTotalCounter(data.created_count);
          document.getElementById('raw-batch-text').value = '';
        } else {
          showToast(data.message || 'Gagal memproses batch.');
        }
      })
      .catch(() => showToast('Terjadi kesalahan pemrosesan batch.'))
      .finally(() => {
        btn.disabled = false;
        btn.innerHTML = 'Buat semua tautan';
      });
    }

    /* Batch File Upload Generator */
    const importMessage = sessionStorage.getItem('guest-import-{{ $setting->id }}');
    if (importMessage) {
      sessionStorage.removeItem('guest-import-{{ $setting->id }}');
      showToast(importMessage);
    }

    function handleBatchFileGenerate(e) {
      e.preventDefault();
      const btn = document.getElementById('btn-batch-file-submit');
      const fileInput = document.getElementById('batch-file-input');
      if (!fileInput.files || fileInput.files.length === 0) return;

      const formData = new FormData();
      formData.append('event_id', '{{ $setting->id }}');
      const error = document.getElementById('batch-file-error');
      error.textContent = '';
      if (fileInput.files[0].size > 2 * 1024 * 1024) {
        error.textContent = 'Ukuran file maksimal 2 MB.';
        return;
      }
      formData.append('batch_file', fileInput.files[0]);

      btn.disabled = true;
      btn.innerHTML = '<span>⏳</span> Mengunggah &amp; Memproses File...';

      fetch("{{ route('generator.batch', $setting->slug) }}", {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          sessionStorage.setItem('guest-import-{{ $setting->id }}', data.message);
          window.location.reload();
        } else {
          error.textContent = data.errors?.batch_file?.[0] || 'Impor gagal. Periksa isi file dan coba lagi.';
        }
      })
      .catch(() => { error.textContent = 'Gagal mengunggah file. Periksa koneksi dan coba lagi.'; })
      .finally(() => {
        btn.disabled = false;
        btn.innerHTML = 'Impor daftar tamu';
      });
    }

    function updateFileLabel(input) {
      document.getElementById('batch-file-error').textContent = '';
      const label = document.getElementById('file-chosen-label');
      if (input.files && input.files[0]) {
        label.textContent = `File terpilih: ${input.files[0].name}`;
      } else {
        label.textContent = 'Klik atau tarik file Excel, CSV, atau TXT ke sini';
      }
    }

    /* Prepend Guest Row to Table */
    function prependGuestToTable(guest) {
      const tbody = document.getElementById('guests-tbody');
      const emptyRow = document.getElementById('empty-row');
      if (emptyRow) emptyRow.remove();

      // Check if row already exists for update
      const existingRow = document.querySelector(`.guest-row[data-name="${guest.name.toLowerCase()}"]`);
      if (existingRow) existingRow.remove();

      const tr = document.createElement('tr');
      tr.id = "guest-row-" + guest.id;
      tr.className = "hover:bg-white/5 transition guest-row";
      tr.setAttribute('data-name', guest.name.toLowerCase());
      tr.setAttribute('data-phone', guest.phone || '');
      tr.setAttribute('data-group', guest.group || '');

      const groupBadgeClass = guest.group === 'VIP' ? 'bg-amber-500/20 text-amber-300 border-amber-500/40' : 'bg-white/10 text-stone-300 border-white/20';

      tr.innerHTML = `
        <td class="py-3 px-4">
          <div class="font-semibold text-stone-100">${escapeHtml(guest.name)}</div>
        </td>
        <td class="py-3 px-3">
          <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-medium border ${groupBadgeClass}">
            ${escapeHtml(guest.group)}
          </span>
        </td>
        <td class="py-3 px-3 font-mono text-stone-300">${escapeHtml(guest.phone || '-')}</td>
        <td class="py-3 px-2 text-center font-semibold text-stone-200">${guest.pax}</td>
        <td class="py-3 px-3">
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] bg-amber-500/10 text-amber-300 border border-amber-500/20">
            <i class="fa-regular fa-clock text-[9px]"></i> Belum Konfirmasi
          </span>
        </td>
        <td class="py-3 px-4">
          <div class="flex items-center gap-1.5 max-w-xs">
            <input type="text" readonly value="${guest.invitation_url}" class="bg-black/50 border gold-border rounded-lg px-2.5 py-1 text-[11px] font-mono text-brand-200 w-44 truncate focus:outline-none">
            <button type="button" onclick="copyToClipboard('${guest.invitation_url}', 'Link ${escapeJs(guest.name)}')" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-stone-200 transition cursor-pointer" title="Salin Link">
              <i class="fa-regular fa-copy text-xs"></i>
            </button>
          </div>
        </td>
        <td class="py-3 px-4 text-right">
          <div class="flex items-center justify-end gap-1.5">
            <button type="button" onclick="copyToClipboard(\`${escapeJs(guest.whatsapp_text)}\`, 'Teks WA ${escapeJs(guest.name)}')" class="p-1.5 rounded-lg bg-emerald-600/20 hover:bg-emerald-600/40 text-emerald-300 transition cursor-pointer" title="Salin Teks WhatsApp">
              <i class="fa-brands fa-whatsapp text-xs"></i>
            </button>
            <a href="${guest.whatsapp_link}" target="_blank" class="p-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-stone-950 font-bold transition cursor-pointer" title="Buka WhatsApp">
              <i class="fa-solid fa-paper-plane text-xs"></i>
            </a>
            <a href="${guest.invitation_url}" target="_blank" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/25 text-stone-200 transition cursor-pointer" title="Preview Undangan">
              <i class="fa-regular fa-eye text-xs"></i>
            </a>
            <button type="button" onclick="handleDeleteGuest(${guest.id}, '${escapeJs(guest.name)}')" class="p-1.5 rounded-lg bg-rose-600/20 hover:bg-rose-600/40 text-rose-300 transition cursor-pointer" title="Hapus Tamu">
              <i class="fa-regular fa-trash-can text-xs"></i>
            </button>
          </div>
        </td>
      `;

      tbody.insertBefore(tr, tbody.firstChild);
    }

    /* Handle Delete Guest from Database */
    function handleDeleteGuest(id, name) {
      if (!confirm(`Apakah Anda yakin ingin menghapus tamu "${name}" dari daftar?`)) return;

      fetch("{{ route('generator.destroy', '__guest__') }}".replace('__guest__', id), {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message);
          const row = document.getElementById(`guest-row-${id}`);
          if (row) {
            row.style.opacity = '0';
            row.style.transform = 'scale(0.95)';
            row.style.transition = 'all 0.25s ease';
            setTimeout(() => row.remove(), 250);
          }
          updateTotalCounter(-1);
        } else {
          showToast(data.message || 'Gagal menghapus tamu.');
        }
      })
      .catch(() => showToast('Gagal menghapus data tamu.'));
    }

    function updateTotalCounter(delta = 0) {
      const counter = document.getElementById('total-guest-counter');
      if (counter) {
        const curr = parseInt(counter.textContent) || 0;
        counter.textContent = curr + delta;
      }
    }

    /* Batch Copy All Invitation URLs */
    function copyAllLinks() {
      const rows = document.querySelectorAll('.guest-row:not(.hidden)');
      if (rows.length === 0) {
        showToast('Tidak ada data tamu untuk disalin.');
        return;
      }

      let allText = '';
      rows.forEach(row => {
        const name = row.querySelector('td:nth-child(1) .font-semibold')?.textContent.trim() || '';
        const urlInput = row.querySelector('td:nth-child(6) input');
        const url = urlInput ? urlInput.value : '';
        allText += `${name}: ${url}\n`;
      });

      copyToClipboard(allText, `${rows.length} link undangan`);
    }

    /* Batch Copy All WhatsApp Texts */
    function copyAllWhatsappTexts() {
      const rows = document.querySelectorAll('.guest-row:not(.hidden)');
      if (rows.length === 0) {
        showToast('Tidak ada data tamu untuk disalin.');
        return;
      }

      // Collect via table rows
      let allText = '';
      rows.forEach((row, i) => {
        const name = row.querySelector('td:nth-child(1) .font-semibold')?.textContent.trim() || '';
        const urlInput = row.querySelector('td:nth-child(6) input');
        const url = urlInput ? urlInput.value : '';
        allText += `--- [${i+1}] UNTUK: ${name} ---\nKepada Yth. *${name}*,\n\nTanpa mengurangi rasa hormat, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.\n\nLink Undangan: ${url}\n\nTerima kasih. 🙏\n\n`;
      });

      copyToClipboard(allText, `Format WhatsApp (${rows.length} tamu)`);
    }

    /* Live Search & Filter in Table */
    function handleLiveSearch() {
      const query = document.getElementById('live-search-input').value.toLowerCase().trim();
      const groupFilter = document.getElementById('live-group-filter').value;
      const rows = document.querySelectorAll('.guest-row');

      rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const phone = row.getAttribute('data-phone') || '';
        const group = row.getAttribute('data-group') || '';

        const matchQuery = !query || name.includes(query) || phone.includes(query);
        const matchGroup = !groupFilter || group === groupFilter;

        if (matchQuery && matchGroup) {
          row.classList.remove('hidden');
        } else {
          row.classList.add('hidden');
        }
      });
    }

    function handleLiveFilter() {
      handleLiveSearch();
    }

    /* Clipboard Copy Helper */
    function copyToClipboard(text, label = 'Teks') {
      if (!text) return;
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => {
          showToast(`📋 ${label} berhasil disalin ke clipboard!`);
        }).catch(() => fallbackCopy(text, label));
      } else {
        fallbackCopy(text, label);
      }
    }

    function fallbackCopy(text, label) {
      const textarea = document.createElement('textarea');
      textarea.value = text;
      textarea.style.position = 'fixed';
      textarea.style.opacity = '0';
      document.body.appendChild(textarea);
      textarea.select();
      try {
        document.execCommand('copy');
        showToast(`📋 ${label} berhasil disalin ke clipboard!`);
      } catch (err) {
        showToast('Gagal menyalin otomatis.');
      }
      document.body.removeChild(textarea);
    }

    /* Toast Notification Helper */
    function showToast(msg) {
      const toast = document.getElementById('generator-toast');
      toast.textContent = msg;
      toast.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
      setTimeout(() => {
        toast.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
      }, 2800);
    }

    function escapeHtml(str) {
      return (str || '').toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    }

    function escapeJs(str) {
      return (str || '').toString().replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '\\"').replace(/`/g, '\\`');
    }
  </script>
</body>
</html>
