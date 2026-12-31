<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventSetting;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function applyTheme(Request $request, EventSetting $event): JsonResponse
    {
        $validated = $request->validate([
            'theme' => ['required', 'string', Rule::in(EventSetting::validThemeKeys())],
        ]);
        $preset = EventSetting::themePreset($validated['theme']);
        $event->update($preset);

        return response()->json(['message' => $event->theme_label.' diterapkan untuk '.$event->client_name.'.']);
    }

    /**
     * Show the wedding event settings and studio builder.
     */
    public function index(Request $request)
    {
        $events = EventSetting::orderBy('client_name')->get();
        $selectedEventId = $request->input('event_id');

        if ($selectedEventId) {
            $setting = EventSetting::find($selectedEventId) ?? $events->first() ?? EventSetting::getSettings();
        } else {
            $setting = $events->first() ?? EventSetting::getSettings();
        }

        return view('admin.settings.index', compact('setting', 'events'));
    }

    /**
     * Update the wedding event settings in storage.
     */
    public function update(Request $request)
    {

        $request->validate(['event_id' => 'required|integer|exists:event_settings,id']);
        $setting = EventSetting::findOrFail($request->integer('event_id'));
        if (is_string($request->input('slug'))) {
            $request->merge(['slug' => Str::slug($request->input('slug'))]);
        }
        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'];
        $validated = $request->validate([
            'cover_photo_file' => $imageRules,
            'custom_bg_file' => $imageRules,
            'new_gallery_files' => ['nullable', 'array', 'max:30'],
            'new_gallery_files.*' => $imageRules,
            'music_file' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/ogg,audio/wav,audio/x-wav,audio/mp4,audio/x-m4a', 'max:20480'],
            'client_name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:100', Rule::notIn([config('app.admin_path')]), Rule::unique('event_settings', 'slug')->ignore($setting)],

            // Mempelai Pria
            'groom_name' => 'required|string|max:255',
            'groom_nickname' => 'required|string|max:100',
            'groom_child_order' => 'nullable|string|max:100',
            'groom_parents' => 'required|string|max:255',

            // Mempelai Wanita
            'bride_name' => 'required|string|max:255',
            'bride_nickname' => 'required|string|max:100',
            'bride_child_order' => 'nullable|string|max:100',
            'bride_parents' => 'required|string|max:255',

            // Tanggal & Kutipan
            'wedding_date' => 'required|date',
            'quote' => 'nullable|string|max:1000',
            'quote_source' => 'nullable|string|max:255',

            // Akad
            'akad_title' => 'required|string|max:255',
            'akad_date' => 'required|date',
            'akad_time' => 'required|string|max:100',
            'akad_location' => 'required|string|max:255',
            'akad_address' => 'required|string|max:500',

            // Resepsi
            'reception_title' => 'required|string|max:255',
            'reception_date' => 'required|date',
            'reception_time' => 'required|string|max:100',
            'reception_location' => 'required|string|max:255',
            'reception_address' => 'required|string|max:500',
            'maps_url' => 'nullable|string|max:500',
            'akad_maps_url' => 'nullable|string|max:500',
            'reception_maps_url' => 'nullable|string|max:500',

            // Amplop
            'bank_name' => 'nullable|string|max:100',
            'bank_account' => 'nullable|string|max:100',
            'bank_holder' => 'nullable|string|max:255',
            'bank_accounts' => 'nullable|array',
            'bank_accounts_json' => 'nullable|string',

            // Kado Fisik
            'gift_recipient_name' => 'nullable|string|max:255',
            'gift_recipient_phone' => 'nullable|string|max:50',
            'gift_recipient_address' => 'nullable|string|max:1000',
            'gift_notes' => 'nullable|string|max:500',

            // Masa Aktif & Auto-Delete
            'auto_delete_mode' => 'required|in:deactivate,delete,disabled',
            'active_period_months' => 'required|integer|min:1|max:36',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|in:keep,auto,0,1',

            // Tema, Efek & Musik
            'theme' => ['required', 'string', Rule::in(EventSetting::validThemeKeys())],
            'background_type' => 'required|in:preset,custom',
            'custom_bg_url' => 'nullable|string',
            'custom_bg_style' => 'required|in:repeat,cover,contain',
            'custom_bg_opacity' => 'required|integer|min:5|max:100',
            'animation_effect' => 'required|in:petals,stardust,fireflies,hearts,bubbles,snow,confetti,none',
            'particle_density' => 'required|integer|min:5|max:100',
            'cover_photo_url' => 'nullable|string',
            'cover_overlay' => 'required|integer|min:5|max:95',
            'music_url' => 'nullable|string',
            'gallery_photos_json' => 'nullable|string',
        ]);

        $validated['groom_child_order'] ??= '';
        $validated['bride_child_order'] ??= '';

        // Handle Cover Photo Upload (Disimpan langsung di public/uploads/covers)
        if ($request->hasFile('cover_photo_file')) {
            $file = $request->file('cover_photo_file');
            $ext = $file->extension() ?: 'jpg';
            $fileName = 'cover_'.time().'_'.Str::random(8).'.'.$ext;
            $destination = public_path('uploads/covers');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
            $validated['cover_photo_url'] = '/uploads/covers/'.$fileName;
        } elseif (array_key_exists('cover_photo_url', $validated) && $validated['cover_photo_url'] === null) {
            $validated['cover_photo_url'] = '';
        }

        // Handle Custom Background Upload (Disimpan langsung di public/uploads/backgrounds)
        if ($request->hasFile('custom_bg_file')) {
            $file = $request->file('custom_bg_file');
            $ext = $file->extension() ?: 'jpg';
            $fileName = 'bg_'.time().'_'.Str::random(8).'.'.$ext;
            $destination = public_path('uploads/backgrounds');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
            $validated['custom_bg_url'] = '/uploads/backgrounds/'.$fileName;
            $validated['background_type'] = 'custom';
        }

        // Handle Audio File Upload (Disimpan langsung di public/uploads/music)
        if ($request->hasFile('music_file')) {
            $file = $request->file('music_file');
            $ext = $file->extension() ?: 'mp3';
            $fileName = 'audio_'.time().'_'.Str::random(8).'.'.$ext;
            $destination = public_path('uploads/music');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
            $validated['music_url'] = '/uploads/music/'.$fileName;
        }

        // Handle Galeri Photos JSON
        if ($request->filled('gallery_photos_json')) {
            $decoded = json_decode($request->input('gallery_photos_json'), true);
            if (is_array($decoded)) {
                $validated['gallery_photos'] = $decoded;
            }
        }

        // Handle multiple gallery photos upload (Disimpan langsung di public/uploads/gallery)
        if ($request->hasFile('new_gallery_files')) {
            $currentGallery = $setting->gallery_photos ?? [];
            $destination = public_path('uploads/gallery');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            foreach ($request->file('new_gallery_files') as $file) {
                $ext = $file->extension() ?: 'jpg';
                $fileName = 'gal_'.time().'_'.Str::random(8).'.'.$ext;
                $file->move($destination, $fileName);
                $currentGallery[] = [
                    'url' => '/uploads/gallery/'.$fileName,
                    'caption' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                ];
            }
            $validated['gallery_photos'] = $currentGallery;
        }

        // Handle Bank Accounts (Multiple / Single)
        $bankAccounts = [];
        if ($request->has('bank_accounts') && is_array($request->input('bank_accounts'))) {
            foreach ($request->input('bank_accounts') as $acc) {
                if (is_array($acc) && (! empty($acc['bank_name']) || ! empty($acc['bank_account']))) {
                    $bankAccounts[] = [
                        'bank_name' => trim($acc['bank_name'] ?? 'BCA'),
                        'bank_account' => trim($acc['bank_account'] ?? ''),
                        'bank_holder' => trim($acc['bank_holder'] ?? ''),
                    ];
                }
            }
        } elseif ($request->filled('bank_accounts_json')) {
            $decoded = json_decode($request->input('bank_accounts_json'), true);
            if (is_array($decoded)) {
                $bankAccounts = $decoded;
            }
        }

        if (! empty($bankAccounts)) {
            $validated['bank_accounts'] = $bankAccounts;
            $validated['bank_name'] = $bankAccounts[0]['bank_name'] ?? ($validated['bank_name'] ?? 'BCA');
            $validated['bank_account'] = $bankAccounts[0]['bank_account'] ?? ($validated['bank_account'] ?? '');
            $validated['bank_holder'] = $bankAccounts[0]['bank_holder'] ?? ($validated['bank_holder'] ?? '');
        } elseif ($request->input('bank_accounts_json') === '[]') {
            $validated['bank_accounts'] = [];
            $validated['bank_name'] = $validated['bank_account'] = $validated['bank_holder'] = '';
            $validated['secondary_bank_name'] = $validated['secondary_bank_account'] = $validated['secondary_bank_holder'] = null;
        }

        $validated['theme'] = EventSetting::normalizeTheme($validated['theme']);

        // Normalize URL protocols if missing
        if (! empty($validated['custom_bg_url'])) {
            $bgUrl = trim($validated['custom_bg_url']);
            if (! str_starts_with($bgUrl, 'http://') && ! str_starts_with($bgUrl, 'https://') && ! str_starts_with($bgUrl, '/') && ! str_starts_with($bgUrl, 'data:')) {
                $validated['custom_bg_url'] = 'http://'.$bgUrl;
            }
        }
        if (! empty($validated['cover_photo_url'])) {
            $covUrl = trim($validated['cover_photo_url']);
            if (! str_starts_with($covUrl, 'http://') && ! str_starts_with($covUrl, 'https://') && ! str_starts_with($covUrl, '/') && ! str_starts_with($covUrl, 'data:')) {
                $validated['cover_photo_url'] = 'http://'.$covUrl;
            }
        }

        unset($validated['cover_photo_file'], $validated['custom_bg_file'], $validated['music_file'], $validated['new_gallery_files']);
        $setting->updateWithActivation($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pengaturan & Desain Undangan '{$setting->client_name}' berhasil disimpan!",
            ]);
        }

        return redirect()->route('admin.settings.index', ['event_id' => $setting->id])
            ->with('success', "Pengaturan & Desain Undangan '{$setting->client_name}' berhasil disimpan!");
    }

    /**
     * Quick testing actions for Auto-Delete & Expiry.
     */
    public function quickExpiryAction(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event_settings,id',
            'action' => 'required|in:set_expired,reset_3_months,run_cleanup,toggle_status',
        ]);

        $setting = EventSetting::findOrFail($validated['event_id']);
        $action = $validated['action'];
        $message = '';

        if ($action === 'set_expired') {
            // Set kedaluwarsa ke kemarin agar langsung expired
            $setting->update([
                'expires_at' => now()->subDay()->toDateString(),
            ]);
            $message = "Berhasil! Masa aktif '{$setting->client_name}' di-set KEDALUWARSA (kemarin). Sekarang Anda bisa coba buka link undangan untuk melihat halaman expired.";
        } elseif ($action === 'reset_3_months') {
            // Reset masa aktif ke +3 bulan dari tanggal pernikahan
            $baseDate = ! empty($setting->wedding_date) ? Carbon::parse($setting->wedding_date) : now();
            $months = (int) ($setting->active_period_months ?: 3);
            $newExpiry = $baseDate->copy()->addMonths($months)->toDateString();

            $setting->update([
                'expires_at' => $newExpiry,
            ]);
            if ($setting->order_total !== null || $setting->activation_override !== null) {
                $setting->syncActivation();
            }
            $message = "Berhasil! Masa aktif '{$setting->client_name}' di-reset hingga {$newExpiry} (+{$months} bulan).";
        } elseif ($action === 'toggle_status') {
            $newStatus = ! $setting->is_active;
            $setting->updateWithActivation(['is_active' => $newStatus]);
            $statusLabel = $setting->is_active ? 'AKTIF' : 'NONAKTIF';
            $message = "Status undangan '{$setting->client_name}' berhasil diubah menjadi {$statusLabel}.";
        } elseif ($action === 'run_cleanup') {
            $result = EventSetting::checkAndPurgeExpiredEvents();
            $message = "Pembersihan selesai! Dihapus: {$result['purged']} acara, Dinonaktifkan: {$result['deactivated']} acara.";
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'expires_at' => $setting->expires_at ? $setting->expires_at->format('Y-m-d') : null,
                'is_active' => $setting->is_active,
                'is_expired' => $setting->isExpired(),
                'days_remaining' => $setting->days_remaining,
            ]);
        }

        return redirect()->route('admin.settings.index', ['event_id' => $setting->id])
            ->with('success', $message);
    }
}
