<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'subtotal_amount',
        'discount_amount',
        'loyalty_voucher_id',

        // Informasi pesanan
        'order_type',
        'delivery_address',
        'status',
        'notes',

        // Informasi pembayaran
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',
        'verified_at',
        'verified_by',
        'payment_note',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'subtotal_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    // Relasi pelanggan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi detail pesanan
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relasi poin loyalitas
    public function loyaltyPoints(): HasMany
    {
        return $this->hasMany(LoyaltyPoint::class);
    }

    // Relasi kasbon
    public function kasbon(): HasOne
    {
        return $this->hasOne(Kasbon::class);
    }

    // Relasi voucher
    public function loyaltyVoucher(): BelongsTo
    {
        return $this->belongsTo(LoyaltyVoucher::class);
    }

    // Relasi pengelola yang memverifikasi pembayaran
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}