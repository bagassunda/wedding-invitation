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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('submission_id')->unique();
            $table->unsignedBigInteger('event_id');
            $table->string('client_name');
            $table->string('package_name');
            $table->string('theme_name');
            $table->date('paid_on')->index();
            $table->unsignedBigInteger('amount');
            $table->string('note')->nullable();
            $table->index(['event_id', 'paid_on']);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
