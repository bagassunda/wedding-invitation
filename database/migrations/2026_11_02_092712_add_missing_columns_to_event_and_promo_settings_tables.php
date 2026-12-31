<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('event_settings')) {
            Schema::table('event_settings', function (Blueprint $table) {
                if (! Schema::hasColumn('event_settings', 'akad_maps_url')) {
                    $table->text('akad_maps_url')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'reception_maps_url')) {
                    $table->text('reception_maps_url')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'bank_accounts')) {
                    $table->json('bank_accounts')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'gift_recipient_name')) {
                    $table->string('gift_recipient_name')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'gift_recipient_phone')) {
                    $table->string('gift_recipient_phone')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'gift_recipient_address')) {
                    $table->text('gift_recipient_address')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'gift_notes')) {
                    $table->text('gift_notes')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'auto_delete_mode')) {
                    $table->string('auto_delete_mode', 20)->default('deactivate')->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'active_period_months')) {
                    $table->integer('active_period_months')->default(3)->nullable();
                }
                if (! Schema::hasColumn('event_settings', 'expires_at')) {
                    $table->date('expires_at')->nullable();
                }
            });
        }

        if (Schema::hasTable('promo_settings')) {
            Schema::table('promo_settings', function (Blueprint $table) {
                if (! Schema::hasColumn('promo_settings', 'whatsapp_order_template')) {
                    $table->text('whatsapp_order_template')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Guarded schema alignment migration; intentionally kept non-destructive.
    }
};
