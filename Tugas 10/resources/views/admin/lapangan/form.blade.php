@extends('layouts.admin')

@section('title', $lapangan->exists ? 'Ubah Lapangan' : 'Tambah Lapangan')

@section('content')
@php
    $field = 'mt-2 w-full rounded-xl border bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-200';
@endphp

<a href="{{ route('admin.lapangan') }}" class="text-sm font-semibold text-brand-700 hover:underline">← Kembali</a>
<h1 class="mt-2 text-3xl font-extrabold text-brand-950">{{ $lapangan->exists ? 'Ubah ' . $lapangan->nama : 'Tambah Lapangan' }}</h1>

@if (session('gagal'))
    <div class="mt-4 rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
@endif

<form method="POST" enctype="multipart/form-data"
      action="{{ $lapangan->exists ? route('admin.lapangan.update', $lapangan) : route('admin.lapangan.store') }}"
      class="mt-5 max-w-2xl space-y-5 rounded-2xl bg-white p-6 shadow-sm">
    @csrf
    @if ($lapangan->exists) @method('PUT') @endif

    <div>
        <label for="nama" class="text-sm font-semibold text-brand-950">Nama Lapangan</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $lapangan->nama) }}" maxlength="100" required
               class="{{ $field }} {{ $errors->has('nama') ? 'border-red-400' : 'border-slate-200' }}">
        @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="harga_per_jam" class="text-sm font-semibold text-brand-950">Harga per Jam (Rp)</label>
            <input type="number" id="harga_per_jam" name="harga_per_jam" min="1000" step="1000" required
                   value="{{ old('harga_per_jam', (int) $lapangan->harga_per_jam) }}"
                   class="{{ $field }} {{ $errors->has('harga_per_jam') ? 'border-red-400' : 'border-slate-200' }}">
            @error('harga_per_jam') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="text-sm font-semibold text-brand-950">Status</label>
            <select id="status" name="status" class="{{ $field }} {{ $errors->has('status') ? 'border-red-400' : 'border-slate-200' }}">
                <option value="aktif" @selected(old('status', $lapangan->status) === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $lapangan->status) === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="fasilitas" class="text-sm font-semibold text-brand-950">
            Fasilitas <span class="font-normal text-slate-500">(pisahkan dengan koma)</span>
        </label>
        <input type="text" id="fasilitas" name="fasilitas" maxlength="500"
               value="{{ old('fasilitas', $lapangan->fasilitas) }}"
               placeholder="Lantai karpet, Pencahayaan LED, Ruang ganti"
               class="{{ $field }} border-slate-200">
        @error('fasilitas') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="deskripsi" class="text-sm font-semibold text-brand-950">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="1000"
                  class="{{ $field }} border-slate-200">{{ old('deskripsi', $lapangan->deskripsi) }}</textarea>
        @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="foto" class="text-sm font-semibold text-brand-950">
            Foto <span class="font-normal text-slate-500">(JPG/PNG/WEBP, maks. 2 MB)</span>
        </label>
        @if ($lapangan->foto)
            <img src="{{ asset('storage/'.$lapangan->foto) }}" alt="Foto saat ini" class="mt-2 h-28 rounded-xl object-cover">
            <p class="mt-1 text-xs text-slate-500">Pilih file baru untuk mengganti.</p>
        @endif
        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
               class="mt-2 block w-full rounded-xl border border-slate-200 bg-white p-2.5 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-brand-700 file:px-4 file:py-2 file:font-semibold file:text-white">
        @error('foto') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="w-full rounded-full bg-brand-700 py-3 font-semibold text-white transition hover:bg-brand-800">
        Simpan
    </button>
</form>

@if ($lapangan->exists)
    <div class="mt-4 max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="font-bold text-brand-950">Hapus Lapangan</h2>
        @if ($bolehHapus)
            <p class="mt-1 text-sm text-slate-500">Lapangan ini belum punya booking terkait. Menghapus juga menghapus semua slot jadwalnya dan tidak bisa diurungkan.</p>
            <form method="POST" action="{{ route('admin.lapangan.destroy', $lapangan) }}"
                  onsubmit="return confirm('Hapus lapangan ini secara permanen?')">
                @csrf @method('DELETE')
                <button type="submit" class="mt-4 rounded-full border border-red-500 px-6 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                    Hapus Permanen
                </button>
            </form>
        @else
            <p class="mt-1 text-sm text-slate-500">Lapangan ini punya booking terkait, jadi tidak bisa dihapus. Ubah status menjadi Nonaktif jika tidak dipakai lagi.</p>
        @endif
    </div>
@endif
@endsection