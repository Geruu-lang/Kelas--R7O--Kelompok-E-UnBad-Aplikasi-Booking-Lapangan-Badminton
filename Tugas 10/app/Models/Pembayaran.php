<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'booking_id', 'metode', 'jumlah_bayar', 'bukti_transfer',
        'tanggal_bayar', 'status_pembayaran', 'diverifikasi_oleh', 'diverifikasi_at', 'catatan_admin',
    ];

    protected function casts(): array
    {
        return ['tanggal_bayar' => 'datetime', 'diverifikasi_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}