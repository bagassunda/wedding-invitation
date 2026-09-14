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
        if (!Schema::hasTable('pricing_packages')) {
            Schema::create('pricing_packages', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 255);
                $table->string('category_badge', 100)->nullable();
                $table->text('description')->nullable();
                $table->decimal('original_price', 12, 2)->default(0);
                $table->decimal('promo_price', 12, 2)->default(0);
                $table->integer('active_period_months')->default(3);
                $table->boolean('is_popular')->default(false);
                $table->integer('order_position')->default(1);
                $table->boolean('is_active')->default(true);
                $table->json('features')->nullable();
                $table->text('whatsapp_message_template')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('promo_settings')) {
            Schema::create('promo_settings', function (Blueprint $table) {
                $table->id();
                $table->string('whatsapp_number', 50)->default('6281234567890');
                $table->string('promo_banner_text', 255)->default('PROMO SPESIAL BULAN INI — DISKON HINGGA 50%');
                $table->string('hero_headline', 255)->default('Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim');
                $table->text('hero_subtitle')->nullable();
                $table->json('features_showcase')->nullable();
                $table->json('testimonials')->nullable();
                $table->json('faqs')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_packages');
        Schema::dropIfExists('promo_settings');
    }
};
