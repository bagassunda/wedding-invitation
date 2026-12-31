<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pricing_packages', function (Blueprint $table): void {
            $table->json('theme_tiers')->nullable();
        });

        $collections = [
            'bronze' => ['bronze'],
            'silver' => ['bronze', 'silver'],
            'gold' => ['bronze', 'silver', 'gold'],
        ];
        $legacyFeatures = [
            'bronze' => ['Masa Aktif 1 Bulan', 'Pilihan 5 Tema Koleksi Bronze', 'Pilihan 8 Tema Koleksi Bronze'],
            'silver' => ['Masa Aktif 3 Bulan Penuh', 'Akses 10 Tema — Koleksi Bronze + Silver', 'Akses 17 Tema — Koleksi Bronze + Silver', '5 Tema Koleksi Gold Eksklusif', '6 Tema Koleksi Gold Eksklusif', '9 Tema Koleksi Gold Eksklusif'],
            'gold' => ['Masa Aktif 12 Bulan (1 Tahun Penuh)', 'Semua 15 Tema — Termasuk 5 Koleksi Gold Eksklusif', 'Semua 16 Tema — Termasuk 6 Koleksi Gold Eksklusif', 'Semua 26 Tema — Termasuk 9 Koleksi Gold Eksklusif'],
        ];
        $messages = [
            'bronze' => 'Halo Admin, saya tertarik untuk pesan *Paket Bronze (Rp 99.000)*. Bisa dibantu prosesnya?',
            'silver' => 'Halo Admin, saya mau pesan *Paket Silver (Rp 149.000)* yang paling populer. Mohon info langkah selanjutnya ya!',
            'gold' => 'Halo Admin, saya mau ambil *Paket Gold (Rp 249.000)* terima beres. Mohon dibantu ya!',
        ];

        foreach (DB::table('pricing_packages')->whereIn('code', array_keys($collections))->get() as $package) {
            $changes = ['theme_tiers' => json_encode($collections[$package->code])];
            $features = json_decode($package->features ?? '[]', true);
            if (is_array($features)) {
                $remaining = array_filter($features, static fn (mixed $feature): bool => ! in_array(
                    is_array($feature) ? ($feature['text'] ?? '') : $feature,
                    $legacyFeatures[$package->code],
                    true
                ));
                if ($remaining !== $features) {
                    $changes['features'] = json_encode(array_values($remaining), JSON_THROW_ON_ERROR);
                }
            }
            if ($package->description === 'Layanan premium terima beres 100% tanpa ribet, masa aktif 1 tahun penuh, dan seluruh koleksi tema eksklusif.') {
                $changes['description'] = 'Layanan premium dengan bantuan penyiapan undangan hingga siap dibagikan.';
            }
            if ($package->whatsapp_message_template === $messages[$package->code]) {
                $changes['whatsapp_message_template'] = 'Halo Admin, saya ingin memesan *{nama} ({harga})*. Mohon info langkah selanjutnya.';
            }
            DB::table('pricing_packages')->where('id', $package->id)->update($changes);
        }

        $oldPackage = '[ Bronze / Silver / Gold ]';
        $oldThemes = '[ Classic Ivory / Sogan Keraton / Royal Maroon / White Pearl / Navy Ballroom / Grand Emerald / Black Onyx / Garden Sage / Dusty Rose / Rustic Terracotta / French Lavender / Coastal Blue / Modern Monochrome / Peach Blossom / Mocha Latte ]';
        foreach (DB::table('promo_settings')->get() as $promo) {
            $changes = [];
            $template = str_replace([$oldPackage, $oldThemes], ['{nama}', '{tema}'], $promo->whatsapp_order_template ?? '');
            if ($template !== ($promo->whatsapp_order_template ?? '')) {
                $changes['whatsapp_order_template'] = $template;
            }
            if ($promo->hero_subtitle === 'Bagikan momen sakral pernikahan Anda dengan website undangan modern. Dilengkapi musik, 15 tema pilihan siap pakai, amplop digital multi-rekening, kirim kado fisik.') {
                $changes['hero_subtitle'] = str_replace('15 tema', '{jumlah_tema} tema', $promo->hero_subtitle);
            }
            $faqs = json_decode($promo->faqs ?? '[]', true);
            foreach ($faqs ?? [] as $index => $faq) {
                if (($faq['answer'] ?? '') === 'Bisa! Kami memberikan fasilitas revisi (bebas revisi pada Paket Gold dan hingga 3x pada Paket Silver) untuk memastikan seluruh detail pernikahan Anda sempurna.') {
                    $faqs[$index]['answer'] = 'Hubungi kami jika jadwal atau lokasi berubah. Ketentuan revisi mengikuti paket yang dipilih.';
                    $changes['faqs'] = json_encode($faqs, JSON_THROW_ON_ERROR);
                }
            }
            if ($changes !== []) {
                DB::table('promo_settings')->where('id', $promo->id)->update($changes);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pricing_packages', function (Blueprint $table): void {
            $table->dropColumn('theme_tiers');
        });
    }
};
