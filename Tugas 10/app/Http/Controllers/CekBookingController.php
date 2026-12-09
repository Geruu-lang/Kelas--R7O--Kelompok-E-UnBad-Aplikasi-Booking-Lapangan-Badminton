<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CekBookingController extends Controller
{
    public function index(Request $request)
    {
        $kode    = strtoupper(trim((string) $request->query('kode', '')));
        $booking = null;
        $info    = null;
        $tidakDitemukan = false;

        if ($kode !== '') {
            $booking = Booking::with(['pelanggan', 'pembayaran', 'jadwal.lapangan'])
                ->where('kode_booking', $kode)
                ->first();

            if ($booking) {
                $slots = $booking->jadwal->sortBy('jam_mulai')->values();
                $pertama = $slots->first();
                $info = [
                    'lapangan' => $pertama?->lapangan->nama ?? '-',
                    'tanggal'  => $pertama ? Carbon::parse($pertama->tanggal) : null,
                    'jam'      => $pertama ? substr($pertama->jam_mulai, 0, 5) . ' - ' . substr($slots->last()->jam_selesai, 0, 5) : '-',
                    'jumlah'   => $slots->count(),
                    'foto'     => $pertama?->lapangan->foto,
                    'wa'       => $this->samarkan($booking->pelanggan->no_whatsapp),
                ];
            } else {
                $tidakDitemukan = true;
            }
        }

        return view('cek-booking.index', compact('kode', 'booking', 'info', 'tidakDitemukan'));
    }

    /** 6281234567890 -> 6281****7890 */
    private function samarkan(string $nomor): string
    {
        return strlen($nomor) > 8
            ? substr($nomor, 0, 4) . str_repeat('*', strlen($nomor) - 8) . substr($nomor, -4)
            : $nomor;
    }
}