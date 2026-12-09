<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BookingController extends Controller
{
    private const MAKS_JAM = 4;

    // ---------- Langkah 1: pilih tanggal, lapangan, jam ----------
    public function index(Request $request)
    {
        $hariMaks = (int) Pengaturan::ambil('hari_generate', 30);
        $hariIni  = Carbon::today();

        try {
            $tanggal = Carbon::parse($request->query('tanggal', $hariIni->toDateString()))->startOfDay();
        } catch (\Throwable $e) {
            $tanggal = $hariIni->copy();
        }
        if ($tanggal->lt($hariIni)) {
            $tanggal = $hariIni->copy();
        }
        if ($tanggal->gt($hariIni->copy()->addDays($hariMaks - 1))) {
            $tanggal = $hariIni->copy()->addDays($hariMaks - 1);
        }

        $daftarLapangan = Lapangan::where('status', 'aktif')->orderBy('id')->get();

        $lapangan = $daftarLapangan->firstWhere('id', (int) $request->query('lapangan'))
            ?? $daftarLapangan->first();

        $slot = collect();
        if ($lapangan) {
            $sekarang  = now()->format('H:i:s');
            $hariIniOk = $tanggal->isSameDay($hariIni);

            $slot = Jadwal::where('lapangan_id', $lapangan->id)
                ->where('tanggal', $tanggal->toDateString())
                ->orderBy('jam_mulai')
                ->get()
                ->map(function ($j) use ($hariIniOk, $sekarang) {
                    $lewat = $hariIniOk && $j->jam_mulai <= $sekarang;

                    return [
                        'id'     => $j->id,
                        'label'  => substr($j->jam_mulai, 0, 5),
                        'akhir'  => substr($j->jam_selesai, 0, 5),
                        'bisa'   => $j->status === 'tersedia' && ! $lewat,
                        'alasan' => $lewat ? 'Lewat' : ($j->status === 'dipesan' ? 'Terisi' : ($j->status === 'ditutup' ? 'Tutup' : null)),
                    ];
                });
        }

        return view('booking.index', [
            'tanggal'        => $tanggal,
            'minTanggal'     => $hariIni->toDateString(),
            'maksTanggal'    => $hariIni->copy()->addDays($hariMaks - 1)->toDateString(),
            'daftarLapangan' => $daftarLapangan,
            'lapangan'       => $lapangan,
            'slot'           => $slot,
            'maksJam'        => self::MAKS_JAM,
        ]);
    }

    // ---------- Langkah 2: form data diri ----------
    public function data(Request $request)
    {
        $ids   = $this->ambilIds($request->query('jadwal', []));
        $slots = Jadwal::with('lapangan')->whereIn('id', $ids)->orderBy('jam_mulai')->get();

        if ($error = $this->periksaSlot($slots, $ids)) {
            return redirect()->route('booking')->with('gagal', $error);
        }

        return view('booking.data', $this->ringkasan($slots));
    }

    // ---------- Langkah 3: simpan booking ----------
    public function store(Request $request)
    {
        $data = $request->validate([
            'jadwal'      => ['required', 'array', 'min:1', 'max:' . self::MAKS_JAM],
            'jadwal.*'    => ['integer'],
            'nama'        => ['required', 'string', 'max:100'],
            'no_whatsapp' => ['required', 'string', 'max:25'],
            'catatan'     => ['nullable', 'string', 'max:500'],
        ], [
            'nama.required'        => 'Nama lengkap wajib diisi.',
            'nama.max'             => 'Nama maksimal 100 karakter.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'catatan.max'          => 'Catatan maksimal 500 karakter.',
            'jadwal.required'      => 'Pilih minimal satu jam.',
        ]);

        // Normalisasi nomor: 0812... / +62812... / 62812... -> 62812...
        $wa = preg_replace('/\D+/', '', $data['no_whatsapp']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        } elseif (str_starts_with($wa, '8')) {
            $wa = '62' . $wa;
        }
        if (! preg_match('/^62\d{8,13}$/', $wa)) {
            return back()->withInput()->withErrors(['no_whatsapp' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890']);
        }

        $ids = $this->ambilIds($data['jadwal']);

        try {
            $booking = DB::transaction(function () use ($ids, $data, $wa) {
                // Kunci baris slot supaya tidak ada booking bersamaan pada slot yang sama
                $slots = Jadwal::whereIn('id', $ids)->orderBy('jam_mulai')->lockForUpdate()->get();
                $slots->load('lapangan');

                if ($error = $this->periksaSlot($slots, $ids)) {
                    throw new RuntimeException($error);
                }

                $pelanggan = Pelanggan::updateOrCreate(
                    ['no_whatsapp' => $wa],
                    ['nama' => trim($data['nama'])]
                );

                $lapangan = $slots->first()->lapangan;
                $menit    = (int) Pengaturan::ambil('batas_bayar_menit', 120);

                $booking = Booking::create([
                    'kode_booking'   => $this->buatKode($slots->first()->tanggal),
                    'pelanggan_id'   => $pelanggan->id,
                    'catatan'        => $data['catatan'] ?? null,
                    'total_harga'    => $lapangan->harga_per_jam * $slots->count(),
                    'status_booking' => 'menunggu_pembayaran',
                    'batas_bayar'    => now()->addMinutes($menit),
                ]);

                $booking->jadwal()->attach($slots->pluck('id')->all());
                Jadwal::whereIn('id', $slots->pluck('id'))->update(['status' => 'dipesan']);

                return $booking;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('booking')->with('gagal', $e->getMessage());
        } catch (\Illuminate\Database\QueryException $e) {
            // Contoh: unique index booking_jadwal menolak slot yang sudah terpakai
            return redirect()->route('booking')->with('gagal', 'Maaf, jam yang kamu pilih baru saja dipesan orang lain. Silakan pilih jam lain.');
        }

        return redirect()->route('booking.show', $booking->kode_booking);
    }

    // ---------- Ringkasan booking ----------
    public function show(string $kode)
    {
        $booking = Booking::with(['pelanggan', 'jadwal.lapangan'])
            ->where('kode_booking', $kode)
            ->firstOrFail();
            if ($booking->jadwal->isEmpty()) {
                return redirect()->route('cek-booking', ['kode' => $kode]);
            }

        $slots = $booking->jadwal->sortBy('jam_mulai')->values();

        return view('booking.show', [
            'booking'  => $booking,
            'lapangan' => $slots->first()->lapangan,
            'tanggal'  => Carbon::parse($slots->first()->tanggal),
            'jamMulai' => substr($slots->first()->jam_mulai, 0, 5),
            'jamAkhir' => substr($slots->last()->jam_selesai, 0, 5),
            'jumlah'   => $slots->count(),
        ]);
    }

    // ================= Fungsi bantu =================

    private function ambilIds($input): array
    {
        return collect((array) $input)
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values()
            ->all();
    }

    /** Mengembalikan pesan error, atau null kalau semua slot valid. */
    private function periksaSlot(Collection $slots, array $ids): ?string
    {
        if (count($ids) === 0) {
            return 'Pilih minimal satu jam.';
        }
        if (count($ids) > self::MAKS_JAM) {
            return 'Maksimal ' . self::MAKS_JAM . ' jam per booking.';
        }
        if ($slots->count() !== count($ids)) {
            return 'Sebagian jam yang dipilih tidak ditemukan.';
        }
        if ($slots->pluck('lapangan_id')->unique()->count() !== 1 || $slots->pluck('tanggal')->unique()->count() !== 1) {
            return 'Semua jam harus di lapangan dan tanggal yang sama.';
        }

        // Harus berurutan tanpa celah (jam_selesai slot ini = jam_mulai slot berikutnya)
        $slots = $slots->sortBy('jam_mulai')->values();
        for ($i = 1; $i < $slots->count(); $i++) {
            if ($slots[$i]->jam_mulai !== $slots[$i - 1]->jam_selesai) {
                return 'Jam yang dipilih harus berurutan.';
            }
        }

        if ($slots->first()->lapangan?->status !== 'aktif') {
            return 'Lapangan ini sedang tidak aktif.';
        }
        if ($slots->contains(fn ($s) => $s->status !== 'tersedia')) {
            return 'Maaf, ada jam yang sudah dipesan atau ditutup. Silakan pilih jam lain.';
        }

        $mulai = Carbon::parse($slots->first()->tanggal . ' ' . $slots->first()->jam_mulai);
        if ($mulai->lte(now())) {
            return 'Jam yang dipilih sudah lewat.';
        }

        return null;
    }

    private function ringkasan(Collection $slots): array
    {
        $lapangan = $slots->first()->lapangan;

        return [
            'ids'      => $slots->pluck('id')->all(),
            'lapangan' => $lapangan,
            'tanggal'  => Carbon::parse($slots->first()->tanggal),
            'jamMulai' => substr($slots->first()->jam_mulai, 0, 5),
            'jamAkhir' => substr($slots->last()->jam_selesai, 0, 5),
            'jumlah'   => $slots->count(),
            'total'    => (int) $lapangan->harga_per_jam * $slots->count(),
        ];
    }

    /** Format: UBH-YYMMDD-XXXX (tanggal main + 4 karakter acak) */
    private function buatKode(string $tanggal): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // tanpa O, I, 0, 1 supaya tidak membingungkan

        do {
            $acak = '';
            for ($i = 0; $i < 4; $i++) {
                $acak .= $huruf[random_int(0, strlen($huruf) - 1)];
            }
            $kode = 'UBH-' . Carbon::parse($tanggal)->format('ymd') . '-' . $acak;
        } while (Booking::where('kode_booking', $kode)->exists());

        return $kode;
    }
}