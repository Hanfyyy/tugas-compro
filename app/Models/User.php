<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function kosts(): HasMany
    {
        return $this->hasMany(Kost::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isOwner(): bool { return $this->role === 'pemilik'; }
    public function isCustomer(): bool { return $this->role === 'pelanggan'; }

    /** Nomor WhatsApp dalam format internasional (62xxx) */
    public function waNumber(): ?string
    {
        if (! $this->phone) return null;
        $n = preg_replace('/\D/', '', $this->phone);
        if (str_starts_with($n, '0')) $n = '62'.substr($n, 1);
        return $n;
    }
}
