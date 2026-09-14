<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoSetting;
use Illuminate\Http\Request;

class WhatsappTemplateController extends Controller
{
    /**
     * Display WhatsApp order template management page.
     */
    public function index()
    {
        $promoSettings = PromoSetting::getSettings();
        $template = $promoSettings->getOrderTemplate();
        $whatsappNumber = $promoSettings->whatsapp_number;

        return view('admin.whatsapp_template.index', compact('promoSettings', 'template', 'whatsappNumber'));
    }

    /**
     * Update the WhatsApp order message template.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_order_template' => 'required|string|max:5000',
        ]);

        $promoSettings = PromoSetting::getSettings();
        $promoSettings->update($validated);

        return redirect()->route('admin.whatsapp-template.index')->with('success', 'Template formulir pemesanan WhatsApp berhasil disimpan!');
    }

    /**
     * Reset the WhatsApp template to default format.
     */
    public function reset()
    {
        $promoSettings = PromoSetting::getSettings();
        $promoSettings->update([
            'whatsapp_order_template' => PromoSetting::getDefaultOrderTemplate(),
        ]);

        return redirect()->route('admin.whatsapp-template.index')->with('success', 'Template formulir pemesanan berhasil dikembalikan ke format default standar.');
    }
}
