<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $dupaId = Category::where('slug', 'dupa-kemenyan')->value('id');
        $bokorId = Category::where('slug', 'bokor-dulang')->value('id');
        $pelengkapId = Category::where('slug', 'pelengkap-sembahyang')->value('id');

        $products = [
            [
                'category_id' => $dupaId,
                'name' => 'Dupa Harum Cendana',
                'unit' => '1 Bal (800g)',
                'sell_unit' => 'Per Bal (isi ±400 batang)',
                'package_detail' => 'Berat 800 gram • Panjang 32 cm',
                'variant_label' => 'Aroma Cendana Asli',
                'usage_note' => 'Sembahyang harian, Purnama/Tilem & persediaan merajan',
                'price' => 60000,
                'stock_status' => 'ready',
                'stock_qty' => 24,
                'rop_limit' => 5,
                'icon' => 'dupa',
                'description' => 'Dupa batang abu dingin, wangi tahan lama untuk sembahyang harian maupun rahinan.',
            ],
            [
                'category_id' => $dupaId,
                'name' => 'Dupa Gaharu Wangi Halus',
                'unit' => '1 Pack (200g)',
                'sell_unit' => 'Per Pack (isi ±100 batang)',
                'package_detail' => 'Berat 200 gram • Panjang 28 cm',
                'variant_label' => 'Aroma Gaharu',
                'usage_note' => 'Sembahyang harian di rumah atau dibawa bepergian',
                'price' => 18000,
                'stock_status' => 'ready',
                'icon' => 'dupa',
                'description' => 'Kemasan praktis harian, asap lembut tidak perih di mata.',
            ],
            [
                'category_id' => $dupaId,
                'name' => 'Dupa Kerucut Menyan',
                'unit' => '1 Toples (50 pcs)',
                'sell_unit' => 'Per Toples (isi 50 kerucut)',
                'package_detail' => 'Tinggi kerucut ±3,5 cm • Nyala ±15 menit',
                'variant_label' => 'Menyan Madu',
                'usage_note' => 'Persembahyangan di merajan maupun ruang sembahyang',
                'price' => 25000,
                'stock_status' => 'ready',
                'icon' => 'kerucut',
                'description' => 'Cocok untuk persembahyangan di merajan maupun di ruang sembahyang.',
            ],
            [
                'category_id' => $bokorId,
                'name' => 'Bokor Kuningan Ukir Bali',
                'unit' => '1 Pcs (25 cm)',
                'sell_unit' => 'Per Buah (Pcs)',
                'package_detail' => 'Diameter 25 cm • Bahan kuningan tebal',
                'variant_label' => 'Ukuran Sedang',
                'usage_note' => 'Wadah sarana banten canang, tirta & upacara',
                'price' => 185000,
                'stock_status' => 'ready',
                'stock_qty' => 3,
                'rop_limit' => 5,
                'icon' => 'bokor',
                'description' => 'Bahan kuningan tebal dengan ukiran khas Bali, mudah dibersihkan.',
            ],
            [
                'category_id' => $bokorId,
                'name' => 'Dulang Fiber Ukir Emas',
                'unit' => '1 Pcs (35 cm)',
                'sell_unit' => 'Per Buah (Pcs)',
                'package_detail' => 'Diameter 35 cm • Fiber ringan anti-rayap',
                'variant_label' => 'Motif Bali Klasik',
                'usage_note' => 'Banten otonan, pajegan & hari raya Galungan/Kuningan',
                'price' => 140000,
                'stock_status' => 'preorder',
                'icon' => 'dulang',
                'description' => 'Ringan namun kokoh, cocok untuk banten otonan dan hari raya.',
            ],
            [
                'category_id' => $bokorId,
                'name' => 'Sangku / Tempat Tirta',
                'unit' => '1 Set',
                'sell_unit' => 'Per Set (Sangku + Gayung)',
                'package_detail' => 'Diameter ±14 cm • Kuningan + Gayung kecil',
                'variant_label' => 'Ukuran Standar',
                'usage_note' => 'Wadah tirta pembersihan / penglukatan',
                'price' => 125000,
                'stock_status' => 'ready',
                'icon' => 'sangku',
                'description' => 'Satu set tempat tirta kuningan lengkap dengan gayung kecil.',
            ],
            [
                'category_id' => $pelengkapId,
                'name' => 'Pedupaan Tanah Liat Ukir',
                'unit' => '1 Pcs (12 cm)',
                'sell_unit' => 'Per Buah (Pcs)',
                'package_detail' => 'Tinggi 12 cm • Tanah liat bakar tahan panas',
                'variant_label' => 'Terracotta Natural',
                'usage_note' => 'Tempat menancapkan dupa batang maupun kerucut',
                'price' => 35000,
                'stock_status' => 'ready',
                'icon' => 'pedupaan',
                'description' => 'Tempat dupa tahan panas dari pengerajin lokal Bali.',
            ],
            [
                'category_id' => $pelengkapId,
                'name' => 'Kain Poleng Saput Pelinggih',
                'unit' => '1 Lembar (1m)',
                'sell_unit' => 'Per Lembar (Panjang 1 meter)',
                'package_detail' => 'Lebar ±110 cm × Panjang 1 meter • Katun halus',
                'variant_label' => 'Kotak Sedang',
                'usage_note' => 'Saput pelinggih, penjor & perlengkapan pura',
                'price' => 45000,
                'stock_status' => 'out_of_stock',
                'stock_qty' => 0,
                'rop_limit' => 4,
                'icon' => 'kain',
                'description' => 'Kain poleng rapi untuk pelinggih dan sarana upacara.',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
