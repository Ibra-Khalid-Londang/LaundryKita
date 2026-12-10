<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_transactions_table.php
public function up()
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_code')->unique(); // Contoh: INV-00124
        
        // Relasi
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        $table->foreignId('service_id')->constrained('services'); // Sederhana: 1 transaksi 1 layanan dulu
        
        // Data Transaksi
        $table->float('weight'); // Berat atau Jumlah satuan (misal 5.0 atau 2)
        $table->integer('price_per_kilo'); // Harga saat transaksi terjadi (biar kalau harga naik, data lama aman)
        $table->integer('total_price'); // weight * price_per_kilo
        
        // Status & Tanggal
        // Enum Status: Baru (Pending), Proses (Processing), Selesai (Completed), Diambil (Picked Up)
        $table->enum('status', ['pending', 'processing', 'completed', 'picked_up'])->default('pending');
        $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid');
        
        $table->timestamps(); // created_at adalah tanggal masuk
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
