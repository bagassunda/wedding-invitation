<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        if (! empty($this->avatar_initials)) {
            return strtoupper(substr($this->avatar_initials, 0, 2));
        }

        if (empty($this->names)) {
            return 'W';
        }

        $parts = preg_split('/[\s&,]+/', trim($this->names));
        $initials = '';
        foreach ($parts as $p) {
            if (! empty($p)) {
                $initials .= mb_substr($p, 0, 1);
                if (mb_strlen($initials) >= 2) {
                    break;
                }
            }
        }

        return strtoupper($initials ?: mb_substr($this->names, 0, 1));
    }

    /** @return Collection<int, self> */
    public static function getApproved(): Collection
    {
        return self::where('is_approved', true)
            ->orderByDesc('is_featured')
            ->latest()
            ->get();
    }
}
