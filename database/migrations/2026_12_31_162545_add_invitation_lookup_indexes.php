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
        Schema::table('event_settings', function (Blueprint $table): void {
            $table->unique('slug', 'event_settings_slug_unique');
        });
        Schema::table('guests', function (Blueprint $table): void {
            $table->index(['event_id', 'name']);
        });
        Schema::table('wishes', function (Blueprint $table): void {
            $table->index(['event_id', 'is_approved', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wishes', function (Blueprint $table): void {
            $table->dropIndex(['event_id', 'is_approved', 'created_at']);
        });
        Schema::table('guests', function (Blueprint $table): void {
            $table->dropIndex(['event_id', 'name']);
        });
        Schema::table('event_settings', function (Blueprint $table): void {
            $table->dropUnique('event_settings_slug_unique');
        });
    }
};
