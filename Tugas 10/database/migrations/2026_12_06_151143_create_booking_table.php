<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 20)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->decimal('total_harga', 10, 0);
            $table->enum('status_booking', [
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'dikonfirmasi',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_pembayaran');
            $table->dateTime('batas_bayar')->nullable();
            $table->timestamps();

            $table->index('status_booking');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};