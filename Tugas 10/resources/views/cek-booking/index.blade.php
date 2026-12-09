@extends('layouts.customer')

@section('title', 'Cek Booking - UnBad Hall')

@section('content')
@php
    $label = [
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-700'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-amber-100 text-amber-700'],
        'dikonfirmasi'        => ['Dikonfirmasi', 'bg-brand-100 text-brand-800'],
        'selesai'             => ['Selesai', 'bg-brand-100 text-brand-800'],
        'dibatalkan'          => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ];
    $labelBayar = [
        'menunggu_verifikasi' => 'Menunggu verifikasi admin',
        'lunas'               => 'Lunas',
        'ditolak'             => 'Ditolak, unggah ulang bukti',
    ];
@endphp

<div class="mx-auto max-w-3xl px-5 pb-28 pt-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('beranda') }}" aria-label="Kembali"
           class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-brand-900 shadow-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <span class="text-lg font-bold text-brand-900">UnBad Hall</span>
        <span class="w-10"></span>
    </div>

    <h1 class="mt-6 text-3xl font-extrabold text-brand-950">Cek Booking</h1>
    <p class="mt-1 text-slate-500">Lihat detail booking Anda di sini</p>

    <form method="GET" action="{{ route('cek-booking') }}" class="mt-5 flex gap-2">
        <input type="text" name="kode" value="{{ $kode }}" placeholder="Cari kode booking..."
               maxlength="30" required autocomplete="off"
               class="min-w-0 flex-1 rounded-2xl border border-slate-200 bg-white px-4 py-3 uppercase placeholder:normal-case focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">
        <button type="submit" class="rounded-2xl bg-brand-700 px-5 font-semibold text-white transition hover:bg-brand-800">Cari</button>
    </form>

    @if ($tidakDitemukan)
        <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm text-red-700">
            Booking tidak ditemukan. Periksa kembali kode booking Anda (contoh: UBH-261208-AB3K).
        </div>
    @endif

    @if ($booking)
        @php
            $b = $label[$booking->status_booking];
            $p = $booking->pembayaran;
            $perluBayar = in_array($booking->status_booking, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)
                          && (! $p || $p->status_pembayaran === 'ditolak');
            $bisaBayar = $booking->status_booking === 'menunggu_pembayaran'
                          && $booking->batas_bayar && $booking->batas_bayar->isFuture();
        @endphp

        <div class="mt-5 rounded-3xl bg-white p-5 shadow-sm">
            <div class="flex gap-4">
                <img src="{{ $info['foto'] ? asset('storage/'.$info['foto']) : asset('images/lapangan.jpeg') }}"
                     alt="{{ $info['lapangan'] }}" class="h-24 w-28 shrink-0 rounded-xl object-cover">
                <div class="min-w-0 flex-1">
                    <p class="text-lg font-extrabold text-brand-900">{{ $booking->kode_booking }}</p>
                    <span class="mt-1 inline-block rounded-full px-3 py-0.5 text-xs font-semibold {{ $b[1] }}">{{ $b[0] }}</span>
                    <p class="mt-2 text-sm text-slate-600">{{ $info['lapangan'] }}</p>
                    <p class="text-sm text-slate-600">{{ $info['tanggal'] ? $info['tanggal']->translatedFormat('l, j F Y') . ' · ' . $info['jam'] : 'Jadwal dilepas (booking dibatalkan)' }}</p>
                </div>
            </div>

            <hr class="my-4 border-slate-100">

            <dl class="space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Atas nama</dt><dd class="font-semibold">{{ $booking->pelanggan->nama }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">No. WhatsApp</dt><dd class="font-semibold">{{ $info['wa'] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Durasi</dt><dd class="font-semibold">{{ $info['jumlah'] ? $info['jumlah'] . ' jam' : '-' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Pembayaran</dt>
                     <dd class="font-semibold">{{ $booking->status_booking === 'dibatalkan' ? '-' : ($p ? $labelBayar[$p->status_pembayaran] : 'Belum dibayar') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Total</dt><dd class="text-lg font-extrabold text-brand-900">Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</dd></div>
            </dl>

            @if ($booking->status_booking === 'dibatalkan' && $booking->alasan_batal)
                <p class="mt-4 rounded-2xl bg-red-50 p-3 text-sm text-red-700">
                    Booking dibatalkan: <strong>{{ $booking->alasan_batal }}</strong>
                </p>
            @endif

            @if ($booking->status_booking !== 'dibatalkan' && $p && $p->status_pembayaran === 'ditolak' && $p->catatan_admin)
                <p class="mt-4 rounded-2xl bg-red-50 p-3 text-sm text-red-700">
                    Pembayaran ditolak: <strong>{{ $p->catatan_admin }}</strong>
                </p>
            @endif

            @if ($booking->status_booking === 'menunggu_pembayaran' && $booking->batas_bayar)
                <p class="mt-4 rounded-2xl bg-amber-50 p-3 text-sm text-amber-800">
                    @if ($booking->batas_bayar->isFuture())
                        Bayar sebelum <strong>{{ $booking->batas_bayar->translatedFormat('j F Y, H:i') }} WIB</strong>.
                    @else
                        Batas waktu pembayaran sudah lewat.
                    @endif
                </p>
            @endif

            @if ($booking->status_booking !== 'dibatalkan' && ($bisaBayar || ($p && $p->status_pembayaran === 'ditolak')))
                <a href="{{ route('konfirmasi', $booking->kode_booking) }}"
                   class="mt-4 block rounded-full bg-brand-700 px-6 py-3 text-center font-semibold text-white transition hover:bg-brand-800">
                    {{ $p ? 'Unggah Ulang Bukti' : 'Lanjut Pembayaran' }}
                </a>
            @endif
        </div>
    @endif
</div>
@endsection