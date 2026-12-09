@extends('layouts.admin')

@section('title', 'Detail Booking')

@section('content')
@php
    $label = [
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-700'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-amber-100 text-amber-700'],
        'dikonfirmasi'        => ['Dikonfirmasi', 'bg-brand-100 text-brand-800'],
        'selesai'             => ['Selesai', 'bg-slate-100 text-slate-600'],
        'dibatalkan'          => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ];
    $labelBayar = ['menunggu_verifikasi' => 'Menunggu verifikasi', 'lunas' => 'Lunas', 'ditolak' => 'Ditolak'];
    $slots = $b->jadwal->sortBy('jam_mulai')->values();
    $pertama = $slots->first();
    $p = $b->pembayaran;
    $final = in_array($b->status_booking, ['selesai', 'dibatalkan'], true);
@endphp

<a href="{{ route('admin.booking') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Kembali</a>
<h1 class="mt-2 text-3xl font-extrabold text-brand-950">{{ $b->kode_booking }}</h1>

@if (session('sukses'))
    <div class="mt-4 rounded-2xl bg-brand-50 p-4 text-sm font-medium text-brand-900">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="mt-4 rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
@endif

<div class="mt-5 grid gap-4 lg:grid-cols-2">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-brand-950">Informasi Booking</h2>
            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $label[$b->status_booking][1] }}">{{ $label[$b->status_booking][0] }}</span>
        </div>
        <dl class="mt-4 space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Pelanggan</dt><dd class="font-semibold">{{ $b->pelanggan->nama }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">WhatsApp</dt>
                <dd class="font-semibold"><a href="https://wa.me/{{ $b->pelanggan->no_whatsapp }}" target="_blank" rel="noopener" class="text-brand-700 hover:underline">{{ $b->pelanggan->no_whatsapp }}</a></dd></div>
            @if ($pertama)
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Lapangan</dt><dd class="font-semibold">{{ $pertama->lapangan->nama }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Tanggal</dt><dd class="font-semibold">{{ \Carbon\Carbon::parse($pertama->tanggal)->translatedFormat('l, j F Y') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Jam</dt><dd class="font-semibold">{{ substr($pertama->jam_mulai, 0, 5) }} - {{ substr($slots->last()->jam_selesai, 0, 5) }} ({{ $slots->count() }} jam)</dd></div>
            @else
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Jadwal</dt><dd class="font-semibold">Dilepas</dd></div>
            @endif
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Dibuat</dt><dd class="font-semibold">{{ $b->created_at->translatedFormat('j M Y, H:i') }}</dd></div>
            @if ($b->catatan)
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Catatan</dt><dd class="font-semibold">{{ $b->catatan }}</dd></div>
            @endif
            @if ($b->alasan_batal)
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Alasan batal</dt><dd class="font-semibold text-red-700">{{ $b->alasan_batal }}</dd></div>
            @endif
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Total</dt><dd class="text-lg font-extrabold text-brand-900">Rp{{ number_format($b->total_harga, 0, ',', '.') }}</dd></div>
        </dl>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-bold text-brand-950">Pembayaran</h2>
        @if ($p)
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">No. Transaksi</dt><dd class="font-semibold">TRX-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Status</dt><dd class="font-semibold">{{ $labelBayar[$p->status_pembayaran] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Jumlah</dt><dd class="font-semibold">Rp{{ number_format($p->jumlah_bayar, 0, ',', '.') }}</dd></div>
            </dl>
            <a href="{{ route('admin.pembayaran.show', $p) }}"
               class="mt-4 inline-block rounded-full border border-brand-700 px-5 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">Lihat Pembayaran</a>
        @else
            <p class="mt-3 text-sm text-slate-500">Belum ada pembayaran.</p>
        @endif
    </div>
</div>

@if (! $final)
    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        @if ($b->status_booking === 'dikonfirmasi' && $pertama && \Carbon\Carbon::parse($pertama->tanggal . ' ' . $pertama->jam_mulai)->isPast())
            <form method="POST" action="{{ route('admin.booking.status', $b) }}" class="rounded-2xl bg-white p-5 shadow-sm"
                  onsubmit="return confirm('Tandai booking ini selesai?')">
                @csrf
                <input type="hidden" name="aksi" value="selesai">
                <h2 class="font-bold text-brand-950">Tandai Selesai</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan setelah customer selesai bermain.</p>
                <button type="submit" class="mt-4 w-full rounded-full bg-brand-700 py-3 font-semibold text-white transition hover:bg-brand-800">Selesai</button>
            </form>
        @endif

        <form method="POST" action="{{ route('admin.booking.status', $b) }}" class="rounded-2xl bg-white p-5 shadow-sm"
              onsubmit="return confirm('Batalkan booking ini? Jadwal akan dilepas dan tindakan ini tidak bisa diurungkan.')">
            @csrf
            <input type="hidden" name="aksi" value="batal">
            <h2 class="font-bold text-brand-950">Batalkan Booking</h2>
            <label for="alasan_batal" class="mt-1 block text-sm text-slate-500">Alasan pembatalan (dilihat customer)</label>
            <input type="text" id="alasan_batal" name="alasan_batal" maxlength="255" required value="{{ old('alasan_batal') }}"
                   placeholder="Contoh: lapangan sedang perbaikan"
                   class="mt-2 w-full rounded-xl border px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-100
                          {{ $errors->has('alasan_batal') ? 'border-red-400' : 'border-slate-200' }}">
            @error('alasan_batal') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            @if ($p && $p->status_pembayaran === 'lunas')
                <p class="mt-2 text-xs text-amber-700">Pembayaran sudah lunas. Pengembalian dana diurus di luar sistem.</p>
            @endif
            <button type="submit" class="mt-4 w-full rounded-full border border-red-500 py-3 font-semibold text-red-600 transition hover:bg-red-50">Batalkan</button>
        </form>
    </div>
@else
    <p class="mt-4 rounded-2xl bg-slate-100 p-4 text-sm text-slate-600">Booking ini sudah final, statusnya tidak bisa diubah lagi.</p>
@endif
@endsection