<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique(); // INV-2023001
        $table->foreignId('buyer_id')->constrained('users');
        $table->foreignId('seller_id')->constrained('users');
        
        // Keuangan
        $table->decimal('amount', 15, 2); // Harga barang
        $table->decimal('admin_fee', 15, 2); // Biaya rekber
        $table->decimal('total_amount', 15, 2); // Total transfer pembeli
        
        // Status & Bukti
        $table->enum('status', [
            'unpaid',           // Baru dibuat
            'pending_approval', // Pembeli sudah transfer, tunggu admin
            'processing',       // Admin ACC, Penjual proses
            'sent',             // Penjual kirim barang/data
            'done',             // Selesai (Dana cair ke penjual)
            'cancelled'         // Dibatalkan
        ])->default('unpaid');
        
        $table->string('payment_proof')->nullable(); // Bukti transfer pembeli
        $table->text('delivery_note')->nullable();   // Data akun/resi dari penjual
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
