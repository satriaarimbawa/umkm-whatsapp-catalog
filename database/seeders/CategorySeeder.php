<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Dupa & Kemenyan', 'slug' => 'dupa-kemenyan', 'sort_order' => 1],
            ['name' => 'Bokor & Dulang', 'slug' => 'bokor-dulang', 'sort_order' => 2],
            ['name' => 'Pelengkap Sembahyang', 'slug' => 'pelengkap-sembahyang', 'sort_order' => 3],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
