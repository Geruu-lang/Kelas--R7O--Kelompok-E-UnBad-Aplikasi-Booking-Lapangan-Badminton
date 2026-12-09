@extends('layouts.customer')

@section('title', 'Booking ' . $booking->kode_booking . ' - UnBad Hall')

@section('content')
@php
    $label = [
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-700'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-amber-100 text-amber-700'],
        'dikonfirmasi'        => ['Dikonfirmasi', 'bg-brand-100 text-brand-800'],
        'selesai'             => ['Selesai', 'bg-brand-100 text-brand-800'],
        'dibatalkan'          => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ][$booking->status_booking];
@endphp

<div class="mx-auto max-w-xl px-5 pb-28 pt-8">
    <div class="text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-700 text-white">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                 stroke-linecap="round" stroke-linejoin="round" class="h-8 w-8"><path d="m5 12 5 5L20 7"/></svg>
        </div>
        <h1 class="mt-4 text-3xl font-extrabold text-brand-950">Booking Dibuat!</h1>
        <p class="mt-1 text-slate-500">Simpan kode booking di bawah ini.</p>
    </div>

    <div class="mt-6 rounded-3xl bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-xs text-slate-500">Kode Booking</p>
                <p class="text-2xl font-extrabold tracking-wide text-brand-900">{{ $booking->kode_booking }}</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $label[1] }}">{{ $label[0] }}</span>
        </div>

        <hr class="my-4 border-slate-100">

        <dl class="space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Lapangan</dt><dd class="font-semibold">{{ $lapangan->nama }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Tanggal</dt><dd class="font-semibold">{{ $tanggal->translatedFormat('l, j F Y') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Jam</dt><dd class="font-semibold">{{ $jamMulai }} - {{ $jamAkhir }} ({{ $jumlah }} jam)</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Atas nama</dt><dd class="font-semibold">{{ $booking->pelanggan->nama }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Total</dt><dd class="text-lg font-extrabold text-brand-900">Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</dd></div>
        </dl>
    </div>

    @if ($booking->status_booking === 'menunggu_pembayaran' && $booking->batas_bayar)
        <div class="mt-4 rounded-2xl bg-amber-50 p-4 text-sm text-amber-800">
            Selesaikan pembayaran sebelum
            <strong>{{ $booking->batas_bayar->translatedFormat('j F Y, H:i') }} WIB</strong>.
            Jika lewat, booking dibatalkan dan jam dilepas kembali.
        </div>
    @endif

    <div class="mt-6 grid gap-3 sm:grid-cols-2">
        <a href="{{ url('/konfirmasi/' . $booking->kode_booking) }}"
           class="rounded-full bg-brand-700 px-6 py-3 text-center font-semibold text-white transition hover:bg-brand-800">
            Lanjut Pembayaran
        </a>
        <a href="{{ route('beranda') }}"
           class="rounded-full border border-brand-700 px-6 py-3 text-center font-semibold text-brand-700 transition hover:bg-brand-50">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection