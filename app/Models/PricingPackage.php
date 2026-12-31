<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPackage extends Model
{
    use HasFactory;

    public const REVISION_POLICY = 'Revisi bebas hingga 3x';

    public const REVISION_ANSWER = self::REVISION_POLICY.' untuk semua paket. Hubungi kami jika jadwal atau lokasi berubah.';

    protected $fillable = [
        'code',
        'name',
        'original_price',
        'promo_price',
        'active_period_months',
        'is_popular',
        'order_position',
        'is_active',
        'theme_tiers',
        'whatsapp_message_template',
    ];

    protected $casts = [
        'theme_tiers' => 'array',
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
        return 'Rp '.number_format($this->original_price, 0, ',', '.');
    }

    /**
     * Get Formatted Promo Price (e.g. Rp 99.000).
     */
    public function getFormattedPromoPriceAttribute(): string
    {
        return 'Rp '.number_format($this->promo_price, 0, ',', '.');
    }

    /**
     * Generate WhatsApp Order URL.
     */
    public function getWhatsAppUrl(?string $phone = null, ?string $theme = null): string
    {
        $adminPhone = preg_replace('/[^0-9]/', '', $phone ?: '6281234567890');
        $message = ! empty($this->whatsapp_message_template)
            ? $this->whatsapp_message_template
            : "Halo Admin, saya tertarik untuk memesan *{$this->name}* ({$this->formatted_promo_price}). Mohon info langkah pemesanannya ya!";

        return "https://wa.me/{$adminPhone}?text=".urlencode($this->renderTemplate($message, $theme));
    }

    /** @return list<string> */
    public function themeNames(): array
    {
        $tiers = $this->theme_tiers ?? [];
        $themes = array_filter(EventSetting::themeCatalog(), static fn (array $theme): bool => in_array($theme['tier'], $tiers, true));

        return array_column($themes, 'name');
    }

    public function themeSummary(): string
    {
        $labels = array_map('ucfirst', $this->theme_tiers ?? []);

        return count($this->themeNames()).' tema · '.implode(' + ', $labels);
    }

    public function renderTemplate(string $template, ?string $theme = null): string
    {
        $values = $this->templateValues();
        if ($theme !== null) {
            $values['{tema}'] = $theme;
            foreach (['{tema}' => 'Tema', '{nama}' => 'Paket', '{harga}' => 'Harga'] as $token => $label) {
                if (! str_contains($template, $token)) {
                    $template .= "\n".$label.': '.$token;
                }
            }
        }

        return strtr($template, $values);
    }

    /** @return array<string, string> */
    public function templateValues(): array
    {
        return [
            '{nama}' => $this->name,
            '{harga}' => $this->formatted_promo_price,
            '{bulan}' => (string) $this->active_period_months,
            '{tema}' => implode(' / ', $this->themeNames()) ?: 'Sesuai kesepakatan',
        ];
    }

    /** @return Collection<string, self> */
    public static function collectionPrices(): Collection
    {
        return self::getActivePackages()
            ->filter(static fn (self $package): bool => count($package->theme_tiers ?? []) === 1)
            ->keyBy(static fn (self $package): string => $package->theme_tiers[0]);
    }

    /** @return Collection<int, self> */
    public static function getActivePackages(): Collection
    {
        return self::where('is_active', true)->orderBy('order_position')->orderBy('id')->get();
    }

    /** @return Collection<int, self> */
    public static function seedDefaultPackages(): Collection
    {
        $defaults = [
            [
                'code' => 'bronze',
                'theme_tiers' => ['bronze'],
                'name' => 'Paket Bronze',
                'original_price' => 199000,
                'promo_price' => 99000,
                'active_period_months' => 3,
                'is_popular' => false,
                'order_position' => 1,
                'is_active' => true,
                'whatsapp_message_template' => 'Halo Admin, saya ingin memesan *{nama} ({harga})*. Mohon info langkah selanjutnya.',
            ],
            [
                'code' => 'silver',
                'theme_tiers' => ['silver'],
                'name' => 'Paket Silver',
                'original_price' => 299000,
                'promo_price' => 149000,
                'active_period_months' => 3,
                'is_popular' => true,
                'order_position' => 2,
                'is_active' => true,
                'whatsapp_message_template' => 'Halo Admin, saya ingin memesan *{nama} ({harga})*. Mohon info langkah selanjutnya.',
            ],
            [
                'code' => 'gold',
                'theme_tiers' => ['gold'],
                'name' => 'Paket Gold',
                'original_price' => 499000,
                'promo_price' => 249000,
                'active_period_months' => 3,
                'is_popular' => false,
                'order_position' => 3,
                'is_active' => true,
                'whatsapp_message_template' => 'Halo Admin, saya ingin memesan *{nama} ({harga})*. Mohon info langkah selanjutnya.',
            ],
        ];

        foreach ($defaults as $pkg) {
            self::firstOrCreate(['code' => $pkg['code']], $pkg);
        }

        return self::orderBy('order_position')->get();
    }
}
