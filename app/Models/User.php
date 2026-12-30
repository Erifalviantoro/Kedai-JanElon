<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi pesanan.
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Relasi testimoni.
    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    // Relasi keluhan.
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    // Relasi poin loyalitas.
    public function loyaltyPoints(): HasMany
    {
        return $this->hasMany(LoyaltyPoint::class);
    }

    // Relasi kasbon.
    public function kasbons(): HasMany
    {
        return $this->hasMany(Kasbon::class);
    }

    // Relasi voucher loyalitas.
    public function loyaltyVouchers(): HasMany
    {
        return $this->hasMany(LoyaltyVoucher::class);
    }
}