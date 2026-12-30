<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal_amount', 12, 2)
                ->default(0)
                ->after('total_amount');

            $table->decimal('discount_amount', 12, 2)
                ->default(0)
                ->after('subtotal_amount');

            $table->foreignId('loyalty_voucher_id')
                ->nullable()
                ->after('discount_amount')
                ->constrained('loyalty_vouchers')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['loyalty_voucher_id']);

            $table->dropColumn([
                'subtotal_amount',
                'discount_amount',
                'loyalty_voucher_id',
            ]);
        });
    }
};
