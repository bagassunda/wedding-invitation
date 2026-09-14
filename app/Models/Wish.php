<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'guest_name',
        'relationship',
        'message',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    /**
     * Relationship: Event setting / client this wish belongs to.
     */
    public function event()
    {
        return $this->belongsTo(EventSetting::class, 'event_id');
    }
}
