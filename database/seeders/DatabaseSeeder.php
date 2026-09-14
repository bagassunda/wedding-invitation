<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EventSetting;
use App\Models\Guest;
use App\Models\Wish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Administrator Default
        User::firstOrCreate(
            ['email' => 'admin@wedding.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Default Event Setting
        EventSetting::getSettings();

        // 3. Sample Guests
        $sampleGuests = [
            [
                'name' => 'Bpk. Ahmad Dahlan & Keluarga',
                'phone' => '081234567890',
                'group' => 'VIP',
                'pax' => 2,
                'status' => 'attending',
                'notes' => 'Tamu kehormatan keluarga besar',
            ],
            [
                'name' => 'Siti Nurhaliza & Partner',
                'phone' => '081987654321',
                'group' => 'Sahabat',
                'pax' => 2,
                'status' => 'attending',
                'notes' => 'Teman kuliah S1',
            ],
            [
                'name' => 'Budi Santoso',
                'phone' => '085712345678',
                'group' => 'Teman Kantor',
                'pax' => 1,
                'status' => 'pending',
                'notes' => 'Rekan satu tim divisi IT',
            ],
            [
                'name' => 'dr. Hendra Wijaya, Sp.A',
                'phone' => '081345678901',
                'group' => 'VIP',
                'pax' => 2,
                'status' => 'attending',
                'notes' => 'Kolega orang tua',
            ],
            [
                'name' => 'Rian Pratama',
                'phone' => '087812345678',
                'group' => 'Teman Dekat',
                'pax' => 1,
                'status' => 'declined',
                'notes' => 'Sedang dinas luar kota',
            ],
        ];

        foreach ($sampleGuests as $guestData) {
            Guest::firstOrCreate(['name' => $guestData['name']], $guestData);
        }

        // 4. Sample Wishes
        $sampleWishes = [
            [
                'guest_name' => 'Siti Nurhaliza',
                'relationship' => 'Sahabat',
                'message' => 'Selamat menempuh hidup baru Dinda & Rizky! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah serta senantiasa dilimpahi keberkahan.',
                'is_approved' => true,
            ],
            [
                'guest_name' => 'Bpk. Ahmad Dahlan',
                'relationship' => 'Keluarga',
                'message' => 'Barakallahu lakuma wa baraka alaikuma wa jama\'a bainakuma fii khair. Selamat berbahagia kedua mempelai.',
                'is_approved' => true,
            ],
            [
                'guest_name' => 'Budi Santoso',
                'relationship' => 'Teman Kantor',
                'message' => 'Happy wedding Rizky & Dinda! Lancar sampai hari H dan bahagia selalu bersama.',
                'is_approved' => true,
            ],
        ];

        foreach ($sampleWishes as $wishData) {
            Wish::firstOrCreate(['guest_name' => $wishData['guest_name']], $wishData);
        }

        // 5. Default Pricing Packages
        \App\Models\PricingPackage::seedDefaultPackages();

        // 6. Default Promo & Promotional Settings
        \App\Models\PromoSetting::getSettings();
    }
}
