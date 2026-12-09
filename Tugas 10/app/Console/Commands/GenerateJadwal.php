<?php

namespace App\Console\Commands;

use App\Models\Jadwal;
use App\Models\Lapangan;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateJadwal extends Command
{
    protected $signature = 'jadwal:generate {--hari= : Jumlah hari ke depan (default dari pengaturan)}';

    protected $description = 'Membuat slot jadwal per jam untuk semua lapangan aktif';

    public function handle(): int
    {
        $jamBuka  = (int) substr(Pengaturan::ambil('jam_buka', '05:00'), 0, 2);
        $jamTutup = (int) substr(Pengaturan::ambil('jam_tutup', '23:00'), 0, 2);
        $hari     = (int) ($this->option('hari') ?: Pengaturan::ambil('hari_generate', 30));

        if ($jamTutup <= $jamBuka) {
            $this->error('Jam tutup harus lebih besar dari jam buka.');
            return self::FAILURE;
        }

        $lapanganAktif = Lapangan::where('status', 'aktif')->get();

        if ($lapanganAktif->isEmpty()) {
            $this->warn('Belum ada lapangan aktif. Jalankan: php artisan db:seed');
            return self::FAILURE;
        }

        $sekarang = now();
        $baris = [];

        foreach ($lapanganAktif as $lapangan) {
            for ($d = 0; $d < $hari; $d++) {
                $tanggal = Carbon::today()->addDays($d)->toDateString();

                for ($jam = $jamBuka; $jam < $jamTutup; $jam++) {
                    $baris[] = [
                        'lapangan_id' => $lapangan->id,
                        'tanggal'     => $tanggal,
                        'jam_mulai'   => sprintf('%02d:00:00', $jam),
                        'jam_selesai' => sprintf('%02d:00:00', $jam + 1),
                        'status'      => 'tersedia',
                        'created_at'  => $sekarang,
                        'updated_at'  => $sekarang,
                    ];
                }
            }
        }

        $dibuat = 0;
        foreach (array_chunk($baris, 500) as $potongan) {
            $dibuat += Jadwal::insertOrIgnore($potongan);
        }

        $this->info("Selesai. {$dibuat} slot baru dibuat untuk {$lapanganAktif->count()} lapangan selama {$hari} hari.");

        return self::SUCCESS;
    }
}