<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wish;
use App\Models\EventSetting;
use Illuminate\Http\Request;

class WishController extends Controller
{
    /**
     * Display a listing of the wishes.
     */
    public function index(Request $request)
    {
        $events = EventSetting::orderBy('client_name')->get();
        $selectedEventId = $request->input('event_id');

        $query = Wish::with('event');

        if ($selectedEventId && $selectedEventId !== 'all') {
            $query->where('event_id', $selectedEventId);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $wishes = $query->latest()->paginate(15)->withQueryString();

        return view('admin.wishes.index', compact('wishes', 'events', 'selectedEventId'));
    }

    /**
     * Remove the specified wish from storage.
     */
    public function destroy(Wish $wish)
    {
        $wish->delete();

        return redirect()->route('admin.wishes.index')->with('success', 'Ucapan doa berhasil dihapus!');
    }

    /**
     * Toggle approval status for the wish.
     */
    public function toggleApproval(Wish $wish)
    {
        $wish->is_approved = !$wish->is_approved;
        $wish->save();

        $statusText = $wish->is_approved ? 'ditampilkan' : 'disembunyikan';
        return back()->with('success', "Ucapan berhasil {$statusText}!");
    }
}
