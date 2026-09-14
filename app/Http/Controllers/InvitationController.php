<?php

namespace App\Http\Controllers;

use App\Models\EventSetting;
use App\Models\Guest;
use App\Models\Wish;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    /**
     * Show the aesthetic wedding invitation.
     */
    public function index(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = EventSetting::getSettings($eventSlug);

        // Cek apakah acara / link undangan sudah kedaluwarsa (Expired)
        if ($setting->isExpired()) {
            if ($setting->auto_delete_mode === 'delete' && EventSetting::count() > 1) {
                $setting->delete();
            } else if ($setting->is_active && $setting->auto_delete_mode !== 'disabled') {
                $setting->update(['is_active' => false]);
            }
            return response()->view('expired', compact('setting'), 410);
        }
        
        // Cek nama tamu dari query param ?to=Nama+Tamu atau default
        $guestName = $request->input('to', 'Sahabat & Kerabat Tercinta');
        
        // Cek apakah tamu sudah terdaftar di database untuk acara ini
        $currentGuest = null;
        if ($request->filled('to')) {
            $currentGuest = Guest::where('event_id', $setting->id)
                ->where('name', $request->input('to'))
                ->first();
        }

        // Ambil daftar ucapan yang disetujui untuk acara ini saja
        $wishes = Wish::where('event_id', $setting->id)
            ->where('is_approved', true)
            ->latest()
            ->take(25)
            ->get();

        return view('welcome', compact('setting', 'guestName', 'currentGuest', 'wishes'));
    }

    /**
     * Store guest wish, prayer, and RSVP status via AJAX or form POST.
     */
    public function sendWish(Request $request, ?string $slug = null)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:100',
            'message' => 'required|string|max:1000',
            'rsvp_status' => 'required|in:attending,declined',
            'pax' => 'nullable|integer|min:1|max:10',
            'event_id' => 'nullable|integer',
        ]);

        $eventSlug = $slug ?? $request->input('event');
        $setting = !empty($validated['event_id']) 
            ? EventSetting::find($validated['event_id']) 
            : EventSetting::getSettings($eventSlug);

        if (!$setting || $setting->isExpired()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Masa aktif undangan pernikahan ini telah berakhir, formulir ucapan sudah ditutup.',
                ], 403);
            }
            return back()->with('error', 'Masa aktif undangan pernikahan ini telah berakhir.');
        }

        $eventId = $setting->id;
        $rsvpStatus = $validated['rsvp_status'];
        $pax = ($rsvpStatus === 'attending') ? (int)($validated['pax'] ?? 1) : 0;
        $relLabel = ($rsvpStatus === 'attending') ? "Hadir ({$pax} Orang)" : "Tidak Bisa Hadir";

        // 1. Simpan Ucapan & Doa ke database untuk acara ini
        $wish = Wish::create([
            'event_id' => $eventId,
            'guest_name' => $validated['guest_name'],
            'message' => $validated['message'],
            'relationship' => $relLabel,
            'is_approved' => true,
        ]);

        // 2. Sinkronkan ke data Tamu (Guest) pada acara ini
        $guest = Guest::where('event_id', $eventId)
            ->where('name', $validated['guest_name'])
            ->first();

        if ($guest) {
            $guest->update([
                'status' => $rsvpStatus,
                'actual_pax' => $pax,
                'notes' => $validated['message'],
            ]);
        } else {
            // Jika tamu belum terdaftar di list admin, otomatis buatkan record baru
            $guest = Guest::create([
                'event_id' => $eventId,
                'name' => $validated['guest_name'],
                'group' => 'Umum',
                'pax' => $pax > 0 ? $pax : 1,
                'status' => $rsvpStatus,
                'actual_pax' => $pax,
                'notes' => $validated['message'],
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Konfirmasi kehadiran dan doa restu Anda berhasil dikirim!',
                'rsvp_status' => $rsvpStatus,
                'pax' => $pax,
                'wish' => [
                    'id' => $wish->id,
                    'guest_name' => $wish->guest_name,
                    'message' => $wish->message,
                    'relationship' => $wish->relationship,
                    'time_ago' => 'Baru saja',
                ],
            ]);
        }

        return back()->with('success', 'Konfirmasi kehadiran dan doa restu Anda berhasil dikirim!');
    }
}
