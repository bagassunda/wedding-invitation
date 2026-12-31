<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'slug',
        'phone',
        'group',
        'pax',
        'status',
        'actual_pax',
        'notes',
        'is_invited',
    ];

    /**
     * Relationship: Event setting / client this guest belongs to.
     */
    public function event()
    {
        return $this->belongsTo(EventSetting::class, 'event_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($guest) {
            // Default to first event if not provided
            if (empty($guest->event_id)) {
                $guest->event_id = EventSetting::value('id') ?? 1;
            }

            if (empty($guest->slug)) {
                $baseSlug = Str::slug($guest->name) ?: 'tamu';
                $slug = $baseSlug;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $suffix = "-{$count}";
                    $slug = substr($baseSlug, 0, 255 - strlen($suffix)).$suffix;
                    $count++;
                }
                $guest->slug = $slug;
            }
        });
    }

    /**
     * Get generated invitation URL.
     */
    public function getInvitationUrlAttribute(): string
    {
        $eventSlug = $this->event->slug ?? 'rizky-dinda';

        return url('/'.$eventSlug.'?to='.urlencode($this->name));
    }

    /**
     * Get WhatsApp share text.
     */
    public function getWhatsappShareTextAttribute(): string
    {
        $url = $this->invitation_url;
        $name = $this->name;
        $setting = $this->event ?? EventSetting::getSettings();
        $groom = $setting->groom_nickname ?? 'Rizky';
        $bride = $setting->bride_nickname ?? 'Dinda';

        return "Kepada Yth. *{$name}*,\n\nTanpa mengurangi rasa hormat, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:\n\n💍 *{$groom} & {$bride}*\n\nInfo lengkap acara & konfirmasi kehadiran (RSVP) dapat diakses melalui tautan undangan berikut:\n{$url}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Anda berkenan hadir dan memberikan doa restu.\n\nTerima kasih atas perhatian dan doa hangatnya. 🙏✨";
    }

    /**
     * Get direct WhatsApp URL (opens WA app or web with pre-filled message).
     */
    public function getWhatsappDirectLinkAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->phone ?? '');
        $text = urlencode($this->whatsapp_share_text);

        if (! empty($phone)) {
            if (str_starts_with($phone, '0')) {
                $phone = '62'.substr($phone, 1);
            } elseif (str_starts_with($phone, '8')) {
                $phone = '62'.$phone;
            }

            return "https://api.whatsapp.com/send?phone={$phone}&text={$text}";
        }

        return "https://api.whatsapp.com/send?text={$text}";
    }
}
