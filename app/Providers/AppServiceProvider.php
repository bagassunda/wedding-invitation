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
        } catch (\Throwable $e) {
            // Graceful fallback if database is not reachable during setup
        }
    }
}
