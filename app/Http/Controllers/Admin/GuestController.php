<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\EventSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    /**
     * Display a listing of the guests.
     */
    public function index(Request $request)
    {
        $events = EventSetting::orderBy('client_name')->get();
        $selectedEventId = $request->input('event_id');

        $query = Guest::with('event');

        if ($selectedEventId && $selectedEventId !== 'all') {
            $query->where('event_id', $selectedEventId);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('group')) {
            $query->where('group', $request->input('group'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $guests = $query->latest()->paginate(15)->withQueryString();
        $groups = ['VIP', 'Keluarga', 'Teman Dekat', 'Teman Kantor', 'Sahabat', 'Umum'];

        return view('admin.guests.index', compact('guests', 'groups', 'events', 'selectedEventId'));
    }

    /**
     * Show the form for creating a new guest.
     */
    public function create(Request $request)
    {
        $events = EventSetting::orderBy('client_name')->get();
        $selectedEventId = $request->input('event_id', $events->first()->id ?? null);
        $groups = ['VIP', 'Keluarga', 'Teman Dekat', 'Teman Kantor', 'Sahabat', 'Umum'];

        return view('admin.guests.create', compact('groups', 'events', 'selectedEventId'));
    }

    /**
     * Store a newly created guest in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event_settings,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'group' => 'required|string|max:50',
            'pax' => 'required|integer|min:1|max:10',
            'status' => 'required|in:pending,attending,declined',
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['code'] = Str::lower(Str::random(6));

        Guest::create($validated);

        return redirect()->route('admin.guests.index', ['event_id' => $validated['event_id']])
            ->with('success', 'Tamu undangan berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified guest.
     */
    public function edit(Guest $guest)
    {
        $events = EventSetting::orderBy('client_name')->get();
        $groups = ['VIP', 'Keluarga', 'Teman Dekat', 'Teman Kantor', 'Sahabat', 'Umum'];

        return view('admin.guests.edit', compact('guest', 'groups', 'events'));
    }

    /**
     * Update the specified guest in storage.
     */
    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:event_settings,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'group' => 'required|string|max:50',
            'pax' => 'required|integer|min:1|max:10',
            'status' => 'required|in:pending,attending,declined',
            'actual_pax' => 'nullable|integer|min:0|max:10',
            'notes' => 'nullable|string|max:500',
        ]);

        $guest->update($validated);

        return redirect()->route('admin.guests.index', ['event_id' => $guest->event_id])
            ->with('success', 'Data tamu undangan berhasil diperbarui!');
    }

    /**
     * Remove the specified guest from storage.
     */
    public function destroy(Guest $guest)
    {
        $eventId = $guest->event_id;
        $guest->delete();

        return redirect()->route('admin.guests.index', ['event_id' => $eventId])
            ->with('success', 'Tamu undangan berhasil dihapus!');
    }

    /**
     * Quick update RSVP status.
     */
    public function updateStatus(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,attending,declined',
        ]);

        $guest->update($validated);

        return back()->with('success', 'Status kehadiran tamu berhasil diperbarui!');
    }
}

