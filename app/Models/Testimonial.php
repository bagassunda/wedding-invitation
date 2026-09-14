<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'names',
        'wedding_city',
        'package_used',
        'rating',
        'message',
        'avatar_initials',
        'is_approved',
        'is_featured',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Get 2-letter uppercase initials for avatar display.
     */
    public function getInitialsAttribute(): string
    {
        if (!empty($this->avatar_initials)) {
            return strtoupper(substr($this->avatar_initials, 0, 2));
        }

        if (empty($this->names)) {
            return 'W';
        }

        $parts = preg_split('/[\s&,]+/', trim($this->names));
        $initials = '';
        foreach ($parts as $p) {
            if (!empty($p)) {
                $initials .= mb_substr($p, 0, 1);
                if (mb_strlen($initials) >= 2) break;
            }
        }

        return strtoupper($initials ?: mb_substr($this->names, 0, 1));
    }

    /**
     * Get approved testimonials for public display on the pricing landing page.
     */
    public static function getApproved()
    {
        // Check if table exists (handles environments before migration)
        try {
            $list = self::where('is_approved', true)
                ->orderByDesc('is_featured')
                ->latest()
                ->get();

            if ($list->isNotEmpty()) {
                return $list;
            }

            // Seed default if table is empty
            return self::seedDefaultTestimonials();
        } catch (\Throwable $e) {
            // Fallback array if table not yet migrated
            return collect(self::defaultData());
        }
    }

    /**
     * Default testimonials data.
     */
    public static function defaultData(): array
    {
        return [
            [
                'names' => 'Rizky & Dinda',
                'wedding_city' => 'Bandung, Jawa Barat',
                'package_used' => 'Platinum Sultan VIP',
                'rating' => 5,
                'message' => 'Bagus banget undangannya! Teman-teman pada muji tema Obsidian Gold dan Platinum Diamond-nya mewah banget. Musik YouTube-nya juga langsung jalan lancar waktu dibuka. Worth it banget!',
                'avatar_initials' => 'RD',
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'names' => 'Fajar & Anisa',
                'wedding_city' => 'Jakarta Selatan',
                'package_used' => 'Gold Royal Luxury',
                'rating' => 5,
                'message' => 'Fitur generator link WhatsApp batch bener-bener penyelamat! Kirim ke 300+ tamu kantor cuma hitungan menit langsung ada nama masing-masing di undangan. Sangat recommended!',
                'avatar_initials' => 'FA',
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'names' => 'Dimas & Maya',
                'wedding_city' => 'Surabaya, Jawa Timur',
                'package_used' => 'Platinum Sultan VIP',
                'rating' => 5,
                'message' => 'Ambil Paket Platinum terima beres, adminnya ramah dan fast response banget. Revisi cepat selesai dan ada kartu buat kirim kado fisik juga. Sukses terus!',
                'avatar_initials' => 'DM',
                'is_approved' => true,
                'is_featured' => false,
            ],
            [
                'names' => 'Bagas & Clara',
                'wedding_city' => 'Yogyakarta',
                'package_used' => 'Silver Minimalist',
                'rating' => 5,
                'message' => 'Desain tema Rustic Terracotta dan Botanical Sage-nya estetik parah! Pas banget sama konsep pernikahan intimate garden kami. Tamu banyak yang kirim doa restu langsung.',
                'avatar_initials' => 'BC',
                'is_approved' => true,
                'is_featured' => false,
            ],
        ];
    }

    /**
     * Seed default testimonials into database.
     */
    public static function seedDefaultTestimonials()
    {
        $created = [];
        foreach (self::defaultData() as $item) {
            $created[] = self::create($item);
        }
        return collect($created);
    }
}
