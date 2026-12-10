<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('contact_name')->nullable();
            $table->string('pickup_area')->nullable();
            $table->text('pickup_address')->nullable();
            $table->string('service_label')->nullable();
            $table->string('service_unit', 12)->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->index(['status', 'created_at']);
        });
        // Preserve the best available legacy labels before a catalog or customer edit.
        DB::table('transactions')->update([
            'contact_name' => DB::raw('(SELECT name FROM customers WHERE customers.id = transactions.customer_id)'),
            'service_label' => DB::raw('(SELECT service_name FROM services WHERE services.id = transactions.service_id)'),
            'service_unit' => DB::raw('(SELECT unit FROM services WHERE services.id = transactions.service_id)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['paid_at']);
            $table->dropColumn(['contact_name', 'pickup_area', 'pickup_address', 'service_label', 'service_unit', 'paid_at']);
        });
    }
};
