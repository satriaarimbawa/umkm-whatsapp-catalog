<?php

namespace Database\Seeders;

use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class StoreSettingSeeder extends Seeder
{
    public function run(): void
    {
        StoreSetting::updateOrCreate(
            ['id' => 1],
            [
                'store_name' => 'Sari Dharma',
                'tagline' => 'Dupa & Sarana Sembahyang Hindu',
                'whatsapp_number' => '6281234567890',
                'address' => 'Denpasar, Bali',
                'opening_hours' => '07.00 – 21.00 WITA',
                'is_open' => true,
            ]
        );
    }
}
