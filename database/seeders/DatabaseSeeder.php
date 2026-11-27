<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service; // Pastikan import ini ada

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin & Kasir
        User::create(['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => bcrypt('password'), 'role' => 'admin']);
        User::create(['name' => 'Kasir', 'email' => 'kasir@gmail.com', 'password' => bcrypt('password'), 'role' => 'kasir']);

        // Layanan (Gunakan create, BUKAN factory)
        Service::create(['service_name' => 'Reguler', 'price_per_unit' => 7000, 'unit_type' => 'Kg', 'description' => '3-4 hari']);
        Service::create(['service_name' => 'Ekspress', 'price_per_unit' => 12000, 'unit_type' => 'Kg', 'description' => '1-2 hari']);
        Service::create(['service_name' => 'Superkilat', 'price_per_unit' => 25000, 'unit_type' => 'Kg', 'description' => '5 jam selesai']);
    }
}

