@extends('layouts.admin')

@section('title', 'Kelola Lapangan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-extrabold text-brand-950">Kelola Lapangan</h1>
    <a href="{{ route('admin.lapangan.create') }}"
       class="rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
        + Tambah Lapangan
    </a>
</div>

@if (session('sukses'))
    <div class="mt-4 rounded-2xl bg-brand-50 p-4 text-sm font-medium text-brand-900">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="mt-4 rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
@endif

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @forelse ($daftar as $l)
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <img src="{{ $l->foto ? asset('storage/'.$l->foto) : asset('images/lapangan.jpeg') }}"
                 alt="{{ $l->nama }}" class="h-36 w-full object-cover {{ $l->status === 'nonaktif' ? 'grayscale' : '' }}">
            <div class="p-4">
                <p class="font-bold text-brand-950">{{ $l->nama }}</p>
                <p class="mt-1 text-sm text-slate-500">Rp{{ number_format($l->harga_per_jam, 0, ',', '.') }} / jam</p>
                <span class="mt-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold
                             {{ $l->status === 'aktif' ? 'bg-brand-100 text-brand-800' : 'bg-slate-100 text-slate-500' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $l->status === 'aktif' ? 'bg-brand-500' : 'bg-slate-400' }}"></span>
                    {{ $l->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                </span>
                <a href="{{ route('admin.lapangan.edit', $l) }}"
                   class="mt-3 block border-t border-slate-100 pt-3 text-sm font-semibold text-brand-700 hover:underline">Lihat Detail →</a>
            </div>
        </div>
    @empty
        <p class="rounded-2xl bg-white p-6 text-slate-500">Belum ada lapangan.</p>
    @endforelse
</div>
@endsection