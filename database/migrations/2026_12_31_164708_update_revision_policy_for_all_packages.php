<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('pricing_packages')->whereNotNull('features')->get() as $package) {
            $features = json_decode($package->features, true, flags: JSON_THROW_ON_ERROR);
            $updated = $features;
            foreach ($features ?? [] as $index => $feature) {
                $text = is_array($feature) ? ($feature['text'] ?? '') : $feature;
                if (! in_array(strtolower((string) $text), ['revisi bebas hingga 3x', 'revisi bebas tanpa batas sampai hari h'], true)) {
                    continue;
                }
                if (is_array($feature)) {
                    $updated[$index]['text'] = 'Revisi tanpa batas';
                } else {
                    $updated[$index] = 'Revisi tanpa batas';
                }
            }
            if ($updated !== $features) {
                DB::table('pricing_packages')->where('id', $package->id)->update(['features' => json_encode($updated, JSON_THROW_ON_ERROR)]);
            }
        }

        foreach (DB::table('promo_settings')->whereNotNull('faqs')->get() as $promo) {
            $faqs = json_decode($promo->faqs, true, flags: JSON_THROW_ON_ERROR);
            $updated = $faqs;
            foreach ($faqs ?? [] as $index => $faq) {
                if (in_array($faq['answer'] ?? '', [
                    'Hubungi kami jika jadwal atau lokasi berubah. Ketentuan revisi mengikuti paket yang dipilih.',
                    'Revisi bebas hingga 3x untuk semua paket. Hubungi kami jika jadwal atau lokasi berubah.',
                ], true)) {
                    $updated[$index]['answer'] = 'Revisi tanpa batas untuk semua paket. Hubungi kami jika jadwal atau lokasi berubah.';
                }
            }
            if ($updated !== $faqs) {
                DB::table('promo_settings')->where('id', $promo->id)->update(['faqs' => json_encode($updated, JSON_THROW_ON_ERROR)]);
            }
        }
    }

    public function down(): void
    {
        // Original customer-edited wording cannot be reconstructed safely.
    }
};
