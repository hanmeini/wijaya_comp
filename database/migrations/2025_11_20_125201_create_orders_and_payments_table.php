<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Orders (Pesanan)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang beli
            $table->foreignId('laptop_id')->constrained()->onDelete('cascade'); // Beli apa
            $table->decimal('total_price', 15, 2); // Harga Laptop saat dibeli
            $table->enum('status', ['pending_payment', 'waiting_confirmation', 'dp_paid', 'paid', 'cancelled'])->default('pending_payment');
            $table->timestamps();
        });

        // 2. Tabel Payment Proofs (Bukti Transfer)
        Schema::create('payment_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('image_path'); // Lokasi file gambar bukti
            $table->decimal('amount', 15, 2); // Nominal transfer
            $table->boolean('is_dp')->default(true); // True = ini bukti DP, False = Pelunasan
            $table->enum('status', ['pending', 'valid', 'invalid'])->default('pending'); // Status cek admin
            $table->string('admin_note')->nullable(); // Alasan kalau ditolak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_proofs');
        Schema::dropIfExists('orders');
    }
};
