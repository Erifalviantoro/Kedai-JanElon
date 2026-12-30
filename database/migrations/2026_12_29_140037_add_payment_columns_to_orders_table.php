<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // Metode pembayaran
            $table->string('payment_method')
                ->nullable()
                ->after('loyalty_voucher_id');

            // Status pembayaran
            $table->string('payment_status')
                ->default('menunggu_pembayaran')
                ->after('payment_method');

            // Lokasi bukti pembayaran
            $table->string('payment_proof')
                ->nullable()
                ->after('payment_status');

            // Waktu pelanggan mengirim bukti pembayaran
            $table->dateTime('paid_at')
                ->nullable()
                ->after('payment_proof');

            // Waktu pengelola memverifikasi pembayaran
            $table->dateTime('verified_at')
                ->nullable()
                ->after('paid_at');

            // Pengelola yang melakukan verifikasi
            $table->foreignId('verified_by')
                ->nullable()
                ->after('verified_at')
                ->constrained('users')
                ->nullOnDelete();

            // Catatan verifikasi atau penolakan
            $table->text('payment_note')
                ->nullable()
                ->after('verified_by');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropForeign(['verified_by']);

            $table->dropColumn([
                'payment_method',
                'payment_status',
                'payment_proof',
                'paid_at',
                'verified_at',
                'verified_by',
                'payment_note',
            ]);
        });
    }
};
