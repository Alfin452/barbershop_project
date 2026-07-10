<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Pomade Oil Based', 'price' => 65000, 'stock' => 10, 'type' => 'goods'],
            ['name' => 'Pomade Water Based', 'price' => 75000, 'stock' => 15, 'type' => 'goods'],
            ['name' => 'Hair Clay Matte', 'price' => 85000, 'stock' => 12, 'type' => 'goods'],
            ['name' => 'Hair Powder (Bedak Rambut)', 'price' => 60000, 'stock' => 20, 'type' => 'goods'],
            ['name' => 'Shampo Anti Ketombe', 'price' => 40000, 'stock' => 25, 'type' => 'goods'],
            ['name' => 'Hair Tonic', 'price' => 55000, 'stock' => 12, 'type' => 'goods'],
            ['name' => 'Vitamin Rambut Kapsul', 'price' => 35000, 'stock' => 30, 'type' => 'goods'],
            ['name' => 'Minyak Kemiri / Penumbuh Rambut', 'price' => 45000, 'stock' => 18, 'type' => 'goods'],
            ['name' => 'Beard Oil (Minyak Brewok)', 'price' => 70000, 'stock' => 8, 'type' => 'goods'],
            ['name' => 'Sisir Lipat / Sisir Saku', 'price' => 20000, 'stock' => 40, 'type' => 'goods'],
            ['name' => 'Pisau Cukur Lipat (Razor)', 'price' => 35000, 'stock' => 15, 'type' => 'goods'],
            ['name' => 'Kaos Merchandise Barbershop', 'price' => 120000, 'stock' => 10, 'type' => 'goods'],
        ];

        foreach ($products as $product) {
            \App\Models\Product::firstOrCreate(['name' => $product['name']], $product);
        }
    }
}
