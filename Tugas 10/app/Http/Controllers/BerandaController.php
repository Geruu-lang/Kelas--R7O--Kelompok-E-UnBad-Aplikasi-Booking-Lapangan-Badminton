<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Pengaturan;

class BerandaController extends Controller
{
    public function index()
    {
        $lapangan = Lapangan::where('status', 'aktif')->orderBy('id')->get();

        // "Lantai karpet, Pencahayaan LED, ..." -> daftar item
        $fasilitas = collect(explode(',', $lapangan->first()?->fasilitas ?? ''))
            ->map(fn ($f) => trim($f))
            ->filter()
            ->values();

        return view('beranda', [
            'jumlahLapangan' => $lapangan->count(),
            'hargaMulai'     => (int) ($lapangan->min('harga_per_jam') ?? 0),
            'fasilitas'      => $fasilitas,
            'jamBuka'        => Pengaturan::ambil('jam_buka', '05:00'),
            'jamTutup'       => Pengaturan::ambil('jam_tutup', '23:00'),
            'infoTambahan'   => Pengaturan::ambil('info_tambahan'),
            'noKontak'       => Pengaturan::ambil('no_kontak'),
        ]);
    }
}