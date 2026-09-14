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
        Schema::create('event_settings', function (Blueprint $table) {
            $table->id();
            
            // Mempelai Pria (Groom)
            $table->string('groom_name')->default('Rizky Pratama, M.Kom');
            $table->string('groom_nickname')->default('Rizky');
            $table->string('groom_child_order')->default('Putra kedua dari');
            $table->string('groom_parents')->default('Bpk. Bambang Sudrajat & Ibu Ratna Sari');
            
            // Mempelai Wanita (Bride)
            $table->string('bride_name')->default('Adinda Larasati, S.Ds');
            $table->string('bride_nickname')->default('Dinda');
            $table->string('bride_child_order')->default('Putri pertama dari');
            $table->string('bride_parents')->default('Bpk. Hendra Wijaya & Ibu Siti Fatimah');
            
            // Waktu Acara Utama
            $table->date('wedding_date')->default('2026-11-20');
            $table->string('quote')->nullable()->default('Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan dari jenismu sendiri, supaya kamu merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang.');
            $table->string('quote_source')->nullable()->default('QS. Ar-Rum: 21');
            
            // Akad / Pemberkatan
            $table->string('akad_title')->default('Akad Nikah');
            $table->date('akad_date')->default('2026-11-20');
            $table->string('akad_time')->default('08:00 - 10:00 WIB');
            $table->string('akad_location')->default('The Grand Ballroom Pavilion');
            $table->text('akad_address')->default('Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat');
            
            // Resepsi
            $table->string('reception_title')->default('Resepsi Pernikahan');
            $table->date('reception_date')->default('2026-11-20');
            $table->string('reception_time')->default('11:00 - 14:00 WIB');
            $table->string('reception_location')->default('The Grand Ballroom Pavilion');
            $table->text('reception_address')->default('Jl. Ir. H. Juanda No. 128, Dago, Kota Bandung, Jawa Barat');
            $table->string('maps_url')->nullable()->default('https://maps.google.com');
            
            // Digital Gift / Amplop
            $table->string('bank_name')->default('BCA');
            $table->string('bank_account')->default('8420194829');
            $table->string('bank_holder')->default('Adinda Larasati');
            
            $table->string('secondary_bank_name')->nullable();
            $table->string('secondary_bank_account')->nullable();
            $table->string('secondary_bank_holder')->nullable();
            
            // Tema, Cover, Efek & Musik
            $table->string('theme')->default('gold'); // gold, rose, sage, midnight
            $table->string('animation_effect')->default('petals'); // petals, stardust, fireflies, hearts, bubbles, snow, confetti, none
            $table->integer('particle_density')->default(35);
            $table->string('cover_photo_url')->default('https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&auto=format&fit=crop&q=80');
            $table->integer('cover_overlay')->default(50);
            $table->text('music_url')->nullable();
            $table->json('gallery_photos')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_settings');
    }
};
