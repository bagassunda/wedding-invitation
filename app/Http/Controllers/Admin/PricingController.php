<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventSetting;
use App\Models\PricingPackage;
use App\Models\PromoSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PricingController extends Controller
{
    /**
     * Display pricing packages and promo settings management.
     */
    public function index(): View
    {
        $packages = PricingPackage::orderBy('order_position')->orderBy('id')->get();
        $promoSettings = PromoSetting::getSettings();
        $tiers = EventSetting::tierCatalog();
        $tierCounts = array_count_values(array_column(EventSetting::themeCatalog(), 'tier'));

        return view('admin.pricing.index', compact('packages', 'promoSettings', 'tiers', 'tierCounts'));
    }

    public function storePackage(Request $request): RedirectResponse
    {
        $package = PricingPackage::create($this->packageData($request));

        return redirect()->route('admin.pricing.index')->with('success', "Paket '{$package->name}' berhasil ditambahkan!");
    }

    public function updatePackage(Request $request, PricingPackage $package): RedirectResponse
    {
        $package->update($this->packageData($request, $package));

        return redirect()->route('admin.pricing.index')->with('success', "Paket '{$package->name}' berhasil diperbarui!");
    }

    /** @return array<string, mixed> */
    private function packageData(Request $request, ?PricingPackage $package = null): array
    {
        if (! $request->filled('code')) {
            $name = $request->input('name');
            $request->merge(['code' => $package?->code ?? Str::slug(is_string($name) ? $name : '')]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('pricing_packages', 'name')->ignore($package)],
            'code' => ['required', 'string', 'max:50', Rule::unique('pricing_packages', 'code')->ignore($package)],
            'original_price' => 'required|integer|min:0|max:9999999999',
            'promo_price' => 'required|integer|min:0|max:9999999999',
            'is_popular' => 'nullable|boolean',
            'order_position' => 'nullable|integer|min:1|max:2147483647',
            'is_active' => 'nullable|boolean',
            'theme_tiers' => 'required_if:is_active,1,true|array|list|max:1',
            'theme_tiers.*' => ['string', 'distinct', Rule::in(array_keys(EventSetting::tierCatalog()))],
            'whatsapp_message_template' => 'nullable|string|max:500',
        ], [
            'theme_tiers.required_if' => 'Pilih satu koleksi untuk mengaktifkan paket.',
            'theme_tiers.max' => 'Setiap paket hanya boleh memiliki satu koleksi desain.',
            'code.unique' => 'Kode paket sudah dipakai. Gunakan kode lain.',
            'name.unique' => 'Nama paket sudah digunakan.',
        ]);

        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['order_position'] ??= $package?->order_position ?? (PricingPackage::max('order_position') + 1);
        $validated['theme_tiers'] ??= [];
        if ($validated['is_active']) {
            $tier = $validated['theme_tiers'][0] ?? null;
            $existing = PricingPackage::getActivePackages()->first(
                static fn (PricingPackage $other): bool => ! $other->is($package) && in_array($tier, $other->theme_tiers ?? [], true)
            );
            if (! $tier || $existing) {
                throw ValidationException::withMessages([
                    'theme_tiers' => $existing ? "Koleksi ini sudah digunakan oleh {$existing->name}. Nonaktifkan paket tersebut terlebih dahulu." : 'Pilih satu koleksi desain.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * Delete a pricing package.
     */
    public function destroyPackage(PricingPackage $package): RedirectResponse
    {
        $name = $package->name;
        $package->delete();

        return redirect()->route('admin.pricing.index')->with('success', "Paket '{$name}' berhasil dihapus.");
    }

    /**
     * Update promo general settings (WhatsApp number, promo headline, etc.).
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string', 'max:50', 'regex:/^\+?[\d ()-]+$/', 'regex:/^(?:\D*\d){8,15}\D*$/'],
            'promo_banner_text' => 'required|string|max:255',
            'hero_headline' => 'required|string|max:255',
            'hero_subtitle' => 'nullable|string|max:1000',
        ]);

        // Clean phone number (strip spaces, +, -, etc.)
        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['whatsapp_number']);
        if (str_starts_with($cleanPhone, '08')) {
            $cleanPhone = '628'.substr($cleanPhone, 2);
        }
        $validated['whatsapp_number'] = $cleanPhone;

        $promoSettings = PromoSetting::getSettings();
        $promoSettings->update($validated);

        return redirect()->route('admin.pricing.index')->with('success', 'Pengaturan promosi & nomor WhatsApp berhasil diperbarui!');
    }
}
