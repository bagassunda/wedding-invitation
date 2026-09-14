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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('phone')->nullable();
            $table->string('group')->default('Umum'); // VIP, Keluarga, Teman, Rekan Kerja, Umum
            $table->integer('pax')->default(1);
            $table->string('status', 30)->default('pending'); // pending, attending, declined
            $table->integer('actual_pax')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_invited')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
