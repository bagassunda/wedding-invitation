<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update event_settings table
        Schema::table('event_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('event_settings', 'slug')) {
                $table->string('slug', 100)->nullable()->after('id');
            }
            if (!Schema::hasColumn('event_settings', 'client_code')) {
                $table->string('client_code', 50)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('event_settings', 'client_name')) {
                $table->string('client_name')->nullable()->after('client_code');
            }
            if (!Schema::hasColumn('event_settings', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('client_name');
            }
            if (!Schema::hasColumn('event_settings', 'background_type')) {
                $table->string('background_type', 20)->default('preset')->after('theme');
            }
            if (!Schema::hasColumn('event_settings', 'custom_bg_url')) {
                $table->text('custom_bg_url')->nullable()->after('background_type');
            }
            if (!Schema::hasColumn('event_settings', 'custom_bg_style')) {
                $table->string('custom_bg_style', 20)->default('repeat')->after('custom_bg_url');
            }
            if (!Schema::hasColumn('event_settings', 'custom_bg_opacity')) {
                $table->integer('custom_bg_opacity')->default(15)->after('custom_bg_style');
            }
        });

        // Seed default values if empty
        DB::table('event_settings')
            ->whereNull('slug')
            ->orWhere('slug', '')
            ->update([
                'slug' => 'rizky-dinda',
                'client_code' => 'CL-001',
                'client_name' => 'Pernikahan Rizky & Dinda',
                'is_active' => true,
            ]);

        // 2. Update guests table
        Schema::table('guests', function (Blueprint $table) {
            if (!Schema::hasColumn('guests', 'event_id')) {
                $table->unsignedBigInteger('event_id')->nullable()->after('id');
            }
        });

        $firstEventId = DB::table('event_settings')->orderBy('id', 'asc')->value('id') ?? 1;
        DB::table('guests')->whereNull('event_id')->update(['event_id' => $firstEventId]);

        // 3. Update wishes table
        Schema::table('wishes', function (Blueprint $table) {
            if (!Schema::hasColumn('wishes', 'event_id')) {
                $table->unsignedBigInteger('event_id')->nullable()->after('id');
            }
        });

        DB::table('wishes')->whereNull('event_id')->update(['event_id' => $firstEventId]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wishes', function (Blueprint $table) {
            $table->dropColumn('event_id');
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn('event_id');
        });

        Schema::table('event_settings', function (Blueprint $table) {
            $table->dropColumn(['slug', 'client_code', 'client_name', 'is_active']);
        });
    }
};
