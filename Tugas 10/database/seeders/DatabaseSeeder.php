<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Lapangan;
use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun admin awal (diambil dari .env, tidak ditulis di kode)
        $password = env('ADMIN_PASSWORD');
        if (! $password || strlen($password) < 12) {
            $this->command->error('Isi ADMIN_PASSWORD di .env (minimal 12 karakter), lalu jalankan ulang.');
            return;
        }

        Admin::updateOrCreate(
            ['username' => env('ADMIN_USERNAME', 'admin')],
            ['password' => $password]
        );

        // 2. Empat lapangan
        for ($i = 1; $i <= 4; $i++) {
            Lapangan::updateOrCreate(
                ['nama' => "Lapangan $i"],
                [
                    'deskripsi'     => 'Lapangan bulutangkis indoor dengan lantai karpet standar.',
                    'fasilitas'     => 'Lantai karpet, Pencahayaan LED, Ruang ganti, Toilet',
                    'harga_per_jam' => 50000,
                    'status'        => 'aktif',
                ]
            );
        }

        // 3. Pengaturan default
        $pengaturan = [
            'jam_buka'          => '05:00',
            'jam_tutup'         => '23:00',
            'batas_bayar_menit' => '120',
            'hari_generate'     => '30',
            'nama_bank'         => 'BCA',
            'no_rekening'       => '0000000000',
            'atas_nama'         => 'UnBad Hall',
            'no_kontak'         => '6281234567890',
            'info_tambahan'     => 'Rental sepatu dan raket tersedia di lokasi.',
            'ewallet_nama'      => 'DANA',
            'ewallet_nomor'     => '081234567890',
            'info_pembayaran'   => 'Transfer sesuai total, lalu unggah bukti pembayaran.',
        ];

        foreach ($pengaturan as $kunci => $nilai) {
            Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }
    }
}