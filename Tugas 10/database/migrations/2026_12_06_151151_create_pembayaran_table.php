<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('booking')->cascadeOnDelete();
            $table->enum('metode', ['qris', 'transfer_bank', 'e_wallet']);
            $table->decimal('jumlah_bayar', 10, 0);
            $table->string('bukti_transfer')->nullable();
            $table->dateTime('tanggal_bayar')->nullable();
            $table->enum('status_pembayaran', ['menunggu_verifikasi', 'lunas', 'ditolak'])
                  ->default('menunggu_verifikasi');
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('admins')->nullOnDelete();
            $table->dateTime('diverifikasi_at')->nullable();
            $table->timestamps();

            $table->index('status_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};