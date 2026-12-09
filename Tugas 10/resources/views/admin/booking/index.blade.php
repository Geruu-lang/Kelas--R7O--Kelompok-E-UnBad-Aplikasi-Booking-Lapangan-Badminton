@extends('layouts.admin')

@section('title', 'Kelola Booking')

@section('content')
@php
    $label = [
        'menunggu_pembayaran' => ['Menunggu Bayar', 'bg-amber-100 text-amber-700'],
        'menunggu_verifikasi' => ['Menunggu', 'bg-amber-100 text-amber-700'],
        'dikonfirmasi'        => ['Dikonfirmasi', 'bg-brand-100 text-brand-800'],
        'selesai'             => ['Selesai', 'bg-slate-100 text-slate-600'],
        'dibatalkan'          => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ];
@endphp

<h1 class="text-3xl font-extrabold text-brand-950">Kelola Booking</h1>

<form method="GET" class="mt-5 flex flex-wrap gap-2">
    <input type="text" name="q" value="{{ $cari }}" placeholder="Cari kode atau nama..."
           class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200 sm:flex-none sm:w-64">
    <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm">
        <option value="">Semua Status</option>
        @foreach ($label as $nilai => $l)
            <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $l[0] }}</option>
        @endforeach
    </select>
    <select name="lapangan" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm">
        <option value="">Semua Lapangan</option>
        @foreach ($daftarLapangan as $l)
            <option value="{{ $l->id }}" @selected($lapangan === $l->id)>{{ $l->nama }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-800">Cari</button>
    @if ($cari || $status || $lapangan)
        <a href="{{ route('admin.booking') }}" class="px-3 py-2.5 text-sm font-semibold text-brand-700 hover:underline">Reset</a>
    @endif
</form>

<div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="border-b border-slate-100 text-slate-500">
            <tr>
                <th class="px-4 py-3 font-semibold">No. Booking</th>
                <th class="px-4 py-3 font-semibold">Pelanggan</th>
                <th class="px-4 py-3 font-semibold">Lapangan</th>
                <th class="px-4 py-3 font-semibold">Waktu</th>
                <th class="px-4 py-3 font-semibold">Status</th>
                <th class="px-4 py-3 font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $b)
                @php
                    $slots = $b->jadwal->sortBy('jam_mulai')->values();
                    $p = $slots->first();
                    $s = $label[$b->status_booking];
                @endphp
                <tr class="border-b border-slate-50 last:border-0">
                    <td class="px-4 py-3 font-semibold">{{ $b->kode_booking }}</td>
                    <td class="px-4 py-3">{{ $b->pelanggan->nama }}</td>
                    <td class="px-4 py-3">{{ $p?->lapangan->nama ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @if ($p)
                            {{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('j M') }},
                            {{ substr($p->jam_mulai, 0, 5) }} - {{ substr($slots->last()->jam_selesai, 0, 5) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $s[1] }}">{{ $s[0] }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.booking.show', $b) }}"
                           class="rounded-lg bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada booking.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $daftar->links() }}</div>
@endsection