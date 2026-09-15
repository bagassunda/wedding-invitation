<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Auto-ensure multi-client schema support
        try {
            if (Schema::hasTable('event_settings')) {
                if (!Schema::hasColumn('event_settings', 'slug')) {
                    Schema::table('event_settings', function (Blueprint $table) {
                        $table->string('slug', 100)->nullable();
                        $table->string('client_code', 50)->nullable();
                        $table->string('client_name')->nullable();
                        $table->boolean('is_active')->default(true);
                    });
                    DB::table('event_settings')->whereNull('slug')->update([
                        'slug' => 'rizky-dinda',
                        'client_code' => 'CL-001',
                        'client_name' => 'Pernikahan Rizky & Dinda',
                        'is_active' => true,
                    ]);
                }

                if (!Schema::hasColumn('event_settings', 'bank_accounts')) {
                    Schema::table('event_settings', function (Blueprint $table) {
                        $table->json('bank_accounts')->nullable();
                    });
                }

                if (!Schema::hasColumn('event_settings', 'gift_recipient_name')) {
                    Schema::table('event_settings', function (Blueprint $table) {
                        $table->string('gift_recipient_name')->nullable();
                        $table->string('gift_recipient_phone')->nullable();
                        $table->text('gift_recipient_address')->nullable();
                        $table->text('gift_notes')->nullable();
                    });
                }

                if (!Schema::hasColumn('event_settings', 'auto_delete_mode')) {
                    Schema::table('event_settings', function (Blueprint $table) {
                        $table->string('auto_delete_mode', 20)->default('deactivate')->nullable();
                        $table->integer('active_period_months')->default(3)->nullable();
                        $table->date('expires_at')->nullable();
                    });
                }
            }

            if (Schema::hasTable('guests') && !Schema::hasColumn('guests', 'event_id')) {
                Schema::table('guests', function (Blueprint $table) {
                    $table->unsignedBigInteger('event_id')->nullable();
                });
                $firstId = DB::table('event_settings')->orderBy('id', 'asc')->value('id') ?? 1;
                DB::table('guests')->whereNull('event_id')->update(['event_id' => $firstId]);
            }

            if (Schema::hasTable('wishes') && !Schema::hasColumn('wishes', 'event_id')) {
                Schema::table('wishes', function (Blueprint $table) {
                    $table->unsignedBigInteger('event_id')->nullable();
                });
                $firstId = DB::table('event_settings')->orderBy('id', 'asc')->value('id') ?? 1;
                DB::table('wishes')->whereNull('event_id')->update(['event_id' => $firstId]);
            }

            // Auto-ensure pricing_packages table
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
                \App\Models\PricingPackage::seedDefaultPackages();
            }

            // Auto-ensure promo_settings table
            if (!Schema::hasTable('promo_settings')) {
                Schema::create('promo_settings', function (Blueprint $table) {
                    $table->id();
                    $table->string('whatsapp_number', 50)->default('6281234567890');
                    $table->text('whatsapp_order_template')->nullable();
                    $table->string('promo_banner_text', 255)->default('PROMO SPESIAL BULAN INI — DISKON HINGGA 50%');
                    $table->string('hero_headline', 255)->default('Undangan Pernikahan Digital Mewah, Elegan & Bebas Kirim');
                    $table->text('hero_subtitle')->nullable();
                    $table->json('features_showcase')->nullable();
                    $table->json('testimonials')->nullable();
                    $table->json('faqs')->nullable();
                    $table->timestamps();
                });
                \App\Models\PromoSetting::getSettings();
            } elseif (!Schema::hasColumn('promo_settings', 'whatsapp_order_template')) {
                Schema::table('promo_settings', function (Blueprint $table) {
                    $table->text('whatsapp_order_template')->nullable();
                });
            }

            // Auto-ensure testimonials table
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
                \App\Models\Testimonial::seedDefaultTestimonials();
            }
        } catch (\Throwable $e) {
            // Graceful fallback if database is not reachable during setup
        }
    }
}
