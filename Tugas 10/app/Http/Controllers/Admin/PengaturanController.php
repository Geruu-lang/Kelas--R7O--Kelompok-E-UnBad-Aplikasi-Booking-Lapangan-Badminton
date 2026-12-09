<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    private const KUNCI = [
        'nama_bank', 'no_rekening', 'atas_nama',
        'ewallet_nama', 'ewallet_nomor', 'info_pembayaran',
        'no_kontak', 'info_tambahan', 'batas_bayar_menit',
    ];

    public function index()
    {
        $nilai = [];
        foreach (self::KUNCI as $k) {
            $nilai[$k] = Pengaturan::ambil($k, '');
        }

        return view('admin.pengaturan.index', ['p' => $nilai]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama_bank'         => ['required', 'string', 'max:50'],
            'no_rekening'       => ['required', 'string', 'max:30'],
            'atas_nama'         => ['required', 'string', 'max:100'],
            'ewallet_nama'      => ['nullable', 'string', 'max:30'],
            'ewallet_nomor'     => ['nullable', 'string', 'max:30'],
            'info_pembayaran'   => ['nullable', 'string', 'max:255'],
            'no_kontak'         => ['required', 'regex:/^62\d{8,13}$/'],
            'info_tambahan'     => ['nullable', 'string', 'max:255'],
            'batas_bayar_menit' => ['required', 'integer', 'between:15,1440'],
        ], [
            'no_kontak.regex'           => 'Nomor kontak harus diawali 62, contoh: 6281234567890.',
            'batas_bayar_menit.between' => 'Batas bayar antara 15 sampai 1440 menit.',
        ]);

        foreach ($data as $kunci => $nilai) {
            Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }

        return redirect()->route('admin.pengaturan')->with('sukses', 'Pengaturan disimpan.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:12', 'max:100', 'confirmed', 'different:password_lama'],
        ], [
            'password_baru.min'       => 'Password baru minimal 12 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak sama.',
            'password_baru.different' => 'Password baru harus berbeda dari yang lama.',
        ]);

        $admin = Auth::guard('admin')->user();

        if (! Hash::check($data['password_lama'], $admin->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $admin->update(['password' => $data['password_baru']]);
        $request->session()->regenerate();

        return redirect()->route('admin.pengaturan')->with('sukses', 'Password diganti.');
    }
}