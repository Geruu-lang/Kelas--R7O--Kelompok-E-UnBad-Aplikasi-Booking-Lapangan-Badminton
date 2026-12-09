@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')
@php
    $label = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-amber-100 text-amber-700'],
        'lunas'               => ['Lunas', 'bg-brand-100 text-brand-800'],
        'ditolak'             => ['Ditolak', 'bg-red-100 text-red-700'],
    ];
    $metode = ['qris' => 'QRIS', 'transfer_bank' => 'Transfer Bank', 'e_wallet' => 'E-Wallet'];
    $b = $p->booking;
    $slots = $b->jadwal->sortBy('jam_mulai')->values();
    $pertama = $slots->first();
@endphp

<a href="{{ route('admin.pembayaran') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Kembali</a>
<h1 class="mt-2 text-3xl font-extrabold text-brand-950">TRX-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</h1>

@if (session('sukses'))
    <div class="mt-4 rounded-2xl bg-brand-50 p-4 text-sm font-medium text-brand-900">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="mt-4 rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
@endif

<div class="mt-5 grid gap-4 lg:grid-cols-2">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-brand-950">Informasi</h2>
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $label[$p->status_pembayaran][1] }}">{{ $label[$p->status_pembayaran][0] }}</span>
        </div>
        <dl class="mt-4 space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Kode booking</dt><dd class="font-semibold">{{ $b->kode_booking }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Pelanggan</dt><dd class="font-semibold">{{ $b->pelanggan->nama }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">WhatsApp</dt>
                <dd class="font-semibold"><a href="https://wa.me/{{ $b->pelanggan->no_whatsapp }}" target="_blank" rel="noopener" class="text-brand-700 hover:underline">{{ $b->pelanggan->no_whatsapp }}</a></dd></div>
            @if ($pertama)
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Lapangan</dt><dd class="font-semibold">{{ $pertama->lapangan->nama }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Jadwal</dt>
                    <dd class="font-semibold">{{ \Carbon\Carbon::parse($pertama->tanggal)->translatedFormat('j M Y') }}, {{ substr($pertama->jam_mulai, 0, 5) }}-{{ substr($slots->last()->jam_selesai, 0, 5) }}</dd></div>
            @endif
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Metode</dt><dd class="font-semibold">{{ $metode[$p->metode] }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Dikirim</dt><dd class="font-semibold">{{ $p->tanggal_bayar?->translatedFormat('j M Y, H:i') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Jumlah</dt><dd class="text-lg font-extrabold text-brand-900">Rp{{ number_format($p->jumlah_bayar, 0, ',', '.') }}</dd></div>
            @if ($p->catatan_admin)
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Catatan admin</dt><dd class="font-semibold">{{ $p->catatan_admin }}</dd></div>
            @endif
        </dl>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-bold text-brand-950">Bukti Transfer</h2>
        @if ($p->bukti_transfer)
            <a href="{{ route('admin.pembayaran.bukti', $p) }}" target="_blank" rel="noopener">
                <img src="{{ route('admin.pembayaran.bukti', $p) }}" alt="Bukti transfer"
                     class="mt-3 max-h-96 w-full rounded-xl border border-slate-100 object-contain">
            </a>
            <p class="mt-2 text-xs text-slate-500">Klik gambar untuk membuka ukuran penuh.</p>
        @else
            <p class="mt-3 text-sm text-slate-500">Tidak ada bukti.</p>
        @endif
    </div>
</div>

@if ($p->status_pembayaran === 'menunggu_verifikasi')
    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.pembayaran.setujui', $p) }}"
              class="rounded-2xl bg-white p-5 shadow-sm"
              onsubmit="return confirm('Setujui pembayaran ini? Booking akan dikonfirmasi.')">
            @csrf
            <h2 class="font-bold text-brand-950">Setujui</h2>
            <p class="mt-1 text-sm text-slate-500">Pastikan nominal dan tujuan transfer sudah sesuai.</p>
            <button type="submit" class="mt-4 w-full rounded-full bg-brand-700 py-3 font-semibold text-white transition hover:bg-brand-800">
                Setujui (Lunas)
            </button>
        </form>

        <form method="POST" action="{{ route('admin.pembayaran.tolak', $p) }}" class="rounded-2xl bg-white p-5 shadow-sm">
            @csrf
            <h2 class="font-bold text-brand-950">Tolak</h2>
            <label for="catatan_admin" class="mt-1 block text-sm text-slate-500">Alasan penolakan (dilihat customer)</label>
            <input type="text" id="catatan_admin" name="catatan_admin" maxlength="255" required
                   value="{{ old('catatan_admin') }}" placeholder="Contoh: nominal tidak sesuai"
                   class="mt-2 w-full rounded-xl border px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-100
                          {{ $errors->has('catatan_admin') ? 'border-red-400' : 'border-slate-200' }}">
            @error('catatan_admin') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            <button type="submit" class="mt-4 w-full rounded-full border border-red-500 py-3 font-semibold text-red-600 transition hover:bg-red-50">
                Tolak
            </button>
        </form>
    </div>
@endif
@endsection