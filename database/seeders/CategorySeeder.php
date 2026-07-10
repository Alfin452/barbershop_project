<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Alat elektronik seperti Clipper, Hairdryer'],
            ['name' => 'Perkakas', 'description' => 'Alat manual seperti Gunting, Sisir, Razor'],
            ['name' => 'Furniture', 'description' => 'Kursi cukur, Kaca, Meja kasir'],
            ['name' => 'Bahan Baku', 'description' => 'Barang habis pakai untuk operasional'],
            ['name' => 'Merchandise', 'description' => 'Barang yang dijual selain produk rambut'],
            ['name' => 'Perawatan Rambut', 'description' => 'Kategori produk seperti Pomade, Shampo'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
