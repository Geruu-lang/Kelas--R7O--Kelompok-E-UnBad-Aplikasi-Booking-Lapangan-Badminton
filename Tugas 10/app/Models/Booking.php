<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'kode_booking', 'pelanggan_id', 'catatan',
        'total_harga', 'status_booking', 'batas_bayar',
        'alasan_batal',
    ];

    protected function casts(): array
    {
        return ['batas_bayar' => 'datetime'];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function jadwal(): BelongsToMany
    {
        return $this->belongsToMany(Jadwal::class, 'booking_jadwal', 'booking_id', 'jadwal_id')
                    ->withTimestamps();
    }

        public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'booking_id');
    }
}