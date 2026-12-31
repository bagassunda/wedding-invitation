<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'client_code',
        'client_name',
        'order_details',
        'order_total',
        'activation_override',
        'is_active',
        'groom_name',
        'groom_nickname',
        'groom_child_order',
        'groom_parents',
        'bride_name',
        'bride_nickname',
        'bride_child_order',
        'bride_parents',
        'wedding_date',
        'quote',
        'quote_source',
        'akad_title',
        'akad_date',
        'akad_time',
        'akad_location',
        'akad_address',
        'reception_title',
        'reception_date',
        'reception_time',
        'reception_location',
        'reception_address',
        'maps_url',
        'akad_maps_url',
        'reception_maps_url',
        'bank_name',
        'bank_account',
        'bank_holder',
        'secondary_bank_name',
        'secondary_bank_account',
        'secondary_bank_holder',
        'bank_accounts',
        'gift_recipient_name',
        'gift_recipient_phone',
        'gift_recipient_address',
        'gift_notes',
        'auto_delete_mode',
        'active_period_months',
        'expires_at',
        'theme',
        'background_type',
        'custom_bg_url',
        'custom_bg_style',
        'custom_bg_opacity',
        'animation_effect',
        'particle_density',
        'cover_photo_url',
        'cover_overlay',
        'music_url',
        'gallery_photos',
    ];

    protected $hidden = ['order_details'];

    protected $casts = [
        'order_details' => 'array',
        'gallery_photos' => 'array',
        'bank_accounts' => 'array',
        'particle_density' => 'integer',
        'cover_overlay' => 'integer',
        'custom_bg_opacity' => 'integer',
        'active_period_months' => 'integer',
        'expires_at' => 'date',
        'is_active' => 'boolean',
        'activation_override' => 'boolean',
        'order_total' => 'integer',
    ];

    /**
     * Model Booted Events.
     */
    protected static function booted()
    {
        // Cascade delete associated guests & wishes when event is deleted
        static::deleting(function ($event) {
            $event->guests()->delete();
            $event->wishes()->delete();
        });

        // Auto-calculate expires_at on saving if not explicitly set
        static::saving(function (self $event): void {
            if ($event->exists && $event->isDirty('theme') && ! $event->payments()->exists()) {
                $catalog = self::themeCatalog();
                $previous = self::normalizeTheme($event->getOriginal('theme'));
                if ($catalog[$previous]['tier'] !== $catalog[$event->normalized_theme]['tier']) {
                    $event->order_total = self::priceForTheme($event->theme);
                }
            }

            if ($event->auto_delete_mode !== 'disabled' && empty($event->expires_at)) {
                $baseDate = ! empty($event->wedding_date) ? Carbon::parse($event->wedding_date) : now();
                $months = (int) ($event->active_period_months ?: 3);
                $event->expires_at = $baseDate->copy()->addMonths($months)->toDateString();
            }
        });
    }

    /** @return Builder<self> */
    public static function clientEvents(): Builder
    {
        return self::whereNotIn('id', self::select('id')->where([
            'slug' => 'rizky-dinda',
            'client_code' => 'CL-001',
            'client_name' => 'Pernikahan Rizky & Dinda',
        ]));
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'event_id');
    }

    public static function priceForTheme(?string $theme): ?int
    {
        $tier = self::themeCatalog()[self::normalizeTheme($theme)]['tier'];
        $price = PricingPackage::collectionPrices()->get($tier)?->promo_price;

        return $price > 0 ? (int) $price : null;
    }

    /** @return array{total: ?int, paid: int, remaining: ?int} */
    public function billing(?int $catalogPrice = null): array
    {
        $total = $this->order_total ?? $catalogPrice;
        $paid = array_key_exists('paid_total', $this->getAttributes())
            ? (int) $this->paid_total : (int) $this->payments()->sum('amount');
        $remaining = $total ? max(0, $total - $paid) : null;

        return compact('total', 'paid', 'remaining');
    }

    public function syncActivation(): void
    {
        $this->order_total ??= self::priceForTheme($this->theme);
        $isDemo = $this->slug === 'rizky-dinda' && $this->client_code === 'CL-001' && $this->client_name === 'Pernikahan Rizky & Dinda';
        $this->is_active = ! $this->isExpired() && $this->activation_override !== false
            && ($isDemo || $this->billing()['remaining'] === 0);
        $this->save();
    }

    /** @param array<string, mixed> $data */
    public function updateWithActivation(array $data): void
    {
        $mode = $data['is_active'] ?? 'keep';
        unset($data['is_active']);
        $this->fill($data);
        if ($mode === 'keep') {
            $this->save();

            return;
        }

        $this->activation_override = $mode === 'auto' ? null : (bool) $mode;
        $this->syncActivation();
    }

    public function isExpired(): bool
    {

        if ($this->auto_delete_mode === 'disabled') {
            return false;
        }

        if ($this->expires_at) {
            $expiryDate = Carbon::parse($this->expires_at)->endOfDay();

            return now()->greaterThan($expiryDate);
        }

        return false;
    }

    /**
     * Get days remaining before expiry.
     */
    public function getDaysRemainingAttribute(): int
    {
        if ($this->auto_delete_mode === 'disabled' || empty($this->expires_at)) {
            return 9999;
        }

        $expiryDate = Carbon::parse($this->expires_at)->endOfDay();

        return (int) ceil(now()->diffInDays($expiryDate, false));
    }

    /**
     * Check and purge/deactivate all expired events.
     */
    public static function checkAndPurgeExpiredEvents(): array
    {
        $purgedCount = 0;
        $deactivatedCount = 0;
        $now = now()->endOfDay();

        $events = self::where('auto_delete_mode', '!=', 'disabled')
            ->whereNotNull('expires_at')
            ->get();

        foreach ($events as $event) {
            if ($event->isExpired()) {
                if ($event->auto_delete_mode === 'delete') {
                    if (self::count() > 1) {
                        $event->delete();
                        $purgedCount++;
                    } else {
                        $event->update(['is_active' => false]);
                        $deactivatedCount++;
                    }
                } elseif ($event->auto_delete_mode === 'deactivate') {
                    if ($event->is_active) {
                        $event->update(['is_active' => false]);
                        $deactivatedCount++;
                    }
                }
            }
        }

        return [
            'purged' => $purgedCount,
            'deactivated' => $deactivatedCount,
            'total' => $purgedCount + $deactivatedCount,
        ];
    }

    /**
     * Get array of all bank accounts / digital gifts.
     */
    public function getBankAccountsListAttribute(): array
    {
        if (! empty($this->bank_accounts) && is_array($this->bank_accounts)) {
            $cleaned = array_values(array_filter($this->bank_accounts, function ($acc) {
                return is_array($acc) && (! empty($acc['bank_name']) || ! empty($acc['bank_account']));
            }));
            if (! empty($cleaned)) {
                return $cleaned;
            }
        }

        $list = [];
        if (! empty($this->bank_name) || ! empty($this->bank_account)) {
            $list[] = [
                'bank_name' => $this->bank_name ?? 'BCA',
                'bank_account' => $this->bank_account ?? '8420194829',
                'bank_holder' => $this->bank_holder ?? ($this->bride_name ?? 'Adinda Larasati'),
            ];
        }

        if (! empty($this->secondary_bank_name) || ! empty($this->secondary_bank_account)) {
            $list[] = [
                'bank_name' => $this->secondary_bank_name,
                'bank_account' => $this->secondary_bank_account ?? '',
                'bank_holder' => $this->secondary_bank_holder ?? '',
            ];
        }

        return $list;
    }

    /**
     * Relationship: Guests belonging to this event.
     */
    public function guests()
    {
        return $this->hasMany(Guest::class, 'event_id');
    }

    /**
     * Relationship: Wishes sent for this event.
     */
    public function wishes()
    {
        return $this->hasMany(Wish::class, 'event_id');
    }

    /** @return array{place:string,address:string,url:?string} */
    public function invitationLocation(string $ceremony): array
    {
        $embeddedUrl = null;
        $cleanLabel = static function (?string $text) use (&$embeddedUrl): string {
            $label = preg_replace_callback(
                '~(?:https?://|www\.|maps\.app\.goo\.gl/|goo\.gl/maps/|share\.google/|maps\.google\.[a-z.]+|google\.[a-z.]+/maps)[^\s<>"”]*~iu',
                static function (array $match) use (&$embeddedUrl): string {
                    $url = rtrim($match[0], '.,;)');
                    $embeddedUrl ??= preg_match('~^https?://~i', $url) ? $url : 'https://'.$url;

                    return '';
                },
                $text ?? ''
            );

            return trim(str_replace('()', '', $label), " \t\n\r-|,:");
        };
        $place = $cleanLabel($this->{$ceremony.'_location'});
        $address = $cleanLabel($this->{$ceremony.'_address'});
        $url = null;
        foreach ([$this->{$ceremony.'_maps_url'}, $embeddedUrl, $this->maps_url] as $candidate) {
            $candidate = trim((string) $candidate);
            if (! preg_match('~^https?://~i', $candidate) || ! filter_var($candidate, FILTER_VALIDATE_URL)) {
                continue;
            }
            $url = $candidate;
            if (! preg_match('~^https?://(?:maps\.google\.com|(?:www\.)?google\.com/maps)/?$~i', $candidate)) {
                break;
            }
        }

        return ['place' => $place, 'address' => $address, 'url' => $url];
    }

    /**
     * Base Invitation URL for this event.
     */
    public function getInvitationBaseUrlAttribute(): string
    {
        return url('/'.$this->slug);
    }

    /**
     * Generator URL for this event.
     */
    public function getGeneratorUrlAttribute(): string
    {
        return url('/generator/'.$this->slug);
    }

    /**
     * Get the normalized theme key for this event.
     */
    public function getNormalizedThemeAttribute(): string
    {
        return self::normalizeTheme($this->theme);
    }

    /**
     * Get the market-ready display name for this event's theme.
     */
    public function getThemeLabelAttribute(): string
    {
        return self::themeLabel($this->theme);
    }

    /**
     * Canonical alias map for all themes (including legacy theme slugs).
     *
     * @return array<string, list<string>>
     */
    public static function themeAliases(): array
    {
        return [
            'gold' => ['gold', 'classic-ivory', 'baroque-gold', 'emas-klasik', 'royal-gold'],
            'sogan' => ['sogan', 'sogan-keraton', 'jawa', 'adat', 'batik', 'keraton'],
            'burgundy' => ['burgundy', 'royal-maroon', 'maroon', 'ruby-velvet', 'crimson', 'sangjit'],
            'ivory-pearl' => ['ivory-pearl', 'white-pearl', 'pearl', 'alabaster', 'clean-white', 'akad'],
            'midnight' => ['midnight', 'navy-ballroom', 'biru-malam', 'obsidian-gold', 'platinum-diamond', 'dark', 'sapphire-starlight', 'celestial'],
            'emerald' => ['emerald', 'grand-emerald', 'hijau-emerald', 'zamrud', 'forest-mist'],
            'botanical-sage' => ['botanical-sage', 'garden-sage', 'hijau-sage', 'sage', 'botanical', 'garden'],
            'rose-blush' => ['rose-blush', 'dusty-rose', 'rose', 'rose-gold', 'cherry-blossom', 'sweet-magenta', 'peach-sunset', 'blush'],
            'terracotta' => ['terracotta', 'rustic-terracotta', 'rustic', 'desert', 'boho'],
            'lavender' => ['lavender', 'french-lavender', 'amethyst-vip', 'wisteria', 'lilac'],
            'ocean' => ['ocean', 'coastal-blue', 'ocean-breeze', 'sea', 'pantai', 'biru-laut', 'coastal'],
            'monochrome' => ['monochrome', 'modern-monochrome', 'hitam-putih', 'monochrome-luxe', 'monochrome-noir', 'silver', 'minimal', 'noir'],
            'peach' => ['peach', 'peach-blossom', 'peach-blush', 'blossom'],
            'mocha' => ['mocha', 'mocha-latte', 'latte', 'coklat-susu'],
            'senja' => ['senja'],
            'pendopo' => ['pendopo'],
            'tenun' => ['tenun'],
            'melati' => ['melati'],
            'zaitun' => ['zaitun'],
            'jeruk' => ['jeruk'],
            'ombak' => ['ombak'],
            'purnama' => ['purnama'],
            'surat' => ['surat'],
            'koran' => ['koran'],
            'film' => ['film'],
            'pita' => ['pita'],
            'onyx' => ['onyx', 'black-onyx', 'obsidian', 'hitam-onyx'],
        ] + array_map(static fn (array $theme): array => [$theme['key']], self::themeCatalog());
    }

    /**
     * Normalize any raw or legacy theme slug into a canonical theme key.
     */
    public static function normalizeTheme(?string $raw): string
    {
        $slug = strtolower(trim((string) ($raw ?? 'gold')));
        if ($slug === '') {
            return 'gold';
        }

        foreach (self::themeAliases() as $canonical => $aliases) {
            if (in_array($slug, $aliases, true)) {
                return $canonical;
            }
        }

        return 'gold';
    }

    /** @return array{theme:string,background_type:string,animation_effect:string,particle_density:int,cover_overlay:int} */
    public static function themePreset(string $theme): array
    {
        $key = self::normalizeTheme($theme);
        $meta = self::themeCatalog()[$key];
        [$effect, $density] = match ($key) {
            'koran', 'monochrome', 'linen', 'catur', 'majalah', 'buku' => ['none', 10],
            'ombak', 'ocean', 'pasir', 'laguna', 'ivory-pearl', 'pinisi' => ['bubbles', 15],
            'surat', 'pita', 'hati', 'polaroid' => ['hearts', 10],
            'jeruk', 'kincir', 'tiket', 'bianglala' => ['confetti', 15],
            'perak', 'puncak', 'merpati' => ['snow', 15],
            'pendopo', 'lentera', 'teratai', 'emerald', 'senja', 'kupu', 'serambi', 'buluh', 'botanical-sage' => ['fireflies', 15],
            'purnama', 'midnight', 'rasi', 'onyx', 'nila', 'film' => ['stardust', 20],
            'gold', 'sogan', 'tenun', 'deco', 'merak', 'arunika', 'lonceng', 'kipas', 'vitra', 'mocha', 'perangko' => ['stardust', 10],
            default => ['petals', $meta['tier'] === 'bronze' ? 10 : 15],
        };

        return [
            'theme' => $key,
            'background_type' => 'preset',
            'animation_effect' => $effect,
            'particle_density' => $density,
            'cover_overlay' => $meta['is_dark'] ? 70 : 55,
        ];
    }

    /**
     * Return all valid theme keys (canonical + supported legacy aliases) for request validation.
     *
     * @return list<string>
     */
    public static function validThemeKeys(): array
    {
        $keys = [];
        foreach (self::themeAliases() as $aliases) {
            foreach ($aliases as $alias) {
                $keys[] = $alias;
            }
        }

        return array_values(array_unique($keys));
    }

    /**
     * Resolve human-friendly theme name from any raw/canonical theme key.
     */
    public static function themeLabel(?string $raw): string
    {
        $canonical = self::normalizeTheme($raw);
        $catalog = self::themeCatalog();

        return $catalog[$canonical]['name'] ?? 'Classic Ivory';
    }

    /**
     * @param  array{0: string, 1: string, 2: string}  $palette  Background, text and accent
     * @return array<string, mixed>
     */
    private static function illustratedTheme(
        string $key, string $name, string $group, string $tier, string $tag,
        string $description, array $palette, string $font, string $path, ?string $cover = null,
    ): array {
        [$bg, $ink, $accent] = $palette;
        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none" stroke="'.$accent.'" stroke-width="1.4" aria-hidden="true"><path d="'.$path.'"/></svg>';
        $pattern = str_replace('<path ', '<path opacity="0.10" ', $icon);

        return [
            'key' => $key,
            'name' => $name,
            'group' => $group,
            'tier' => $tier,
            'tag' => $tag,
            'desc' => $description,
            'bg' => $bg,
            'ink' => $ink,
            'accent' => $accent,
            'colors' => [$accent, $bg, $ink],
            'is_dark' => hexdec(substr($bg, 1, 2)) < 128,
            'motif_name' => $tag,
            'motif_svg' => 'url(data:image/svg+xml,'.rawurlencode($pattern).')',
            'ornament_svg' => $icon,
            'card_ornament_svg' => str_replace(['width="44"', 'height="44"'], ['width="28"', 'height="28"'], $icon),
            'font' => $font,
            'cover' => $cover,
            'font_url' => 'https://fonts.googleapis.com/css2?family='.urlencode($font).'&family=Jost:wght@400;500;600&display=swap',
            'btn_gradient' => $accent,
            'btn_color' => $bg,
            'btn_shadow' => 'none',
            'particles' => ['spark' => $accent, 'sparkSoft' => $ink, 'petal' => $accent, 'petalDeep' => $ink],
        ];
    }

    /**
     * Theme catalog shared across landing page, invitation view, and admin studio.
     * Every theme carries a quality tier: bronze (dasar), silver (favorit), gold (premium).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function themeCatalog(): array
    {
        static $themes = null;

        return $themes ??= [
            'pendopo' => self::illustratedTheme(
                'pendopo', 'Pendopo Biru', 'Adat Nusantara', 'gold', 'Joglo Jawa',
                'Ilustrasi pendopo di kaki gunung membuka undangan tanpa perlu foto sampul.',
                ['#f8f5eb', '#172f56', '#284f8d'], 'Cormorant Garamond',
                'M2 21Q15 19 22 6Q29 19 42 21L36 24H8ZM11 24V37M33 24V37M6 37H38',
            ),
            'tenun' => self::illustratedTheme(
                'tenun', 'Tenun Sumba', 'Adat Nusantara', 'gold', 'Geometri Tenun',
                'Pita geometris merah bata mengapit nama mempelai. Jadwal akad dan resepsi dipisahkan garis tenun.',
                ['#56231e', '#fff0d4', '#ffca88'], 'Cinzel',
                'M0 22L22 0L44 22L22 44ZM10 22L22 10L34 22L22 34ZM18 22L22 18L26 22L22 26Z',
            ),
            'melati' => self::illustratedTheme(
                'melati', 'Melati', 'Bunga & Kebun', 'silver', 'Ronce Bunga',
                'Potret oval dengan untaian melati, hijau daun, dan nama pasangan dalam tulisan tangan.',
                ['#f5f5e8', '#1c382d', '#396441'], 'Parisienne',
                'M22 22C1 0 43 0 22 22C44 1 44 43 22 22C43 44 1 44 22 22C0 43 0 1 22 22Z',
            ),
            'zaitun' => self::illustratedTheme(
                'zaitun', 'Zaitun', 'Bunga & Kebun', 'bronze', 'Sketsa Botani',
                'Setangkai zaitun di atas kertas gading, dengan huruf miring hijau tua.',
                ['#f8f6e9', '#263c2c', '#53683b'], 'Libre Baskerville',
                'M6 40Q24 25 32 5M12 34Q3 26 8 18Q15 24 12 34ZM18 27Q26 19 37 22Q29 30 18 27ZM22 21Q14 13 20 5Q26 13 22 21ZM28 13Q31 4 40 3Q39 11 28 13ZM10 36Q21 31 27 37Q18 42 10 36Z',
            ),
            'jeruk' => self::illustratedTheme(
                'jeruk', 'Kebun Jeruk', 'Bunga & Kebun', 'bronze', 'Piknik',
                'Kotak-kotak kecil dan aksen jeruk manis untuk pesta siang di kebun.',
                ['#fff2d4', '#432d19', '#a23e0b'], 'Fraunces',
                'M10 26a12 12 0 1 0 24 0a12 12 0 1 0-24 0M22 14Q22 3 36 5Q34 14 22 14Z',
            ),
            'ombak' => self::illustratedTheme(
                'ombak', 'Ombak', 'Pantai & Alam', 'bronze', 'Garis Pantai',
                'Foto lebar di atas riak biru laut. Jadwal dan lokasi tampil seperti catatan perjalanan.',
                ['#ddf4f2', '#093b48', '#116679'], 'DM Serif Display',
                'M0 14Q11 5 22 14T44 14M0 22Q11 13 22 22T44 22M0 30Q11 21 22 30T44 30',
            ),
            'purnama' => self::illustratedTheme(
                'purnama', 'Purnama', 'Pantai & Alam', 'gold', 'Bulan Sabit',
                'Nama pasangan di bawah bulan sabit. Latar ungu gelap bertabur bintang menemani cerita mereka.',
                ['#201937', '#fdf3e5', '#e7c896'], 'Bodoni Moda',
                'M29 5A17 17 0 1 0 39 29A16 16 0 0 1 29 5ZM34 10V20M29 15H39',
            ),
            'surat' => self::illustratedTheme(
                'surat', 'Surat Cinta', 'Romantis', 'silver', 'Surat Pribadi',
                'Sampul berlipat seperti amplop. Nama tamu dan pesan pembuka terasa seperti surat pribadi.',
                ['#f9e9e3', '#502934', '#913d54'], 'Parisienne',
                'M4 10H40V34H4ZM4 10L22 25L40 10M4 34L17 21M40 34L27 21',
            ),
            'koran' => self::illustratedTheme(
                'koran', 'Koran Minggu', 'Foto & Editorial', 'silver', 'Halaman Depan',
                'Nama mempelai menjadi judul utama di atas foto hitam putih. Kisah mereka tersusun seperti kolom berita.',
                ['#f3f0e7', '#22221f', '#732b1c'], 'Playfair Display',
                'M4 9H40V35H4ZM9 14H35M9 19H21V30H9ZM25 19H35M25 25H35M25 30H35',
            ),
            'film' => self::illustratedTheme(
                'film', 'Bingkai Film', 'Foto & Editorial', 'silver', 'Rol Film',
                'Foto sampul dan album berbingkai negatif film dengan keterangan bergaya mesin tik.',
                ['#171915', '#f9f4df', '#ffc16d'], 'Space Mono',
                'M3 7H41V37H3ZM3 13H41M3 31H41M14 7V13M30 7V13M14 31V37M30 31V37',
            ),
            'pita' => self::illustratedTheme(
                'pita', 'Pita Merah', 'Romantis', 'bronze', 'Simpul Pita',
                'Pita merah di atas merah muda pucat, dengan nama besar dan tombol berbentuk oval.',
                ['#ffe5eb', '#711729', '#a20f2a'], 'DM Serif Display',
                'M22 20C-4 -7 0 39 22 20C48 -7 44 39 22 20ZM22 20Q20 33 9 39M22 20Q24 33 35 39',
            ),
            'gold' => [
                'key' => 'gold',
                'name' => 'Classic Ivory',
                'tag' => 'Klasik & Resepsi',
                'group' => 'Klasik & Ballroom',
                'tier' => 'silver',
                'bg' => '#FBF9F3',
                'ink' => '#32281A',
                'accent' => '#8A6B1F',
                'colors' => ['#8a6b1f', '#fbf9f3', '#32281a'],
                'is_dark' => false,
                'desc' => 'Kertas gading hangat dengan tipografi Cormorant Garamond, bingkai rulo ganda, dan aksen emas tua seperti kartu undangan cetak premium.',
                'motif_name' => 'Flourish Emas Klasik',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%238a6b1f' stroke-width='0.7' stroke-opacity='0.18'%3E%3Cpath d='M24 14c-3 3.5-7 4.5-11 5 4 .5 8 1.5 11 5 3-3.5 7-4.5 11-5-4-.5-8-1.5-11-5z'/%3E%3Ccircle cx='24' cy='24' r='1' fill='%238a6b1f' fill-opacity='0.2' stroke='none'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="60" height="14" viewBox="0 0 60 14" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M30 1.5C26.5 5 22.5 6 18 7c4.5 1 8.5 2 12 5.5 3.5-3.5 7.5-4.5 12-5.5-4.5-1-8.5-2-12-5.5z"/><circle cx="30" cy="7" r="1" fill="currentColor" stroke="none"/></svg>',
                'card_ornament_svg' => '<svg width="52" height="12" viewBox="0 0 60 14" fill="none" stroke="#8A6B1F" stroke-width="1"><path d="M30 1.5C26.5 5 22.5 6 18 7c4.5 1 8.5 2 12 5.5 3.5-3.5 7.5-4.5 12-5.5-4.5-1-8.5-2-12-5.5z"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #32281a 0%, #4a3b24 100%)',
                'btn_color' => '#f5efe1',
                'btn_shadow' => '0 4px 12px rgba(50, 40, 26, 0.28)',
                'particles' => ['spark' => '#B08C33', 'sparkSoft' => '#D9C489', 'petal' => '#C8A96B', 'petalDeep' => '#A98F55'],
            ],
            'sogan' => [
                'key' => 'sogan',
                'name' => 'Sogan Keraton',
                'tag' => 'Adat & Tradisi',
                'group' => 'Adat Nusantara',
                'tier' => 'gold',
                'bg' => '#1F150E',
                'ink' => '#F3E9D7',
                'accent' => '#D4A853',
                'colors' => ['#d4a853', '#1f150e', '#f3e9d7'],
                'is_dark' => true,
                'desc' => 'Nuansa cokelat sogan keraton berpadu krem lontar, emas prada, dan ornamen kawung — khidmat dan agung untuk pernikahan adat Jawa, Sunda, maupun Nusantara.',
                'motif_name' => 'Kawung Emas Prada',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23d4a853' stroke-width='0.65' stroke-opacity='0.22'%3E%3Cellipse cx='22' cy='12' rx='4.2' ry='7.5'/%3E%3Cellipse cx='22' cy='32' rx='4.2' ry='7.5'/%3E%3Cellipse cx='12' cy='22' rx='7.5' ry='4.2'/%3E%3Cellipse cx='32' cy='22' rx='7.5' ry='4.2'/%3E%3Ccircle cx='22' cy='22' r='1.5' fill='%23d4a853' fill-opacity='0.28' stroke='none'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="56" height="18" viewBox="0 0 56 18" fill="none" stroke="currentColor" stroke-width="0.95" aria-hidden="true"><ellipse cx="28" cy="4.8" rx="2.6" ry="4.2"/><ellipse cx="28" cy="13.2" rx="2.6" ry="4.2"/><ellipse cx="22.5" cy="9" rx="4.8" ry="2.5"/><ellipse cx="33.5" cy="9" rx="4.8" ry="2.5"/><circle cx="28" cy="9" r="1.2" fill="currentColor" stroke="none"/><path d="M6 9h10M40 9h10" stroke-opacity="0.65"/></svg>',
                'card_ornament_svg' => '<svg width="50" height="16" viewBox="0 0 56 18" fill="none" stroke="#D4A853" stroke-width="0.95"><ellipse cx="28" cy="4.8" rx="2.6" ry="4.2"/><ellipse cx="28" cy="13.2" rx="2.6" ry="4.2"/><ellipse cx="22.5" cy="9" rx="4.8" ry="2.5"/><ellipse cx="33.5" cy="9" rx="4.8" ry="2.5"/><circle cx="28" cy="9" r="1.2" fill="#D4A853" stroke="none"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Cormorant+Upright:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #d4a853 0%, #b88933 100%)',
                'btn_color' => '#1f150e',
                'btn_shadow' => '0 4px 12px rgba(212, 168, 83, 0.32)',
                'particles' => ['spark' => '#D4A853', 'sparkSoft' => '#F0D596', 'line' => '212, 168, 83', 'petal' => '#C49545', 'petalDeep' => '#8E6624'],
            ],
            'burgundy' => [
                'key' => 'burgundy',
                'name' => 'Royal Maroon',
                'tag' => 'Gedung & Adat',
                'group' => 'Klasik & Ballroom',
                'tier' => 'gold',
                'bg' => '#2B0D14',
                'ink' => '#F6EDE8',
                'accent' => '#DFB87B',
                'colors' => ['#dfb87b', '#2b0d14', '#f6ede8'],
                'is_dark' => true,
                'desc' => 'Merah marun beludru dengan tinta gading dan ukiran emas champagne — megah untuk resepsi gedung, adat Sumatera/Minang, maupun acara Sangjit.',
                'motif_name' => 'Mahkota Fleur Emas',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23dfb87b' stroke-width='0.7' stroke-opacity='0.22'%3E%3Cpath d='M22 8l5 7-5 7-5-7z'/%3E%3Cpath d='M13 22c3-2 6-2 9 0 3-2 6-2 9 0'/%3E%3Ccircle cx='22' cy='29' r='2'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="58" height="16" viewBox="0 0 58 16" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M29 1.5l4.5 6.5L29 14.5 24.5 8 29 1.5z"/><path d="M16 8c3.5-3.5 6.5-3.5 8.5 0M33.5 8c2-3.5 5-3.5 8.5 0"/><circle cx="12" cy="8" r="1.2" fill="currentColor" stroke="none"/><circle cx="46" cy="8" r="1.2" fill="currentColor" stroke="none"/></svg>',
                'card_ornament_svg' => '<svg width="52" height="14" viewBox="0 0 58 16" fill="none" stroke="#DFB87B" stroke-width="1"><path d="M29 1.5l4.5 6.5L29 14.5 24.5 8 29 1.5z"/><path d="M16 8c3.5-3.5 6.5-3.5 8.5 0M33.5 8c2-3.5 5-3.5 8.5 0"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,600;1,6..96,400&family=Plus+Jakarta+Sans:wght@400;500;600&family=Great+Vibes&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #dfb87b 0%, #c99d59 100%)',
                'btn_color' => '#2b0d14',
                'btn_shadow' => '0 4px 12px rgba(223, 184, 123, 0.32)',
                'particles' => ['spark' => '#DFB87B', 'sparkSoft' => '#F3DEC0', 'line' => '223, 184, 123', 'petal' => '#B85D6F', 'petalDeep' => '#8A3344'],
            ],
            'ivory-pearl' => [
                'key' => 'ivory-pearl',
                'name' => 'White Pearl',
                'tag' => 'Akad & Intimate',
                'group' => 'Klasik & Ballroom',
                'tier' => 'silver',
                'bg' => '#FCFAF7',
                'ink' => '#38322C',
                'accent' => '#9E8366',
                'colors' => ['#9e8366', '#fcfaf7', '#38322c'],
                'is_dark' => false,
                'desc' => 'Putih mutiara bersih dengan aksen champagne lembut, kaligrafi Allura, dan ornamen cincin kembar — suci dan lapang untuk akad nikah maupun intimate wedding.',
                'motif_name' => 'Cincin Janji Suci Mutiara',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%239e8366' stroke-width='0.7' stroke-opacity='0.18'%3E%3Ccircle cx='21' cy='24' r='6'/%3E%3Ccircle cx='27' cy='24' r='6'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="56" height="16" viewBox="0 0 56 16" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><circle cx="25" cy="8.5" r="4.8"/><circle cx="31" cy="8.5" r="4.8"/><path d="M28 1.5l1.2 2-1.2 1.5-1.2-1.5 1.2-2z" fill="currentColor" stroke="none"/><path d="M6 8.5h11M39 8.5h11" stroke-opacity="0.55"/></svg>',
                'card_ornament_svg' => '<svg width="50" height="14" viewBox="0 0 56 16" fill="none" stroke="#9E8366" stroke-width="1"><circle cx="25" cy="8.5" r="4.8"/><circle cx="31" cy="8.5" r="4.8"/><path d="M28 1.5l1.2 2-1.2 1.5-1.2-1.5 1.2-2z" fill="#9E8366" stroke="none"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&family=Allura&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #4a4036 0%, #635548 100%)',
                'btn_color' => '#fcfaf7',
                'btn_shadow' => '0 4px 12px rgba(74, 64, 54, 0.22)',
                'particles' => ['spark' => '#B89F82', 'sparkSoft' => '#E5D9C8', 'petal' => '#DFD3C3', 'petalDeep' => '#B7A38C'],
            ],
            'midnight' => [
                'key' => 'midnight',
                'name' => 'Navy Ballroom',
                'tag' => 'Malam Elegan',
                'group' => 'Klasik & Ballroom',
                'tier' => 'gold',
                'bg' => '#0E1420',
                'ink' => '#ECE6D9',
                'accent' => '#C9AD7E',
                'colors' => ['#c9ad7e', '#0e1420', '#ece6d9'],
                'is_dark' => true,
                'desc' => 'Biru malam pekat dengan aksen champagne dan huruf ukir Cinzel: mempelai dua kolom berpilar serta countdown diamond khas resepsi malam di hotel.',
                'motif_name' => 'Rasi Bintang Ballroom',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cg stroke='%23c9ad7e' stroke-width='0.6' stroke-opacity='0.25'%3E%3Ccircle cx='12' cy='14' r='1.2' fill='%23c9ad7e' fill-opacity='0.35' stroke='none'/%3E%3Ccircle cx='32' cy='10' r='1.6' fill='%23c9ad7e' fill-opacity='0.3' stroke='none'/%3E%3Ccircle cx='40' cy='30' r='1.1' fill='%23c9ad7e' fill-opacity='0.3' stroke='none'/%3E%3Cpath d='M12 14L32 10L40 30' fill='none' stroke-dasharray='1.5,2.5'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="60" height="16" viewBox="0 0 60 16" fill="none" stroke="currentColor" stroke-width="0.9" aria-hidden="true"><path d="M6 12L18 4M20 4l10 6M32 10l12-6"/><circle cx="5" cy="12.5" r="1.4" fill="currentColor" stroke="none"/><circle cx="19" cy="3.5" r="1.8" fill="currentColor" stroke="none"/><circle cx="31" cy="10.5" r="1.3" fill="currentColor" stroke="none"/><circle cx="45" cy="3.5" r="1.5" fill="currentColor" stroke="none"/><path d="M53 10.5v5M50.5 13h5" stroke-width="0.8"/></svg>',
                'card_ornament_svg' => '<svg width="52" height="14" viewBox="0 0 60 16" fill="none" stroke="#C9AD7E" stroke-width="0.9"><path d="M6 12L18 4M20 4l10 6M32 10l12-6"/><circle cx="5" cy="12.5" r="1.4" fill="#C9AD7E" stroke="none"/><circle cx="19" cy="3.5" r="1.8" fill="#C9AD7E" stroke="none"/><circle cx="31" cy="10.5" r="1.3" fill="#C9AD7E" stroke="none"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Jost:wght@300;400;500&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #c9ad7e 0%, #d3ba8d 100%)',
                'btn_color' => '#131a28',
                'btn_shadow' => '0 4px 12px rgba(201, 173, 126, 0.3)',
                'particles' => ['spark' => '#C9AD7E', 'sparkSoft' => '#ECE6D9', 'line' => '201, 173, 126', 'petal' => '#8C94A4', 'petalDeep' => '#6E7686'],
            ],
            'emerald' => [
                'key' => 'emerald',
                'name' => 'Grand Emerald',
                'tag' => 'Resepsi Mewah',
                'group' => 'Klasik & Ballroom',
                'tier' => 'gold',
                'bg' => '#0F241C',
                'ink' => '#EDE7D3',
                'accent' => '#D3B45C',
                'colors' => ['#d3b45c', '#0f241c', '#ede7d3'],
                'is_dark' => true,
                'desc' => 'Hijau zamrud gelap berpadu emas madu dan huruf klasik EB Garamond: judul italic berbingkai garis halus dan medali inisial eksklusif.',
                'motif_name' => 'Permata Zamrud & Emas',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='28' height='28' viewBox='0 0 24 22' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23d3b45c' stroke-width='0.8' stroke-opacity='0.25'%3E%3Cpath d='M12 1l5 5-5 5-5-5z'/%3E%3Cpath d='M12 11l4 4-4 4-4-4z'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="24" height="22" viewBox="0 0 24 22" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M12 1l5 5-5 5-5-5z"/><path d="M12 11l4 4-4 4-4-4z" opacity="0.6"/><path d="M12 11V6" opacity="0.6"/></svg>',
                'card_ornament_svg' => '<svg width="22" height="20" viewBox="0 0 24 22" fill="none" stroke="#D3B45C" stroke-width="1"><path d="M12 1l5 5-5 5-5-5z"/><path d="M12 11l4 4-4 4-4-4z" opacity="0.6"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Nunito+Sans:wght@400;600;700&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #d3b45c 0%, #e0c377 100%)',
                'btn_color' => '#17281e',
                'btn_shadow' => '0 4px 12px rgba(211, 180, 92, 0.3)',
                'particles' => ['spark' => '#D3B45C', 'sparkSoft' => '#E8D59B', 'line' => '211, 180, 92', 'petal' => '#8FB3A0', 'petalDeep' => '#6E9480'],
            ],
            'botanical-sage' => [
                'key' => 'botanical-sage',
                'name' => 'Garden Sage',
                'tag' => 'Garden Party',
                'group' => 'Bunga & Kebun',
                'tier' => 'bronze',
                'bg' => '#F7F6F0',
                'ink' => '#2C382F',
                'accent' => '#4E6B58',
                'colors' => ['#4e6b58', '#f7f6f0', '#2c382f'],
                'is_dark' => false,
                'desc' => 'Hijau sage alami dengan ilustrasi ranting eukaliptus, tipografi Fraunces, dan aksen tulisan tangan — segar dan asri untuk acara semi-outdoor.',
                'motif_name' => 'Ranting Daun Eukaliptus',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%234e6b58' stroke-width='0.7' stroke-opacity='0.22'%3E%3Cpath d='M24 44V4'/%3E%3Cellipse cx='17' cy='34' rx='5' ry='2' transform='rotate(-30 17 34)'/%3E%3Cellipse cx='31' cy='26' rx='5' ry='2' transform='rotate(30 31 26)'/%3E%3Cellipse cx='17' cy='18' rx='4.4' ry='1.8' transform='rotate(-28 17 18)'/%3E%3Cellipse cx='31' cy='11' rx='4.4' ry='1.8' transform='rotate(28 31 11)'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="46" height="18" viewBox="0 0 46 18" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M23 17V1"/><ellipse cx="17.5" cy="13" rx="4.4" ry="1.7" transform="rotate(-32 17.5 13)"/><ellipse cx="28.5" cy="10.5" rx="4.4" ry="1.7" transform="rotate(32 28.5 10.5)"/><ellipse cx="17.5" cy="7" rx="3.8" ry="1.5" transform="rotate(-28 17.5 7)"/><ellipse cx="28.5" cy="4.5" rx="3.8" ry="1.5" transform="rotate(28 28.5 4.5)"/></svg>',
                'card_ornament_svg' => '<svg width="40" height="16" viewBox="0 0 46 18" fill="none" stroke="#4E6B58" stroke-width="1"><path d="M23 17V1"/><ellipse cx="17.5" cy="13" rx="4.4" ry="1.7" transform="rotate(-32 17.5 13)"/><ellipse cx="28.5" cy="10.5" rx="4.4" ry="1.7" transform="rotate(32 28.5 10.5)"/><ellipse cx="17.5" cy="7" rx="3.8" ry="1.5" transform="rotate(-28 17.5 7)"/><ellipse cx="28.5" cy="4.5" rx="3.8" ry="1.5" transform="rotate(28 28.5 4.5)"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Karla:wght@400;500;600&family=Caveat:wght@500;600&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #33453b 0%, #43584c 100%)',
                'btn_color' => '#f2f3ea',
                'btn_shadow' => '0 4px 12px rgba(51, 69, 59, 0.28)',
                'particles' => ['spark' => '#7A9483', 'sparkSoft' => '#A9BFAF', 'petal' => '#C99A86', 'petalDeep' => '#A97F6E'],
            ],
            'rose-blush' => [
                'key' => 'rose-blush',
                'name' => 'Dusty Rose',
                'tag' => 'Romantis',
                'group' => 'Romantis',
                'tier' => 'silver',
                'bg' => '#FBF6F5',
                'ink' => '#443239',
                'accent' => '#9C5262',
                'colors' => ['#9c5262', '#fbf6f5', '#443239'],
                'is_dark' => false,
                'desc' => 'Nuansa mawar lembut berpadu Playfair Display dan kaligrafi Parisienne, lengkap dengan hitung mundur lingkaran dan medali cincin ganda.',
                'motif_name' => 'Kuncup Mawar Romantis',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='34' height='34' viewBox='0 0 34 34' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%239c5262' stroke-width='0.8' stroke-opacity='0.22'%3E%3Cpath d='M17 32C17 26 17 20 17 16'/%3E%3Cpath d='M17 4C20 5.2 20 8.4 17 10.2C14 8.4 14 5.2 17 4Z'/%3E%3Cpath d='M17 21C14.5 20.5 12.5 19 12 17C14.5 17.3 16.5 18.7 17 21Z'/%3E%3Cpath d='M17 24C19.5 23.5 21.5 22 22 20C19.5 20.3 17.5 21.7 17 24Z'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="34" height="20" viewBox="0 0 34 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M17 19C17 15 17 12 17 9.5"/><path d="M17 2.5C20.5 4 20.5 7.5 17 9.5C13.5 7.5 13.5 4 17 2.5Z"/><path d="M17 12.5C14.5 12 12.5 10.5 12 8.5C14.5 8.8 16.5 10.2 17 12.5Z"/><path d="M17 14.5C19.5 14 21.5 12.5 22 10.5C19.5 10.8 17.5 12.2 17 14.5Z"/></svg>',
                'card_ornament_svg' => '<svg width="30" height="18" viewBox="0 0 34 20" fill="none" stroke="#9C5262" stroke-width="1"><path d="M17 19C17 15 17 12 17 9.5"/><path d="M17 2.5C20.5 4 20.5 7.5 17 9.5C13.5 7.5 13.5 4 17 2.5Z"/><path d="M17 12.5C14.5 12 12.5 10.5 12 8.5C14.5 8.8 16.5 10.2 17 12.5Z"/><path d="M17 14.5C19.5 14 21.5 12.5 22 10.5C19.5 10.8 17.5 12.2 17 14.5Z"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Quicksand:wght@400;500;600&family=Parisienne&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #9c5262 0%, #ae6374 100%)',
                'btn_color' => '#fcf4f3',
                'btn_shadow' => '0 4px 12px rgba(156, 82, 98, 0.28)',
                'particles' => ['spark' => '#C98D99', 'sparkSoft' => '#E9C7CE', 'petal' => '#D9A7B4', 'petalDeep' => '#B57F8E'],
            ],
            'terracotta' => [
                'key' => 'terracotta',
                'name' => 'Rustic Terracotta',
                'tag' => 'Outdoor Hangat',
                'group' => 'Pantai & Alam',
                'tier' => 'bronze',
                'bg' => '#FAF4EC',
                'ink' => '#3A2A1F',
                'accent' => '#96482B',
                'colors' => ['#96482b', '#faf4ec', '#3a2a1f'],
                'is_dark' => false,
                'desc' => 'Warna tanah liat hangat dan pasir krem dengan kartu kubah arch, aksen jahitan putus-putus, dan ornamen gandum bergaya rustic.',
                'motif_name' => 'Tangkai Gandum Rustik',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2396482b' stroke-width='0.8' stroke-opacity='0.22'%3E%3Cpath d='M20 38C20 26 20 14 20 4'/%3E%3Cellipse cx='15' cy='9' rx='3.4' ry='1.5' transform='rotate(-42 15 9)'/%3E%3Cellipse cx='25' cy='9' rx='3.4' ry='1.5' transform='rotate(42 25 9)'/%3E%3Cellipse cx='15' cy='19' rx='3.4' ry='1.5' transform='rotate(-42 15 19)'/%3E%3Cellipse cx='25' cy='19' rx='3.4' ry='1.5' transform='rotate(42 25 19)'/%3E%3Cellipse cx='20' cy='5' rx='1.5' ry='2.8'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="40" height="20" viewBox="0 0 40 20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M20 19C20 13 20 7 20 2"/><ellipse cx="15.5" cy="4.5" rx="3.2" ry="1.4" transform="rotate(-42 15.5 4.5)"/><ellipse cx="24.5" cy="4.5" rx="3.2" ry="1.4" transform="rotate(42 24.5 4.5)"/><ellipse cx="15.5" cy="9.5" rx="3.2" ry="1.4" transform="rotate(-42 15.5 9.5)"/><ellipse cx="24.5" cy="9.5" rx="3.2" ry="1.4" transform="rotate(42 24.5 9.5)"/><ellipse cx="20" cy="2.5" rx="1.4" ry="2.6"/></svg>',
                'card_ornament_svg' => '<svg width="36" height="18" viewBox="0 0 40 20" fill="none" stroke="#96482B" stroke-width="1"><path d="M20 19C20 13 20 7 20 2"/><ellipse cx="15.5" cy="4.5" rx="3.2" ry="1.4" transform="rotate(-42 15.5 4.5)"/><ellipse cx="24.5" cy="4.5" rx="3.2" ry="1.4" transform="rotate(42 24.5 4.5)"/><ellipse cx="15.5" cy="9.5" rx="3.2" ry="1.4" transform="rotate(-42 15.5 9.5)"/><ellipse cx="24.5" cy="9.5" rx="3.2" ry="1.4" transform="rotate(42 24.5 9.5)"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Work+Sans:wght@400;500;600&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #4a3325 0%, #5e422f 100%)',
                'btn_color' => '#f8f1e8',
                'btn_shadow' => '0 4px 12px rgba(74, 51, 37, 0.28)',
                'particles' => ['spark' => '#C67F5D', 'sparkSoft' => '#E4B898', 'petal' => '#B98A6F', 'petalDeep' => '#96674F'],
            ],
            'lavender' => [
                'key' => 'lavender',
                'name' => 'French Lavender',
                'tag' => 'Pastel Anggun',
                'group' => 'Bunga & Kebun',
                'tier' => 'silver',
                'bg' => '#F9F7FC',
                'ink' => '#332940',
                'accent' => '#735694',
                'colors' => ['#735694', '#f9f7fc', '#332940'],
                'is_dark' => false,
                'desc' => 'Ungu lavender sejuk berpadu Libre Baskerville, kaligrafi Sacramento, dan medali oval cameo — manis, anggun, dan menenangkan.',
                'motif_name' => 'Tangkai Bunga Lavender',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='42' height='42' viewBox='0 0 42 42' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23735694' stroke-width='0.75' stroke-opacity='0.2'%3E%3Cpath d='M21 38V8'/%3E%3Cellipse cx='18' cy='14' rx='2.5' ry='1.4' transform='rotate(-30 18 14)'/%3E%3Cellipse cx='24' cy='14' rx='2.5' ry='1.4' transform='rotate(30 24 14)'/%3E%3Cellipse cx='18' cy='21' rx='2.8' ry='1.5' transform='rotate(-30 18 21)'/%3E%3Cellipse cx='24' cy='21' rx='2.8' ry='1.5' transform='rotate(30 24 21)'/%3E%3Cellipse cx='21' cy='9' rx='1.5' ry='2.6'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="46" height="18" viewBox="0 0 46 18" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M7 9h28"/><ellipse cx="16" cy="6.5" rx="2.8" ry="1.3" transform="rotate(-25 16 6.5)"/><ellipse cx="16" cy="11.5" rx="2.8" ry="1.3" transform="rotate(25 16 11.5)"/><ellipse cx="23" cy="6.5" rx="2.8" ry="1.3" transform="rotate(-25 23 6.5)"/><ellipse cx="23" cy="11.5" rx="2.8" ry="1.3" transform="rotate(25 23 11.5)"/><ellipse cx="30" cy="6.5" rx="2.6" ry="1.2" transform="rotate(-25 30 6.5)"/><ellipse cx="30" cy="11.5" rx="2.6" ry="1.2" transform="rotate(25 30 11.5)"/><ellipse cx="36.5" cy="9" rx="2.6" ry="1.3"/></svg>',
                'card_ornament_svg' => '<svg width="42" height="16" viewBox="0 0 46 18" fill="none" stroke="#735694" stroke-width="1"><path d="M7 9h28"/><ellipse cx="16" cy="6.5" rx="2.8" ry="1.3" transform="rotate(-25 16 6.5)"/><ellipse cx="16" cy="11.5" rx="2.8" ry="1.3" transform="rotate(25 16 11.5)"/><ellipse cx="23" cy="6.5" rx="2.8" ry="1.3" transform="rotate(-25 23 6.5)"/><ellipse cx="23" cy="11.5" rx="2.8" ry="1.3" transform="rotate(25 23 11.5)"/><ellipse cx="30" cy="6.5" rx="2.6" ry="1.2" transform="rotate(-25 30 6.5)"/><ellipse cx="30" cy="11.5" rx="2.6" ry="1.2" transform="rotate(25 30 11.5)"/><ellipse cx="36.5" cy="9" rx="2.6" ry="1.3"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Nunito:wght@400;500;600;700&family=Sacramento&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #624682 0%, #7a5b9e 100%)',
                'btn_color' => '#fbf9fe',
                'btn_shadow' => '0 4px 12px rgba(115, 86, 148, 0.28)',
                'particles' => ['spark' => '#9376B5', 'sparkSoft' => '#CBB8E3', 'petal' => '#BFA7DC', 'petalDeep' => '#8A6BAE'],
            ],
            'ocean' => [
                'key' => 'ocean',
                'name' => 'Coastal Blue',
                'tag' => 'Tepi Pantai',
                'group' => 'Pantai & Alam',
                'tier' => 'bronze',
                'bg' => '#F7FAFB',
                'ink' => '#16344A',
                'accent' => '#1F6E8C',
                'colors' => ['#1f6e8c', '#f7fafb', '#16344a'],
                'is_dark' => false,
                'desc' => 'Putih buih laut dan biru samudra dengan tipografi Marcellus yang lapang serta aksen ombak — cerah untuk resepsi tepi pantai atau kapel.',
                'motif_name' => 'Alunan Ombak Pesisir',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='56' height='20' viewBox='0 0 56 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%231f6e8c' stroke-width='0.8' stroke-opacity='0.22'%3E%3Cpath d='M4 12c5-5 9-5 14 0s9 5 14 0 9-5 14 0'/%3E%3Cpath d='M4 17c4-3 7-3 10 0' opacity='0.6'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="62" height="14" viewBox="0 0 62 14" fill="none" stroke="currentColor" stroke-width="1.1" aria-hidden="true"><path d="M2 9c5-6 11-6 16 0s11 6 16 0 11-6 16 0 8 4 10 2"/><path d="M2 13c5-4 9-4 13 0" opacity="0.5" stroke-width="0.9"/></svg>',
                'card_ornament_svg' => '<svg width="54" height="13" viewBox="0 0 62 14" fill="none" stroke="#1F6E8C" stroke-width="1.1"><path d="M2 9c5-6 11-6 16 0s11 6 16 0 11-6 16 0 8 4 10 2"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Marcellus&family=Figtree:wght@400;500;600&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #16344a 0%, #1e4258 100%)',
                'btn_color' => '#f2f8fa',
                'btn_shadow' => '0 4px 12px rgba(22, 52, 74, 0.28)',
                'particles' => ['spark' => '#6FA3B8', 'sparkSoft' => '#B7D3DE', 'petal' => '#9DC2CF', 'petalDeep' => '#5E8FA3'],
            ],
            'monochrome' => [
                'key' => 'monochrome',
                'name' => 'Modern Monochrome',
                'tag' => 'Minimalis Tegas',
                'group' => 'Foto & Editorial',
                'tier' => 'bronze',
                'bg' => '#FAFAF8',
                'ink' => '#1D1D1B',
                'accent' => '#262624',
                'colors' => ['#1d1d1b', '#fafaf8', '#6e6e6a'],
                'is_dark' => false,
                'desc' => 'Hitam putih bergaya majalah editorial dengan Space Grotesk, nomor bab otomatis, dan bayangan tegas untuk pasangan urban masa kini.',
                'motif_name' => 'Garis Editorial Kontemporer',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='60' height='24' viewBox='0 0 60 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%231d1d1b' stroke-width='0.8' stroke-opacity='0.18'%3E%3Cpath d='M4 12h20M36 12h20'/%3E%3Cpath d='M30 6l6 6-6 6-6-6z'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="60" height="12" viewBox="0 0 60 12" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M2 6h20M38 6h20"/><path d="M30 1l5 5-5 5-5-5z"/></svg>',
                'card_ornament_svg' => '<svg width="52" height="11" viewBox="0 0 60 12" fill="none" stroke="#262624" stroke-width="1"><path d="M2 6h20M38 6h20"/><path d="M30 1l5 5-5 5-5-5z"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #1d1d1b 0%, #35352f 100%)',
                'btn_color' => '#fafaf8',
                'btn_shadow' => '0 4px 12px rgba(29, 29, 27, 0.3)',
                'particles' => ['spark' => '#8A8A86', 'sparkSoft' => '#C6C6C2', 'petal' => '#B0B0AC', 'petalDeep' => '#7E7E7A'],
            ],
            'peach' => [
                'key' => 'peach',
                'name' => 'Peach Blossom',
                'tag' => 'Pastel Manis',
                'group' => 'Romantis',
                'tier' => 'bronze',
                'bg' => '#FFF6EF',
                'ink' => '#53382C',
                'accent' => '#C4694F',
                'colors' => ['#c4694f', '#fff6ef', '#53382c'],
                'is_dark' => false,
                'desc' => 'Peach lembut dengan ornamen bunga blossom garis tipis — manis, bersahaja, dan tepat untuk akad nikah, lamaran, hingga intimate wedding.',
                'motif_name' => 'Blossom Peach',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23c4694f' stroke-width='0.7' stroke-opacity='0.15'%3E%3Cellipse cx='22' cy='12' rx='3.2' ry='6.5'/%3E%3Cellipse cx='22' cy='12' rx='3.2' ry='6.5' transform='rotate(72 22 22)'/%3E%3Cellipse cx='22' cy='12' rx='3.2' ry='6.5' transform='rotate(144 22 22)'/%3E%3Cellipse cx='22' cy='12' rx='3.2' ry='6.5' transform='rotate(216 22 22)'/%3E%3Cellipse cx='22' cy='12' rx='3.2' ry='6.5' transform='rotate(288 22 22)'/%3E%3Ccircle cx='22' cy='22' r='1.4' fill='%23c4694f' fill-opacity='0.2' stroke='none'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="56" height="16" viewBox="0 0 56 16" fill="none" stroke="currentColor" stroke-width="0.95" aria-hidden="true"><ellipse cx="28" cy="4.6" rx="2.4" ry="4"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(72 28 8)"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(144 28 8)"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(216 28 8)"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(288 28 8)"/><circle cx="28" cy="8" r="1.1" fill="currentColor" stroke="none"/><path d="M4 8h12M40 8h12" stroke-opacity="0.65"/></svg>',
                'card_ornament_svg' => '<svg width="46" height="13" viewBox="0 0 56 16" fill="none" stroke="#C4694F" stroke-width="0.95"><ellipse cx="28" cy="4.6" rx="2.4" ry="4"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(72 28 8)"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(144 28 8)"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(216 28 8)"/><ellipse cx="28" cy="4.6" rx="2.4" ry="4" transform="rotate(288 28 8)"/><circle cx="28" cy="8" r="1.1" fill="#C4694F" stroke="none"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Faustina:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Figtree:wght@400;500;600&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #c4694f 0%, #a95340 100%)',
                'btn_color' => '#fff8f2',
                'btn_shadow' => '0 4px 12px rgba(196, 105, 79, 0.3)',
                'particles' => ['spark' => '#E0A087', 'sparkSoft' => '#F1C6B3', 'petal' => '#E7AF98', 'petalDeep' => '#B65F45'],
            ],
            'mocha' => [
                'key' => 'mocha',
                'name' => 'Mocha Latte',
                'tag' => 'Hangat & Trendy',
                'group' => 'Foto & Editorial',
                'tier' => 'silver',
                'bg' => '#F4EDE2',
                'ink' => '#3D2E22',
                'accent' => '#7A5A3E',
                'colors' => ['#7a5a3e', '#f4ede2', '#3d2e22'],
                'is_dark' => false,
                'desc' => 'Cokelat latte bertemu krim santan — palet hangat kekinian dengan serif ramping Prata untuk resepsi modern yang tenang.',
                'motif_name' => 'Lengkung Latte',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%237a5a3e' stroke-width='0.75' stroke-opacity='0.14'%3E%3Cpath d='M8 36a14 14 0 0 1 28 0'/%3E%3Cpath d='M14 36a8 8 0 0 1 16 0'/%3E%3Cpath d='M22 6v5'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="56" height="16" viewBox="0 0 56 16" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M15 13.5a9.5 9.5 0 0 1 19 0"/><path d="M20.5 13.5a4 4 0 0 1 7 0"/><path d="M24.5 1.5v3.5"/><path d="M2 13.5h8M38 13.5h8" stroke-opacity="0.65"/></svg>',
                'card_ornament_svg' => '<svg width="48" height="14" viewBox="0 0 56 16" fill="none" stroke="#7A5A3E" stroke-width="1"><path d="M15 13.5a9.5 9.5 0 0 1 19 0"/><path d="M20.5 13.5a4 4 0 0 1 7 0"/><path d="M24.5 1.5v3.5"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Prata&family=Karla:ital,wght@0,400;0,500;0,600;1,400&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #6f5138 0%, #8a6a4f 100%)',
                'btn_color' => '#f8f2e9',
                'btn_shadow' => '0 4px 12px rgba(111, 81, 56, 0.3)',
                'particles' => ['spark' => '#B08D67', 'sparkSoft' => '#D8C3A9', 'petal' => '#C7A98C', 'petalDeep' => '#8A6A4F'],
            ],
            'senja' => [
                'key' => 'senja',
                'name' => 'Senja',
                'tag' => 'Album Foto',
                'group' => 'Foto & Editorial',
                'tier' => 'gold',
                'bg' => '#462820',
                'ink' => '#FFF6E5',
                'accent' => '#ECAE7E',
                'colors' => ['#462820', '#ecae7e', '#fff6e5'],
                'is_dark' => true,
                'desc' => 'Foto berdua memenuhi layar pembuka. Geser album untuk melihat momen lainnya, atau langsung konfirmasi kehadiran.',
                'motif_name' => 'Cahaya Sore',
                'motif_svg' => 'none',
                'ornament_svg' => '<svg width="62" height="18" viewBox="0 0 62 18" stroke="currentColor" fill="none" aria-hidden="true"><path d="M2 13h58M21 13a10 10 0 0 1 20 0M23 16h16"/></svg>',
                'card_ornament_svg' => '<svg width="50" height="16" viewBox="0 0 50 16" stroke="#ecae7e" fill="none"><path d="M0 13h50M15 13a10 10 0 0 1 20 0"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,wght@0,400;1,400&family=Jost:wght@400;500;600&display=swap',
                'btn_gradient' => 'linear-gradient(#fce6c6, #fce6c6)',
                'btn_color' => '#462820',
                'btn_shadow' => 'none',
                'particles' => ['spark' => '#BC7758', 'sparkSoft' => '#ECAE7E', 'petal' => '#DFA47C', 'petalDeep' => '#A96148'],
            ],
            'onyx' => [
                'key' => 'onyx',
                'name' => 'Black Onyx',
                'tag' => 'Malam Mewah',
                'group' => 'Klasik & Ballroom',
                'tier' => 'gold',
                'bg' => '#0D0C0A',
                'ink' => '#EFE9DC',
                'accent' => '#C9A24B',
                'colors' => ['#c9a24b', '#0d0c0a', '#efe9dc'],
                'is_dark' => true,
                'desc' => 'Hitam onyx pekat dengan aksen emas champagne dan kisi berlian tipis — koleksi paling mewah untuk resepsi malam yang formal dan bergaya.',
                'motif_name' => 'Kisi Berlian Onyx',
                'motif_svg' => "url(\"data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23c9a24b' stroke-width='0.7' stroke-opacity='0.16'%3E%3Cpath d='M22 4L40 22L22 40L4 22Z'/%3E%3Cpath d='M22 14L30 22L22 30L14 22Z'/%3E%3C/g%3E%3C/svg%3E\")",
                'ornament_svg' => '<svg width="58" height="16" viewBox="0 0 58 16" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><path d="M29 1.5l6.5 6.5-6.5 6.5-6.5-6.5z"/><path d="M29 5l3 3-3 3-3-3z"/><path d="M4 8h13M41 8h13" stroke-opacity="0.65"/></svg>',
                'card_ornament_svg' => '<svg width="52" height="14" viewBox="0 0 58 16" fill="none" stroke="#C9A24B" stroke-width="1"><path d="M29 1.5l6.5 6.5-6.5 6.5-6.5-6.5z"/><path d="M29 5l3 3-3 3-3-3z"/></svg>',
                'font_url' => 'https://fonts.googleapis.com/css2?family=Italiana&family=Jost:wght@300;400;500&display=swap',
                'btn_gradient' => 'linear-gradient(135deg, #c9a24b 0%, #a8842c 100%)',
                'btn_color' => '#141109',
                'btn_shadow' => '0 4px 12px rgba(201, 162, 75, 0.32)',
                'particles' => ['spark' => '#C9A24B', 'sparkSoft' => '#E4C87F', 'petal' => '#B08C33', 'petalDeep' => '#8A6B1F'],
            ],
            'daisy' => self::illustratedTheme(
                'daisy', 'Aster Pagi', 'Bunga & Kebun', 'bronze', 'Bunga Aster',
                'Kelopak putih dan bidang kuning mentega untuk akad pagi di taman.',
                ['#fff8d9', '#40381d', '#866014'], 'Fraunces',
                'M22 18C5-2 39-2 22 18C42-2 48 27 26 22C48 30 26 49 23 26C19 50-2 30 18 23C-5 27 2-2 22 18ZM22 17a5 5 0 1 0 .1 0M22 27v14q-12-1-12-9q10 0 12 9', 'sketch',
            ),
            'puncak' => self::illustratedTheme(
                'puncak', 'Puncak Kabut', 'Pantai & Alam', 'bronze', 'Garis Gunung',
                'Siluet pegunungan bertumpuk di bawah nama pasangan, seperti sketsa di buku perjalanan.',
                ['#edf4f2', '#183737', '#296461'], 'Lora',
                'M1 29 14 11 27 30M13 26 26 7 43 29M6 31q15-4 32 1M2 36q17-3 30 0M11 17l4 1 2-3M23 12l3 3 3-2', 'sketch',
            ),
            'perangko' => self::illustratedTheme(
                'perangko', 'Kartu Pos', 'Foto & Editorial', 'bronze', 'Tepi Perangko',
                'Foto bertepi perangko, cap pos, dan tanggal bergaya mesin tik.',
                ['#fff4e5', '#40281e', '#9f402e'], 'Courier Prime',
                'M5 7h34v30H5zM6 10l16 13 16-13M6 35l12-15m8 0 12 15M30 4a6 6 0 1 0 .1 0', 'photo',
            ),
            'linen' => self::illustratedTheme(
                'linen', 'Linen Putih', 'Klasik & Ballroom', 'bronze', 'Lipat Kertas',
                'Kertas putih, garis lipatan, dan sepasang cincin dengan nama dalam huruf klasik.',
                ['#fcfaf5', '#35332d', '#796344'], 'Bodoni Moda',
                'M16 13a10 10 0 1 0 .1 0M28 13a10 10 0 1 0 .1 0M16 13l-4-5 4-3 4 3Z', 'sketch',
            ),
            'kincir' => self::illustratedTheme(
                'kincir', 'Kincir Angin', 'Bunga & Kebun', 'bronze', 'Piknik',
                'Kincir merah muda dalam bingkai kotak-kotak untuk pesta keluarga yang santai.',
                ['#fdf0ef', '#522637', '#97344a'], 'Bree Serif',
                'M22 42V22L7 4h15v18L40 7v15H22l15 17H22V22L4 36V22Z', 'sketch',
            ),
            'pasir' => self::illustratedTheme(
                'pasir', 'Pasir Putih', 'Pantai & Alam', 'bronze', 'Kerang Laut',
                'Lengkung cangkang kerang dan warna pasir membingkai suasana pernikahan di pantai.',
                ['#fcf3df', '#523d29', '#925434'], 'Forum',
                'M18 35Q-3 24 7 14Q8 7 15 10Q22 2 29 10Q36 7 37 14Q47 24 26 35ZM22 34V9M19 33 9 14M25 33l10-19M20 34l-5-23M24 34l5-23M17 38h10', 'sketch',
            ),
            'catur' => self::illustratedTheme(
                'catur', 'Kotak Biru', 'Foto & Editorial', 'bronze', 'Cetak Grafis',
                'Pola papan catur biru kobalt mengapit potret persegi dan judul tebal.',
                ['#f0f4ff', '#122556', '#204abe'], 'Space Grotesk',
                'M6 6h32v32H6zM6 17h32M6 27h32M17 6v32M27 6v32M6 6l11 11m10 10 11 11M6 38l11-11M27 17 38 6', 'photo',
            ),
            'merpati' => self::illustratedTheme(
                'merpati', 'Dua Merpati', 'Romantis', 'bronze', 'Sepasang Burung',
                'Dua burung saling menghadap di atas nama pasangan dengan aksen biru porselen.',
                ['#eff5fa', '#192f45', '#295b81'], 'Cormorant Garamond',
                'M22 16Q14 6 12 21L3 14Q2 35 18 32Q8 29 22 16ZM22 16Q30 6 32 21L41 14Q42 35 26 32Q36 29 22 16ZM22 32v7', 'sketch',
            ),
            'buluh' => self::illustratedTheme(
                'buluh', 'Rumpun Bambu', 'Adat Nusantara', 'bronze', 'Daun Bambu',
                'Sapuan hijau bambu di tepi potret dengan nama dan tanggal rata kiri.',
                ['#e5efdf', '#233823', '#3f6434'], 'Alegreya',
                'M12 41 20 3M13 32l6 1M15 21l6 1M17 11l6 1M17 22Q29 6 41 11Q35 21 17 22Q34 21 37 33Q23 31 17 22M17 15Q4 16 4 4Q16 7 17 15', 'photo',
            ),
            'hati' => self::illustratedTheme(
                'hati', 'Coretan Hati', 'Romantis', 'bronze', 'Gambar Tangan',
                'Coretan hati merah dan tulisan tangan seperti pesan singkat di kertas catatan.',
                ['#fff5ee', '#442825', '#ab2834'], 'Caveat',
                'M21 36Q-5 13 10 8Q19 4 22 17Q31 1 38 11Q43 18 21 36ZM5 39Q25 35 40 38', 'sketch',
            ),
            'polaroid' => self::illustratedTheme(
                'polaroid', 'Album Instan', 'Foto & Editorial', 'silver', 'Cetak Instan',
                'Potret berbingkai putih dengan tanggal tulisan tangan dan album foto berselang-seling.',
                ['#eae2d4', '#392e28', '#825637'], 'Kalam',
                'M8 4h28v36H8zM12 8h20v20H12zM15 34q8-4 14 0', 'photo',
            ),
            'majalah' => self::illustratedTheme(
                'majalah', 'Edisi Kita', 'Foto & Editorial', 'silver', 'Sampul Majalah',
                'Nama kalian menjadi judul majalah di atas potret lebar, lengkap dengan nomor edisi.',
                ['#f5f2ef', '#161616', '#973229'], 'Bodoni Moda',
                'M5 4h34v36H5zM9 10h26M9 16h13v18H9zM25 16h10m-10 6h10m-10 6h10m-10 6h7', 'photo',
            ),
            'tiket' => self::illustratedTheme(
                'tiket', 'Tiket Berdua', 'Foto & Editorial', 'silver', 'Tiket Bioskop',
                'Potret panorama, garis sobek, dan nomor kursi untuk pasangan yang gemar menonton film.',
                ['#fff1cf', '#412b21', '#9b391e'], 'Barlow Condensed',
                'M3 11h38v7a4 4 0 0 0 0 8v7H3v-7a4 4 0 0 0 0-8ZM30 11v22M13 17v10l9-5Z', 'photo',
            ),
            'buku' => self::illustratedTheme(
                'buku', 'Bab Pertama', 'Romantis', 'silver', 'Novel Klasik',
                'Potret seperti sampul novel dengan penanda halaman merah dan judul bab berhuruf miring.',
                ['#fcf5e8', '#442d20', '#8a3026'], 'Libre Baskerville',
                'M22 12Q13 6 3 9v24q10-3 19 3q9-6 19-3V9Q31 6 22 12V36M29 9v12l3-3 3 3V8', 'photo',
            ),
            'kamelia' => self::illustratedTheme(
                'kamelia', 'Kamelia', 'Bunga & Kebun', 'silver', 'Bunga Merah',
                'Bingkai oval dan ronce kamelia merah tua memberi kesan potret keluarga klasik.',
                ['#fff0ed', '#53202c', '#902541'], 'Playfair Display',
                'M22 9C28-3 40 9 34 16C47 19 40 35 30 32C28 44 12 42 13 31C0 34-1 16 10 15C7 3 20 0 22 9ZM22 15a7 7 0 1 0 .1 0', 'photo',
            ),
            'wisteria-lengkung' => self::illustratedTheme(
                'wisteria-lengkung', 'Wisteria', 'Bunga & Kebun', 'silver', 'Bunga Gantung',
                'Rangkaian bunga ungu menjuntai di atas foto berlengkung seperti jendela taman.',
                ['#f2ebfa', '#352247', '#734188'], 'Spectral',
                'M4 6q18 7 36 0M12 8v19m10-17v29M32 8v22M12 16q-12-7 0 7q12-14 0-7M22 21q-15-7 0 9q15-16 0-9M32 14q-12-6 0 8q12-14 0-8', 'photo',
            ),
            'beludru' => self::illustratedTheme(
                'beludru', 'Bilik Foto', 'Foto & Editorial', 'silver', 'Foto Studio',
                'Latar merah teater, potret hitam putih, dan bingkai berundak khas studio lama.',
                ['#451a25', '#fbecdc', '#ffcb94'], 'DM Serif Display',
                'M4 10h36v25H4zM11 10l4-5h14l4 5M22 14a8 8 0 1 0 .1 0M32 15h4', 'photo',
            ),
            'laguna' => self::illustratedTheme(
                'laguna', 'Laguna', 'Pantai & Alam', 'silver', 'Jendela Kapal',
                'Potret bulat seperti jendela kapal, garis lintang, dan aksen biru laguna.',
                ['#dff2f2', '#0b3746', '#136379'], 'Marcellus',
                'M22 5a17 17 0 1 0 .1 0M22 10a12 12 0 1 0 .1 0M10 24q6-6 12 0t12 0M22 1v6m0 30v6M1 22h6m30 0h6', 'photo',
            ),
            'vitra' => self::illustratedTheme(
                'vitra', 'Jendela Katedral', 'Klasik & Ballroom', 'silver', 'Lengkung Gotik',
                'Foto dalam jendela runcing dengan garis perunggu dan judul bergaya prasasti.',
                ['#f8eddf', '#482d23', '#81562a'], 'Cinzel',
                'M6 39V22Q7 9 22 3Q37 9 38 22V39ZM22 4v35M6 22h32M7 38q0-14 15-16q15 2 15 16M22 10a5 5 0 1 0 .1 0', 'photo',
            ),
            'kipas' => self::illustratedTheme(
                'kipas', 'Kipas Bali', 'Adat Nusantara', 'silver', 'Kipas Lipat',
                'Pola lipatan kipas dan bingkai bertingkat dalam warna jingga serta cokelat kayu.',
                ['#f9e4ce', '#502709', '#953d17'], 'Cormorant Upright',
                'M22 37 2 15Q22-4 42 15ZM22 37 9 10M22 37 16 8M22 37V6M22 37 28 8M22 37 35 10M8 22Q22 9 36 22', 'photo',
            ),
            'teratai' => self::illustratedTheme(
                'teratai', 'Telaga Teratai', 'Bunga & Kebun', 'gold', 'Lotus Mekar',
                'Kelopak teratai membuka perlahan di atas riak telaga hijau giok.',
                ['#0c3838', '#fff3dc', '#f6c68d'], 'Marcellus',
                'M22 34Q-1 33 3 13Q18 13 22 34Q26 13 41 13Q45 33 22 34Q8 16 22 4Q36 16 22 34M7 38h30', 'emblem',
            ),
            'pinisi' => self::illustratedTheme(
                'pinisi', 'Pinisi', 'Adat Nusantara', 'gold', 'Layar Sulawesi',
                'Pinisi berlayar di atas ombak biru gelap dengan aksen tembaga.',
                ['#102e46', '#fff3da', '#ffb87f'], 'Cormorant Upright',
                'M3 28h38L32 36H11ZM20 27V4L5 25H20M24 27V8l13 17H24M4 40q9-3 18 0t18 0', 'emblem',
            ),
            'lentera' => self::illustratedTheme(
                'lentera', 'Seribu Lentera', 'Romantis', 'gold', 'Cahaya Lampion',
                'Lentera berayun dan berpendar di antara rumbai emas berlatar merah delima.',
                ['#521426', '#ffe9d0', '#ffd384'], 'Lora',
                'M15 7h14M15 33h14M22 1v6M22 33v9M15 7q-18 13 0 26h14q18-13 0-26ZM18 7q-9 13 0 26M26 7q9 13 0 26', 'emblem',
            ),
            'merak' => self::illustratedTheme(
                'merak', 'Merak Priangan', 'Adat Nusantara', 'gold', 'Bulu Merak',
                'Kipas bulu merak mengembang dalam gradasi hijau zamrud dan biru tua.',
                ['#072e38', '#e8f6ed', '#90e5cb'], 'Cinzel',
                'M22 41Q-6 29 22 3Q50 29 22 41ZM22 34Q7 24 22 13Q37 24 22 34ZM22 29a4 4 0 1 0 .1-8a4 4 0 1 0-.1 8', 'emblem',
            ),
            'bianglala' => self::illustratedTheme(
                'bianglala', 'Bianglala', 'Romantis', 'gold', 'Pasar Malam',
                'Roda berputar dengan kabin kecil yang tetap tegak di langit biru malam.',
                ['#241e4b', '#fdf0ee', '#ffb9cd'], 'Fraunces',
                'M22 3a16 16 0 1 0 .1 0M22 3v32M6 19h32M11 8l22 22M11 30 33 8M13 41l9-22 9 22', 'emblem',
            ),
            'rasi' => self::illustratedTheme(
                'rasi', 'Peta Bintang', 'Pantai & Alam', 'gold', 'Langit Selatan',
                'Lintasan planet berlapis dan bintang berkilau mengitari matahari kecil.',
                ['#101831', '#f5f0ff', '#b6caff'], 'Bodoni Moda',
                'M22 6a16 16 0 1 0 .1 0M22 16a6 6 0 1 0 .1 0M3 29Q1 21 19 15T41 15Q43 23 25 29T3 29', 'emblem',
            ),
            'deco' => self::illustratedTheme(
                'deco', 'Grand Deco', 'Klasik & Ballroom', 'gold', 'Art Deco',
                'Garis emas menyusun gerbang berundak seperti pintu masuk gedung pesta tahun 1920-an.',
                ['#241d1a', '#fbf0d2', '#f6d08c'], 'Italiana',
                'M4 40V16h6V9h6V4h12v5h6v7h6v24M12 40V20h5v-6h10v6h5v20M22 40V4', 'emblem',
            ),
            'kupu' => self::illustratedTheme(
                'kupu', 'Taman Kupu', 'Bunga & Kebun', 'gold', 'Sayap Sutra',
                'Sepasang sayap bermotif renda mengepak di tengah taman ungu senja.',
                ['#39254b', '#ffeef6', '#f5bede'], 'Playfair Display',
                'M22 23Q0-12 5 18Q5 24 15 23Q1 40 15 37Q22 36 22 23Q44-12 39 18Q39 24 29 23Q43 40 29 37Q22 36 22 23M22 14v20', 'emblem',
            ),
            'arunika' => self::illustratedTheme(
                'arunika', 'Arunika', 'Pantai & Alam', 'gold', 'Puncak Fajar',
                'Matahari terbit di balik tiga lapis pegunungan yang bergeser perlahan.',
                ['#402238', '#fff2dc', '#ffb285'], 'DM Serif Display',
                'M2 35 17 15 29 35M20 23 29 13 42 35M14 13a9 9 0 0 1 17-3M5 39h34', 'emblem',
            ),
            'lonceng' => self::illustratedTheme(
                'lonceng', 'Dentang Dua', 'Klasik & Ballroom', 'gold', 'Lonceng Pesta',
                'Dua lonceng perak berayun di bawah simpul pita pada latar hijau cemara.',
                ['#12352f', '#f4f7f0', '#cce9e2'], 'Libre Baskerville',
                'M7 31h30Q32 26 32 18a10 10 0 0 0-20 0Q12 26 7 31ZM18 35q4 8 8 0M22 3v5', 'emblem',
            ),
            'rona' => self::illustratedTheme(
                'rona', 'Rona Peoni', 'Romantis', 'gold', 'Mawar Pudar',
                'Foto selebar layar dengan semburat merah muda dan kelopak peoni yang perlahan terbuka.',
                ['#fff3ef', '#542738', '#913f5c'], 'Bodoni Moda',
                'M22 36Q-7 17 10 9Q17 5 22 15Q28 3 36 11Q46 21 22 36Z', 'portrait',
            ) + ['preview_photo' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=900&auto=format&fit=crop&q=80'],
            'perak' => self::illustratedTheme(
                'perak', 'Gelatin Perak', 'Foto & Editorial', 'gold', 'Potret Monokrom',
                'Potret hitam putih dan nama bergaya tanda tangan, dengan kilau halus pada dua cincin.',
                ['#faf9f6', '#202020', '#393735'], 'Great Vibes',
                'M16 12a10 10 0 1 0 .1 0M28 12a10 10 0 1 0 .1 0', 'portrait',
            ) + ['preview_photo' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=900&auto=format&fit=crop&q=80'],
            'nila' => self::illustratedTheme(
                'nila', 'Nila Porselen', 'Foto & Editorial', 'gold', 'Biru Porselen',
                'Potret tegak dalam bingkai biru tua. Garis perak membentuk lengkung di atas nama kalian.',
                ['#192f4b', '#f4f7ff', '#c4dbf8'], 'Italiana',
                'M6 38V20a16 16 0 1 1 32 0v18ZM11 36V20a11 11 0 1 1 22 0v16', 'portrait',
            ) + ['preview_photo' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=900&auto=format&fit=crop&q=80'],
            'delima' => self::illustratedTheme(
                'delima', 'Sutra Delima', 'Klasik & Ballroom', 'gold', 'Sutra Merah',
                'Cahaya keemasan menyusuri hiasan sutra di atas foto bernuansa hangat dan merah anggur.',
                ['#56142b', '#fff4de', '#f6d79e'], 'Marcellus',
                'M22 3 39 22 22 41 5 22ZM22 10 33 22 22 34 11 22Z', 'portrait',
            ) + ['preview_photo' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=900&auto=format&fit=crop&q=80'],
            'serambi' => self::illustratedTheme(
                'serambi', 'Serambi Hijau', 'Bunga & Kebun', 'gold', 'Taman Terbuka',
                'Nama berhuruf sambung di atas foto taman, diapit dua tangkai daun yang berayun pelan.',
                ['#edf3e9', '#15392a', '#25553c'], 'Allura',
                'M7 37Q13 14 37 7Q30 30 7 37ZM7 37 28 16', 'portrait',
            ) + ['preview_photo' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=900&auto=format&fit=crop&q=80'],
        ];
    }

    /**
     * Quality tiers that map themes to pricing packages (bronze < silver < gold).
     *
     * @return array<string, array<string, string>>
     */
    public static function tierCatalog(): array
    {
        return [
            'bronze' => [
                'key' => 'bronze',
                'label' => 'Koleksi Bronze',
                'description' => 'Suka desain sederhana bernuansa alam? Sketsa daun di Zaitun cocok untuk akad yang hangat, sementara Kebun Jeruk memberi kesan ceria untuk resepsi siang hari.',
                'note' => 'Garis bersih, warna lembut, dan ilustrasi kecil untuk undangan yang sederhana.',
            ],
            'silver' => [
                'key' => 'silver',
                'label' => 'Koleksi Silver',
                'description' => 'Jadikan foto dan cerita kalian pusat perhatian. Bingkai Film memberi kesan nostalgia, sementara Koran Minggu menampilkan kisah cinta kalian sebagai berita utama.',
                'note' => 'Bingkai foto, tipografi editorial, dan detail romantis yang menonjolkan cerita kalian.',
            ],
            'gold' => [
                'key' => 'gold',
                'label' => 'Koleksi Gold',
                'description' => 'Sambut tamu dengan animasi sejak sampul pertama. Di Pendopo Biru, burung melintas di atas joglo. Di Purnama, cahaya mengitari bulan sabit.',
                'note' => 'Dari potret minimalis dan monogram hingga ilustrasi adat dengan detail berlapis.',
            ],
        ];
    }

    /**
     * Return themes grouped by category for Admin Settings Studio.
     *
     * @return array<string, list<array<string, mixed>>>
     */
    public static function groupedThemeCatalog(): array
    {
        $grouped = [];
        foreach (self::themeCatalog() as $theme) {
            $groupName = $theme['group'] ?? 'Koleksi Tema Undangan';
            $grouped[$groupName][] = $theme;
        }

        return $grouped;
    }

    /**
     * Get or create the singleton instance or fetch by slug.
     */
    public static function getSettings(?string $slug = null): self
    {
        if (! empty($slug)) {
            $event = self::where('slug', $slug)->first();
            if ($event) {
                return $event;
            }
        }

        // Return first active event or create default
        $event = self::where('is_active', true)->first();
        if ($event) {
            return $event;
        }

        $defaultGallery = [
            [
                'url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Upacara Janji Suci',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Cincin & Doa Bersama',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Senyuman Bahagia',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Kisah Menuju Selamanya',
            ],
        ];

        return self::create([
            'slug' => 'rizky-dinda',
            'client_code' => 'CL-001',
            'client_name' => 'Pernikahan Rizky & Dinda',
            'is_active' => true,
            'groom_name' => 'Rizky Pratama, M.Kom',
            'groom_nickname' => 'Rizky',
            'groom_child_order' => 'Putra kedua dari',
            'groom_parents' => 'Bpk. Bambang Sudrajat & Ibu Ratna Sari',
            'bride_name' => 'Adinda Larasati, S.Ds',
            'bride_nickname' => 'Dinda',
            'bride_child_order' => 'Putri pertama dari',
            'bride_parents' => 'Bpk. Hendra Wijaya & Ibu Siti Fatimah',
            'wedding_date' => '2026-11-20',
            'quote' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang.',
            'quote_source' => 'QS. Ar-Rum: 21',
            'akad_title' => 'Akad Nikah',
            'akad_date' => '2026-11-20',
            'akad_time' => '08:00 - 10:00 WIB',
            'akad_location' => 'The Grand Ballroom Pavilion',
            'akad_address' => 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat',
            'reception_title' => 'Resepsi Pernikahan',
            'reception_date' => '2026-11-20',
            'reception_time' => '11:00 - 14:00 WIB',
            'reception_location' => 'The Grand Ballroom Pavilion',
            'reception_address' => 'Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat',
            'maps_url' => 'https://maps.google.com',
            'akad_maps_url' => 'https://maps.google.com',
            'reception_maps_url' => 'https://maps.google.com',
            'bank_name' => 'BCA',
            'bank_account' => '8420194829',
            'bank_holder' => 'Adinda Larasati',
            'theme' => 'gold',
            'background_type' => 'preset',
            'custom_bg_url' => null,
            'custom_bg_style' => 'repeat',
            'custom_bg_opacity' => 15,
            'animation_effect' => 'petals',
            'particle_density' => 35,
            'cover_photo_url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
            'cover_overlay' => 50,
            'gallery_photos' => $defaultGallery,
        ]);
    }
}
