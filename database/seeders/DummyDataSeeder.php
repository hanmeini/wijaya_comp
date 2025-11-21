<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Laptop;
use App\Models\Order;
use App\Models\PaymentProof;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin User (Pelanggan)
        $user1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);

        $user2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);

        // 2. Bikin Data Laptop (Kita simpan ke variabel biar ID-nya pasti benar)
        $macbook = Laptop::create([
            'name' => 'MacBook Air M2 2022',
            'slug' => 'macbook-air-m2-2022',
            'description' => 'Chip M2, RAM 8GB, SSD 256GB. Layar Liquid Retina. Warna Midnight. Kondisi mulus like new, cycle count rendah.',
            'price' => 16500000,
            'stock' => 5,
            'condition' => 'used',
        ]);

        $rog = Laptop::create([
            'name' => 'ASUS ROG Strix G15',
            'slug' => 'asus-rog-strix-g15',
            'description' => 'Ryzen 7 6800H, RTX 3060, RAM 16GB DDR5, SSD 512GB. Layar 144Hz. Cocok buat gaming berat dan editing.',
            'price' => 19000000,
            'stock' => 2,
            'condition' => 'new',
        ]);

        $thinkpad = Laptop::create([
            'name' => 'Lenovo ThinkPad X1 Carbon',
            'slug' => 'lenovo-thinkpad-x1',
            'description' => 'Intel Core i7 Gen 11, RAM 16GB, SSD 1TB. Body carbon fiber ringkih tapi kuat. Keyboard ternyaman.',
            'price' => 12000000,
            'stock' => 10,
            'condition' => 'used',
        ]);

        $hp = Laptop::create([
            'name' => 'HP Pavilion Aero 13',
            'slug' => 'hp-pavilion-aero-13',
            'description' => 'Ryzen 5 5600U, RAM 16GB, SSD 512GB. Berat cuma < 1kg. Layar 100% sRGB. Enak dibawa nongkrong.',
            'price' => 10500000,
            'stock' => 0, // Stok Habis
            'condition' => 'new',
        ]);


        // 3. Bikin Simulasi Order (Pakai Variabel di atas, JANGAN hardcode angka)

        // Order 1: Budi beli ROG (Lunas bulan lalu)
        $order1 = Order::create([
            'user_id' => $user1->id,
            'laptop_id' => $rog->id, // <-- AMAN: Pakai ID asli dari variabel $rog
            'total_price' => $rog->price,
            'status' => 'paid',
            'created_at' => Carbon::now()->subMonth(1),
        ]);
        PaymentProof::create([
            'order_id' => $order1->id,
            'image_path' => 'dummy.jpg',
            'amount' => $rog->price,
            'is_dp' => false,
            'status' => 'valid',
            'created_at' => Carbon::now()->subMonth(1),
        ]);

        // Order 2: Siti beli MacBook (DP bulan ini - Valid)
        $order2 = Order::create([
            'user_id' => $user2->id,
            'laptop_id' => $macbook->id, // <-- AMAN
            'total_price' => $macbook->price,
            'status' => 'dp_paid',
            'created_at' => Carbon::now()->subDays(5),
        ]);
        PaymentProof::create([
            'order_id' => $order2->id,
            'image_path' => 'dummy.jpg',
            'amount' => 5000000, // DP 5 Juta
            'is_dp' => true,
            'status' => 'valid',
            'created_at' => Carbon::now()->subDays(5),
        ]);

        // Order 3: Budi beli ThinkPad (Baru Checkout - Pending)
        $order3 = Order::create([
            'user_id' => $user1->id,
            'laptop_id' => $thinkpad->id, // <-- AMAN
            'total_price' => $thinkpad->price,
            'status' => 'waiting_confirmation',
            'created_at' => Carbon::now(),
        ]);
        PaymentProof::create([
            'order_id' => $order3->id,
            'image_path' => 'dummy.jpg',
            'amount' => 2000000,
            'is_dp' => true,
            'status' => 'pending',
            'created_at' => Carbon::now(),
        ]);
    }
}
