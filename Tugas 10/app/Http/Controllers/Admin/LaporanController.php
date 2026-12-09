<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private const JENIS = [
        'booking'    => 'Laporan Booking',
        'pendapatan' => 'Laporan Pendapatan',
        'lapangan'   => 'Laporan Lapangan',
        'pembayaran' => 'Laporan Pembayaran',
    ];

    private const STATUS_BOOKING = [
        'menunggu_pembayaran' => 'Menunggu Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'dikonfirmasi'        => 'Dikonfirmasi',
        'selesai'             => 'Selesai',
        'dibatalkan'          => 'Dibatalkan',
    ];

    private const STATUS_BAYAR = [
        'menunggu_verifikasi' => 'Menunggu',
        'lunas'               => 'Lunas',
        'ditolak'             => 'Ditolak',
    ];

    private const METODE = ['qris' => 'QRIS', 'transfer_bank' => 'Transfer Bank', 'e_wallet' => 'E-Wallet'];

    public function index(Request $request)
    {
        [$jenis, $bulan, $awal, $akhir] = $this->parameter($request);

        return view('admin.laporan.index', [
            'jenis'       => $jenis,
            'daftarJenis' => self::JENIS,
            'bulan'       => $bulan,
            'laporan'     => $this->susun($jenis, $awal, $akhir),
        ]);
    }

    public function pdf(Request $request)
    {
        [$jenis, $bulan, $awal, $akhir] = $this->parameter($request);

        return Pdf::loadView('admin.laporan.pdf', [
            'laporan'  => $this->susun($jenis, $awal, $akhir),
            'periode'  => $awal->translatedFormat('F Y'),
            'dicetak'  => now()->translatedFormat('j F Y, H:i'),
        ])
            ->setPaper('a4', $jenis === 'booking' ? 'landscape' : 'portrait')
            ->download("laporan-{$jenis}-{$bulan}.pdf");
    }

    // ---------- Fungsi bantu ----------

    private function parameter(Request $request): array
    {
        $jenis = $request->query('jenis');
        if (! array_key_exists($jenis, self::JENIS)) {
            $jenis = 'booking';
        }

        $bulan = (string) $request->query('bulan', '');
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        $awal  = Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfDay();
        $akhir = $awal->copy()->endOfMonth();

        return [$jenis, $bulan, $awal, $akhir];
    }

    private function rupiah($angka): string
    {
        return 'Rp' . number_format((int) $angka, 0, ',', '.');
    }

    private function susun(string $jenis, Carbon $awal, Carbon $akhir): array
    {
        return match ($jenis) {
            'booking'    => $this->booking($awal, $akhir),
            'pendapatan' => $this->pendapatan($awal, $akhir),
            'lapangan'   => $this->lapangan($awal, $akhir),
            'pembayaran' => $this->pembayaran($awal, $akhir),
        };
    }

    private function booking(Carbon $awal, Carbon $akhir): array
    {
        $data = Booking::with(['pelanggan', 'jadwal.lapangan'])
            ->whereBetween('created_at', [$awal, $akhir])
            ->orderBy('created_at')
            ->get();

        $baris = $data->map(function ($b) {
            $slots = $b->jadwal->sortBy('jam_mulai')->values();
            $p = $slots->first();

            return [
                $b->kode_booking,
                $b->pelanggan->nama,
                $p?->lapangan->nama ?? '-',
                $p ? Carbon::parse($p->tanggal)->translatedFormat('j M Y') : '-',
                $p ? substr($p->jam_mulai, 0, 5) . ' - ' . substr($slots->last()->jam_selesai, 0, 5) : '-',
                self::STATUS_BOOKING[$b->status_booking],
                $this->rupiah($b->total_harga),
            ];
        })->all();

        $aktif = $data->where('status_booking', '!=', 'dibatalkan');

        return [
            'judul'     => 'Laporan Booking',
            'kolom'     => ['Kode', 'Pelanggan', 'Lapangan', 'Tanggal Main', 'Jam', 'Status', 'Total'],
            'baris'     => $baris,
            'ringkasan' => [
                'Total booking dibuat' => $data->count(),
                'Booking aktif'        => $aktif->count(),
                'Dibatalkan'           => $data->count() - $aktif->count(),
                'Nilai booking aktif'  => $this->rupiah($aktif->sum('total_harga')),
            ],
        ];
    }

    private function pendapatan(Carbon $awal, Carbon $akhir): array
    {
        $data = Pembayaran::with('booking')
            ->where('status_pembayaran', 'lunas')
            ->whereBetween('diverifikasi_at', [$awal, $akhir])
            ->orderBy('diverifikasi_at')
            ->get();

        $baris = $data->map(fn ($p) => [
            'TRX-' . str_pad($p->id, 4, '0', STR_PAD_LEFT),
            $p->diverifikasi_at->translatedFormat('j M Y, H:i'),
            $p->booking->kode_booking,
            self::METODE[$p->metode],
            $this->rupiah($p->jumlah_bayar),
        ])->all();

        $ringkasan = [
            'Total pendapatan'  => $this->rupiah($data->sum('jumlah_bayar')),
            'Jumlah transaksi'  => $data->count(),
        ];
        foreach (self::METODE as $kode => $nama) {
            $ringkasan[$nama] = $this->rupiah($data->where('metode', $kode)->sum('jumlah_bayar'));
        }

        return [
            'judul'     => 'Laporan Pendapatan',
            'kolom'     => ['No. Transaksi', 'Diverifikasi', 'Kode Booking', 'Metode', 'Jumlah'],
            'baris'     => $baris,
            'ringkasan' => $ringkasan,
        ];
    }

    private function lapangan(Carbon $awal, Carbon $akhir): array
    {
        $pakai = DB::table('booking_jadwal as bj')
            ->join('jadwal as j', 'j.id', '=', 'bj.jadwal_id')
            ->join('booking as b', 'b.id', '=', 'bj.booking_id')
            ->whereBetween('j.tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->whereIn('b.status_booking', ['dikonfirmasi', 'selesai'])
            ->groupBy('j.lapangan_id')
            ->selectRaw('j.lapangan_id, COUNT(DISTINCT b.id) as jumlah_booking, COUNT(*) as jam')
            ->get()
            ->keyBy('lapangan_id');

        $baris = [];
        $totalBooking = $totalJam = 0;

        foreach (Lapangan::orderBy('id')->get() as $l) {
            $r = $pakai->get($l->id);
            $jb = (int) ($r->jumlah_booking ?? 0);
            $jam = (int) ($r->jam ?? 0);
            $totalBooking += $jb;
            $totalJam += $jam;

            $baris[] = [$l->nama, $l->status === 'aktif' ? 'Aktif' : 'Nonaktif', $jb, $jam . ' jam'];
        }

        return [
            'judul'     => 'Laporan Lapangan',
            'kolom'     => ['Lapangan', 'Status', 'Jumlah Booking', 'Jam Terpakai'],
            'baris'     => $baris,
            'ringkasan' => [
                'Total booking'    => $totalBooking,
                'Total jam terpakai' => $totalJam . ' jam',
            ],
        ];
    }

    private function pembayaran(Carbon $awal, Carbon $akhir): array
    {
        $data = Pembayaran::with('booking.pelanggan')
            ->whereBetween('tanggal_bayar', [$awal, $akhir])
            ->orderBy('tanggal_bayar')
            ->get();

        $baris = $data->map(fn ($p) => [
            'TRX-' . str_pad($p->id, 4, '0', STR_PAD_LEFT),
            $p->tanggal_bayar->translatedFormat('j M Y, H:i'),
            $p->booking->kode_booking,
            self::METODE[$p->metode],
            $this->rupiah($p->jumlah_bayar),
            self::STATUS_BAYAR[$p->status_pembayaran],
        ])->all();

        return [
            'judul'     => 'Laporan Pembayaran',
            'kolom'     => ['No. Transaksi', 'Tanggal', 'Kode Booking', 'Metode', 'Jumlah', 'Status'],
            'baris'     => $baris,
            'ringkasan' => [
                'Total pembayaran' => $data->count(),
                'Lunas'            => $data->where('status_pembayaran', 'lunas')->count(),
                'Menunggu'         => $data->where('status_pembayaran', 'menunggu_verifikasi')->count(),
                'Ditolak'          => $data->where('status_pembayaran', 'ditolak')->count(),
            ],
        ];
    }
}