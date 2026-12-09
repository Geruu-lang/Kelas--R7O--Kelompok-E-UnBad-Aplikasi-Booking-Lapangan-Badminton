<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LapanganController extends Controller
{
    public function index()
    {
        return view('admin.lapangan.index', [
            'daftar' => Lapangan::orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.lapangan.form', [
            'lapangan' => new Lapangan(['status' => 'aktif', 'harga_per_jam' => 50000]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $baru = Arr::except($data, ['foto']);
        if ($request->hasFile('foto')) {
            $baru['foto'] = $request->file('foto')->store('lapangan', 'public');
        }

        Lapangan::create($baru);

        // Buat slot jadwal untuk lapangan baru
        Artisan::call('jadwal:generate');

        return redirect()->route('admin.lapangan')->with('sukses', 'Lapangan ditambahkan.');
    }

    public function edit(Lapangan $lapangan)
    {
        return view('admin.lapangan.form', [
            'lapangan'  => $lapangan,
            'bolehHapus' => ! $this->punyaBooking($lapangan),
        ]);
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $data = $this->validasi($request, $lapangan->id);

        if ($lapangan->status === 'aktif' && $data['status'] === 'nonaktif') {
            $aktif = $this->bookingAktif($lapangan);
            if ($aktif > 0) {
                return back()->withInput()->withErrors([
                    'status' => "Tidak bisa dinonaktifkan: masih ada {$aktif} booking aktif di masa depan. Batalkan atau selesaikan dulu.",
                ]);
            }
        }

        $ubah = Arr::except($data, ['foto']);
        if ($request->hasFile('foto')) {
            $baru = $request->file('foto')->store('lapangan', 'public');
            if ($lapangan->foto) {
                Storage::disk('public')->delete($lapangan->foto);
            }
            $ubah['foto'] = $baru;
        }

        $lapangan->update($ubah);

        // Lapangan diaktifkan lagi / baru: pastikan slotnya ada
        if ($lapangan->status === 'aktif') {
            Artisan::call('jadwal:generate');
        }

        return redirect()->route('admin.lapangan')->with('sukses', 'Lapangan diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
        if ($this->punyaBooking($lapangan)) {
            return redirect()->route('admin.lapangan.edit', $lapangan)
                ->with('gagal', 'Lapangan ini punya booking terkait, jadi tidak bisa dihapus. Nonaktifkan saja.');
        }

        DB::transaction(function () use ($lapangan) {
            $lapangan->jadwal()->delete();
            $foto = $lapangan->foto;
            $lapangan->delete();
            if ($foto) {
                Storage::disk('public')->delete($foto);
            }
        });

        return redirect()->route('admin.lapangan')->with('sukses', 'Lapangan dihapus.');
    }

    // ---------- Fungsi bantu ----------

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama'          => ['required', 'string', 'max:100', Rule::unique('lapangan', 'nama')->ignore($id)],
            'deskripsi'     => ['nullable', 'string', 'max:1000'],
            'fasilitas'     => ['nullable', 'string', 'max:500'],
            'harga_per_jam' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'status'        => ['required', Rule::in(['aktif', 'nonaktif'])],
            'foto'          => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama.required'          => 'Nama lapangan wajib diisi.',
            'nama.unique'            => 'Nama lapangan sudah dipakai.',
            'harga_per_jam.required' => 'Harga per jam wajib diisi.',
            'harga_per_jam.integer'  => 'Harga harus berupa angka bulat.',
            'harga_per_jam.min'      => 'Harga minimal Rp1.000.',
            'foto.mimes'             => 'Foto harus JPG, PNG, atau WEBP.',
            'foto.max'               => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded'          => 'Upload gagal. Pastikan ukuran foto maksimal 2 MB.',
        ]);
    }

    /** Booking yang masih berjalan di hari ini atau setelahnya. */
    private function bookingAktif(Lapangan $lapangan): int
    {
        return DB::table('booking_jadwal as bj')
            ->join('jadwal as j', 'j.id', '=', 'bj.jadwal_id')
            ->join('booking as b', 'b.id', '=', 'bj.booking_id')
            ->where('j.lapangan_id', $lapangan->id)
            ->where('j.tanggal', '>=', today()->toDateString())
            ->whereIn('b.status_booking', ['menunggu_pembayaran', 'menunggu_verifikasi', 'dikonfirmasi'])
            ->distinct()
            ->count('b.id');
    }

    /** Ada booking (aktif maupun selesai) yang masih terhubung ke slot lapangan ini? */
    private function punyaBooking(Lapangan $lapangan): bool
    {
        return DB::table('booking_jadwal as bj')
            ->join('jadwal as j', 'j.id', '=', 'bj.jadwal_id')
            ->where('j.lapangan_id', $lapangan->id)
            ->exists();
    }
}