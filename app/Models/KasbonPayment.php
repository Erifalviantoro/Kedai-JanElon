<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KasbonPayment extends Model
{
    protected $fillable = [
        'kasbon_id',
        'received_by',
        'amount',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function kasbon(): BelongsTo
    {
        return $this->belongsTo(Kasbon::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
    public function payments(): HasMany
    {
        return $this->hasMany(KasbonPayment::class);
    }
}
