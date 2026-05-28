<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed default hotel/company profile
        Setting::setValue('hotel_name', 'Anda Bungalows and Restaurant');
        Setting::setValue('hotel_logo', null);
        Setting::setValue('hotel_copyright', '&copy; ' . date('Y') . ' Anda Bungalows and Restaurant. All Rights Reserved.');
    }
}
