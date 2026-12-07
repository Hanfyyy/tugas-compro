<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kost extends Model
{
    public const FACILITIES = [
        'WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari', 'Parkir Motor', 'Dapur Bersama',
    ];

    protected $fillable = [
        'user_id', 'name', 'address', 'city', 'type', 'price_per_month',
        'total_rooms', 'available_rooms', 'facilities', 'description', 'image', 'status',
    ];

    protected function casts(): array
    {
        return ['facilities' => 'array'];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAvailable(Builder $q): Builder
    {
        return $q->where('status', 'approved')->where('available_rooms', '>', 0);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}
