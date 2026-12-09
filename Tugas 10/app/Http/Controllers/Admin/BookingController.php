<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $cari     = trim((string) $request->query('q', ''));
        $status   = $request->query('status');
        $lapangan = (int) $request->query('lapangan');

        $query = Booking::with(['pelanggan', 'jadwal.lapangan'])->latest();

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('kode_booking', 'like', "%{$cari}%")
                  ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"));
            });
        }
        if (in_array($status, ['menunggu_pembayaran', 'menunggu_verifikasi', 'dikonfirmasi', 'selesai', 'dibatalkan'], true)) {
            $query->where('status_booking', $status);
        }
        if ($lapangan > 0) {
            // Booking dibatalkan sudah tidak punya slot, jadi tidak ikut muncul di filter lapangan
            $query->whereHas('jadwal', fn ($j) => $j->where('lapangan_id', $lapangan));
        }

        return view('admin.booking.index', [
            'daftar'         => $query->paginate(15)->withQueryString(),
            'daftarLapangan' => Lapangan::orderBy('id')->get(),
            'cari'           => $cari,
            'status'         => $status,
            'lapangan'       => $lapangan,
        ]);
    }

    public function show(Booking $booking)
    {
        $booking->load(['pelanggan', 'pembayaran', 'jadwal.lapangan']);

        return view('admin.booking.show', ['b' => $booking]);
    }

    public function ubahStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'aksi'         => ['required', Rule::in(['selesai', 'batal'])],
            'alasan_batal' => ['required_if:aksi,batal', 'nullable', 'string', 'max:255'],
        ], [
            'alasan_batal.required_if' => 'Alasan pembatalan wajib diisi.',
        ]);

        $gagal = null;
        $pesan = null;

        DB::transaction(function () use ($booking, $data, &$gagal, &$pesan) {
            $b = Booking::with('pembayaran')->lockForUpdate()->find($booking->id);

            if (in_array($b->status_booking, ['selesai', 'dibatalkan'], true)) {
                $gagal = 'Booking ini sudah final dan tidak bisa diubah lagi.';
                return;
            }

            if ($data['aksi'] === 'selesai') {
                if ($b->status_booking !== 'dikonfirmasi') {
                    $gagal = 'Hanya booking yang sudah dikonfirmasi yang bisa diselesaikan.';
                    return;
                }

                $mulaiMain = DB::table('booking_jadwal as bj')
                    ->join('jadwal as j', 'j.id', '=', 'bj.jadwal_id')
                    ->where('bj.booking_id', $b->id)
                    ->selectRaw("MIN(CONCAT(j.tanggal, ' ', j.jam_mulai)) as mulai")
                    ->value('mulai');

                if (! $mulaiMain || \Carbon\Carbon::parse($mulaiMain)->isFuture()) {
                    $gagal = 'Booking belum bisa diselesaikan: jam main belum dimulai.';
                    return;
                }

                $b->update(['status_booking' => 'selesai']);
                $pesan = 'Booking ditandai selesai.';
                return;
            }

            // Batalkan: lepas slot supaya bisa dipesan lagi
            $jadwalIds = DB::table('booking_jadwal')->where('booking_id', $b->id)->pluck('jadwal_id');
            DB::table('booking_jadwal')->where('booking_id', $b->id)->delete();
            Jadwal::whereIn('id', $jadwalIds)->where('status', 'dipesan')->update(['status' => 'tersedia']);

            // Bukti yang belum diperiksa ikut ditutup supaya tidak bisa disetujui setelah booking batal
            if ($b->pembayaran && $b->pembayaran->status_pembayaran === 'menunggu_verifikasi') {
                $b->pembayaran->update([
                    'status_pembayaran' => 'ditolak',
                    'catatan_admin'     => 'Booking dibatalkan',
                    'diverifikasi_oleh' => auth('admin')->id(),
                    'diverifikasi_at'   => now(),
                ]);
            }

            $b->update([
                'status_booking' => 'dibatalkan',
                'alasan_batal'   => $data['alasan_batal'],
            ]);
            $pesan = 'Booking dibatalkan dan jadwal dilepas.';
        });

        return redirect()->route('admin.booking.show', $booking)
            ->with($gagal ? 'gagal' : 'sukses', $gagal ?? $pesan);
    }
}