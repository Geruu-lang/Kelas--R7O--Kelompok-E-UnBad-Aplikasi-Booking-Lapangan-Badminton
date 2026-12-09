<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $awal      = now()->startOfMonth();
        $akhir     = now()->endOfMonth();
        $awalLalu  = $awal->copy()->subMonth();
        $akhirLalu = $awalLalu->copy()->endOfMonth();

        $booking = fn ($a, $b) => Booking::where('status_booking', '!=', 'dibatalkan')
            ->whereBetween('created_at', [$a, $b])->count();

        $pendapatan = fn ($a, $b) => (int) Pembayaran::where('status_pembayaran', 'lunas')
            ->whereBetween('diverifikasi_at', [$a, $b])->sum('jumlah_bayar');

        $persen = fn ($sekarang, $lalu) => $lalu > 0 ? (int) round(($sekarang - $lalu) / $lalu * 100) : null;

        $bookingIni = $booking($awal, $akhir);
        $bookingLalu = $booking($awalLalu, $akhirLalu);
        $uangIni = $pendapatan($awal, $akhir);
        $uangLalu = $pendapatan($awalLalu, $akhirLalu);

        $bayarIni  = Pembayaran::whereBetween('tanggal_bayar', [$awal, $akhir])->count();
        $bayarLunas = Pembayaran::where('status_pembayaran', 'lunas')->whereBetween('tanggal_bayar', [$awal, $akhir])->count();

        $lapanganAktif = Lapangan::where('status', 'aktif')->count();
        $lapanganSemua = Lapangan::count();

        $kartu = [
            ['judul' => 'Total Booking', 'nilai' => (string) $bookingIni, 'delta' => $persen($bookingIni, $bookingLalu), 'ket' => 'bulan ini',
             'ikon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>'],
            ['judul' => 'Pendapatan Bulan Ini', 'nilai' => 'Rp' . number_format($uangIni, 0, ',', '.'), 'delta' => $persen($uangIni, $uangLalu), 'ket' => null,
             'ikon' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/>'],
            ['judul' => 'Lapangan Aktif', 'nilai' => (string) $lapanganAktif, 'delta' => null, 'ket' => "dari {$lapanganSemua} lapangan",
             'ikon' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M12 4v16M3 12h18"/>'],
            ['judul' => 'Pembayaran Lunas', 'nilai' => $bayarIni > 0 ? round($bayarLunas / $bayarIni * 100) . '%' : '-', 'delta' => null, 'ket' => 'bulan ini',
             'ikon' => '<path d="m5 12 5 5L20 7"/>'],
        ];

        // Grafik: jumlah booking 6 bulan terakhir
        $grafik = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->startOfMonth()->subMonths($i);
            $grafik[] = [
                'label' => $bulan->translatedFormat('M'),
                'nilai' => $booking($bulan, $bulan->copy()->endOfMonth()),
            ];
        }

        $terbaru = Booking::with(['pelanggan', 'jadwal.lapangan'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('kartu', 'grafik', 'terbaru'));
    }
}