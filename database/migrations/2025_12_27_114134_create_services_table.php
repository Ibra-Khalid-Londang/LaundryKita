<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_services_table.php
public function up()
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('service_name'); // Contoh: Cuci Komplit, Cuci Bedcover
        $table->integer('price'); // Harga per unit
        $table->enum('unit', ['kg', 'pcs', 'meter']); // Satuan
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
