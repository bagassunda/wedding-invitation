<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPackage;
use App\Models\PromoSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PricingController extends Controller
{
    /**
     * Display pricing packages and promo settings management.
     */
    public function index()
    {
        $packages = PricingPackage::orderBy('order_position')->get();
        if ($packages->isEmpty()) {
            $packages = PricingPackage::seedDefaultPackages();
        }
        $promoSettings = PromoSetting::getSettings();

        return view('admin.pricing.index', compact('packages', 'promoSettings'));
    }

    /**
     * Store a new pricing package.
     */
    public function storePackage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:pricing_packages,code',
            'category_badge' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'original_price' => 'required|numeric|min:0',
            'promo_price' => 'required|numeric|min:0',
            'active_period_months' => 'required|integer|min:1|max:36',
            'is_popular' => 'nullable|boolean',
            'order_position' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'features_text' => 'nullable|string',
            'whatsapp_message_template' => 'nullable|string|max:500',
        ]);

        if (empty($validated['code'])) {
            $validated['code'] = Str::slug($validated['name']);
        }

        $validated['is_popular'] = $request->has('is_popular');
        $validated['is_active'] = $request->has('is_active');
        $validated['order_position'] = $validated['order_position'] ?? (PricingPackage::max('order_position') + 1);

        // Parse features from newline separated text
        $features = [];
        if (!empty($validated['features_text'])) {
            $lines = explode("\n", str_replace("\r", "", $validated['features_text']));
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $isExcluded = str_starts_with($line, 'x ') || str_starts_with($line, 'X ') || str_starts_with($line, '- ');
                    $text = ltrim($line, 'xX-✓*• ');
                    $features[] = [
                        'text' => $text,
                        'included' => !$isExcluded,
                    ];
                }
            }
        }
        $validated['features'] = $features;

        PricingPackage::create($validated);

        return redirect()->route('admin.pricing.index')->with('success', "Paket '{$validated['name']}' berhasil ditambahkan!");
    }

    /**
     * Update an existing pricing package.
     */
    public function updatePackage(Request $request, PricingPackage $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_badge' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'original_price' => 'required|numeric|min:0',
            'promo_price' => 'required|numeric|min:0',
            'active_period_months' => 'required|integer|min:1|max:36',
            'is_popular' => 'nullable|boolean',
            'order_position' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'features_text' => 'nullable|string',
            'whatsapp_message_template' => 'nullable|string|max:500',
        ]);

        $validated['is_popular'] = $request->has('is_popular');
        $validated['is_active'] = $request->has('is_active');

        // Parse features
        if ($request->has('features_text')) {
            $features = [];
            $lines = explode("\n", str_replace("\r", "", $request->input('features_text')));
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $isExcluded = str_starts_with($line, 'x ') || str_starts_with($line, 'X ') || str_starts_with($line, '- ');
                    $text = ltrim($line, 'xX-✓*• ');
                    $features[] = [
                        'text' => $text,
                        'included' => !$isExcluded,
                    ];
                }
            }
            $validated['features'] = $features;
        }

        $package->update($validated);

        return redirect()->route('admin.pricing.index')->with('success', "Paket '{$package->name}' berhasil diperbarui!");
    }

    /**
     * Delete a pricing package.
     */
    public function destroyPackage(PricingPackage $package)
    {
        $name = $package->name;
        $package->delete();

        return redirect()->route('admin.pricing.index')->with('success', "Paket '{$name}' berhasil dihapus.");
    }

    /**
     * Update promo general settings (WhatsApp number, promo headline, etc.).
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_number' => 'required|string|max:50',
            'promo_banner_text' => 'required|string|max:255',
            'hero_headline' => 'required|string|max:255',
            'hero_subtitle' => 'nullable|string|max:1000',
        ]);

        // Clean phone number (strip spaces, +, -, etc.)
        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['whatsapp_number']);
        if (str_starts_with($cleanPhone, '08')) {
            $cleanPhone = '628' . substr($cleanPhone, 2);
        }
        $validated['whatsapp_number'] = $cleanPhone;

        $promoSettings = PromoSetting::getSettings();
        $promoSettings->update($validated);

        return redirect()->route('admin.pricing.index')->with('success', 'Pengaturan promosi & nomor WhatsApp berhasil diperbarui!');
    }
}
