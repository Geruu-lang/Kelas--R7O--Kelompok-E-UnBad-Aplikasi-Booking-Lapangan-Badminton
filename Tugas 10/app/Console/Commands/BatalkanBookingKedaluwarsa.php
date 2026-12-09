<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Jadwal;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BatalkanBookingKedaluwarsa extends Command
{
    protected $signature = 'booking:kedaluwarsa';

    protected $description = 'Membatalkan booking yang melewati batas bayar dan melepas slot jadwalnya';

    public function handle(): int
    {
        $ids = Booking::where('status_booking', 'menunggu_pembayaran')
            ->where('batas_bayar', '<', now())
            ->pluck('id');

        $dibatalkan = 0;

        foreach ($ids as $id) {
            DB::transaction(function () use ($id, &$dibatalkan) {
                // Kunci baris, lalu cek ulang (bisa jadi customer baru saja upload bukti)
                $booking = Booking::lockForUpdate()->find($id);

                if (! $booking
                    || $booking->status_booking !== 'menunggu_pembayaran'
                    || $booking->batas_bayar->isFuture()) {
                    return;
                }

                $jadwalIds = DB::table('booking_jadwal')->where('booking_id', $id)->pluck('jadwal_id');

                // Hapus penghubung supaya slot bisa dipakai booking lain (jadwal_id bersifat unique)
                DB::table('booking_jadwal')->where('booking_id', $id)->delete();
                Jadwal::whereIn('id', $jadwalIds)->where('status', 'dipesan')->update(['status' => 'tersedia']);

                $booking->update(['status_booking' => 'dibatalkan']);
                $dibatalkan++;
            });
        }

        $this->info("Selesai. {$dibatalkan} booking dibatalkan.");

        return self::SUCCESS;
    }
}