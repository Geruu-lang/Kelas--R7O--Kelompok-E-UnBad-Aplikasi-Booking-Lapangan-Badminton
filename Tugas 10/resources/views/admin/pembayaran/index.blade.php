@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')

@section('content')
@php
    $label = [
        'menunggu_verifikasi' => ['Menunggu', 'bg-amber-100 text-amber-700'],
        'lunas'               => ['Lunas', 'bg-brand-100 text-brand-800'],
        'ditolak'             => ['Ditolak', 'bg-red-100 text-red-700'],
    ];
    $metode = ['qris' => 'QRIS', 'transfer_bank' => 'Transfer Bank', 'e_wallet' => 'E-Wallet'];
@endphp

<h1 class="text-3xl font-extrabold text-brand-950">Kelola Pembayaran</h1>

<form method="GET" class="mt-5 flex flex-wrap gap-2">
    <select name="status" onchange="this.form.submit()"
            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm">
        <option value="">Semua Status</option>
        <option value="menunggu_verifikasi" @selected($status === 'menunggu_verifikasi')>Menunggu</option>
        <option value="lunas" @selected($status === 'lunas')>Lunas</option>
        <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
    </select>
    <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm">
    @if ($status || $bulan)
        <a href="{{ route('admin.pembayaran') }}" class="px-3 py-2.5 text-sm font-semibold text-brand-700 hover:underline">Reset</a>
    @endif
</form>

<div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="border-b border-slate-100 text-slate-500">
            <tr>
                <th class="px-4 py-3 font-semibold">No. Transaksi</th>
                <th class="px-4 py-3 font-semibold">Booking</th>
                <th class="px-4 py-3 font-semibold">Tanggal</th>
                <th class="px-4 py-3 font-semibold">Metode</th>
                <th class="px-4 py-3 font-semibold">Jumlah</th>
                <th class="px-4 py-3 font-semibold">Status</th>
                <th class="px-4 py-3 font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $p)
                <tr class="border-b border-slate-50 last:border-0">
                    <td class="px-4 py-3 font-semibold">TRX-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-4 py-3">
                        <p class="font-medium">{{ $p->booking->kode_booking }}</p>
                        <p class="text-xs text-slate-500">{{ $p->booking->pelanggan->nama }}</p>
                    </td>
                    <td class="px-4 py-3">{{ $p->tanggal_bayar?->translatedFormat('j M Y, H:i') }}</td>
                    <td class="px-4 py-3">{{ $metode[$p->metode] }}</td>
                    <td class="px-4 py-3">Rp{{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $label[$p->status_pembayaran][1] }}">{{ $label[$p->status_pembayaran][0] }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.pembayaran.show', $p) }}"
                           class="rounded-lg bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100">
                            {{ $p->status_pembayaran === 'menunggu_verifikasi' ? 'Periksa' : 'Detail' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $daftar->links() }}</div>
@endsection