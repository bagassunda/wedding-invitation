<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Wish;
use App\Models\EventSetting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $events = EventSetting::orderBy('client_name')->get();
        $selectedEventId = $request->input('event_id');

        // If specific event requested or default to first event if exists
        $selectedEvent = null;
        if ($selectedEventId && $selectedEventId !== 'all') {
            $selectedEvent = EventSetting::find($selectedEventId);
        }

        // Calculate statistics based on selection
        if ($selectedEvent) {
            // Stats scoped to selected client event
            $totalGuests = Guest::where('event_id', $selectedEvent->id)->count();
            $attendingGuests = Guest::where('event_id', $selectedEvent->id)->where('status', 'attending')->count();
            $declinedGuests = Guest::where('event_id', $selectedEvent->id)->where('status', 'declined')->count();
            $pendingGuests = Guest::where('event_id', $selectedEvent->id)->where('status', 'pending')->count();
            $totalPaxAttending = Guest::where('event_id', $selectedEvent->id)->where('status', 'attending')->sum('pax');

            $totalWishes = Wish::where('event_id', $selectedEvent->id)->count();
            $latestGuests = Guest::where('event_id', $selectedEvent->id)->latest()->take(6)->get();
            $latestWishes = Wish::where('event_id', $selectedEvent->id)->latest()->take(6)->get();
        } else {
            // Global overview across all clients
            $totalGuests = Guest::count();
            $attendingGuests = Guest::where('status', 'attending')->count();
            $declinedGuests = Guest::where('status', 'declined')->count();
            $pendingGuests = Guest::where('status', 'pending')->count();
            $totalPaxAttending = Guest::where('status', 'attending')->sum('pax');

            $totalWishes = Wish::count();
            $latestGuests = Guest::with('event')->latest()->take(6)->get();
            $latestWishes = Wish::with('event')->latest()->take(6)->get();
        }

        $allEventsSummary = EventSetting::withCount(['guests', 'wishes'])->latest()->get();

        return view('admin.dashboard', compact(
            'events',
            'selectedEvent',
            'selectedEventId',
            'totalGuests',
            'attendingGuests',
            'declinedGuests',
            'pendingGuests',
            'totalPaxAttending',
            'totalWishes',
            'latestGuests',
            'latestWishes',
            'allEventsSummary'
        ));
    }
}

