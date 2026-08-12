<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'owner@barber.com'],
            [
                'name' => 'Bapak Owner',
                'role' => 'owner',
                'password' => Hash::make('password'),
            ]
        );
    }
}
