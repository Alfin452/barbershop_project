<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Shift;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin (Bos)
        User::create([
            'name' => 'Si Bos',
            'email' => 'admin@barber.com',
            'role' => 'admin',
            'password' => Hash::make('password'), // passwordnya 'password'
        ]);

        // 2. Buat Akun Karyawan
        User::create([
            'name' => 'Budi Staff',
            'email' => 'staff@barber.com',
            'role' => 'employee',
            'password' => Hash::make('password'),
        ]);

        // 3. Buat Master Shift
        Shift::create([
            'name' => 'Shift Pagi',
            'start_time' => '08:00:00',
            'end_time' => '16:00:00',
        ]);

        Shift::create([
            'name' => 'Shift Siang',
            'start_time' => '14:00:00',
            'end_time' => '22:00:00',
        ]);

        // 4. Buat Produk Awal
        // Jasa
        Product::create([
            'name' => 'Cukur Dewasa',
            'price' => 35000,
            'type' => 'service',
            'stock' => 0
        ]);

        // Barang
        Product::create([
            'name' => 'Pomade Strong',
            'price' => 75000,
            'type' => 'goods',
            'stock' => 50
        ]);
    }
}
