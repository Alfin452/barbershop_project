<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;
use App\Models\Category;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        // Get categories
        $elektronik = Category::where('name', 'Elektronik')->first();
        $perkakas = Category::where('name', 'Perkakas')->first();
        $furniture = Category::where('name', 'Furniture')->first();

        $equipments = [
            [
                'category_id' => $elektronik ? $elektronik->id : null,
                'name' => 'Hair Clipper Super Taper',
                'brand' => 'Wahl',
                'qty' => 3,
                'condition' => 'Baik',
                'description' => 'Mesin cukur utama',
            ],
            [
                'category_id' => $elektronik ? $elektronik->id : null,
                'name' => 'Hair Dryer Professional',
                'brand' => 'Philips',
                'qty' => 2,
                'condition' => 'Baik',
                'description' => 'Untuk pengeringan setelah keramas',
            ],
            [
                'category_id' => $elektronik ? $elektronik->id : null,
                'name' => 'Hair Trimmer (Detailer)',
                'brand' => 'Kemei',
                'qty' => 2,
                'condition' => 'Rusak Ringan',
                'description' => 'Baterai agak bocor',
            ],
            [
                'category_id' => $perkakas ? $perkakas->id : null,
                'name' => 'Gunting Potong Premium',
                'brand' => 'Matsuzaki',
                'qty' => 4,
                'condition' => 'Baik',
                'description' => 'Tajam, jangan sampai jatuh',
            ],
            [
                'category_id' => $perkakas ? $perkakas->id : null,
                'name' => 'Gunting Sasak',
                'brand' => 'Tony & Guy',
                'qty' => 3,
                'condition' => 'Baik',
                'description' => '-',
            ],
            [
                'category_id' => $furniture ? $furniture->id : null,
                'name' => 'Kursi Cukur Barbershop',
                'brand' => 'Takara Belmont',
                'qty' => 3,
                'condition' => 'Baik',
                'description' => 'Hidrolik normal',
            ],
            [
                'category_id' => $furniture ? $furniture->id : null,
                'name' => 'Kursi Tunggu Pelanggan',
                'brand' => 'IKEA',
                'qty' => 1,
                'condition' => 'Rusak Berat',
                'description' => 'Kaki kursi patah sebelah',
            ],
            [
                'category_id' => null,
                'name' => 'Sapu & Pengki',
                'brand' => 'Lion Star',
                'qty' => 2,
                'condition' => 'Baik',
                'description' => '-',
            ],
        ];

        foreach ($equipments as $eq) {
            Equipment::firstOrCreate(['name' => $eq['name']], $eq);
        }
    }
}
