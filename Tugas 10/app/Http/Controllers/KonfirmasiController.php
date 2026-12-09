<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KonfirmasiController extends Controller
{
    public function show(string $kode)
    {
        $booking = $this->cari($kode);
        if ($booking->jadwal->isEmpty()) {
            return redirect()->route('cek-booking', ['kode' => $kode]);
        }
        $slots   = $booking->jadwal->sortBy('jam_mulai')->values();

        return view('konfirmasi.show', [
            'booking'  => $booking,
            'keadaan'  => $this->keadaan($booking),
            'lapangan' => $slots->first()->lapangan,
            'tanggal'  => Carbon::parse($slots->first()->tanggal),
            'jamMulai' => substr($slots->first()->jam_mulai, 0, 5),
            'jamAkhir' => substr($slots->last()->jam_selesai, 0, 5),
            'jumlah'   => $slots->count(),
            'info'     => [
                'bank'          => Pengaturan::ambil('nama_bank'),
                'rekening'      => Pengaturan::ambil('no_rekening'),
                'atas_nama'     => Pengaturan::ambil('atas_nama'),
                'ewallet_nama'  => Pengaturan::ambil('ewallet_nama'),
                'ewallet_nomor' => Pengaturan::ambil('ewallet_nomor'),
                'petunjuk'      => Pengaturan::ambil('info_pembayaran'),
                'ada_qris'      => file_exists(public_path('images/qris.png')),
            ],
        ]);
    }

    public function store(Request $request, string $kode)
    {
        $data = $request->validate([
            'metode' => ['required', Rule::in(['qris', 'transfer_bank', 'e_wallet'])],
            'bukti'  => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'metode.required' => 'Pilih metode pembayaran.',
            'bukti.required'  => 'Pilih file bukti transfer.',
            'bukti.mimes'     => 'Bukti harus berupa gambar JPG, PNG, atau WEBP.',
            'bukti.max'       => 'Ukuran bukti maksimal 2 MB.',
            'bukti.uploaded'  => 'Upload gagal. Pastikan ukuran file maksimal 2 MB.',
        ]);

        $gagal = null;

        DB::transaction(function () use ($kode, $data, $request, &$gagal) {
            $booking = Booking::where('kode_booking', $kode)->lockForUpdate()->firstOrFail();
            $booking->load('pembayaran');

            if ($this->keadaan($booking) !== 'form') {
                $gagal = 'Booking ini tidak bisa dibayar lagi.';
                return;
            }

            $lama = $booking->pembayaran?->bukti_transfer;
            $path = $request->file('bukti')->store('bukti', 'local');

            Pembayaran::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'metode'            => $data['metode'],
                    'jumlah_bayar'      => $booking->total_harga,
                    'bukti_transfer'    => $path,
                    'tanggal_bayar'     => now(),
                    'status_pembayaran' => 'menunggu_verifikasi',
                    'diverifikasi_oleh' => null,
                    'diverifikasi_at'   => null,
                ]
            );

            $booking->update(['status_booking' => 'menunggu_verifikasi']);

            if ($lama) {
                Storage::disk('local')->delete($lama);
            }
        });

        if ($gagal) {
            return redirect()->route('konfirmasi', $kode)->with('gagal', $gagal);
        }

        return redirect()->route('konfirmasi', $kode)->with('sukses', 'Bukti pembayaran terkirim. Admin akan memverifikasinya.');
    }

    // ---------- Fungsi bantu ----------

    private function cari(string $kode): Booking
    {
        return Booking::with(['pelanggan', 'pembayaran', 'jadwal.lapangan'])
            ->where('kode_booking', $kode)
            ->firstOrFail();
    }

    /** dibatalkan | lunas | menunggu | form | kedaluwarsa */
    private function keadaan(Booking $booking): string
    {
        $p = $booking->pembayaran;

        if ($booking->status_booking === 'dibatalkan') {
            return 'dibatalkan';
        }
        if (in_array($booking->status_booking, ['dikonfirmasi', 'selesai'], true)) {
            return 'lunas';
        }
        if ($p?->status_pembayaran === 'ditolak') {
            return 'form'; // boleh upload ulang
        }
        if ($p && $p->status_pembayaran === 'menunggu_verifikasi') {
            return 'menunggu';
        }
        if ($booking->batas_bayar && $booking->batas_bayar->isFuture()) {
            return 'form';
        }

        return 'kedaluwarsa';
    }
}