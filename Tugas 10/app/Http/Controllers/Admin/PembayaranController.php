<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $bulan  = $request->query('bulan'); // format YYYY-MM

        $query = Pembayaran::with('booking.pelanggan')->latest('tanggal_bayar');

        if (in_array($status, ['menunggu_verifikasi', 'lunas', 'ditolak'], true)) {
            $query->where('status_pembayaran', $status);
        }
        if ($bulan && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $query->whereRaw("DATE_FORMAT(tanggal_bayar, '%Y-%m') = ?", [$bulan]);
        }

        return view('admin.pembayaran.index', [
            'daftar' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'bulan'  => $bulan,
        ]);
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['booking.pelanggan', 'booking.jadwal.lapangan']);

        return view('admin.pembayaran.show', ['p' => $pembayaran]);
    }

    /** Menampilkan bukti transfer (file privat, hanya admin yang login). */
    public function bukti(Pembayaran $pembayaran)
    {
        abort_unless(
            $pembayaran->bukti_transfer && Storage::disk('local')->exists($pembayaran->bukti_transfer),
            404
        );

        return response()->file(Storage::disk('local')->path($pembayaran->bukti_transfer));
    }

    public function setujui(Pembayaran $pembayaran)
    {
        $gagal = null;

        DB::transaction(function () use ($pembayaran, &$gagal) {
            $p = Pembayaran::with('booking')->lockForUpdate()->find($pembayaran->id);

            if ($p->status_pembayaran !== 'menunggu_verifikasi') {
                $gagal = 'Pembayaran ini sudah diproses.';
                return;
            }

            $p->update([
                'status_pembayaran' => 'lunas',
                'catatan_admin'     => null,
                'diverifikasi_oleh' => auth('admin')->id(),
                'diverifikasi_at'   => now(),
            ]);
            $p->booking->update(['status_booking' => 'dikonfirmasi']);
        });

        return redirect()->route('admin.pembayaran.show', $pembayaran)
            ->with($gagal ? 'gagal' : 'sukses', $gagal ?? 'Pembayaran disetujui. Booking dikonfirmasi.');
    }

    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:255'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $gagal = null;

        DB::transaction(function () use ($pembayaran, $data, &$gagal) {
            $p = Pembayaran::with('booking')->lockForUpdate()->find($pembayaran->id);

            if ($p->status_pembayaran !== 'menunggu_verifikasi') {
                $gagal = 'Pembayaran ini sudah diproses.';
                return;
            }

            $p->update([
                'status_pembayaran' => 'ditolak',
                'catatan_admin'     => $data['catatan_admin'],
                'diverifikasi_oleh' => auth('admin')->id(),
                'diverifikasi_at'   => now(),
            ]);

            // Kembali ke menunggu pembayaran dengan batas bayar baru; slot tetap dipegang
            $p->booking->update([
                'status_booking' => 'menunggu_pembayaran',
                'batas_bayar'    => now()->addMinutes((int) Pengaturan::ambil('batas_bayar_menit', 120)),
            ]);
        });

        return redirect()->route('admin.pembayaran.show', $pembayaran)
            ->with($gagal ? 'gagal' : 'sukses', $gagal ?? 'Pembayaran ditolak. Customer dapat mengunggah ulang bukti.');
    }
}