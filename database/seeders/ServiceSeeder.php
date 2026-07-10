<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Potong Rambut Dewasa', 'price' => 35000, 'description' => 'Cukur rambut untuk dewasa'],
            ['name' => 'Potong Rambut Anak-Anak', 'price' => 25000, 'description' => 'Cukur rambut khusus anak-anak'],
            ['name' => 'Semir Rambut Basic', 'price' => 50000, 'description' => 'Mewarnai rambut dengan warna dasar (hitam/coklat)'],
            ['name' => 'Semir Rambut Full Color', 'price' => 80000, 'description' => 'Mewarnai rambut dengan warna terang/fashion'],
            ['name' => 'Bleaching Rambut', 'price' => 70000, 'description' => 'Proses bleaching sebelum pewarnaan terang'],
            ['name' => 'Cuci Rambut (Keramas)', 'price' => 15000, 'description' => 'Keramas dan pijat ringan'],
            ['name' => 'Cukur Kumis & Jenggot', 'price' => 20000, 'description' => 'Cukur bersih atau merapikan kumis dan jenggot'],
            ['name' => 'Creambath / Hair Spa', 'price' => 60000, 'description' => 'Perawatan rambut lengkap'],
            ['name' => 'Black Mask / Masker Wajah', 'price' => 25000, 'description' => 'Masker komedo untuk wajah'],
            ['name' => 'Hair Tattoo / Batik Rambut', 'price' => 45000, 'description' => 'Ukiran motif pada rambut (Samping)'],
            ['name' => 'Smoothing Rambut Pria', 'price' => 120000, 'description' => 'Meluruskan rambut ikal menjadi lurus natural'],
            ['name' => 'Paket Grooming Lengkap', 'price' => 100000, 'description' => 'Potong + Cuci + Shaving + Masker + Styling'],
        ];

        foreach ($services as $service) {
            \App\Models\Service::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}
