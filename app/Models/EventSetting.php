<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'client_code',
        'client_name',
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

    protected $casts = [
        'gallery_photos' => 'array',
        'bank_accounts' => 'array',
        'particle_density' => 'integer',
        'cover_overlay' => 'integer',
        'custom_bg_opacity' => 'integer',
        'active_period_months' => 'integer',
        'expires_at' => 'date',
        'is_active' => 'boolean',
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
        static::saving(function ($event) {
            if ($event->auto_delete_mode !== 'disabled' && empty($event->expires_at)) {
                $baseDate = !empty($event->wedding_date) ? \Carbon\Carbon::parse($event->wedding_date) : now();
                $months = (int)($event->active_period_months ?: 3);
                $event->expires_at = $baseDate->copy()->addMonths($months)->toDateString();
            }
        });
    }

    /**
     * Check if the event invitation has expired.
     */
    public function isExpired(): bool
    {
        if (!$this->is_active) {
            return true;
        }

        if ($this->auto_delete_mode === 'disabled') {
            return false;
        }

        if ($this->expires_at) {
            $expiryDate = \Carbon\Carbon::parse($this->expires_at)->endOfDay();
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

        $expiryDate = \Carbon\Carbon::parse($this->expires_at)->endOfDay();
        return (int)ceil(now()->diffInDays($expiryDate, false));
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
        if (!empty($this->bank_accounts) && is_array($this->bank_accounts)) {
            $cleaned = array_values(array_filter($this->bank_accounts, function ($acc) {
                return is_array($acc) && (!empty($acc['bank_name']) || !empty($acc['bank_account']));
            }));
            if (!empty($cleaned)) {
                return $cleaned;
            }
        }

        $list = [];
        if (!empty($this->bank_name) || !empty($this->bank_account)) {
            $list[] = [
                'bank_name' => $this->bank_name ?? 'BCA',
                'bank_account' => $this->bank_account ?? '8420194829',
                'bank_holder' => $this->bank_holder ?? ($this->bride_name ?? 'Adinda Larasati'),
            ];
        }

        if (!empty($this->secondary_bank_name) || !empty($this->secondary_bank_account)) {
            $list[] = [
                'bank_name' => $this->secondary_bank_name,
                'bank_account' => $this->secondary_bank_account ?? '',
                'bank_holder' => $this->secondary_bank_holder ?? '',
            ];
        }

        if (empty($list)) {
            $list[] = [
                'bank_name' => 'BCA',
                'bank_account' => '8420194829',
                'bank_holder' => 'Adinda Larasati',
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

    /**
     * Base Invitation URL for this event.
     */
    public function getInvitationBaseUrlAttribute(): string
    {
        return url('/' . $this->slug);
    }

    /**
     * Generator URL for this event.
     */
    public function getGeneratorUrlAttribute(): string
    {
        return url('/generator/' . $this->slug);
    }

    /**
     * Get or create the singleton instance or fetch by slug.
     */
    public static function getSettings(?string $slug = null): self
    {
        if (!empty($slug)) {
            $event = self::where('slug', $slug)->first();
            if ($event) return $event;
        }

        // Return first active event or create default
        $event = self::where('is_active', true)->first();
        if ($event) return $event;

        $defaultGallery = [
            [
                'url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Upacara Janji Suci'
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Cincin & Doa Bersama'
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Senyuman Bahagia'
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Kisah Menuju Selamanya'
            ]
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
