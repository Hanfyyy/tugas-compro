<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'kost_id', 'start_date', 'duration_months', 'total_price', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kost(): BelongsTo
    {
        return $this->belongsTo(Kost::class);
    }

    public function whatsappUrl(): ?string
    {
        $owner = $this->kost->owner;
        $wa = $owner?->waNumber();
        if (! $wa) return null;

        $text = "Halo {$owner->name}, saya {$this->user->name}. Pengajuan sewa saya di \"{$this->kost->name}\" "
            ."mulai {$this->start_date->format('d M Y')} selama {$this->duration_months} bulan sudah disetujui. "
            ."Bisa kita koordinasi untuk penyerahan kunci?";

        return 'https://wa.me/'.$wa.'?text='.rawurlencode($text);
    }
}
