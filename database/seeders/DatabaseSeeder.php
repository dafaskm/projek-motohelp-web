<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Services (Cek jika belum ada agar tidak duplikat)
        $s1 = Service::firstOrCreate(['name' => 'Tambal Ban'], [
            'price_estimate' => 25000, 'icon' => 'tire-repair', 'description' => 'Tambal ban bocor'
        ]);
        $s2 = Service::firstOrCreate(['name' => 'Ganti Aki'], [
            'price_estimate' => 150000, 'icon' => 'battery', 'description' => 'Ganti aki motor mogok'
        ]);
        $s3 = Service::firstOrCreate(['name' => 'Servis Rutin'], [
            'price_estimate' => 50000, 'icon' => 'tools', 'description' => 'Cek rem dan oli'
        ]);
        $s4 = Service::firstOrCreate(['name' => 'Motor Mogok'], [
            'price_estimate' => 75000, 'icon' => 'engine-off', 'description' => 'Bantuan darurat mesin'
        ]);

        // 2. Buat User (Customer)
        $c1 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@gmail.com',
            'phone' => '081234567890',
            'role' => 'customer',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Fahri Akbar',
            'email' => 'fahri@gmail.com',
            'phone' => '081317315361',
            'role' => 'customer',
            'password' => Hash::make('password123'),
        ]);

        // 3. Buat User (Montir)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '081299998888',
            'role' => 'montir',
            'password' => Hash::make('password123'),
            'avatar' => 'budi.jpg'
        ]);

        $m2 = User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'ahmad@gmail.com',
            'phone' => '081277776666',
            'role' => 'montir',
            'password' => Hash::make('password123'),
        ]);

        // 4. Dummy Order
        Order::create([
            'customer_id' => $c1->id,
            'service_id' => $s1->id,
            'location_address' => 'Jl. Sudirman No. 123',
            'problem_description' => 'Ban bocor',
            'status' => 'pending',
            'total_price' => 35000
        ]);

        Order::create([
            'customer_id' => $c1->id,
            'montir_id' => $m2->id,
            'service_id' => $s3->id,
            'location_address' => 'Jl. Gatot Subroto',
            'problem_description' => 'Motor brebet',
            'status' => 'process',
            'total_price' => 50000
        ]);
    }
}