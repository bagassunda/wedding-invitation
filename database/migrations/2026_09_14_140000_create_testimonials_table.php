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
        if (!Schema::hasTable('testimonials')) {
            Schema::create('testimonials', function (Blueprint $table) {
                $table->id();
                $table->string('names', 255);
                $table->string('wedding_city', 255)->nullable();
                $table->string('package_used', 100)->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('message');
                $table->string('avatar_initials', 10)->nullable();
                $table->boolean('is_approved')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('promo_settings')) {
            Schema::table('promo_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('promo_settings', 'whatsapp_order_template')) {
                    $table->text('whatsapp_order_template')->nullable()->after('whatsapp_number');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');

        if (Schema::hasTable('promo_settings') && Schema::hasColumn('promo_settings', 'whatsapp_order_template')) {
            Schema::table('promo_settings', function (Blueprint $table) {
                $table->dropColumn('whatsapp_order_template');
            });
        }
    }
};
