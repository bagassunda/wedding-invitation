<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    /**
     * Display a listing of wedding client events.
     */
    public function index(Request $request)
    {
        $query = EventSetting::withCount(['guests', 'wishes'])->withExists([
            'payments', 'payments as has_cancelled_payment' => fn ($query) => $query->onlyTrashed(),
        ]);

        // 1. Search Query
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                    ->orWhere('client_code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('groom_name', 'like', "%{$search}%")
                    ->orWhere('groom_nickname', 'like', "%{$search}%")
                    ->orWhere('bride_name', 'like', "%{$search}%")
                    ->orWhere('bride_nickname', 'like', "%{$search}%");
            });
        }

        // 2. Status Filter
        if ($request->filled('status') && $request->input('status') !== 'all') {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // 3. Theme Filter
        if ($request->filled('theme') && $request->input('theme') !== 'all') {
            $selectedTheme = EventSetting::normalizeTheme($request->input('theme'));
            $aliases = EventSetting::themeAliases()[$selectedTheme] ?? [$selectedTheme];
            $query->whereIn('theme', $aliases);
        }

        // 4. Sort Ordering
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'wedding_asc':
                $query->orderBy('wedding_date', 'asc');
                break;
            case 'wedding_desc':
                $query->orderBy('wedding_date', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('client_name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('client_name', 'desc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $events = $query->paginate(10)->withQueryString();

        // Metrics & Filter Options
        $totalClientsCount = EventSetting::count();
        $activeClientsCount = EventSetting::where('is_active', true)->count();
        $inactiveClientsCount = EventSetting::where('is_active', false)->count();
        $themeOptions = EventSetting::groupedThemeCatalog();

        return view('admin.events.index', compact(
            'events',
            'totalClientsCount',
            'activeClientsCount',
            'inactiveClientsCount',
            'themeOptions'
        ));
    }

    /**
     * Show the form for creating a new client event.
     */
    public function create()
    {
        $themeOptions = EventSetting::groupedThemeCatalog();

        return view('admin.events.create', compact('themeOptions'));
    }

    /**
     * Store a newly created client event in storage.
     */
    public function store(Request $request)
    {
        if (is_string($request->input('slug'))) {
            $request->merge(['slug' => Str::slug($request->input('slug'))]);
        }
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:100', Rule::notIn([config('app.admin_path')]), Rule::unique('event_settings', 'slug')],
            'theme' => ['nullable', 'string', Rule::in(EventSetting::validThemeKeys())],
            'groom_name' => 'required|string|max:255',
            'groom_nickname' => 'required|string|max:100',
            'groom_parents' => 'nullable|string|max:255',
            'bride_name' => 'required|string|max:255',
            'bride_nickname' => 'required|string|max:100',
            'bride_parents' => 'nullable|string|max:255',
            'wedding_date' => 'required|date',
            'reception_location' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:100',
            'bank_account' => 'nullable|string|max:100',
            'bank_holder' => 'nullable|string|max:255',
        ]);

        $clientCode = 'CL-'.Str::upper(Str::random(8));

        $defaultGallery = [
            [
                'url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Momen Sakral',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Janji Suci',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
                'caption' => 'Senyuman Bahagia',
            ],
        ];

        $event = EventSetting::create([
            'client_code' => $clientCode,
            'client_name' => $validated['client_name'],
            'slug' => Str::slug($validated['slug']),
            'is_active' => false,
            'order_total' => EventSetting::priceForTheme($validated['theme'] ?? 'gold'),
            'groom_name' => $validated['groom_name'],
            'groom_nickname' => $validated['groom_nickname'],
            'groom_parents' => $validated['groom_parents'] ?? 'Orang Tua Mempelai Pria',
            'bride_name' => $validated['bride_name'],
            'bride_nickname' => $validated['bride_nickname'],
            'bride_parents' => $validated['bride_parents'] ?? 'Orang Tua Mempelai Wanita',
            'wedding_date' => $validated['wedding_date'],
            'akad_title' => 'Akad Nikah',
            'akad_date' => $validated['wedding_date'],
            'akad_time' => '08:00 - 10:00 WIB',
            'akad_location' => $validated['reception_location'] ?? 'Ballroom Hotel',
            'akad_address' => 'Jl. Protokol Utama No. 1',
            'reception_title' => 'Resepsi Pernikahan',
            'reception_date' => $validated['wedding_date'],
            'reception_time' => '11:00 - 14:00 WIB',
            'reception_location' => $validated['reception_location'] ?? 'Ballroom Hotel',
            'reception_address' => 'Jl. Protokol Utama No. 1',
            'bank_name' => $validated['bank_name'] ?? 'BCA',
            'bank_account' => $validated['bank_account'] ?? '1234567890',
            'bank_holder' => $validated['bank_holder'] ?? $validated['bride_nickname'],
            ...EventSetting::themePreset($validated['theme'] ?? 'gold'),
            'cover_photo_url' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80',
            'gallery_photos' => $defaultGallery,
        ]);

        return redirect()->route('admin.events.index')->with('success', "Klien acara '{$event->client_name}' berhasil ditambahkan!");
    }

    /**
     * Show the form for editing the client event.
     */
    public function edit(EventSetting $event)
    {
        $themeOptions = EventSetting::groupedThemeCatalog();

        return view('admin.events.edit', compact('event', 'themeOptions'));
    }

    /**
     * Update the client event in storage.
     */
    public function update(Request $request, EventSetting $event)
    {
        if (is_string($request->input('slug'))) {
            $request->merge(['slug' => Str::slug($request->input('slug'))]);
        }
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:100', Rule::notIn([config('app.admin_path')]), Rule::unique('event_settings', 'slug')->ignore($event)],
            'theme' => ['nullable', 'string', Rule::in(EventSetting::validThemeKeys())],
            'is_active' => 'required|in:keep,auto,0,1',
            'groom_name' => 'required|string|max:255',
            'groom_nickname' => 'required|string|max:100',
            'bride_name' => 'required|string|max:255',
            'bride_nickname' => 'required|string|max:100',
            'wedding_date' => 'required|date',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        if (! empty($validated['theme'])) {
            $theme = EventSetting::normalizeTheme($validated['theme']);
            if ($theme !== $event->normalized_theme) {
                $validated = array_replace($validated, EventSetting::themePreset($theme));
            } else {
                $validated['theme'] = $theme;
            }
        } else {
            unset($validated['theme']);
        }
        $event->updateWithActivation($validated);

        return redirect()->route('admin.events.index')->with('success', "Data klien '{$event->client_name}' berhasil diperbarui!");
    }

    /**
     * Remove the specified client event from storage.
     */
    public function destroy(EventSetting $event)
    {
        if (EventSetting::count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus acara terakhir.');
        }

        $name = $event->client_name;
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', "Acara klien '{$name}' dan seluruh datanya berhasil dihapus!");
    }
}
