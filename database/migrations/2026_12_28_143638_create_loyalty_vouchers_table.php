<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loyalty_vouchers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('code')->unique();

            $table->string('title');

            $table->string('discount_type');
            // percentage atau fixed

            $table->decimal('discount_value', 12, 2);

            $table->decimal('max_discount', 12, 2)->default(0);

            $table->integer('points_used');

            $table->dateTime('expires_at')->nullable();

            $table->boolean('is_used')->default(false);

            $table->dateTime('used_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loyalty_vouchers');
    }
};