<?php

namespace App\Http\Controllers;

use App\Models\EventSetting;
use App\Models\Guest;
use App\Models\PricingPackage;
use App\Models\PromoSetting;
use App\Models\Testimonial;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    /**
     * Show the promotional & pricing landing page for wedding invitations.
     */
    public function pricing(): View
    {
        $packages = PricingPackage::collectionPrices();
        $promoSettings = PromoSetting::getSettings();
        $happyCouplesCount = EventSetting::clientEvents()->count();
        $testimonials = Testimonial::getApproved();
        $averageRating = $testimonials->avg('rating');
        $orderTemplate = $promoSettings->getOrderTemplate();

        return view('pricing', compact(
            'averageRating',
            'packages',
            'promoSettings',
            'happyCouplesCount',
            'testimonials',
            'orderTemplate'
        ));
    }

    /**
     * Store a testimonial / review submitted by a client.
     */
    public function submitTestimonial(Request $request)
    {
        $validated = $request->validate([
            'names' => 'required|string|max:255',
            'wedding_city' => 'nullable|string|max:255',
            'package_used' => ['nullable', 'string', 'max:100', Rule::exists('pricing_packages', 'name')->where('is_active', true)],
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
        ]);

        $testimonial = Testimonial::create([
            'names' => $validated['names'],
            'wedding_city' => $validated['wedding_city'] ?? 'Indonesia',
            'package_used' => $validated['package_used'] ?? null,
            'rating' => (int) $validated['rating'],
            'message' => $validated['message'],
            'is_approved' => false, // Menunggu persetujuan moderasi admin
            'is_featured' => false,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih atas ulasan dan cerita bahagia Anda! Testimoni Anda sedang ditinjau oleh tim kami untuk ditampilkan.',
                'testimonial' => $testimonial,
            ]);
        }

        return back()->with('success', 'Terima kasih atas ulasan dan cerita bahagia Anda! Testimoni Anda sedang ditinjau oleh admin untuk ditampilkan.');
    }

    /**
     * Show the aesthetic wedding invitation.
     */
    public function index(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = $eventSlug !== null
            ? EventSetting::where('slug', $eventSlug)->firstOrFail()
            : EventSetting::getSettings();

        abort_unless($setting->is_active, 404);

        if ((! $request->routeIs('invitation.demo') || $eventSlug !== null) && $setting->isExpired()) {
            if ($setting->auto_delete_mode === 'delete' && EventSetting::count() > 1) {
                $setting->delete();
            } elseif ($setting->is_active && $setting->auto_delete_mode !== 'disabled') {
                $setting->update(['is_active' => false]);
            }

            return response()->view('expired', compact('setting'), 410);
        }

        if ($request->filled('theme') && is_string($request->input('theme'))) {
            $setting->fill(EventSetting::themePreset($request->input('theme')));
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

        return response()->view('welcome', compact('setting', 'guestName', 'currentGuest', 'wishes'))
            ->header('Cache-Control', 'private, no-store');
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
        $setting = $eventSlug !== null
            ? EventSetting::where('slug', $eventSlug)->firstOrFail()
            : (isset($validated['event_id']) ? EventSetting::findOrFail($validated['event_id']) : EventSetting::getSettings());

        abort_unless($setting->is_active && (! isset($validated['event_id']) || $setting->id === (int) $validated['event_id']), 404);

        if ($setting->isExpired()) {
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
        $pax = ($rsvpStatus === 'attending') ? (int) ($validated['pax'] ?? 1) : 0;
        $relLabel = ($rsvpStatus === 'attending') ? "Hadir ({$pax} Orang)" : 'Tidak Bisa Hadir';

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
