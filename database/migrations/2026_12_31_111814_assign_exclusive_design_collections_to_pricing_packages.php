<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const COLLECTIONS = [
        'bronze' => [['bronze'], 'Pilihan praktis & terjangkau untuk syukuran akad atau intimate wedding sederhana.', 'Garis bersih, warna lembut, dan ilustrasi kecil untuk undangan yang sederhana.'],
        'silver' => [['bronze', 'silver'], 'Pilihan terfavorit dengan seluruh fitur lengkap untuk resepsi pernikahan berkesan.', 'Bingkai foto, tipografi editorial, dan detail romantis yang menonjolkan cerita kalian.'],
        'gold' => [['bronze', 'silver', 'gold'], 'Layanan premium dengan bantuan penyiapan undangan hingga siap dibagikan.', 'Motif tenun, arsitektur Jawa, dan ornamen klasik dengan detail berlapis.'],
    ];

    public function up(): void
    {
        $this->convertCollections(false);
    }

    public function down(): void
    {
        $this->convertCollections(true);
    }

    private function convertCollections(bool $reverse): void
    {
        foreach (self::COLLECTIONS as $code => [$tiers, $old, $new]) {
            $query = DB::table('pricing_packages')->where('code', $code);
            $package = $query->first();
            if (! $package) {
                continue;
            }
            $changes = [];
            if (json_decode($package->theme_tiers ?? '[]', true) === ($reverse ? [$code] : $tiers)) {
                $changes['theme_tiers'] = json_encode($reverse ? $tiers : [$code], JSON_THROW_ON_ERROR);
            }
            if ($package->description === ($reverse ? $new : $old)) {
                $changes['description'] = $reverse ? $old : $new;
            }
            if ($changes !== []) {
                $query->update($changes);
            }
        }
    }
};
