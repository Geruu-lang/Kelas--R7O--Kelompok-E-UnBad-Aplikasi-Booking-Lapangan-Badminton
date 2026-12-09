<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Lapangan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        try {
            $tanggal = Carbon::parse($request->query('tanggal', today()->toDateString()))->startOfDay();
        } catch (\Throwable $e) {
            $tanggal = today();
        }

        $lapangan = Lapangan::where('status', 'aktif')->orderBy('id')->get();

        $slots = Jadwal::where('tanggal', $tanggal->toDateString())
            ->whereIn('lapangan_id', $lapangan->pluck('id'))
            ->orderBy('jam_mulai')
            ->get();

        // slot -> booking (untuk tautan ke detail booking)
        $bookingId = DB::table('booking_jadwal')
            ->whereIn('jadwal_id', $slots->pluck('id'))
            ->pluck('booking_id', 'jadwal_id');

        // $grid[jam_mulai][lapangan_id] = slot
        $grid = [];
        foreach ($slots as $s) {
            $grid[$s->jam_mulai][$s->lapangan_id] = $s;
        }
        ksort($grid);

        return view('admin.jadwal.index', [
            'tanggal'    => $tanggal,
            'lapangan'   => $lapangan,
            'grid'       => $grid,
            'bookingId'  => $bookingId,
            'maksTanggal' => today()->addDays(60)->toDateString(),
        ]);
    }

    /** Klik satu sel: tersedia <-> ditutup. */
    public function toggle(Jadwal $jadwal)
    {
        $pesan = null;
        $gagal = null;

        DB::transaction(function () use ($jadwal, &$pesan, &$gagal) {
            $j = Jadwal::lockForUpdate()->find($jadwal->id);

            if (Carbon::parse($j->tanggal . ' ' . $j->jam_mulai)->lte(now())) {
                $gagal = 'Slot ini sudah lewat dan tidak bisa diubah.';
                return;
            }
            if ($j->status === 'dipesan') {
                $gagal = 'Slot sudah dibooking. Batalkan booking lewat Kelola Booking dulu.';
                return;
            }

            $baru = $j->status === 'tersedia' ? 'ditutup' : 'tersedia';
            $j->update(['status' => $baru]);
            $pesan = $baru === 'ditutup' ? 'Slot ditutup.' : 'Slot dibuka kembali.';
        });

        return redirect()->route('admin.jadwal', ['tanggal' => $jadwal->tanggal])
            ->with($gagal ? 'gagal' : 'sukses', $gagal ?? $pesan);
    }

    /** Tutup/buka massal: lapangan, rentang tanggal, rentang jam. */
    public function atur(Request $request)
    {
        $data = $request->validate([
            'lapangan'       => ['required', Rule::when($request->lapangan !== 'semua', ['integer', 'exists:lapangan,id'])],
            'tanggal_mulai'  => ['required', 'date', 'after_or_equal:today'],
            'tanggal_sampai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai'      => ['required', 'integer', 'between:0,23'],
            'jam_selesai'    => ['required', 'integer', 'between:1,24', 'gt:jam_mulai'],
            'aksi'           => ['required', Rule::in(['tutup', 'buka'])],
        ], [
            'tanggal_mulai.after_or_equal'  => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_sampai.after_or_equal' => 'Tanggal sampai tidak boleh sebelum tanggal mulai.',
            'jam_selesai.gt'                => 'Jam selesai harus setelah jam mulai.',
        ]);

        $mulai  = Carbon::parse($data['tanggal_mulai']);
        $sampai = Carbon::parse($data['tanggal_sampai']);

        if ($mulai->diffInDays($sampai) > 30) {
            return back()->withInput()->withErrors(['tanggal_sampai' => 'Rentang tanggal maksimal 31 hari.']);
        }

        $ubah = $dibooking = $lewat = $sudahSesuai = 0;

        DB::transaction(function () use ($data, $mulai, $sampai, &$ubah, &$dibooking, &$lewat, &$sudahSesuai) {
            $query = Jadwal::whereBetween('tanggal', [$mulai->toDateString(), $sampai->toDateString()])
                ->where('jam_mulai', '>=', sprintf('%02d:00:00', $data['jam_mulai']))
                ->where('jam_mulai', '<', sprintf('%02d:00:00', $data['jam_selesai'] % 24 === 0 ? 24 : $data['jam_selesai']))
                ->lockForUpdate();

            if ($data['lapangan'] !== 'semua') {
                $query->where('lapangan_id', (int) $data['lapangan']);
            }

            $target = $data['aksi'] === 'tutup' ? 'ditutup' : 'tersedia';
            $asal   = $data['aksi'] === 'tutup' ? 'tersedia' : 'ditutup';
            $ids    = [];

            foreach ($query->get() as $s) {
                if (Carbon::parse($s->tanggal . ' ' . $s->jam_mulai)->lte(now())) {
                    $lewat++;
                } elseif ($s->status === 'dipesan') {
                    $dibooking++;
                } elseif ($s->status === $asal) {
                    $ids[] = $s->id;
                } else {
                    $sudahSesuai++;
                }
            }

            foreach (array_chunk($ids, 500) as $potong) {
                Jadwal::whereIn('id', $potong)->update(['status' => $target]);
            }
            $ubah = count($ids);
        });

        $kata  = $data['aksi'] === 'tutup' ? 'ditutup' : 'dibuka';
        $pesan = "{$ubah} slot {$kata}.";
        if ($dibooking > 0) $pesan .= " {$dibooking} slot dilewati karena sudah dibooking.";
        if ($lewat > 0)     $pesan .= " {$lewat} slot dilewati karena sudah lewat.";
        if ($sudahSesuai > 0) $pesan .= " {$sudahSesuai} slot sudah sesuai.";

        return redirect()->route('admin.jadwal', ['tanggal' => $mulai->toDateString()])->with('sukses', $pesan);
    }
}