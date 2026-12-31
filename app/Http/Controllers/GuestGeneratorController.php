<?php

namespace App\Http\Controllers;

use App\Http\GuestImport;
use App\Models\EventSetting;
use App\Models\Guest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuestGeneratorController extends Controller
{
    /**
     * Display public Guest & Invitation Link Generator Studio for a specific event/client.
     */
    public function index(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = $eventSlug === null
            ? EventSetting::getSettings()
            : EventSetting::where('slug', $eventSlug)->firstOrFail();
        $allEvents = $request->routeIs('admin.generator.index')
            ? EventSetting::where('is_active', true)->orWhereKey($setting->id)->orderBy('client_name')->get()
            : null;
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
        $setting = ! empty($validated['event_id'])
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
     * Generate batch guest invitation links from text or a guest file.
     */
    public function generateBatch(Request $request, GuestImport $import, ?string $slug = null): JsonResponse
    {
        $request->validate([
            'event_id' => 'nullable|integer',
            'event' => 'nullable|string',
            'batch_file' => 'nullable|required_without:raw_batch_text|file|max:2048|extensions:xlsx,csv,txt',
            'raw_batch_text' => 'nullable|required_without:batch_file|string',
            'default_group' => 'nullable|string|max:50',
            'default_pax' => 'nullable|integer|min:1|max:10',
        ], [
            'batch_file.max' => 'Ukuran file maksimal 2 MB.',
            'batch_file.extensions' => 'Pilih file .xlsx, .csv atau .txt.',
            'batch_file.required_without' => 'Isi daftar tamu atau unggah file.',
        ]);

        $eventSlug = $slug ?? $request->input('event');
        $setting = $eventSlug || $request->filled('event_id')
            ? EventSetting::query()->when($eventSlug, fn ($query) => $query->where('slug', $eventSlug))
                ->when($request->filled('event_id'), fn ($query) => $query->whereKey($request->integer('event_id')))->firstOrFail()
            : EventSetting::getSettings();
        $rows = $import->read($request->file('batch_file'), $request->input('raw_batch_text'));
        $defaultGroup = $request->input('default_group');
        $defaultPax = $request->input('default_pax');

        return DB::transaction(function () use ($rows, $setting, $defaultGroup, $defaultPax): JsonResponse {
            $generatedList = [];
            $createdCount = 0;
            $updatedCount = 0;
            foreach ($rows as $row) {
                $guest = Guest::firstOrNew(['event_id' => $setting->id, 'name' => $row['name']]);
                if ($guest->exists) {
                    $updatedCount++;
                } else {
                    $guest->status = 'pending';
                    $createdCount++;
                }
                $guest->fill([
                    'phone' => $row['phone'] ?? $guest->phone,
                    'group' => $row['group'] ?? $defaultGroup ?? $guest->group ?? 'Umum',
                    'pax' => $row['pax'] ?? $defaultPax ?? $guest->pax ?? 1,
                    'notes' => $row['notes'] ?? $guest->notes,
                ])->save();
                $guest->setRelation('event', $setting);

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

            return response()->json([
                'success' => true,
                'message' => 'Berhasil memproses '.count($generatedList)." tamu ({$createdCount} tamu baru, {$updatedCount} diperbarui).",
                'total_processed' => count($generatedList),
                'created_count' => $createdCount,
                'updated_count' => $updatedCount,
                'guests' => $generatedList,
            ]);
        });
    }

    /**
     * Download CSV/Excel batch template for guests of this event.
     */
    public function downloadTemplate(Request $request, ?string $slug = null)
    {
        $eventSlug = $slug ?? $request->input('event');
        $setting = EventSetting::getSettings($eventSlug);
        if ($request->query('format') === 'xlsx') {
            return response()->download(resource_path('template-tamu.xlsx'), "template_tamu_{$setting->slug}.xlsx", [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        $filename = "template_tamu_{$setting->slug}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($file, ['Nama_Tamu', 'Nomor_WhatsApp', 'Kategori', 'Jumlah_Pax', 'Catatan'], escape: '');

            // Contoh Data Tamu
            $examples = [
                ['Bpk. Ahmad Dahlan & Keluarga', '081234567890', 'VIP', '2', 'Tamu kehormatan keluarga'],
                ['Siti Nurhaliza & Partner', '081987654321', 'Sahabat', '2', 'Teman masa kuliah'],
                ['Budi Santoso', '085712345678', 'Teman Kantor', '1', 'Rekan divisi IT'],
                ['Keluarga Besar Bpk. Hendra', '081345678901', 'Keluarga', '4', 'Rombongan keluarga besar'],
                ['Rian Pratama', '087812345678', 'Teman Dekat', '1', 'Teman SMA'],
            ];

            foreach ($examples as $row) {
                fputcsv($file, $row, escape: '');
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
        $filename = "daftar_link_undangan_{$setting->slug}_".date('Y-m-d_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($setting) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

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
