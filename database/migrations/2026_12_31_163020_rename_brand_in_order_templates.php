<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameBrand('Janjiara', 'Janjiarsa');
    }

    public function down(): void
    {
        $this->renameBrand('Janjiarsa', 'Janjiara');
    }

    private function renameBrand(string $before, string $after): void
    {
        foreach (['promo_settings' => 'whatsapp_order_template', 'pricing_packages' => 'whatsapp_message_template'] as $table => $column) {
            foreach (DB::table($table)->whereNotNull($column)->get(['id', $column]) as $row) {
                $updated = str_replace([$before, strtoupper($before)], [$after, strtoupper($after)], $row->{$column});
                if ($updated !== $row->{$column}) {
                    DB::table($table)->where('id', $row->id)->update([$column => $updated]);
                }
            }
        }
    }
};
