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
    Schema::table('transactions', function (Blueprint $table) {
        $table->float('weight')->default(0)->change(); // Berat boleh 0 dulu
        $table->integer('total_price')->default(0)->change(); // Harga boleh 0 dulu
        // Kita tambah kolom ongkir biar tercatat
        $table->integer('delivery_fee')->default(0)->after('total_price'); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            //
        });
    }
};
