<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    /**
     * Ensure database columns and public upload folders exist dynamically.
     */
    private function ensureCustomBgColumnsExist()
    {
        // 1. Ensure public/uploads directories exist
        $uploadDirs = [
            public_path('uploads/covers'),
            public_path('uploads/backgrounds'),
            public_path('uploads/gallery'),
            public_path('uploads/music'),
        ];
        foreach ($uploadDirs as $dir) {
            if (!file_exists($dir)) {
                @mkdir($dir, 0777, true);
            }
        }

        // 2. Copy any existing storage files to public/uploads
        try {
            $storagePublic = storage_path('app/public');
            if (file_exists($storagePublic)) {
                $subfolders = ['covers', 'backgrounds', 'gallery', 'music'];
                foreach ($subfolders as $sub) {
                    $srcDir = $storagePublic . '/' . $sub;
                    $dstDir = public_path('uploads/' . $sub);
                    if (file_exists($srcDir) && is_dir($srcDir)) {
                        $files = @scandir($srcDir) ?: [];
                        foreach ($files as $file) {
                            if ($file === '.' || $file === '..') continue;
                            $src = $srcDir . '/' . $file;
                            $dst = $dstDir . '/' . $file;
                            if (file_exists($src) && !is_dir($src) && !file_exists($dst)) {
                                @copy($src, $dst);
                            }
                        }
                    }
                }
            }
        } catch (\Throwable $e) {}

        // 3. Update PostgreSQL schema columns to TEXT
        try {
            DB::statement("ALTER TABLE event_settings ADD COLUMN IF NOT EXISTS background_type VARCHAR(20) NOT NULL DEFAULT 'preset'");
            DB::statement("ALTER TABLE event_settings ADD COLUMN IF NOT EXISTS custom_bg_url TEXT NULL");
            DB::statement("ALTER TABLE event_settings ADD COLUMN IF NOT EXISTS custom_bg_style VARCHAR(20) NOT NULL DEFAULT 'repeat'");
            DB::statement("ALTER TABLE event_settings ADD COLUMN IF NOT EXISTS custom_bg_opacity INTEGER NOT NULL DEFAULT 15");
            DB::statement("ALTER TABLE event_settings ALTER COLUMN cover_photo_url TYPE TEXT");
            DB::statement("ALTER TABLE event_settings ALTER COLUMN custom_bg_url TYPE TEXT");
            
            // Fix any legacy /storage/ URLs to /uploads/
            DB::statement("UPDATE event_settings SET custom_bg_url = REPLACE(custom_bg_url, '/storage/', '/uploads/') WHERE custom_bg_url LIKE '%/storage/%'");
            DB::statement("UPDATE event_settings SET cover_photo_url = REPLACE(cover_photo_url, '/storage/', '/uploads/') WHERE cover_photo_url LIKE '%/storage/%'");
        } catch (\Throwable $e) {
            try {
                if (!Schema::hasColumn('event_settings', 'background_type')) {
                    Schema::table('event_settings', function (Blueprint $table) {
                        $table->string('background_type', 20)->default('preset')->nullable();
                        $table->text('custom_bg_url')->nullable();
                        $table->string('custom_bg_style', 20)->default('repeat')->nullable();
                        $table->integer('custom_bg_opacity')->default(15)->nullable();
                    });
                }
            } catch (\Throwable $ex) {}
        }
    }

    /**
     * Show the wedding event settings and studio builder.
     */
    public function index(Request $request)
    {
        $this->ensureCustomBgColumnsExist();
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
        $this->ensureCustomBgColumnsExist();

        $validated = $request->validate([
            'event_id' => 'required|exists:event_settings,id',
            'client_name' => 'required|string|max:255',
            'slug' => 'required|string|max:100|unique:event_settings,slug,' . $request->input('event_id'),
            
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
            
            // Amplop
            'bank_name' => 'required|string|max:100',
            'bank_account' => 'required|string|max:100',
            'bank_holder' => 'required|string|max:255',
            
            // Tema, Efek & Musik
            'theme' => 'required|in:gold,rose,sage,midnight,emerald,ruby-velvet,sapphire-starlight,cherry-blossom,lavender,peach-sunset,sweet-magenta,terracotta,forest-mist,mocha-latte,classic-ivory,ocean-breeze,monochrome-luxe',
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

        $setting = EventSetting::findOrFail($validated['event_id']);

        // Handle Cover Photo Upload (Disimpan langsung di public/uploads/covers)
        if ($request->hasFile('cover_photo_file')) {
            $file = $request->file('cover_photo_file');
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $fileName = 'cover_' . time() . '_' . Str::random(8) . '.' . $ext;
            $destination = public_path('uploads/covers');
            if (!file_exists($destination)) {
                @mkdir($destination, 0777, true);
            }
            $file->move($destination, $fileName);
            $validated['cover_photo_url'] = '/uploads/covers/' . $fileName;
        }

        // Handle Custom Background Upload (Disimpan langsung di public/uploads/backgrounds)
        if ($request->hasFile('custom_bg_file')) {
            $file = $request->file('custom_bg_file');
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $fileName = 'bg_' . time() . '_' . Str::random(8) . '.' . $ext;
            $destination = public_path('uploads/backgrounds');
            if (!file_exists($destination)) {
                @mkdir($destination, 0777, true);
            }
            $file->move($destination, $fileName);
            $validated['custom_bg_url'] = '/uploads/backgrounds/' . $fileName;
            $validated['background_type'] = 'custom';
        }

        // Handle Audio File Upload (Disimpan langsung di public/uploads/music)
        if ($request->hasFile('music_file')) {
            $file = $request->file('music_file');
            $ext = $file->getClientOriginalExtension() ?: 'mp3';
            $fileName = 'audio_' . time() . '_' . Str::random(8) . '.' . $ext;
            $destination = public_path('uploads/music');
            if (!file_exists($destination)) {
                @mkdir($destination, 0777, true);
            }
            $file->move($destination, $fileName);
            $validated['music_url'] = '/uploads/music/' . $fileName;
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
            if (!file_exists($destination)) {
                @mkdir($destination, 0777, true);
            }
            foreach ($request->file('new_gallery_files') as $file) {
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $fileName = 'gal_' . time() . '_' . Str::random(8) . '.' . $ext;
                $file->move($destination, $fileName);
                $currentGallery[] = [
                    'url' => '/uploads/gallery/' . $fileName,
                    'caption' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                ];
            }
            $validated['gallery_photos'] = $currentGallery;
        }

        $validated['slug'] = Str::slug($validated['slug']);

        // Normalize URL protocols if missing
        if (!empty($validated['custom_bg_url'])) {
            $bgUrl = trim($validated['custom_bg_url']);
            if (!str_starts_with($bgUrl, 'http://') && !str_starts_with($bgUrl, 'https://') && !str_starts_with($bgUrl, '/') && !str_starts_with($bgUrl, 'data:')) {
                $validated['custom_bg_url'] = 'http://' . $bgUrl;
            }
        }
        if (!empty($validated['cover_photo_url'])) {
            $covUrl = trim($validated['cover_photo_url']);
            if (!str_starts_with($covUrl, 'http://') && !str_starts_with($covUrl, 'https://') && !str_starts_with($covUrl, '/') && !str_starts_with($covUrl, 'data:')) {
                $validated['cover_photo_url'] = 'http://' . $covUrl;
            }
        }

        $this->ensureCustomBgColumnsExist();

        // Safe column check fallback
        try {
            if (!Schema::hasColumn('event_settings', 'background_type')) {
                unset(
                    $validated['background_type'],
                    $validated['custom_bg_url'],
                    $validated['custom_bg_style'],
                    $validated['custom_bg_opacity']
                );
            }
        } catch (\Throwable $e) {}

        $setting->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Pengaturan & Desain Undangan '{$setting->client_name}' berhasil disimpan!",
            ]);
        }

        return redirect()->route('admin.settings.index', ['event_id' => $setting->id])
            ->with('success', "Pengaturan & Desain Undangan '{$setting->client_name}' berhasil disimpan!");
    }
}

