<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category_badge',
        'description',
        'original_price',
        'promo_price',
        'active_period_months',
        'is_popular',
        'order_position',
        'is_active',
        'features',
        'whatsapp_message_template',
    ];

    protected $casts = [
        'features' => 'array',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
        'active_period_months' => 'integer',
        'order_position' => 'integer',
        'original_price' => 'float',
        'promo_price' => 'float',
    ];

    /**
     * Get Formatted Original Price (e.g. Rp 199.000).
     */
    public function getFormattedOriginalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }

    /**
     * Get Formatted Promo Price (e.g. Rp 99.000).
     */
    public function getFormattedPromoPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->promo_price, 0, ',', '.');
    }

    /**
     * Generate WhatsApp Order URL.
     */
    public function getWhatsAppUrl(?string $phone = null): string
    {
        $adminPhone = preg_replace('/[^0-9]/', '', $phone ?: '6281234567890');
        $message = !empty($this->whatsapp_message_template)
            ? $this->whatsapp_message_template
            : "Halo Admin, saya tertarik untuk memesan *{$this->name}* ({$this->formatted_promo_price}). Mohon info langkah pemesanannya ya!";
        
        return "https://wa.me/{$adminPhone}?text=" . urlencode($message);
    }

    /**
     * Seed or return active packages.
     */
    public static function getActivePackages()
    {
        $packages = self::where('is_active', true)->orderBy('order_position')->get();
        if ($packages->count() > 0) {
            return $packages;
        }

        return self::seedDefaultPackages();
    }

    /**
     * Seed initial default pricing packages into database.
     */
    public static function seedDefaultPackages()
    {
        $defaults = [
            [
                'code' => 'silver',
                'name' => 'Silver Edition',
                'category_badge' => 'Paket Hemat',
                'description' => 'Pilihan praktis & terjangkau untuk syukuran akad atau intimate wedding sederhana.',
                'original_price' => 199000,
                'promo_price' => 99000,
                'active_period_months' => 1,
                'is_popular' => false,
                'order_position' => 1,
                'is_active' => true,
                'features' => [
                    ['text' => 'Masa Aktif 1 Bulan', 'included' => true],
                    ['text' => 'Pilihan 3 Tema Standar', 'included' => true],
                    ['text' => 'Profil Mempelai & Waktu Acara', 'included' => true],
                    ['text' => 'Galeri Foto (Maks. 5 Foto)', 'included' => true],
                    ['text' => '1 Rekening Amplop Digital', 'included' => true],
                    ['text' => 'RSVP & Kolom Ucapan Doa', 'included' => true],
                    ['text' => 'Navigasi Google Maps & Countdown', 'included' => true],
                    ['text' => 'Generator Link Tamu WhatsApp', 'included' => true],
                    ['text' => 'Musik Latar YouTube', 'included' => false],
                    ['text' => 'Multi-Rekening & Kirim Kado Fisik', 'included' => false],
                ],
                'whatsapp_message_template' => "Halo Admin, saya tertarik untuk pesan *Paket Silver (Rp 99.000)*. Bisa dibantu prosesnya?",
            ],
            [
                'code' => 'gold',
                'name' => 'Gold Royal Edition',
                'category_badge' => 'Paling Populer ⭐ Best Seller',
                'description' => 'Pilihan terfavorit dengan seluruh fitur eksklusif untuk resepsi pernikahan berkesan.',
                'original_price' => 299000,
                'promo_price' => 149000,
                'active_period_months' => 3,
                'is_popular' => true,
                'order_position' => 2,
                'is_active' => true,
                'features' => [
                    ['text' => 'Masa Aktif 3 Bulan Penuh', 'included' => true],
                    ['text' => 'Bebas Pilih Semua 17 Katalog Tema Sultan', 'included' => true],
                    ['text' => 'Alunan Musik Latar dari YouTube & MP3', 'included' => true],
                    ['text' => 'Amplop Digital Multi-Rekening (BCA, Mandiri, QRIS, dll)', 'included' => true],
                    ['text' => 'Card Kirim Kado Fisik (Alamat & No. HP Mempelai)', 'included' => true],
                    ['text' => 'Generator Link Tamu WhatsApp Single & Batch CSV', 'included' => true],
                    ['text' => 'Galeri Prewedding Lightbox (Hingga 15 Foto)', 'included' => true],
                    ['text' => '8 Efek Animasi Melayang (Kelopak Sakura, Stardust, dll)', 'included' => true],
                    ['text' => 'Love Story Timeline & Kutipan Ayat Suci', 'included' => true],
                    ['text' => 'Revisi Bebas Hingga 3x', 'included' => true],
                ],
                'whatsapp_message_template' => "Halo Admin, saya mau pesan *Paket Gold Royal (Rp 149.000)* yang paling populer. Mohon info langkah selanjutnya ya!",
            ],
            [
                'code' => 'platinum',
                'name' => 'Platinum Sultan VIP',
                'category_badge' => 'Paket Sultan VIP',
                'description' => 'Layanan VIP Terima Beres 100% tanpa ribet, masa aktif 1 tahun penuh, dan unlimited foto.',
                'original_price' => 499000,
                'promo_price' => 249000,
                'active_period_months' => 12,
                'is_popular' => false,
                'order_position' => 3,
                'is_active' => true,
                'features' => [
                    ['text' => 'Masa Aktif 12 Bulan (1 Tahun Penuh)', 'included' => true],
                    ['text' => 'Semua Fitur Lengkap Paket Gold', 'included' => true],
                    ['text' => 'Input Data 100% Dibantu Admin (Terima Beres)', 'included' => true],
                    ['text' => 'Unlimited Foto Prewedding & Video Embed', 'included' => true],
                    ['text' => 'Bebas Custom Wallpaper Background Gambar Sendiri', 'included' => true],
                    ['text' => 'Custom Nama Slug URL Eksklusif', 'included' => true],
                    ['text' => 'Revisi Bebas Tanpa Batas Sampai Hari H', 'included' => true],
                    ['text' => 'Prioritas Fast Response WhatsApp 24/7', 'included' => true],
                ],
                'whatsapp_message_template' => "Halo Admin, saya mau ambil *Paket Platinum Sultan VIP (Rp 249.000)* terima beres. Mohon dibantu ya!",
            ]
        ];

        foreach ($defaults as $pkg) {
            self::updateOrCreate(['code' => $pkg['code']], $pkg);
        }

        return self::orderBy('order_position')->get();
    }
}
