<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin Toko',
            'email'    => 'admin@toko.com',
            'password' => bcrypt('admin123'),
            'role'     => 'admin',
        ]);

        // Dummy Pembeli
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@gmail.com',
            'password' => bcrypt('budi123'),
            'role'     => 'pembeli',
        ]);

    }
}