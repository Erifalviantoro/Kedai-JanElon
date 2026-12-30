<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoyaltyVoucher extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'title',
        'discount_type',
        'discount_value',
        'max_discount',
        'points_used',
        'expires_at',
        'is_used',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'points_used' => 'integer',
            'expires_at' => 'datetime',
            'is_used' => 'boolean',
            'used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
