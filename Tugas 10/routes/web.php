<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\KonfirmasiController;
use App\Http\Controllers\CekBookingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\LapanganController as AdminLapanganController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/booking', [BookingController::class, 'index'])->name('booking');
Route::get('/booking/data', [BookingController::class, 'data'])->name('booking.data');
Route::post('/booking', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('booking.store');
Route::get('/booking/{kode}', [BookingController::class, 'show'])->name('booking.show');

Route::get('/konfirmasi/{kode}', [KonfirmasiController::class, 'show'])->name('konfirmasi');
Route::post('/konfirmasi/{kode}', [KonfirmasiController::class, 'store'])->middleware('throttle:10,1')->name('konfirmasi.store');

Route::get('/cek-booking', [CekBookingController::class, 'index'])->middleware('throttle:30,1')->name('cek-booking');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran');
        Route::get('/pembayaran/{pembayaran}', [AdminPembayaranController::class, 'show'])->name('pembayaran.show');
        Route::get('/pembayaran/{pembayaran}/bukti', [AdminPembayaranController::class, 'bukti'])->name('pembayaran.bukti');
        Route::post('/pembayaran/{pembayaran}/setujui', [AdminPembayaranController::class, 'setujui'])->name('pembayaran.setujui');
        Route::post('/pembayaran/{pembayaran}/tolak', [AdminPembayaranController::class, 'tolak'])->name('pembayaran.tolak');

        Route::get('/booking', [AdminBookingController::class, 'index'])->name('booking');
        Route::get('/booking/{booking}', [AdminBookingController::class, 'show'])->name('booking.show');
        Route::post('/booking/{booking}/status', [AdminBookingController::class, 'ubahStatus'])->name('booking.status');

        Route::get('/lapangan', [AdminLapanganController::class, 'index'])->name('lapangan');
        Route::get('/lapangan/create', [AdminLapanganController::class, 'create'])->name('lapangan.create');
        Route::post('/lapangan', [AdminLapanganController::class, 'store'])->name('lapangan.store');
        Route::get('/lapangan/{lapangan}/edit', [AdminLapanganController::class, 'edit'])->name('lapangan.edit');
        Route::put('/lapangan/{lapangan}', [AdminLapanganController::class, 'update'])->name('lapangan.update');
        Route::delete('/lapangan/{lapangan}', [AdminLapanganController::class, 'destroy'])->name('lapangan.destroy');

        Route::get('/jadwal', [AdminJadwalController::class, 'index'])->name('jadwal');
        Route::post('/jadwal/slot/{jadwal}', [AdminJadwalController::class, 'toggle'])->name('jadwal.slot');
        Route::post('/jadwal/atur', [AdminJadwalController::class, 'atur'])->name('jadwal.atur');
        
        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/pdf', [AdminLaporanController::class, 'pdf'])->name('laporan.pdf');

        Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan');
        Route::post('/pengaturan', [AdminPengaturanController::class, 'simpan'])->name('pengaturan.simpan');
        Route::post('/pengaturan/password', [AdminPengaturanController::class, 'password'])->middleware('throttle:5,1')->name('pengaturan.password');
    });
});

Route::redirect('/jadwal', '/booking');