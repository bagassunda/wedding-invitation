<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa Aktif Undangan Berakhir | {{ $setting->client_name ?? 'The Wedding' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .font-cinzel { font-family: 'Cinzel', serif; }
        .font-script { font-family: 'Great Vibes', cursive; }
        .font-sans { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .bg-pattern {
            background-color: #0b0f19;
            background-image: radial-gradient(rgba(217, 119, 6, 0.12) 1px, transparent 0);
            background-size: 28px 28px;
        }

        .glass-card {
            background: rgba(17, 24, 39, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(217, 119, 6, 0.25);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), 0 0 40px rgba(217, 119, 6, 0.08);
        }

        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.06); opacity: 1; filter: drop-shadow(0 0 25px rgba(217,119,6,0.5)); }
        }

        .animate-glow {
            animation: pulseGlow 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-pattern min-h-screen text-slate-100 flex items-center justify-center p-4 selection:bg-amber-500 selection:text-black font-sans">
    
    <div class="max-w-xl w-full text-center relative z-10 my-8">
        <!-- Glow Backdrop -->
        <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-72 h-72 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="glass-card rounded-3xl p-8 sm:p-12 relative overflow-hidden text-center">
            <!-- Top Decorative Ribbon -->
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-tr from-amber-500/20 to-amber-600/10 border border-amber-500/30 mb-6 animate-glow">
                <i class="fa-solid fa-clock-rotate-left text-3xl text-amber-400"></i>
            </div>

            <div class="space-y-2 mb-6">
                <p class="text-xs font-semibold tracking-widest text-amber-400 uppercase font-cinzel">Informasi Undangan</p>
                <h1 class="text-2xl sm:text-3xl font-bold font-cinzel text-white tracking-wide">
                    Masa Aktif Telah Berakhir
                </h1>
                <div class="flex items-center justify-center gap-2 pt-1">
                    <span class="h-px w-12 bg-amber-500/30"></span>
                    <i class="fa-solid fa-gem text-xs text-amber-400"></i>
                    <span class="h-px w-12 bg-amber-500/30"></span>
                </div>
            </div>

            <!-- Couple Name -->
            <div class="py-4 my-4 border-y border-white/10 bg-white/[0.02] rounded-2xl">
                <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Pernikahan Dari</p>
                <div class="font-script text-3xl sm:text-4xl text-amber-300">
                    {{ $setting->groom_nickname ?? 'Rizky' }} & {{ $setting->bride_nickname ?? 'Dinda' }}
                </div>
                <p class="text-xs text-slate-400 mt-2">
                    <i class="fa-regular fa-calendar-check text-amber-400/80 mr-1"></i>
                    Acara: {{ \Carbon\Carbon::parse($setting->wedding_date ?? now())->translatedFormat('d F Y') }}
                </p>
            </div>

            <!-- Description -->
            <p class="text-sm text-slate-300 leading-relaxed font-light mb-8">
                Terima kasih atas segala doa restu, kehadiran, dan ucapan penuh kehangatan yang telah diberikan kepada kedua mempelai. 
                Rangkaian acara pernikahan telah selesai diselenggarakan dan masa tayang undangan digital ini sudah resmi berakhir.
            </p>

            <!-- Expiry & Status Info Badge -->
            <div class="inline-flex flex-wrap items-center justify-center gap-2 px-4 py-2 rounded-full bg-amber-950/40 border border-amber-500/20 text-xs text-amber-200/90 mb-8">
                <i class="fa-solid fa-hourglass-end text-amber-400"></i>
                <span>Status: <strong>Kedaluwarsa (Expired)</strong></span>
                @if($setting->expires_at)
                    <span class="opacity-50">•</span>
                    <span>Kedaluwarsa sejak: {{ \Carbon\Carbon::parse($setting->expires_at)->translatedFormat('d F Y') }}</span>
                @endif
            </div>

            <div class="mt-8 text-center">
                <p class="text-[11px] text-slate-500 font-cinzel">
                    Copyright © 2026 Wedding-Invitation. All Rights Reserved
                </p>
            </div>
        </div>
    </div>

</body>
</html>
