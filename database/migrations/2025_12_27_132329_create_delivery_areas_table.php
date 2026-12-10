<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('delivery_areas', function (Blueprint $table) {
        $table->id();
        $table->string('district'); // Nama Kecamatan
        $table->string('area_name'); // Nama Desa/Gampong
        $table->integer('price'); // Ongkir (Bisa kita set beda-beda)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_areas');
    }
};
