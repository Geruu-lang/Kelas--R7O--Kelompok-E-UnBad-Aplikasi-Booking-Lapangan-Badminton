@extends('layouts.admin')

@section('title', 'Kelola Jadwal')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-extrabold text-brand-950">Kelola Jadwal</h1>

    <form method="GET" action="{{ route('admin.jadwal') }}">
        <input type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" max="{{ $maksTanggal }}"
               onchange="this.form.submit()"
               class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium">
    </form>
</div>

@if (session('sukses'))
    <div class="mt-4 rounded-2xl bg-brand-50 p-4 text-sm font-medium text-brand-900">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="mt-4 rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
@endif

{{-- Atur Jadwal (tutup/buka massal) --}}
<details class="mt-4 rounded-2xl bg-white shadow-sm" @if ($errors->any()) open @endif>
    <summary class="cursor-pointer px-5 py-3 text-sm font-semibold text-brand-700">Atur Jadwal (tutup/buka massal)</summary>

    <form method="POST" action="{{ route('admin.jadwal.atur') }}" class="grid gap-4 border-t border-slate-100 p-5 sm:grid-cols-2 lg:grid-cols-3">
        @csrf
        @php $f = 'mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm'; @endphp

        <div>
            <label class="text-xs font-semibold text-slate-600">Lapangan</label>
            <select name="lapangan" class="{{ $f }}">
                <option value="semua" @selected(old('lapangan') === 'semua')>Semua lapangan</option>
                @foreach ($lapangan as $l)
                    <option value="{{ $l->id }}" @selected((string) old('lapangan') === (string) $l->id)>{{ $l->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-600">Tanggal mulai</label>
            <input type="date" name="tanggal_mulai" min="{{ today()->toDateString() }}"
                   value="{{ old('tanggal_mulai', $tanggal->toDateString()) }}" required class="{{ $f }}">
            @error('tanggal_mulai') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-600">Sampai tanggal</label>
            <input type="date" name="tanggal_sampai" min="{{ today()->toDateString() }}"
                   value="{{ old('tanggal_sampai', $tanggal->toDateString()) }}" required class="{{ $f }}">
            @error('tanggal_sampai') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-600">Dari jam</label>
            <select name="jam_mulai" class="{{ $f }}">
                @for ($i = 5; $i <= 22; $i++)
                    <option value="{{ $i }}" @selected((int) old('jam_mulai', 5) === $i)>{{ sprintf('%02d:00', $i) }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-600">Sampai jam</label>
            <select name="jam_selesai" class="{{ $f }}">
                @for ($i = 6; $i <= 23; $i++)
                    <option value="{{ $i }}" @selected((int) old('jam_selesai', 23) === $i)>{{ sprintf('%02d:00', $i) }}</option>
                @endfor
            </select>
            @error('jam_selesai') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-600">Aksi</label>
            <select name="aksi" class="{{ $f }}">
                <option value="tutup" @selected(old('aksi') === 'tutup')>Tutup slot</option>
                <option value="buka" @selected(old('aksi') === 'buka')>Buka slot</option>
            </select>
        </div>

        <div class="sm:col-span-2 lg:col-span-3">
            <button type="submit" class="rounded-full bg-brand-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-800"
                    onclick="return confirm('Terapkan perubahan ke semua slot dalam rentang ini?')">Terapkan</button>
            <p class="mt-2 text-xs text-slate-500">Slot yang sudah dibooking atau sudah lewat dilewati otomatis. Rentang maksimal 31 hari.</p>
        </div>
    </form>
</details>

{{-- Matriks --}}
<p class="mt-4 text-sm font-semibold text-brand-950">{{ $tanggal->translatedFormat('l, j F Y') }}</p>

@if (empty($grid))
    <p class="mt-3 rounded-2xl bg-white p-6 text-slate-500">Belum ada slot untuk tanggal ini. Jalankan <code>php artisan jadwal:generate</code> atau pilih tanggal lain.</p>
@else
<div class="mt-2 max-h-[65vh] overflow-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full min-w-[560px] border-separate border-spacing-0 text-sm">
        <thead>
            <tr>
                <th class="sticky left-0 top-0 z-20 border-b border-slate-100 bg-white px-4 py-3 text-left font-semibold text-slate-500">Waktu</th>
                @foreach ($lapangan as $l)
                    <th class="sticky top-0 z-10 border-b border-slate-100 bg-white px-3 py-3 text-center font-semibold text-slate-500">{{ $l->nama }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($grid as $jam => $baris)
                @php $akhir = sprintf('%02d:00', (int) substr($jam, 0, 2) + 1); @endphp
                <tr>
                    <td class="sticky left-0 z-10 whitespace-nowrap border-b border-slate-50 bg-white px-4 py-2 font-medium">
                        {{ substr($jam, 0, 5) }} - {{ $akhir }}
                    </td>
                    @foreach ($lapangan as $l)
                        @php $s = $baris[$l->id] ?? null; @endphp
                        <td class="border-b border-slate-50 px-2 py-1.5 text-center">
                            @if (! $s)
                                <span class="text-slate-300">-</span>
                            @elseif ($s->status === 'dipesan')
                                @php $bid = $bookingId[$s->id] ?? null; @endphp
                                <a href="{{ $bid ? route('admin.booking.show', $bid) : '#' }}"
                                   class="block rounded-lg bg-sky-100 px-2 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-200">Booking</a>
                            @else
                                <form method="POST" action="{{ route('admin.jadwal.slot', $s) }}">
                                    @csrf
                                    <button type="submit" title="{{ $s->status === 'tersedia' ? 'Klik untuk menutup' : 'Klik untuk membuka' }}"
                                            class="block w-full rounded-lg px-2 py-1.5 text-xs font-semibold transition
                                                   {{ $s->status === 'tersedia' ? 'bg-brand-100 text-brand-800 hover:bg-brand-200' : 'bg-slate-200 text-slate-500 hover:bg-slate-300' }}">
                                        {{ $s->status === 'tersedia' ? 'Tersedia' : 'Ditutup' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<p class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
    <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded bg-brand-100 align-middle"></span>Tersedia (klik untuk menutup)</span>
    <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded bg-sky-100 align-middle"></span>Booking (klik untuk detail)</span>
    <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded bg-slate-200 align-middle"></span>Ditutup (klik untuk membuka)</span>
</p>
@endif
@endsection