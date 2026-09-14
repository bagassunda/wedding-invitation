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

  <style>
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); }
    ::-webkit-scrollbar-thumb { background: rgba(180, 140, 75, 0.4); border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(180, 140, 75, 0.7); }

    /* Root Tema Variabel Dinamis */
    :root {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #362912 0%, #1a1306 60%, #090703 100%);
      --primary-accent: #c59d3f;
      --primary-gradient: linear-gradient(135deg, #dfba63 0%, #b88d2f 100%);
      --btn-primary-bg: linear-gradient(135deg, #f6df9a 0%, #d4af37 50%, #b8860b 100%);
      --btn-primary-text: #231805;
      --btn-primary-glow: 0 8px 24px -3px rgba(212, 175, 55, 0.55);
      --btn-primary-border: rgba(255, 255, 255, 0.45);
      --btn-secondary-bg: rgba(197, 157, 63, 0.12);
      --btn-secondary-text: #9a721c;
      --btn-secondary-border: rgba(197, 157, 63, 0.4);
      --btn-secondary-hover: rgba(197, 157, 63, 0.22);
      --card-bg: #fffcf7;
      --card-subtle: #fbf6ec;
      --card-text: #2a241c;
      --card-muted: #6b6357;
      --card-border: rgba(197, 157, 63, 0.28);
      --card-glass-bg: rgba(253, 251, 247, 0.92);
      --card-glass-subtle: rgba(247, 241, 227, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #fce79f;
      --cover-border-accent: rgba(245, 223, 154, 0.45);
      --cover-glow: rgba(197, 157, 63, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5 C35 15 45 15 55 10 C50 20 50 30 58 35 C48 35 45 45 45 55 C40 45 30 45 30 55 C30 45 20 45 15 55 C15 45 12 35 2 35 C10 30 10 20 5 10 C15 15 25 15 30 5 Z M30 20 C33 25 38 25 40 22 C38 28 38 32 42 35 C38 35 36 38 36 42 C33 38 30 38 30 42 C30 38 27 38 24 42 C24 38 22 35 18 35 C22 32 22 28 20 22 C22 25 27 25 30 20 Z' fill='%23c59d3f' fill-opacity='0.07' fill-rule='evenodd'/%3E%3C/svg%3E");
    }

    /* ================= 💎 PLATINUM SULTAN VIP FLAGSHIP EDITIONS (4 TEMA) ================= */

    /* 1. Platinum Diamond VIP */
    body.theme-platinum-diamond {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #1e1b4b 0%, #0c0f24 55%, #030712 100%);
      --primary-accent: #818cf8;
      --primary-gradient: linear-gradient(135deg, #ffffff 0%, #c7d2fe 40%, #818cf8 80%, #6366f1 100%);
      --btn-primary-bg: linear-gradient(135deg, #ffffff 0%, #e0e7ff 50%, #818cf8 100%);
      --btn-primary-text: #0f172a;
      --btn-primary-glow: 0 10px 30px -2px rgba(129, 140, 248, 0.7);
      --btn-primary-border: rgba(255, 255, 255, 0.85);
      --btn-secondary-bg: rgba(224, 231, 255, 0.15);
      --btn-secondary-text: #e0e7ff;
      --btn-secondary-border: rgba(199, 210, 254, 0.5);
      --btn-secondary-hover: rgba(224, 231, 255, 0.28);
      --card-bg: #0a0e1a;
      --card-subtle: #131b30;
      --card-text: #f8fafc;
      --card-muted: #94a3b8;
      --card-border: rgba(165, 180, 252, 0.45);
      --card-glass-bg: rgba(11, 15, 26, 0.85);
      --card-glass-subtle: rgba(19, 27, 48, 0.72);
      --input-glass-bg: rgba(11, 15, 26, 0.88);
      --cover-text-accent: #e0e7ff;
      --cover-border-accent: rgba(199, 210, 254, 0.6);
      --cover-glow: rgba(129, 140, 248, 0.65);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='68' height='68' viewBox='0 0 68 68' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23a5b4fc' fill-opacity='0.16' stroke='%23c7d2fe' stroke-width='0.75' stroke-opacity='0.25'%3E%3Cpolygon points='34,14 44,34 34,54 24,34' /%3E%3Cpolygon points='34,22 40,34 34,46 28,34' fill='%23ffffff' fill-opacity='0.2'/%3E%3Ccircle cx='6' cy='6' r='2.5'/%3E%3Ccircle cx='62' cy='6' r='2.5'/%3E%3Ccircle cx='6' cy='62' r='2.5'/%3E%3Ccircle cx='62' cy='62' r='2.5'/%3E%3Cpath d='M34 2 L34 10 M34 58 L34 66 M2 34 L10 34 M58 34 L66 34' stroke-width='0.8' fill='none'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 2. Obsidian Gold Sultan VIP */
    body.theme-obsidian-gold {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #2a1b02 0%, #120a00 50%, #030303 100%);
      --primary-accent: #fbbf24;
      --primary-gradient: linear-gradient(135deg, #fef08a 0%, #f59e0b 50%, #b45309 100%);
      --btn-primary-bg: linear-gradient(135deg, #fef08a 0%, #f59e0b 50%, #b45309 100%);
      --btn-primary-text: #050505;
      --btn-primary-glow: 0 10px 32px -2px rgba(245, 158, 11, 0.75);
      --btn-primary-border: rgba(254, 240, 138, 0.7);
      --btn-secondary-bg: rgba(245, 158, 11, 0.15);
      --btn-secondary-text: #fbbf24;
      --btn-secondary-border: rgba(245, 158, 11, 0.5);
      --btn-secondary-hover: rgba(245, 158, 11, 0.28);
      --card-bg: #070709;
      --card-subtle: #14120a;
      --card-text: #fefce8;
      --card-muted: #d97706;
      --card-border: rgba(245, 158, 11, 0.5);
      --card-glass-bg: rgba(7, 7, 9, 0.9);
      --card-glass-subtle: rgba(20, 18, 10, 0.78);
      --input-glass-bg: rgba(7, 7, 9, 0.92);
      --cover-text-accent: #fef08a;
      --cover-border-accent: rgba(251, 191, 36, 0.6);
      --cover-glow: rgba(245, 158, 11, 0.7);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='72' height='72' viewBox='0 0 72 72' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23fbbf24' fill-opacity='0.16' stroke='%23f59e0b' stroke-width='0.8' stroke-opacity='0.22'%3E%3Ccircle cx='36' cy='36' r='4'/%3E%3Cpath d='M36 16 C40 24 50 24 54 18 C50 28 60 32 54 38 C60 44 50 48 54 58 C44 52 40 52 36 60 C32 52 28 52 18 58 C22 48 12 44 18 38 C12 32 22 28 18 18 C22 24 32 24 36 16 Z'/%3E%3Ccircle cx='8' cy='8' r='3'/%3E%3Ccircle cx='64' cy='8' r='3'/%3E%3Ccircle cx='8' cy='64' r='3'/%3E%3Ccircle cx='64' cy='64' r='3'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 3. Imperial Amethyst Velvet VIP */
    body.theme-amethyst-vip {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #2e0854 0%, #150327 55%, #05010a 100%);
      --primary-accent: #c084fc;
      --primary-gradient: linear-gradient(135deg, #f3e8ff 0%, #c084fc 40%, #9333ea 80%, #581c87 100%);
      --btn-primary-bg: linear-gradient(135deg, #f3e8ff 0%, #c084fc 50%, #7e22ce 100%);
      --btn-primary-text: #1a052e;
      --btn-primary-glow: 0 10px 28px -2px rgba(192, 132, 252, 0.65);
      --btn-primary-border: rgba(243, 232, 255, 0.65);
      --btn-secondary-bg: rgba(192, 132, 252, 0.15);
      --btn-secondary-text: #c084fc;
      --btn-secondary-border: rgba(192, 132, 252, 0.45);
      --btn-secondary-hover: rgba(192, 132, 252, 0.28);
      --card-bg: #11071c;
      --card-subtle: #210e37;
      --card-text: #faf5ff;
      --card-muted: #d8b4fe;
      --card-border: rgba(192, 132, 252, 0.45);
      --card-glass-bg: rgba(17, 7, 28, 0.88);
      --card-glass-subtle: rgba(33, 14, 55, 0.72);
      --input-glass-bg: rgba(17, 7, 28, 0.9);
      --cover-text-accent: #f3e8ff;
      --cover-border-accent: rgba(192, 132, 252, 0.55);
      --cover-glow: rgba(147, 51, 234, 0.65);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='68' height='68' viewBox='0 0 68 68' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23c084fc' fill-opacity='0.15' stroke='%23c084fc' stroke-width='0.8' stroke-opacity='0.2'%3E%3Ccircle cx='34' cy='34' r='4.5'/%3E%3Cpath d='M34 18 C39 25 47 25 50 20 C46 29 54 34 50 38 C54 42 46 47 50 56 C42 51 38 51 34 58 C30 51 26 51 18 56 C22 47 14 42 18 38 C14 34 22 29 18 20 C21 25 29 25 34 18 Z'/%3E%3Ccircle cx='6' cy='6' r='2'/%3E%3Ccircle cx='62' cy='6' r='2'/%3E%3Ccircle cx='6' cy='62' r='2'/%3E%3Ccircle cx='62' cy='62' r='2'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 4. Grand Palace Baroque Gold VIP */
    body.theme-baroque-gold {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #3d2406 0%, #1c1002 55%, #070401 100%);
      --primary-accent: #f59e0b;
      --primary-gradient: linear-gradient(135deg, #fef3c7 0%, #f59e0b 50%, #92400e 100%);
      --btn-primary-bg: linear-gradient(135deg, #fef3c7 0%, #d97706 50%, #78350f 100%);
      --btn-primary-text: #1c1003;
      --btn-primary-glow: 0 10px 30px -2px rgba(217, 119, 6, 0.7);
      --btn-primary-border: rgba(254, 243, 199, 0.7);
      --btn-secondary-bg: rgba(245, 158, 11, 0.15);
      --btn-secondary-text: #f59e0b;
      --btn-secondary-border: rgba(245, 158, 11, 0.45);
      --btn-secondary-hover: rgba(245, 158, 11, 0.25);
      --card-bg: #140d05;
      --card-subtle: #26190b;
      --card-text: #fffbeb;
      --card-muted: #fcd34d;
      --card-border: rgba(245, 158, 11, 0.45);
      --card-glass-bg: rgba(20, 13, 5, 0.9);
      --card-glass-subtle: rgba(38, 25, 11, 0.75);
      --input-glass-bg: rgba(20, 13, 5, 0.92);
      --cover-text-accent: #fef3c7;
      --cover-border-accent: rgba(245, 158, 11, 0.55);
      --cover-glow: rgba(217, 119, 6, 0.65);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='70' height='70' viewBox='0 0 70 70' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23f59e0b' fill-opacity='0.16' stroke='%23f59e0b' stroke-width='0.8' stroke-opacity='0.22'%3E%3Ccircle cx='35' cy='35' r='5'/%3E%3Cpath d='M35 15 C40 25 50 25 55 18 C50 30 60 35 55 42 C60 48 50 52 55 62 C45 55 40 55 35 65 C30 55 25 55 15 62 C20 52 10 48 15 42 C10 35 20 30 15 18 C20 25 30 25 35 15 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* ================= 👑 GOLD ROYAL LUXURY (11 TEMA) ================= */

    /* 5. Royal Gold Luxury (#1 Best Seller) */
    body.theme-gold {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #362912 0%, #1a1306 60%, #090703 100%);
      --primary-accent: #c59d3f;
      --primary-gradient: linear-gradient(135deg, #f5df9a 0%, #c59d3f 50%, #9a721c 100%);
      --btn-primary-bg: linear-gradient(135deg, #f6df9a 0%, #d4af37 50%, #b8860b 100%);
      --btn-primary-text: #231805;
      --btn-primary-glow: 0 8px 24px -3px rgba(212, 175, 55, 0.55);
      --btn-primary-border: rgba(255, 255, 255, 0.45);
      --btn-secondary-bg: rgba(197, 157, 63, 0.12);
      --btn-secondary-text: #9a721c;
      --btn-secondary-border: rgba(197, 157, 63, 0.4);
      --btn-secondary-hover: rgba(197, 157, 63, 0.22);
      --card-bg: #fdfbf7;
      --card-subtle: #f7f1e3;
      --card-text: #282115;
      --card-muted: #736754;
      --card-border: rgba(197, 157, 63, 0.35);
      --card-glass-bg: rgba(253, 251, 247, 0.92);
      --card-glass-subtle: rgba(247, 241, 227, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #fce79f;
      --cover-border-accent: rgba(245, 223, 154, 0.45);
      --cover-glow: rgba(197, 157, 63, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='70' height='70' viewBox='0 0 70 70' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23c59d3f' fill-opacity='0.12' stroke='%23c59d3f' stroke-width='0.7' stroke-opacity='0.18'%3E%3Ccircle cx='35' cy='35' r='4.5'/%3E%3Cpath d='M35 18 C39 25 46 25 49 20 C46 28 53 32 52 35 C53 38 46 42 49 50 C46 45 39 45 35 52 C31 45 24 45 21 50 C24 42 17 38 18 35 C17 32 24 28 21 20 C24 25 31 25 35 18 Z'/%3E%3Ccircle cx='5' cy='5' r='3.5'/%3E%3Ccircle cx='65' cy='5' r='3.5'/%3E%3Ccircle cx='5' cy='65' r='3.5'/%3E%3Ccircle cx='65' cy='65' r='3.5'/%3E%3Cpath d='M5 12 Q12 12 12 5 M65 12 Q58 12 58 5 M5 58 Q12 58 12 65 M65 58 Q58 58 58 65' fill='none' stroke-width='0.8'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 6. Midnight Royal */
    body.theme-midnight {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #131c36 0%, #0a0e1c 60%, #030408 100%);
      --primary-accent: #e6c35c;
      --primary-gradient: linear-gradient(135deg, #ffe18c 0%, #d4af37 50%, #9e7d1b 100%);
      --btn-primary-bg: linear-gradient(135deg, #ffe082 0%, #d4af37 50%, #a67c00 100%);
      --btn-primary-text: #0d111c;
      --btn-primary-glow: 0 8px 26px -3px rgba(230, 195, 92, 0.65);
      --btn-primary-border: rgba(255, 245, 200, 0.6);
      --btn-secondary-bg: rgba(230, 195, 92, 0.12);
      --btn-secondary-text: #e6c35c;
      --btn-secondary-border: rgba(230, 195, 92, 0.45);
      --btn-secondary-hover: rgba(230, 195, 92, 0.25);
      --card-bg: #0f121b;
      --card-subtle: #171d2c;
      --card-text: #f1f4f9;
      --card-muted: #94a1b8;
      --card-border: rgba(230, 195, 92, 0.38);
      --card-glass-bg: rgba(15, 18, 27, 0.88);
      --card-glass-subtle: rgba(23, 29, 44, 0.72);
      --input-glass-bg: rgba(15, 18, 27, 0.9);
      --cover-text-accent: #ffe18c;
      --cover-border-accent: rgba(230, 195, 92, 0.45);
      --cover-glow: rgba(230, 195, 92, 0.5);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='72' height='72' viewBox='0 0 72 72' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23e6c35c' fill-opacity='0.14' stroke='%23e6c35c' stroke-width='0.7' stroke-opacity='0.18'%3E%3Ccircle cx='36' cy='36' r='3.5'/%3E%3Cpath d='M36 20 C38 27 45 27 48 24 C45 30 52 33 52 36 C52 39 45 42 48 48 C45 45 38 45 36 52 C34 45 27 45 24 48 C27 42 20 39 20 36 C20 33 27 30 24 24 C27 27 34 27 36 20 Z'/%3E%3Ccircle cx='12' cy='12' r='2'/%3E%3Ccircle cx='60' cy='12' r='2'/%3E%3Ccircle cx='12' cy='60' r='2'/%3E%3Ccircle cx='60' cy='60' r='2'/%3E%3Cpath d='M0 36 L8 36 M64 36 L72 36 M36 0 L36 8 M36 64 L36 72' stroke-width='0.8' fill='none'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 7. Emerald Grandeur */
    body.theme-emerald {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #083421 0%, #041d13 60%, #010a06 100%);
      --primary-accent: #34d399;
      --primary-gradient: linear-gradient(135deg, #6ee7b7 0%, #10b981 50%, #047857 100%);
      --btn-primary-bg: linear-gradient(135deg, #34d399 0%, #059669 50%, #064e3b 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(16, 185, 129, 0.6);
      --btn-primary-border: rgba(110, 231, 183, 0.5);
      --btn-secondary-bg: rgba(52, 211, 153, 0.15);
      --btn-secondary-text: #34d399;
      --btn-secondary-border: rgba(52, 211, 153, 0.45);
      --btn-secondary-hover: rgba(52, 211, 153, 0.25);
      --card-bg: #091812;
      --card-subtle: #122b20;
      --card-text: #f0fdf4;
      --card-muted: #86efac;
      --card-border: rgba(52, 211, 153, 0.38);
      --card-glass-bg: rgba(9, 24, 18, 0.88);
      --card-glass-subtle: rgba(18, 43, 32, 0.72);
      --input-glass-bg: rgba(9, 24, 18, 0.9);
      --cover-text-accent: #6ee7b7;
      --cover-border-accent: rgba(52, 211, 153, 0.4);
      --cover-glow: rgba(16, 185, 129, 0.5);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2334d399' fill-opacity='0.12' stroke='%2334d399' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='32' cy='32' r='4'/%3E%3Cpath d='M32 16 C35 24 44 24 48 20 C44 28 52 32 48 36 C52 40 44 44 48 52 C40 48 35 48 32 56 C29 48 24 48 16 52 C20 44 12 40 16 36 C12 32 20 28 16 20 C24 24 29 24 32 16 Z'/%3E%3Ccircle cx='8' cy='8' r='2.5'/%3E%3Ccircle cx='56' cy='8' r='2.5'/%3E%3Ccircle cx='8' cy='56' r='2.5'/%3E%3Ccircle cx='56' cy='56' r='2.5'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 8. Ruby Velvet */
    body.theme-ruby-velvet {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #3b0a17 0%, #1e050c 60%, #0a0104 100%);
      --primary-accent: #fb7185;
      --primary-gradient: linear-gradient(135deg, #fda4af 0%, #e11d48 50%, #881337 100%);
      --btn-primary-bg: linear-gradient(135deg, #fb7185 0%, #e11d48 50%, #9f1239 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(225, 29, 72, 0.6);
      --btn-primary-border: rgba(253, 164, 175, 0.5);
      --btn-secondary-bg: rgba(251, 113, 133, 0.15);
      --btn-secondary-text: #fb7185;
      --btn-secondary-border: rgba(251, 113, 133, 0.45);
      --btn-secondary-hover: rgba(251, 113, 133, 0.25);
      --card-bg: #190910;
      --card-subtle: #2e111d;
      --card-text: #fff1f2;
      --card-muted: #fda4af;
      --card-border: rgba(251, 113, 133, 0.38);
      --card-glass-bg: rgba(25, 9, 16, 0.88);
      --card-glass-subtle: rgba(46, 17, 29, 0.72);
      --input-glass-bg: rgba(25, 9, 16, 0.9);
      --cover-text-accent: #fda4af;
      --cover-border-accent: rgba(251, 113, 133, 0.4);
      --cover-glow: rgba(225, 29, 72, 0.55);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23fb7185' fill-opacity='0.12' stroke='%23fb7185' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='32' cy='32' r='4'/%3E%3Cpath d='M32 16 C35 24 44 24 48 20 C44 28 52 32 48 36 C52 40 44 44 48 52 C40 48 35 48 32 56 C29 48 24 48 16 52 C20 44 12 40 16 36 C12 32 20 28 16 20 C24 24 29 24 32 16 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 9. Celestial Sapphire */
    body.theme-sapphire-starlight {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #0e2344 0%, #071325 60%, #02060d 100%);
      --primary-accent: #60a5fa;
      --primary-gradient: linear-gradient(135deg, #93c5fd 0%, #3b82f6 50%, #1e40af 100%);
      --btn-primary-bg: linear-gradient(135deg, #60a5fa 0%, #2563eb 50%, #1e3a8a 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(59, 130, 246, 0.6);
      --btn-primary-border: rgba(147, 197, 253, 0.5);
      --btn-secondary-bg: rgba(96, 165, 250, 0.15);
      --btn-secondary-text: #60a5fa;
      --btn-secondary-border: rgba(96, 165, 250, 0.45);
      --btn-secondary-hover: rgba(96, 165, 250, 0.25);
      --card-bg: #0b1329;
      --card-subtle: #14234c;
      --card-text: #f0f6ff;
      --card-muted: #93c5fd;
      --card-border: rgba(96, 165, 250, 0.38);
      --card-glass-bg: rgba(11, 19, 41, 0.88);
      --card-glass-subtle: rgba(20, 35, 76, 0.72);
      --input-glass-bg: rgba(11, 19, 41, 0.9);
      --cover-text-accent: #bfdbfe;
      --cover-border-accent: rgba(96, 165, 250, 0.4);
      --cover-glow: rgba(59, 130, 246, 0.55);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2360a5fa' fill-opacity='0.12' stroke='%2360a5fa' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='32' cy='32' r='4'/%3E%3Cpath d='M32 16 C35 24 44 24 48 20 C44 28 52 32 48 36 C52 40 44 44 48 52 C40 48 35 48 32 56 C29 48 24 48 16 52 C20 44 12 40 16 36 C12 32 20 28 16 20 C24 24 29 24 32 16 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 10. Rose Velvet & Rose Gold */
    body.theme-rose,
    body.theme-rose-gold {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #381922 0%, #1e0b12 60%, #0a0306 100%);
      --primary-accent: #b76e79;
      --primary-gradient: linear-gradient(135deg, #e8b4b8 0%, #b76e79 50%, #85424d 100%);
      --btn-primary-bg: linear-gradient(135deg, #f3ccd0 0%, #b76e79 50%, #85424d 100%);
      --btn-primary-text: #2d1519;
      --btn-primary-glow: 0 8px 24px -3px rgba(183, 110, 121, 0.55);
      --btn-primary-border: rgba(255, 255, 255, 0.5);
      --btn-secondary-bg: rgba(183, 110, 121, 0.12);
      --btn-secondary-text: #85424d;
      --btn-secondary-border: rgba(183, 110, 121, 0.4);
      --btn-secondary-hover: rgba(183, 110, 121, 0.22);
      --card-bg: #fffcfc;
      --card-subtle: #fcf1f3;
      --card-text: #332023;
      --card-muted: #7d5b60;
      --card-border: rgba(183, 110, 121, 0.35);
      --card-glass-bg: rgba(255, 252, 252, 0.92);
      --card-glass-subtle: rgba(252, 241, 243, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #fae4e6;
      --cover-border-accent: rgba(232, 180, 184, 0.4);
      --cover-glow: rgba(183, 110, 121, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23b76e79' fill-opacity='0.12' stroke='%23b76e79' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 45 16 C42 25 51 29 46 34 C51 39 42 43 45 52 C37 46 34 46 30 54 C26 46 23 46 15 52 C18 43 9 39 14 34 C9 29 18 25 15 16 C18 22 26 22 30 14 Z'/%3E%3Ccircle cx='6' cy='6' r='2.5'/%3E%3Ccircle cx='54' cy='6' r='2.5'/%3E%3Ccircle cx='6' cy='54' r='2.5'/%3E%3Ccircle cx='54' cy='54' r='2.5'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 11. Sakura Romance */
    body.theme-cherry-blossom {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #361426 0%, #1d0914 60%, #080205 100%);
      --primary-accent: #ec4899;
      --primary-gradient: linear-gradient(135deg, #fbcfe8 0%, #ec4899 50%, #9d174d 100%);
      --btn-primary-bg: linear-gradient(135deg, #fce7f3 0%, #ec4899 50%, #be185d 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(236, 72, 153, 0.55);
      --btn-primary-border: rgba(251, 207, 232, 0.5);
      --btn-secondary-bg: rgba(236, 72, 153, 0.12);
      --btn-secondary-text: #ec4899;
      --btn-secondary-border: rgba(236, 72, 153, 0.4);
      --btn-secondary-hover: rgba(236, 72, 153, 0.22);
      --card-bg: #fffbfd;
      --card-subtle: #faedf4;
      --card-text: #331422;
      --card-muted: #82506b;
      --card-border: rgba(236, 72, 153, 0.35);
      --card-glass-bg: rgba(255, 251, 253, 0.92);
      --card-glass-subtle: rgba(250, 237, 244, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #fce7f3;
      --cover-border-accent: rgba(236, 72, 153, 0.4);
      --cover-glow: rgba(236, 72, 153, 0.5);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ec4899' fill-opacity='0.12' stroke='%23ec4899' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3Cpath d='M32 18 C35 25 43 25 46 20 C43 28 50 32 46 36 C50 40 43 44 46 51 C39 46 35 46 32 53 C29 46 25 46 18 51 C21 44 14 40 18 36 C14 32 21 28 18 20 C21 25 29 25 32 18 Z'/%3E%3Ccircle cx='8' cy='8' r='2'/%3E%3Ccircle cx='56' cy='8' r='2'/%3E%3Ccircle cx='8' cy='56' r='2'/%3E%3Ccircle cx='56' cy='56' r='2'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 12. Lavender Dream */
    body.theme-lavender,
    body.theme-lilac {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #2a113d 0%, #150820 60%, #060209 100%);
      --primary-accent: #a855f7;
      --primary-gradient: linear-gradient(135deg, #e9d5ff 0%, #a855f7 50%, #6b21a8 100%);
      --btn-primary-bg: linear-gradient(135deg, #f3e8ff 0%, #a855f7 50%, #7e22ce 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(168, 85, 247, 0.55);
      --btn-primary-border: rgba(233, 213, 255, 0.5);
      --btn-secondary-bg: rgba(168, 85, 247, 0.12);
      --btn-secondary-text: #a855f7;
      --btn-secondary-border: rgba(168, 85, 247, 0.4);
      --btn-secondary-hover: rgba(168, 85, 247, 0.22);
      --card-bg: #fefcff;
      --card-subtle: #f7eefa;
      --card-text: #2c1737;
      --card-muted: #755283;
      --card-border: rgba(168, 85, 247, 0.35);
      --card-glass-bg: rgba(254, 252, 255, 0.92);
      --card-glass-subtle: rgba(247, 238, 250, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #f3e8ff;
      --cover-border-accent: rgba(168, 85, 247, 0.4);
      --cover-glow: rgba(168, 85, 247, 0.5);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23a855f7' fill-opacity='0.12' stroke='%23a855f7' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 45 16 C42 25 51 29 46 34 C51 39 42 43 45 52 C37 46 34 46 30 54 C26 46 23 46 15 52 C18 43 9 39 14 34 C9 29 18 25 15 16 C18 22 26 22 30 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 13. Peach Sunset & Champagne */
    body.theme-peach-sunset,
    body.theme-champagne {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #3c1a0c 0%, #1e0c05 60%, #090301 100%);
      --primary-accent: #f97316;
      --primary-gradient: linear-gradient(135deg, #fed7aa 0%, #f97316 50%, #9a3412 100%);
      --btn-primary-bg: linear-gradient(135deg, #ffedd5 0%, #f97316 50%, #c2410c 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(249, 115, 22, 0.55);
      --btn-primary-border: rgba(254, 215, 170, 0.5);
      --btn-secondary-bg: rgba(249, 115, 22, 0.12);
      --btn-secondary-text: #f97316;
      --btn-secondary-border: rgba(249, 115, 22, 0.4);
      --btn-secondary-hover: rgba(249, 115, 22, 0.22);
      --card-bg: #fffdfa;
      --card-subtle: #fdf1e6;
      --card-text: #381d11;
      --card-muted: #84523a;
      --card-border: rgba(249, 115, 22, 0.35);
      --card-glass-bg: rgba(255, 253, 250, 0.92);
      --card-glass-subtle: rgba(253, 241, 230, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #fed7aa;
      --cover-border-accent: rgba(249, 115, 22, 0.4);
      --cover-glow: rgba(249, 115, 22, 0.5);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23f97316' fill-opacity='0.12' stroke='%23f97316' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 45 16 C42 25 51 29 46 34 C51 39 42 43 45 52 C37 46 34 46 30 54 C26 46 23 46 15 52 C18 43 9 39 14 34 C9 29 18 25 15 16 C18 22 26 22 30 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 14. Orchid Magenta & Burgundy */
    body.theme-sweet-magenta,
    body.theme-burgundy {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #370c36 0%, #1d051c 60%, #090108 100%);
      --primary-accent: #d946ef;
      --primary-gradient: linear-gradient(135deg, #f5d0fe 0%, #d946ef 50%, #86198f 100%);
      --btn-primary-bg: linear-gradient(135deg, #fae8ff 0%, #d946ef 50%, #a21caf 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(217, 70, 239, 0.55);
      --btn-primary-border: rgba(245, 208, 254, 0.5);
      --btn-secondary-bg: rgba(217, 70, 239, 0.12);
      --btn-secondary-text: #d946ef;
      --btn-secondary-border: rgba(217, 70, 239, 0.4);
      --btn-secondary-hover: rgba(217, 70, 239, 0.22);
      --card-bg: #fffcfd;
      --card-subtle: #faeefb;
      --card-text: #330f32;
      --card-muted: #7f3b7c;
      --card-border: rgba(217, 70, 239, 0.35);
      --card-glass-bg: rgba(255, 252, 253, 0.92);
      --card-glass-subtle: rgba(250, 238, 251, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #fae8ff;
      --cover-border-accent: rgba(217, 70, 239, 0.4);
      --cover-glow: rgba(217, 70, 239, 0.5);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23d946ef' fill-opacity='0.12' stroke='%23d946ef' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 45 16 C42 25 51 29 46 34 C51 39 42 43 45 52 C37 46 34 46 30 54 C26 46 23 46 15 52 C18 43 9 39 14 34 C9 29 18 25 15 16 C18 22 26 22 30 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 15. Deep Forest & Pine */
    body.theme-forest-mist {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #082819 0%, #04160d 60%, #010804 100%);
      --primary-accent: #4ade80;
      --primary-gradient: linear-gradient(135deg, #86efac 0%, #16a34a 50%, #14532d 100%);
      --btn-primary-bg: linear-gradient(135deg, #4ade80 0%, #16a34a 50%, #14532d 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(22, 163, 74, 0.6);
      --btn-primary-border: rgba(134, 239, 172, 0.5);
      --btn-secondary-bg: rgba(74, 222, 128, 0.15);
      --btn-secondary-text: #4ade80;
      --btn-secondary-border: rgba(74, 222, 128, 0.45);
      --btn-secondary-hover: rgba(74, 222, 128, 0.25);
      --card-bg: #081710;
      --card-subtle: #112b1e;
      --card-text: #f2fbf5;
      --card-muted: #86efac;
      --card-border: rgba(74, 222, 128, 0.38);
      --card-glass-bg: rgba(8, 23, 16, 0.88);
      --card-glass-subtle: rgba(17, 43, 30, 0.72);
      --input-glass-bg: rgba(8, 23, 16, 0.9);
      --cover-text-accent: #86efac;
      --cover-border-accent: rgba(74, 222, 128, 0.4);
      --cover-glow: rgba(22, 163, 74, 0.5);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%234ade80' fill-opacity='0.13' stroke='%234ade80' stroke-width='0.8' stroke-opacity='0.19'%3E%3Ccircle cx='32' cy='32' r='4'/%3E%3Cpath d='M32 14 C36 24 46 24 50 18 C46 28 56 32 50 37 C56 42 46 46 50 56 C40 50 36 50 32 60 C28 50 24 50 14 56 C18 46 8 42 14 37 C8 32 18 28 14 18 C18 24 28 24 32 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* ================= 🥈 SILVER EDITION (7 TEMA) ================= */

    /* 16. Silver Monochrome Luxury */
    body.theme-silver {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #1e2633 0%, #0f141d 60%, #05070a 100%);
      --primary-accent: #94a3b8;
      --primary-gradient: linear-gradient(135deg, #f8fafc 0%, #cbd5e1 50%, #64748b 100%);
      --btn-primary-bg: linear-gradient(135deg, #f1f5f9 0%, #cbd5e1 50%, #94a3b8 100%);
      --btn-primary-text: #0f172a;
      --btn-primary-glow: 0 8px 24px -3px rgba(148, 163, 184, 0.5);
      --btn-primary-border: rgba(255, 255, 255, 0.7);
      --btn-secondary-bg: rgba(148, 163, 184, 0.12);
      --btn-secondary-text: #475569;
      --btn-secondary-border: rgba(148, 163, 184, 0.4);
      --btn-secondary-hover: rgba(148, 163, 184, 0.22);
      --card-bg: #f8fafc;
      --card-subtle: #edf2f7;
      --card-text: #1e293b;
      --card-muted: #64748b;
      --card-border: rgba(148, 163, 184, 0.35);
      --card-glass-bg: rgba(248, 250, 252, 0.92);
      --card-glass-subtle: rgba(237, 242, 247, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #f1f5f9;
      --cover-border-accent: rgba(203, 213, 225, 0.5);
      --cover-glow: rgba(148, 163, 184, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2394a3b8' fill-opacity='0.12' stroke='%2394a3b8' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 45 16 C42 25 51 29 46 34 C51 39 42 43 45 52 C37 46 34 46 30 54 C26 46 23 46 15 52 C18 43 9 39 14 34 C9 29 18 25 15 16 C18 22 26 22 30 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 17. Pure Minimalist Ivory */
    body.theme-classic-ivory {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #2a251b 0%, #15120c 60%, #060504 100%);
      --primary-accent: #a3824c;
      --primary-gradient: linear-gradient(135deg, #eadfc9 0%, #b39050 50%, #70552b 100%);
      --btn-primary-bg: linear-gradient(135deg, #f2ebd9 0%, #c9a764 50%, #967439 100%);
      --btn-primary-text: #1f1d18;
      --btn-primary-glow: 0 8px 24px -3px rgba(179, 144, 80, 0.45);
      --btn-primary-border: rgba(255, 255, 255, 0.6);
      --btn-secondary-bg: rgba(150, 116, 57, 0.1);
      --btn-secondary-text: #70552b;
      --btn-secondary-border: rgba(150, 116, 57, 0.35);
      --btn-secondary-hover: rgba(150, 116, 57, 0.2);
      --card-bg: #ffffff;
      --card-subtle: #f7f4ec;
      --card-text: #1f1e1c;
      --card-muted: #5c5953;
      --card-border: rgba(163, 130, 76, 0.32);
      --card-glass-bg: rgba(255, 255, 255, 0.94);
      --card-glass-subtle: rgba(247, 244, 236, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.96);
      --cover-text-accent: #f8f4eb;
      --cover-border-accent: rgba(201, 167, 100, 0.4);
      --cover-glow: rgba(179, 144, 80, 0.4);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23a3824c' fill-opacity='0.11' stroke='%23a3824c' stroke-width='0.8' stroke-opacity='0.18'%3E%3Ccircle cx='32' cy='32' r='4'/%3E%3Cpath d='M32 16 C36 24 45 24 48 18 C45 27 54 31 50 36 C54 41 45 45 48 54 C40 48 36 48 32 56 C28 48 24 48 16 54 C19 45 10 41 14 36 C10 31 19 27 16 18 C19 24 28 24 32 16 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 18. Botanical Sage */
    body.theme-sage {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #182a1f 0%, #0c1710 60%, #040805 100%);
      --primary-accent: #587965;
      --primary-gradient: linear-gradient(135deg, #9ab5a3 0%, #587965 50%, #365040 100%);
      --btn-primary-bg: linear-gradient(135deg, #b8cebf 0%, #587965 50%, #365040 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(88, 121, 101, 0.55);
      --btn-primary-border: rgba(200, 225, 210, 0.5);
      --btn-secondary-bg: rgba(88, 121, 101, 0.12);
      --btn-secondary-text: #587965;
      --btn-secondary-border: rgba(88, 121, 101, 0.4);
      --btn-secondary-hover: rgba(88, 121, 101, 0.22);
      --card-bg: #fafcfa;
      --card-subtle: #eff5f1;
      --card-text: #212e26;
      --card-muted: #576d5f;
      --card-border: rgba(88, 121, 101, 0.32);
      --card-glass-bg: rgba(250, 252, 250, 0.92);
      --card-glass-subtle: rgba(239, 245, 241, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #dbeae0;
      --cover-border-accent: rgba(154, 181, 163, 0.4);
      --cover-glow: rgba(88, 121, 101, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23587965' fill-opacity='0.12' stroke='%23587965' stroke-width='0.75' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 45 16 C42 25 51 29 46 34 C51 39 42 43 45 52 C37 46 34 46 30 54 C26 46 23 46 15 52 C18 43 9 39 14 34 C9 29 18 25 15 16 C18 22 26 22 30 14 Z'/%3E%3Ccircle cx='6' cy='6' r='2.5'/%3E%3Ccircle cx='54' cy='6' r='2.5'/%3E%3Ccircle cx='6' cy='54' r='2.5'/%3E%3Ccircle cx='54' cy='54' r='2.5'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 19. Ocean Pearl Azure & Dusty Blue */
    body.theme-ocean-breeze,
    body.theme-dusty-blue {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #0c2b3d 0%, #051620 60%, #02070c 100%);
      --primary-accent: #0284c7;
      --primary-gradient: linear-gradient(135deg, #7dd3fc 0%, #0284c7 50%, #0369a1 100%);
      --btn-primary-bg: linear-gradient(135deg, #38bdf8 0%, #0284c7 50%, #0369a1 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(2, 132, 199, 0.55);
      --btn-primary-border: rgba(125, 211, 252, 0.5);
      --btn-secondary-bg: rgba(2, 132, 199, 0.1);
      --btn-secondary-text: #0284c7;
      --btn-secondary-border: rgba(2, 132, 199, 0.4);
      --btn-secondary-hover: rgba(2, 132, 199, 0.2);
      --card-bg: #f6fbfe;
      --card-subtle: #e3f3fe;
      --card-text: #102a3a;
      --card-muted: #446b85;
      --card-border: rgba(2, 132, 199, 0.32);
      --card-glass-bg: rgba(246, 251, 254, 0.92);
      --card-glass-subtle: rgba(227, 243, 254, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #bae6fd;
      --cover-border-accent: rgba(56, 189, 248, 0.4);
      --cover-glow: rgba(2, 132, 199, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%230284c7' fill-opacity='0.13' stroke='%230284c7' stroke-width='0.85' stroke-opacity='0.18'%3E%3Ccircle cx='32' cy='32' r='4'/%3E%3Cpath d='M32 16 C36 24 45 24 48 18 C45 27 54 31 50 36 C54 41 45 45 48 54 C40 48 36 48 32 56 C28 48 24 48 16 54 C19 45 10 41 14 36 C10 31 19 27 16 18 C19 24 28 24 32 16 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 20. Vintage Mocha Latte */
    body.theme-mocha-latte {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #2c1a10 0%, #170c06 60%, #070302 100%);
      --primary-accent: #8d5b3b;
      --primary-gradient: linear-gradient(135deg, #caa082 0%, #8d5b3b 50%, #59361e 100%);
      --btn-primary-bg: linear-gradient(135deg, #b08968 0%, #8d5b3b 50%, #59361e 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(141, 91, 59, 0.55);
      --btn-primary-border: rgba(202, 160, 130, 0.5);
      --btn-secondary-bg: rgba(141, 91, 59, 0.1);
      --btn-secondary-text: #8d5b3b;
      --btn-secondary-border: rgba(141, 91, 59, 0.4);
      --btn-secondary-hover: rgba(141, 91, 59, 0.2);
      --card-bg: #fcfaf7;
      --card-subtle: #f4ece2;
      --card-text: #2e1c12;
      --card-muted: #6b4e3f;
      --card-border: rgba(141, 91, 59, 0.32);
      --card-glass-bg: rgba(252, 250, 247, 0.92);
      --card-glass-subtle: rgba(244, 236, 226, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #e6ccb2;
      --cover-border-accent: rgba(176, 137, 104, 0.4);
      --cover-glow: rgba(141, 91, 59, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%238d5b3b' fill-opacity='0.12' stroke='%238d5b3b' stroke-width='0.8' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 46 16 C42 25 52 29 47 34 C52 39 42 43 46 52 C38 46 34 46 30 54 C26 46 22 46 14 52 C18 43 8 39 13 34 C8 29 18 25 14 16 C18 22 26 22 30 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 21. Rustic Terracotta */
    body.theme-terracotta {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #36150b 0%, #1b0904 60%, #080301 100%);
      --primary-accent: #c2593f;
      --primary-gradient: linear-gradient(135deg, #e78d77 0%, #c2593f 50%, #8c321c 100%);
      --btn-primary-bg: linear-gradient(135deg, #e07a5f 0%, #c2593f 50%, #8c321c 100%);
      --btn-primary-text: #ffffff;
      --btn-primary-glow: 0 8px 24px -3px rgba(194, 89, 63, 0.55);
      --btn-primary-border: rgba(231, 141, 119, 0.5);
      --btn-secondary-bg: rgba(194, 89, 63, 0.1);
      --btn-secondary-text: #c2593f;
      --btn-secondary-border: rgba(194, 89, 63, 0.4);
      --btn-secondary-hover: rgba(194, 89, 63, 0.2);
      --card-bg: #fdfaf7;
      --card-subtle: #f8ebe0;
      --card-text: #3a1e16;
      --card-muted: #7a5247;
      --card-border: rgba(194, 89, 63, 0.32);
      --card-glass-bg: rgba(253, 250, 247, 0.92);
      --card-glass-subtle: rgba(248, 235, 224, 0.8);
      --input-glass-bg: rgba(255, 255, 255, 0.95);
      --cover-text-accent: #fed7aa;
      --cover-border-accent: rgba(224, 122, 95, 0.4);
      --cover-glow: rgba(194, 89, 63, 0.45);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23c2593f' fill-opacity='0.13' stroke='%23c2593f' stroke-width='0.8' stroke-opacity='0.18'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3Cpath d='M30 14 C34 22 42 22 45 16 C42 25 51 29 46 34 C51 39 42 43 45 52 C37 46 34 46 30 54 C26 46 23 46 15 52 C18 43 9 39 14 34 C9 29 18 25 15 16 C18 22 26 22 30 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* 22. Monochrome Noir Haute Couture */
    body.theme-monochrome-luxe {
      --theme-outer-bg: radial-gradient(ellipse at 50% 20%, #232328 0%, #111114 60%, #050506 100%);
      --primary-accent: #f4f4f5;
      --primary-gradient: linear-gradient(135deg, #ffffff 0%, #e4e4e7 50%, #71717a 100%);
      --btn-primary-bg: linear-gradient(135deg, #ffffff 0%, #e4e4e7 50%, #a1a1aa 100%);
      --btn-primary-text: #09090b;
      --btn-primary-glow: 0 8px 24px -3px rgba(255, 255, 255, 0.35);
      --btn-primary-border: rgba(255, 255, 255, 0.7);
      --btn-secondary-bg: rgba(255, 255, 255, 0.1);
      --btn-secondary-text: #f4f4f5;
      --btn-secondary-border: rgba(255, 255, 255, 0.35);
      --btn-secondary-hover: rgba(255, 255, 255, 0.2);
      --card-bg: #121214;
      --card-subtle: #1e1e22;
      --card-text: #fafafa;
      --card-muted: #a1a1aa;
      --card-border: rgba(228, 228, 231, 0.32);
      --card-glass-bg: rgba(18, 18, 20, 0.9);
      --card-glass-subtle: rgba(30, 30, 34, 0.75);
      --input-glass-bg: rgba(18, 18, 20, 0.92);
      --cover-text-accent: #ffffff;
      --cover-border-accent: rgba(255, 255, 255, 0.4);
      --cover-glow: rgba(255, 255, 255, 0.4);
      --theme-bg-pattern: url("data:image/svg+xml,%3Csvg width='56' height='56' viewBox='0 0 56 56' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.15' stroke='%23ffffff' stroke-width='0.75' stroke-opacity='0.2'%3E%3Ccircle cx='28' cy='28' r='3.5'/%3E%3Cpath d='M28 14 C32 21 40 21 43 16 C40 24 49 27 45 32 C49 37 40 41 43 49 C35 43 32 43 28 50 C24 43 21 43 13 49 C16 41 7 37 11 32 C7 27 16 24 13 16 C16 21 24 21 28 14 Z'/%3E%3C/g%3E%3C/svg%3E");
    }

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

    /* Desktop Outer Frame Ambient Background */
    body {
      background: var(--theme-outer-bg, radial-gradient(circle at center, rgba(30, 24, 18, 0.8) 0%, rgba(10, 8, 7, 0.98) 100%));
      background-attachment: fixed;
      background-size: cover;
    }

    .invitation-theme-target {
      color: var(--card-text);
      transition: all 0.3s ease;
      position: relative;
    }

    /* Wedding-Invitation Luxury Glass Card */
    .card-luxury {
      border: 1px solid var(--card-border);
      background: var(--card-glass-bg, {{ $isDarkTheme ? 'rgba(15, 23, 42, 0.78)' : 'rgba(255, 255, 255, 0.88)' }});
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      box-shadow: 0 12px 35px -5px {{ $isDarkTheme ? 'rgba(0, 0, 0, 0.65)' : 'rgba(0, 0, 0, 0.08)' }},
                  inset 0 1px 0 rgba(255, 255, 255, {{ $isDarkTheme ? '0.1' : '0.8' }});
      border-radius: 1.5rem;
      position: relative;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .card-luxury:hover {
      box-shadow: 0 16px 40px -4px {{ $isDarkTheme ? 'rgba(0, 0, 0, 0.75)' : 'rgba(0, 0, 0, 0.12)' }},
                  inset 0 1px 0 rgba(255, 255, 255, {{ $isDarkTheme ? '0.15' : '0.95' }});
    }

    .card-luxury-subtle {
      border: 1px solid var(--card-border);
      background: var(--card-glass-subtle, {{ $isDarkTheme ? 'rgba(20, 29, 47, 0.65)' : 'rgba(255, 255, 255, 0.7)' }});
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 6px 20px -2px {{ $isDarkTheme ? 'rgba(0, 0, 0, 0.4)' : 'rgba(0, 0, 0, 0.05)' }};
      border-radius: 1.25rem;
      position: relative;
      transition: all 0.25s ease;
    }

    .ornament-divider {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      opacity: 0.85;
      margin: 0.75rem auto;
    }
    .ornament-divider::before,
    .ornament-divider::after {
      content: "";
      height: 1px;
      width: 32px;
      background: linear-gradient(to right, transparent, var(--primary-accent), transparent);
    }

    .input-luxury {
      width: 100%;
      background: {{ $isDarkTheme ? 'rgba(10, 15, 29, 0.7)' : 'rgba(255, 255, 255, 0.9)' }};
      border: 1px solid var(--card-border);
      border-radius: 0.875rem;
      padding: 0.7rem 0.95rem;
      font-size: 0.8125rem;
      color: var(--card-text);
      transition: all 0.2s ease;
      outline: none;
    }
    .input-luxury:focus {
      border-color: var(--primary-accent);
      box-shadow: 0 0 0 3px {{ $isDarkTheme ? 'rgba(212, 175, 55, 0.25)' : 'rgba(197, 157, 63, 0.2)' }};
      background: {{ $isDarkTheme ? 'rgba(15, 23, 42, 0.95)' : 'rgba(255, 255, 255, 0.98)' }};
    }

    .wish-bubble {
      border: 1px solid var(--card-border);
      background: {{ $isDarkTheme ? 'rgba(15, 23, 42, 0.7)' : 'rgba(255, 255, 255, 0.82)' }};
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-radius: 1.25rem;
      padding: 0.95rem 1.1rem;
      box-shadow: 0 4px 14px {{ $isDarkTheme ? 'rgba(0, 0, 0, 0.3)' : 'rgba(0, 0, 0, 0.04)' }};
      transition: all 0.25s ease;
    }
    .wish-avatar {
      width: 36px;
      height: 36px;
      border-radius: 9999px;
      background: var(--primary-gradient);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.875rem;
      flex-shrink: 0;
      box-shadow: 0 2px 8px -1px var(--btn-primary-glow);
    }

    .paper-texture {
      background-image: radial-gradient(rgba(0, 0, 0, 0.025) 1px, transparent 0);
      background-size: 14px 14px;
    }

    .envelope-open-anim {
      transform: translateY(-100%);
      opacity: 0;
      pointer-events: none;
      transition: all 0.95s cubic-bezier(0.77, 0, 0.175, 1);
    }

    /* Button Styling */
    .btn-theme-primary {
      background: var(--btn-primary-bg) !important;
      color: var(--btn-primary-text) !important;
      border: 1px solid var(--btn-primary-border);
      box-shadow: var(--btn-primary-glow), inset 0 1px 0 rgba(255, 255, 255, 0.35);
      font-weight: 600;
      letter-spacing: 0.04em;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }
    .btn-theme-primary:hover {
      filter: brightness(1.08);
      transform: translateY(-1.5px);
      box-shadow: var(--btn-primary-glow), 0 10px 25px -4px rgba(0, 0, 0, 0.45);
    }
    .btn-theme-primary:active {
      transform: translateY(0) scale(0.98);
    }

    .btn-theme-secondary {
      background: var(--btn-secondary-bg) !important;
      color: var(--btn-secondary-text) !important;
      border: 1px solid var(--btn-secondary-border);
      font-weight: 600;
      letter-spacing: 0.02em;
      transition: all 0.2s ease;
      cursor: pointer;
    }
    .btn-theme-secondary:hover {
      background: var(--btn-secondary-hover) !important;
      border-color: var(--primary-accent);
      transform: translateY(-1px);
    }

    .btn-theme-cover {
      background: var(--btn-primary-bg) !important;
      color: var(--btn-primary-text) !important;
      border: 1px solid var(--btn-primary-border);
      box-shadow: var(--btn-primary-glow), 0 14px 35px -5px rgba(0, 0, 0, 0.7);
      position: relative;
      overflow: hidden;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      animation: pulse-cover-glow 3s infinite;
      cursor: pointer;
    }
    .btn-theme-cover::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -60%;
      width: 40%;
      height: 200%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
      transform: rotate(25deg);
      animation: button-shimmer 3.8s infinite;
    }
    .btn-theme-cover:hover {
      filter: brightness(1.12);
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 0 38px 3px var(--cover-glow), var(--btn-primary-glow);
    }

    @keyframes button-shimmer {
      0% { left: -60%; }
      30%, 100% { left: 140%; }
    }
    @keyframes pulse-cover-glow {
      0%, 100% { box-shadow: var(--btn-primary-glow), 0 10px 25px -4px rgba(0, 0, 0, 0.6); }
      50% { box-shadow: 0 0 32px 4px var(--cover-glow), 0 10px 25px -4px rgba(0, 0, 0, 0.6); }
    }

    /* Wedding-Invitation Floating Vinyl Disc Player */
    .vinyl-disc {
      width: 44px;
      height: 44px;
      border-radius: 9999px;
      background: radial-gradient(circle, #2a2a2a 20%, #111111 22%, #222222 40%, #0d0d0d 42%, #282828 60%, #111 62%, #181818 100%);
      border: 2px solid rgba(255, 215, 0, 0.4);
      box-shadow: 0 4px 18px rgba(0,0,0,0.6), 0 0 12px var(--cover-glow);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .vinyl-disc::before {
      content: "";
      width: 14px;
      height: 14px;
      border-radius: 9999px;
      background: var(--primary-gradient);
      box-shadow: inset 0 0 3px rgba(0,0,0,0.8);
    }
    .vinyl-disc.is-spinning {
      animation: spin-vinyl 4s linear infinite;
      border-color: var(--primary-accent);
      box-shadow: 0 0 20px var(--cover-glow);
    }
    @keyframes spin-vinyl {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    /* Love Story Timeline Connector */
    .timeline-line {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 19px;
      width: 2px;
      background: linear-gradient(to bottom, transparent, var(--primary-accent), transparent);
    }

    /* Desktop Corner Floral Ornaments */
    .corner-flourish {
      position: fixed;
      pointer-events: none;
      z-index: 10;
      opacity: 0.35;
      width: 140px;
      height: 140px;
      filter: drop-shadow(0 0 8px var(--cover-glow));
    }
  </style>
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
          <div class="w-20 h-20 rounded-full border border-amber-500/30 flex items-center justify-center shadow-lg bg-white/20 backdrop-blur-md">
            <span class="text-2xl font-serif font-bold tracking-tighter" style="color: var(--primary-accent);">
              {{ mb_substr($setting->groom_nickname, 0, 1) }}&amp;{{ mb_substr($setting->bride_nickname, 0, 1) }}
            </span>
          </div>
        </div>

        <p class="text-[11px] uppercase tracking-[0.35em] font-display opacity-80 mb-1">Walimatul 'Ursy</p>
        
        <h1 class="text-4xl sm:text-5xl font-script my-2" style="color: var(--primary-accent); text-shadow: 0 2px 12px var(--cover-glow);">
          <span>{{ $setting->groom_nickname }}</span> &amp; <span>{{ $setting->bride_nickname }}</span>
        </h1>

        <div class="text-[11px] tracking-widest uppercase py-2 px-6 card-luxury-subtle font-display my-3 inline-block">
          <span>{{ \Carbon\Carbon::parse($setting->wedding_date)->translatedFormat('l, d F Y') }}</span>
        </div>

        <!-- Live Countdown Timer -->
        <div class="mt-6 grid grid-cols-4 gap-2 w-full max-w-[320px]">
          <div class="p-3 rounded-2xl border border-stone-400/20 bg-black/10 backdrop-blur text-center shadow-sm">
            <span id="timer-hari" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider opacity-70">Hari</span>
          </div>
          <div class="p-3 rounded-2xl border border-stone-400/20 bg-black/10 backdrop-blur text-center shadow-sm">
            <span id="timer-jam" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider opacity-70">Jam</span>
          </div>
          <div class="p-3 rounded-2xl border border-stone-400/20 bg-black/10 backdrop-blur text-center shadow-sm">
            <span id="timer-menit" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider opacity-70">Menit</span>
          </div>
          <div class="p-3 rounded-2xl border border-stone-400/20 bg-black/10 backdrop-blur text-center shadow-sm">
            <span id="timer-detik" class="block text-xl font-serif font-bold" style="color: var(--primary-accent);">00</span>
            <span class="text-[9px] uppercase tracking-wider opacity-70">Detik</span>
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
            <span class="text-[10px] px-3 py-0.5 rounded-full font-semibold border border-current bg-amber-500/10" style="color: var(--primary-accent);">Sakral</span>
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
            <span class="text-[10px] px-3 py-0.5 rounded-full font-semibold border border-current bg-amber-500/10" style="color: var(--primary-accent);">Perayaan</span>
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
          <div class="w-10 h-10 mx-auto rounded-full bg-stone-500/10 flex items-center justify-center text-lg shadow-inner" style="color: var(--primary-accent);">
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
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full bg-stone-900 border-2 border-amber-400 flex items-center justify-center text-xs shadow">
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
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full bg-stone-900 border-2 border-amber-400 flex items-center justify-center text-xs shadow">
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
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full bg-stone-900 border-2 border-amber-400 flex items-center justify-center text-xs shadow">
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
            <div class="absolute -left-[39px] top-4 w-7 h-7 rounded-full bg-stone-900 border-2 border-amber-400 flex items-center justify-center text-xs shadow">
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
              <div class="p-3.5 rounded-xl bg-black/10 border border-stone-400/20 backdrop-blur">
                <span class="text-[9px] uppercase tracking-wider block opacity-70 mb-0.5">Nomor Rekening / No. E-Wallet:</span>
                <span class="font-mono text-lg font-bold tracking-wider block select-all">{{ $bNorek }}</span>
              </div>
              <div class="flex justify-between items-center pt-0.5">
                <div>
                  <span class="text-[9px] uppercase tracking-wider block opacity-70">Atas Nama:</span>
                  <span class="text-xs font-semibold">{{ $bHolder }}</span>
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
            <div class="p-5 card-luxury space-y-3.5 relative overflow-hidden" style="border-color: rgba(245, 158, 11, 0.35);">
              <div class="flex justify-between items-center text-xs">
                <div class="flex items-center gap-2">
                  <span class="text-base">🎁</span>
                  <span class="font-bold tracking-widest text-sm" style="color: var(--primary-accent);">Kirim Kado Fisik</span>
                </div>
                <span class="text-[10px] px-2.5 py-0.5 rounded-full font-mono font-medium border border-amber-500/40 bg-amber-500/10 text-amber-300">ALAMAT PENGIRIMAN</span>
              </div>

              <!-- Box Informasi Alamat Lengkap -->
              <div class="p-3.5 rounded-xl bg-black/10 border border-stone-400/20 backdrop-blur space-y-2">
                <div class="flex justify-between items-start gap-2 border-b border-stone-400/15 pb-2">
                  <div>
                    <span class="text-[9px] uppercase tracking-wider block opacity-70">Penerima:</span>
                    <span class="text-xs font-bold" style="color: var(--primary-accent);">{{ $recName }}</span>
                  </div>
                  @if(!empty($recPhone))
                  <div class="text-right">
                    <span class="text-[9px] uppercase tracking-wider block opacity-70">No. Telepon / WA:</span>
                    <span class="font-mono text-xs font-semibold">{{ $recPhone }}</span>
                  </div>
                  @endif
                </div>

                <div>
                  <span class="text-[9px] uppercase tracking-wider block opacity-70 mb-0.5">Alamat Tujuan:</span>
                  <p class="text-xs leading-relaxed opacity-95 select-all font-sans">{{ $recAddress }}</p>
                </div>

                @if(!empty($recNotes))
                <div class="pt-1 border-t border-stone-400/15 text-[10px] opacity-75 flex items-start gap-1">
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
        <div class="w-12 h-12 mx-auto rounded-full border border-amber-500/30 flex items-center justify-center text-xl shadow-inner bg-white/10 backdrop-blur">
          🕊️
        </div>
        <div class="text-3xl font-script" style="color: var(--primary-accent);">
          <span>{{ $setting->groom_nickname }}</span> &amp; <span>{{ $setting->bride_nickname }}</span>
        </div>
        <p class="text-[11px] opacity-80 max-w-[320px] mx-auto leading-relaxed">
          Merupakan suatu kehormatan dan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
        </p>
        
        <div class="pt-4 flex items-center justify-center gap-4 text-[10px] opacity-50 font-sans">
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
