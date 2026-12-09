@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
@php $f = 'mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200'; @endphp

<h1 class="text-3xl font-extrabold text-brand-950">Pengaturan</h1>

@if (session('sukses'))
    <div class="mt-4 rounded-2xl bg-brand-50 p-4 text-sm font-medium text-brand-900">{{ session('sukses') }}</div>
@endif

<form method="POST" action="{{ route('admin.pengaturan.simpan') }}" class="mt-5 max-w-3xl space-y-4">
    @csrf

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-bold text-brand-950">Pembayaran</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            <div><label class="text-xs font-semibold text-slate-600">Nama bank</label>
                <input name="nama_bank" value="{{ old('nama_bank', $p['nama_bank']) }}" required class="{{ $f }}">
                @error('nama_bank') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror</div>
            <div><label class="text-xs font-semibold text-slate-600">No. rekening</label>
                <input name="no_rekening" value="{{ old('no_rekening', $p['no_rekening']) }}" required class="{{ $f }}">
                @error('no_rekening') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror</div>
            <div class="sm:col-span-2"><label class="text-xs font-semibold text-slate-600">Atas nama</label>
                <input name="atas_nama" value="{{ old('atas_nama', $p['atas_nama']) }}" required class="{{ $f }}">
                @error('atas_nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror</div>
            <div><label class="text-xs font-semibold text-slate-600">Nama e-wallet</label>
                <input name="ewallet_nama" value="{{ old('ewallet_nama', $p['ewallet_nama']) }}" class="{{ $f }}"></div>
            <div><label class="text-xs font-semibold text-slate-600">Nomor e-wallet</label>
                <input name="ewallet_nomor" value="{{ old('ewallet_nomor', $p['ewallet_nomor']) }}" class="{{ $f }}"></div>
            <div class="sm:col-span-2"><label class="text-xs font-semibold text-slate-600">Petunjuk pembayaran (tampil ke customer)</label>
                <input name="info_pembayaran" value="{{ old('info_pembayaran', $p['info_pembayaran']) }}" class="{{ $f }}"></div>
        </div>
        <p class="mt-3 text-xs text-slate-500">Gambar QRIS diganti dengan menimpa file <code>public/images/qris.png</code>.</p>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-bold text-brand-950">Kontak &amp; Batas Bayar</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            <div><label class="text-xs font-semibold text-slate-600">WhatsApp kontak (awali 62)</label>
                <input name="no_kontak" value="{{ old('no_kontak', $p['no_kontak']) }}" required class="{{ $f }}">
                @error('no_kontak') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror</div>
            <div><label class="text-xs font-semibold text-slate-600">Batas bayar (menit)</label>
                <input type="number" name="batas_bayar_menit" min="15" max="1440" value="{{ old('batas_bayar_menit', $p['batas_bayar_menit']) }}" required class="{{ $f }}">
                @error('batas_bayar_menit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror</div>
            <div class="sm:col-span-2"><label class="text-xs font-semibold text-slate-600">Info tambahan (tampil di Beranda)</label>
                <input name="info_tambahan" value="{{ old('info_tambahan', $p['info_tambahan']) }}" class="{{ $f }}"></div>
        </div>
        <p class="mt-3 text-xs text-slate-500">Batas bayar baru berlaku untuk booking berikutnya.</p>
    </div>

    <button type="submit" class="rounded-full bg-brand-700 px-8 py-3 font-semibold text-white hover:bg-brand-800">Simpan Pengaturan</button>
</form>

<form method="POST" action="{{ route('admin.pengaturan.password') }}" class="mt-6 max-w-3xl rounded-2xl bg-white p-5 shadow-sm">
    @csrf
    <h2 class="font-bold text-brand-950">Ganti Password</h2>
    <div class="mt-3 grid gap-4 sm:grid-cols-3">
        <div><label class="text-xs font-semibold text-slate-600">Password lama</label>
            <input type="password" name="password_lama" autocomplete="current-password" required class="{{ $f }}">
            @error('password_lama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror</div>
        <div><label class="text-xs font-semibold text-slate-600">Password baru (min. 12)</label>
            <input type="password" name="password_baru" autocomplete="new-password" required class="{{ $f }}">
            @error('password_baru') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror</div>
        <div><label class="text-xs font-semibold text-slate-600">Ulangi password baru</label>
            <input type="password" name="password_baru_confirmation" autocomplete="new-password" required class="{{ $f }}"></div>
    </div>
    <button type="submit" class="mt-4 rounded-full border border-brand-700 px-6 py-2.5 text-sm font-semibold text-brand-700 hover:bg-brand-50">Ganti Password</button>
</form>
@endsection