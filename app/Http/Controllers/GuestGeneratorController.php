<?php

namespace App\Http\Controllers;

use App\Models\EventSetting;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestGeneratorController extends Controller
{
    /**
     * Display public Guest & Invitation Link Generator Studio for a specific event/client.
     */
    public function index(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = EventSetting::getSettings($eventSlug);
        $allEvents = EventSetting::where('is_active', true)->orderBy('client_name')->get();
        $groups = ['VIP', 'Keluarga', 'Teman Dekat', 'Teman Kantor', 'Sahabat', 'Umum'];
        
        $query = Guest::where('event_id', $setting->id);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('group')) {
            $query->where('group', $request->input('group'));
        }

        $guests = $query->latest()->paginate(25)->withQueryString();
        $totalGuests = Guest::where('event_id', $setting->id)->count();

        return view('generator.index', compact('setting', 'allEvents', 'groups', 'guests', 'totalGuests'));
    }

    /**
     * Generate single guest invitation link.
     */
    public function generateSingle(Request $request, ?string $slug = null)
    {
        $validated = $request->validate([
            'event_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'group' => 'required|string|max:50',
            'pax' => 'required|integer|min:1|max:10',
            'notes' => 'nullable|string|max:500',
        ]);

        $eventSlug = $slug ?? $request->input('event');
        $setting = !empty($validated['event_id']) 
            ? EventSetting::find($validated['event_id']) 
            : EventSetting::getSettings($eventSlug);

        $eventId = $setting->id;
        $name = trim($validated['name']);

        $guest = Guest::where('event_id', $eventId)->where('name', $name)->first();

        if ($guest) {
            $guest->update([
                'phone' => $validated['phone'] ?? $guest->phone,
                'group' => $validated['group'] ?? $guest->group,
                'pax' => $validated['pax'] ?? $guest->pax,
                'notes' => $validated['notes'] ?? $guest->notes,
            ]);
            $isNew = false;
        } else {
            $guest = Guest::create([
                'event_id' => $eventId,
                'name' => $name,
                'phone' => $validated['phone'] ?? null,
                'group' => $validated['group'] ?? 'Umum',
                'pax' => $validated['pax'] ?? 1,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);
            $isNew = true;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_new' => $isNew,
                'message' => $isNew ? "Tamu '{$guest->name}' berhasil dibuat!" : "Tamu '{$guest->name}' berhasil diperbarui!",
                'guest' => [
                    'id' => $guest->id,
                    'event_id' => $guest->event_id,
                    'name' => $guest->name,
                    'group' => $guest->group,
                    'phone' => $guest->phone ?? '-',
                    'pax' => $guest->pax,
                    'status' => $guest->status,
                    'invitation_url' => $guest->invitation_url,
                    'whatsapp_text' => $guest->whatsapp_share_text,
                    'whatsapp_link' => $guest->whatsapp_direct_link,
                ],
            ]);
        }

        return back()->with('success', "Link undangan untuk {$guest->name} berhasil di-generate!");
    }

    /**
     * Generate batch guest invitation links from multiline text or uploaded CSV.
     */
    public function generateBatch(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = $request->filled('event_id')
            ? EventSetting::find($request->input('event_id'))
            : EventSetting::getSettings($eventSlug);

        $eventId = $setting->id;
        $defaultGroup = $request->input('default_group', 'Umum');
        $defaultPax = (int)$request->input('default_pax', 1);
        $generatedList = [];
        $createdCount = 0;
        $updatedCount = 0;

        // 1. Cek jika input via file upload (CSV / TXT)
        if ($request->hasFile('batch_file') && $request->file('batch_file')->isValid()) {
            $file = $request->file('batch_file');
            $content = file_get_contents($file->getRealPath());
            $lines = preg_split('/\r\n|\r|\n/', $content);
        } 
        // 2. Cek jika input via textarea teks
        elseif ($request->filled('raw_batch_text')) {
            $lines = preg_split('/\r\n|\r|\n/', $request->input('raw_batch_text'));
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Harap isi teks nama tamu atau unggah file CSV.',
            ], 422);
        }

        foreach ($lines as $lineIndex => $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Abaikan header jika ada di baris pertama
            if ($lineIndex === 0 && (stripos($line, 'nama') !== false || stripos($line, 'name') !== false)) {
                continue;
            }

            // Parse kolom: pemisah koma, titik koma, atau tab
            $delimiter = str_contains($line, ';') ? ';' : (str_contains($line, "\t") ? "\t" : ',');
            $cols = str_getcsv($line, $delimiter);

            $name = trim($cols[0] ?? '');
            if (empty($name)) continue;

            $phone = !empty($cols[1]) ? trim($cols[1]) : null;
            $group = !empty($cols[2]) ? trim($cols[2]) : $defaultGroup;
            $pax = (!empty($cols[3]) && is_numeric($cols[3])) ? (int)$cols[3] : $defaultPax;
            $notes = !empty($cols[4]) ? trim($cols[4]) : null;

            $guest = Guest::where('event_id', $eventId)->where('name', $name)->first();
            if ($guest) {
                $guest->update([
                    'phone' => $phone ?? $guest->phone,
                    'group' => $group ?? $guest->group,
                    'pax' => $pax > 0 ? $pax : $guest->pax,
                    'notes' => $notes ?? $guest->notes,
                ]);
                $updatedCount++;
            } else {
                $guest = Guest::create([
                    'event_id' => $eventId,
                    'name' => $name,
                    'phone' => $phone,
                    'group' => $group,
                    'pax' => $pax > 0 ? $pax : 1,
                    'status' => 'pending',
                    'notes' => $notes,
                ]);
                $createdCount++;
            }

            $generatedList[] = [
                'id' => $guest->id,
                'event_id' => $guest->event_id,
                'name' => $guest->name,
                'group' => $guest->group,
                'phone' => $guest->phone ?? '-',
                'pax' => $guest->pax,
                'status' => $guest->status,
                'invitation_url' => $guest->invitation_url,
                'whatsapp_text' => $guest->whatsapp_share_text,
                'whatsapp_link' => $guest->whatsapp_direct_link,
            ];
        }

        if (count($generatedList) === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data nama tamu yang valid ditemukan.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil memproses " . count($generatedList) . " tamu ({$createdCount} tamu baru, {$updatedCount} diperbarui).",
            'total_processed' => count($generatedList),
            'created_count' => $createdCount,
            'updated_count' => $updatedCount,
            'guests' => $generatedList,
        ]);
    }

    /**
     * Download CSV/Excel batch template for guests of this event.
     */
    public function downloadTemplate(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = EventSetting::getSettings($eventSlug);
        $filename = "template_tamu_{$setting->slug}.csv";

        $headers = [
            "Content-Type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"{$filename}\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($file, ['Nama_Tamu', 'Nomor_WhatsApp', 'Kategori', 'Jumlah_Pax', 'Catatan']);

            // Contoh Data Tamu
            $examples = [
                ['Bpk. Ahmad Dahlan & Keluarga', '081234567890', 'VIP', '2', 'Tamu kehormatan keluarga'],
                ['Siti Nurhaliza & Partner', '081987654321', 'Sahabat', '2', 'Teman masa kuliah'],
                ['Budi Santoso', '085712345678', 'Teman Kantor', '1', 'Rekan divisi IT'],
                ['Keluarga Besar Bpk. Hendra', '081345678901', 'Keluarga', '4', 'Rombongan keluarga besar'],
                ['Rian Pratama', '087812345678', 'Teman Dekat', '1', 'Teman SMA'],
            ];

            foreach ($examples as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export all generated guest invitation links for this event to CSV.
     */
    public function exportCsv(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = EventSetting::getSettings($eventSlug);
        $filename = "daftar_link_undangan_{$setting->slug}_" . date('Y-m-d_His') . ".csv";

        $headers = [
            "Content-Type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"{$filename}\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($setting) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            // Header Kolom CSV
            fputcsv($file, ['ID', 'Nama Tamu', 'Kategori', 'Nomor WhatsApp', 'Pax', 'Status RSVP', 'Link Undangan', 'Teks Share WhatsApp']);

            $guests = Guest::where('event_id', $setting->id)->orderBy('name', 'asc')->get();
            foreach ($guests as $guest) {
                fputcsv($file, [
                    $guest->id,
                    $guest->name,
                    $guest->group,
                    $guest->phone ?? '-',
                    $guest->pax,
                    $guest->status,
                    $guest->invitation_url,
                    $guest->whatsapp_share_text,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Remove the specified guest from database.
     */
    public function destroy(Guest $guest)
    {
        $guestName = $guest->name;
        $guest->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Tamu '{$guestName}' berhasil dihapus dari database!",
            ]);
        }

        return back()->with('success', "Tamu '{$guestName}' berhasil dihapus!");
    }
}
