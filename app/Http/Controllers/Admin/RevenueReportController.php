<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventSetting;
use App\Models\Payment;
use App\Models\PricingPackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RevenueReportController extends Controller
{
    public function index(Request $request): View|StreamedResponse
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('from') ? ['after_or_equal:from'] : [])],
        ], ['to.after_or_equal' => 'Tanggal akhir tidak boleh mendahului tanggal awal.']);

        $query = Payment::query();
        if ($from = $filters['from'] ?? null) {
            $query->whereDate('paid_on', '>=', $from);
        }
        if ($to = $filters['to'] ?? null) {
            $query->whereDate('paid_on', '<=', $to);
        }

        $summary = (clone $query)->selectRaw('COUNT(DISTINCT event_id) AS customers, COUNT(*) AS transactions, COALESCE(SUM(amount), 0) AS revenue')->first();
        $query->withTrashed()->orderByDesc('paid_on')->orderByDesc('id');

        if ($request->routeIs('admin.reports.download')) {
            return $this->download($query, $summary, $from, $to);
        }

        $payments = $query->paginate(20)->withQueryString();
        $events = EventSetting::clientEvents()->select(['id', 'client_name', 'slug', 'theme', 'order_total', 'activation_override'])
            ->withSum('payments as paid_total', 'amount')->orderBy('client_name')->get();
        $prices = PricingPackage::collectionPrices();
        $themes = EventSetting::themeCatalog();
        $options = $events->map(function (EventSetting $event) use ($prices, $themes): array {
            $theme = $themes[$event->normalized_theme];
            $package = $prices->get($theme['tier']);
            $bill = $event->billing($package?->promo_price);

            return [
                'id' => $event->id,
                'label' => ($event->client_name ?: $event->slug).' ('.$event->slug.')',
                'info' => ($package?->name ?? ucfirst($theme['tier'])).' · '.$theme['name']
                    .($bill['paid'] ? ' · Pembayaran terdahulu sudah diperhitungkan' : '')
                    .($event->activation_override === false ? ' · Undangan dinonaktifkan manual' : ''),
                'amount' => $bill['remaining'],
                'price' => $bill['remaining'] ? 'Rp '.number_format($bill['remaining'], 0, ',', '.') : 'Harga belum tersedia',
            ];
        })->reject(fn (array $option): bool => $option['amount'] === 0);
        $today = now('Asia/Jakarta')->toDateString();

        return view('admin.reports.index', compact('summary', 'payments', 'options', 'today', 'filters', 'from', 'to'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'submission_id' => 'required|uuid',
            'event_id' => 'required|integer',
            'amount' => 'prohibited',
            'paid_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.now('Asia/Jakarta')->toDateString()],
            'note' => 'nullable|string|max:255',
        ], [
            'paid_on.before_or_equal' => 'Tanggal pembayaran tidak boleh di masa depan.',
            'amount.prohibited' => 'Harga mengikuti paket. Muat ulang halaman untuk mencatat pelunasan.',
            'event_id.required' => 'Pilih pelanggan terlebih dahulu.',
        ]);
        $payment = DB::transaction(function () use ($data): Payment {
            $event = EventSetting::clientEvents()->lockForUpdate()->find($data['event_id']);
            if (! $event) {
                throw ValidationException::withMessages(['event_id' => 'Pilih acara pelanggan yang masih terdaftar.']);
            }
            $existing = Payment::withTrashed()->where('submission_id', $data['submission_id'])->first();
            if ($existing) {
                return $existing;
            }
            $event->order_total ??= EventSetting::priceForTheme($event->theme);
            $remaining = $event->billing()['remaining'];
            if (! $remaining) {
                throw ValidationException::withMessages(['event_id' => $remaining === null
                    ? 'Tetapkan harga paket tema terlebih dahulu.'
                    : 'Pelunasan acara ini sudah tercatat.']);
            }
            $theme = EventSetting::themeCatalog()[$event->normalized_theme];
            $package = PricingPackage::collectionPrices()->get($theme['tier']);
            $payment = Payment::withTrashed()->firstOrCreate(['submission_id' => $data['submission_id']], $data + [
                'amount' => $remaining,
                'client_name' => $event->client_name ?: $event->slug,
                'package_name' => $package?->name ?? ucfirst($theme['tier']),
                'theme_name' => $theme['name'],
            ]);
            if ($payment->wasRecentlyCreated) {
                $event->syncActivation();
            }

            return $payment;
        });

        return redirect()->route('admin.reports.index')->with('success', $payment->wasRecentlyCreated
            ? 'Pelunasan berhasil dicatat.' : 'Formulir ini sudah diproses. Tidak ada pembayaran tambahan.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment): void {
            $event = EventSetting::clientEvents()->lockForUpdate()->find($payment->event_id);
            $payment->delete();
            if ($event) {
                $event->activation_override = $event->activation_override === false ? false : null;
                $event->is_active = false;
                $event->save();
            }
        });

        return back()->with('success', 'Pelunasan dibatalkan. Nominalnya sudah dikurangi dari pendapatan.');
    }

    /** @param Builder<Payment> $query */
    private function download(Builder $query, Payment $summary, ?string $from, ?string $to): StreamedResponse
    {
        $filename = 'pendapatan-'.($from ?? 'awal').'-'.($to ?? 'terakhir').'.csv';

        return response()->streamDownload(function () use ($query, $summary, $from, $to): void {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            $write = static function (array $row) use ($file): void {
                $safe = array_map(static fn ($value) => is_string($value) && preg_match('/^\s*[=+@\-\t\r\n]/u', $value) ? "'".$value : $value, $row);
                fputcsv($file, $safe, escape: '');
            };
            $write(['Janjiarsa', 'Laporan pendapatan']);
            $write(['Periode', $from ?? 'Awal', $to ?? 'Terakhir']);
            $write(['Pelanggan membayar', $summary->customers]);
            $write(['Jumlah transaksi', $summary->transactions]);
            $write(['Pendapatan (Rp)', $summary->revenue]);
            $write([]);
            $write(['Tanggal bayar', 'ID acara', 'Pelanggan', 'Paket', 'Tema', 'Pendapatan (Rp)', 'Catatan', 'Keterangan', 'Nominal asli (Rp)']);
            foreach ($query->cursor() as $payment) {
                $write([$payment->paid_on->toDateString(), $payment->event_id, $payment->client_name,
                    $payment->package_name, $payment->theme_name, $payment->trashed() ? 0 : $payment->amount, $payment->note,
                    $payment->trashed() ? 'Pelunasan dibatalkan' : '', $payment->amount]);
            }
            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }
}
