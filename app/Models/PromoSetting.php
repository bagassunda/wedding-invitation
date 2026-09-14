<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsapp_number',
        'whatsapp_order_template',
        'promo_banner_text',
        'hero_headline',
        'hero_subtitle',
        'features_showcase',
        'testimonials',
        'faqs',
    ];

    protected $casts = [
        'features_showcase' => 'array',
        'testimonials' => 'array',
        'faqs' => 'array',
    ];

    /**
     * Get or create singleton promo settings.
     */
    public static function getSettings(): self
    {
        $setting = self::first();
        if ($setting) {
            return $setting;
        }

        return self::create([
            'whatsapp_number' => '6281234567890',
            'promo_banner_text' => 'PROMO SPESIAL BULAN INI — DISKON HINGGA 50%',
            'hero_headline' => 'Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim',
            'hero_subtitle' => 'Bagikan momen sakral pernikahan Anda dengan website undangan modern. Dilengkapi musik YouTube, 17 pilihan tema eksklusif, amplop digital multi-rekening, kirim kado fisik, dan generator link WhatsApp otomatis tanpa batas tamu.',
            'features_showcase' => [
                [
                    'icon' => 'fa-brands fa-youtube',
                    'icon_color' => 'text-red-400',
                    'bg_color' => 'bg-red-500/10 border-red-500/30',
                    'title' => 'Musik YouTube & MP3',
                    'desc' => 'Bebas pilih lagu favorit langsung dari link YouTube atau upload MP3. Musik otomatis berputar saat amplop dibuka tanpa kehalang proteksi browser.',
                ],
                [
                    'icon' => 'fa-solid fa-palette',
                    'icon_color' => 'text-amber-400',
                    'bg_color' => 'bg-amber-500/10 border-amber-500/30',
                    'title' => '17 Katalog Tema Mewah',
                    'desc' => 'Tersedia beragam tema sultan berkelas: Royal Gold, Midnight Starlight, Emerald, Ruby Velvet, hingga nuansa pastel romantis Sakura & Rose.',
                ],
                [
                    'icon' => 'fa-solid fa-wallet',
                    'icon_color' => 'text-emerald-400',
                    'bg_color' => 'bg-emerald-500/10 border-emerald-500/30',
                    'title' => 'Multi-Rekening & Kado Fisik',
                    'desc' => 'Tampilkan rekening BCA, Mandiri, BRI, QRIS, e-wallet dengan tombol salin 1-klik, serta alamat lengkap untuk pengiriman kado fisik mempelai.',
                ],
                [
                    'icon' => 'fa-brands fa-whatsapp',
                    'icon_color' => 'text-green-400',
                    'bg_color' => 'bg-green-500/10 border-green-500/30',
                    'title' => 'Generator Link WhatsApp',
                    'desc' => 'Generator otomatis untuk membuat link khusus per nama tamu secara satuan maupun batch (impor CSV). Kirim pesan WhatsApp personal 1-klik!',
                ],
                [
                    'icon' => 'fa-solid fa-envelope-open-text',
                    'icon_color' => 'text-purple-400',
                    'bg_color' => 'bg-purple-500/10 border-purple-500/30',
                    'title' => 'RSVP & Ucapan Real-Time',
                    'desc' => 'Konfirmasi kehadiran tamu (Hadir / Tidak Hadir) beserta jumlah pax dan ucapan doa yang langsung tampil secara live di guestbook.',
                ],
                [
                    'icon' => 'fa-solid fa-images',
                    'icon_color' => 'text-sky-400',
                    'bg_color' => 'bg-sky-500/10 border-sky-500/30',
                    'title' => 'Galeri Foto Lightbox',
                    'desc' => 'Pamerkan foto prewedding terbaik dengan slider lightbox interaktif yang mendukung gesture geser (swipe) di layar HP dan love story timeline.',
                ],
                [
                    'icon' => 'fa-solid fa-location-dot',
                    'icon_color' => 'text-orange-400',
                    'bg_color' => 'bg-orange-500/10 border-orange-500/30',
                    'title' => 'Petunjuk Maps & Kalender',
                    'desc' => 'Integrasi rute Google Maps akurat ke gedung/lokasi acara, hitung mundur hari H, dan tombol simpan ke Google/Apple Calendar (.ics).',
                ],
                [
                    'icon' => 'fa-solid fa-wand-magic-sparkles',
                    'icon_color' => 'text-pink-400',
                    'bg_color' => 'bg-pink-500/10 border-pink-500/30',
                    'title' => '8 Efek Partikel Animasi',
                    'desc' => 'Sentuhan estetis dengan animasi kelopak bunga mawar berjatuhan, debu emas (stardust), kunang-kunang malam, salju, dan confetti.',
                ],
            ],
            'testimonials' => [
                [
                    'initials' => 'RD',
                    'names' => 'Rizky & Dinda',
                    'location' => 'Bandung • Paket Gold',
                    'message' => 'Bagus banget undangannya! Teman-teman pada muji tema Royal Gold-nya mewah banget. Musik YouTube-nya juga langsung jalan lancar waktu dibuka. Worth it banget!',
                    'rating' => 5,
                ],
                [
                    'initials' => 'FA',
                    'names' => 'Fajar & Anisa',
                    'location' => 'Jakarta • Paket Gold',
                    'message' => 'Fitur generator link WhatsApp batch bener-bener penyelamat! Kirim ke 300+ tamu kantor cuma hitungan menit langsung ada nama masing-masing di undangan. Sangat recommended!',
                    'rating' => 5,
                ],
                [
                    'initials' => 'DM',
                    'names' => 'Dimas & Maya',
                    'location' => 'Surabaya • Paket Platinum',
                    'message' => 'Ambil Paket Platinum terima beres, adminnya ramah dan fast response banget. Revisi cepat selesai dan ada kartu buat kirim kado fisik juga. Sukses terus!',
                    'rating' => 5,
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Berapa lama proses pembuatan undangan digital?',
                    'answer' => 'Proses pengerjaan kilat hanya 1x24 jam setelah data lengkap (nama mempelai, tanggal/lokasi acara, foto, dan lagu) kami terima.',
                ],
                [
                    'question' => 'Apakah bisa memakai lagu pilihan sendiri dari YouTube?',
                    'answer' => 'Bisa banget! Anda cukup memberikan link video YouTube apapun yang diinginkan, dan sistem kami akan memutarnya secara otomatis saat tamu membuka surat undangan. Anda juga bisa mengunggah file MP3 sendiri.',
                ],
                [
                    'question' => 'Apakah ada batasan jumlah tamu yang bisa dikirimkan link?',
                    'answer' => 'Tidak ada batasan (Unlimited)! Anda bebas menyebarkan link undangan ke ratusan hingga ribuan tamu sekaligus tanpa dikenakan biaya tambahan per tamu.',
                ],
                [
                    'question' => 'Apakah bisa revisi jika ada perubahan jadwal atau lokasi?',
                    'answer' => 'Bisa! Kami memberikan fasilitas revisi (bebas revisi pada Paket Platinum dan hingga 3x pada Paket Gold) untuk memastikan seluruh detail pernikahan Anda sempurna.',
                ],
                [
                    'question' => 'Apa yang terjadi jika masa aktif undangan (3 bulan) telah habis?',
                    'answer' => 'Setelah masa aktif habis, link undangan akan dialihkan ke halaman penutupan elegan yang menyampaikan terima kasih atas doa restu tamu. Data tamu dan ucapan Anda tetap tersimpan rapi. Anda juga bisa memperpanjang masa aktif kapan saja.',
                ],
            ],
            'whatsapp_order_template' => self::getDefaultOrderTemplate(),
        ]);
    }

    /**
     * Get active WhatsApp order form template or return default.
     */
    public function getOrderTemplate(): string
    {
        return !empty($this->whatsapp_order_template) ? $this->whatsapp_order_template : self::getDefaultOrderTemplate();
    }

    /**
     * Default WhatsApp Order Onboarding Template matching all Admin input fields.
     */
    public static function getDefaultOrderTemplate(): string
    {
        return "✨ *FORMULIR PEMESANAN UNDANGAN PERNIKAHAN DIGITAL* ✨\n"
            . "Halo Admin The Wedding Invitation, saya ingin memesan undangan pernikahan digital dengan detail berikut:\n\n"
            . "📋 *1. DATA PEMESAN & PILIHAN PAKET:*\n"
            . "• Nama Pemesan: \n"
            . "• No. WhatsApp: \n"
            . "• Pilihan Paket: [ Silver / Gold Royal / Platinum VIP ]\n"
            . "• Pilihan Tema: [ misal: Obsidian Gold / Royal Gold / Emerald / Sakura / dll ]\n"
            . "• Custom Link Slug yang Diinginkan: (contoh: rizky-dinda)\n\n"
            . "🤵 *2. DATA MEMPELAI PRIA:*\n"
            . "• Nama Lengkap & Gelar: \n"
            . "• Nama Panggilan: \n"
            . "• Putra ke-: (contoh: Putra pertama dari)\n"
            . "• Nama Orang Tua (Ayah & Ibu): \n\n"
            . "👰 *3. DATA MEMPELAI WANITA:*\n"
            . "• Nama Lengkap & Gelar: \n"
            . "• Nama Panggilan: \n"
            . "• Putri ke-: (contoh: Putri kedua dari)\n"
            . "• Nama Orang Tua (Ayah & Ibu): \n\n"
            . "💍 *4. DETAIL AKAD NIKAH:*\n"
            . "• Hari & Tanggal: \n"
            . "• Waktu / Pukul: (contoh: 08:00 - 10:00 WIB)\n"
            . "• Tempat / Nama Gedung / Masjid: \n"
            . "• Alamat Lengkap: \n\n"
            . "🎉 *5. DETAIL RESEPSI PERNIKAHAN:*\n"
            . "• Hari & Tanggal: \n"
            . "• Waktu / Pukul: (contoh: 11:00 - 14:00 WIB)\n"
            . "• Tempat / Gedung: \n"
            . "• Alamat Lengkap: \n"
            . "• Link Google Maps Lokasi: \n\n"
            . "🎵 *6. MUSIK & FOTO:*\n"
            . "• Judul Lagu / Link Video YouTube Musik Latar: \n"
            . "• Link Google Drive Foto (Foto Sampul & Galeri): \n\n"
            . "💳 *7. REKENING AMPLOP DIGITAL & KADO (Opsional):*\n"
            . "• Bank 1: [ Nama Bank - No. Rekening - Atas Nama ]\n"
            . "• Bank 2: [ Nama Bank - No. Rekening - Atas Nama ]\n"
            . "• Alamat Lengkap Pengiriman Kado Fisik & No HP Penerima: \n\n"
            . "💌 *8. AYAT / QUOTE PILIHAN:*\n"
            . "• Kutipan (contoh: QS. Ar-Rum: 21 atau custom quote): \n\n"
            . "--------------------------------------------------\n"
            . "Mohon bantu proses undangan kami ya kak, terima kasih! 🙏✨";
    }
}
