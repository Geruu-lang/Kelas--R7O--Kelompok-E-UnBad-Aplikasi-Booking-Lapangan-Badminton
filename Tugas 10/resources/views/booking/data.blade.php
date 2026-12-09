@extends('layouts.customer')

@section('title', 'Data Pemesan - UnBad Hall')

@section('content')
<div class="mx-auto max-w-3xl px-5 pb-32 pt-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('booking', ['tanggal' => $tanggal->toDateString(), 'lapangan' => $lapangan->id]) }}" aria-label="Kembali"
           class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-brand-900 shadow-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <span class="text-lg font-bold text-brand-900">UnBad Hall</span>
        <span class="w-10"></span>
    </div>

    <h1 class="mt-6 text-3xl font-extrabold text-brand-950">Data Pemesan</h1>
    <p class="mt-1 text-slate-500">Lengkapi data untuk membuat booking</p>

    {{-- Ringkasan pilihan --}}
    <div class="mt-6 flex gap-4 rounded-2xl bg-white p-4 shadow-sm">
        <img src="{{ $lapangan->foto ? asset('storage/'.$lapangan->foto) : asset('images/lapangan.jpeg') }}"
             alt="{{ $lapangan->nama }}" class="h-24 w-28 shrink-0 rounded-xl object-cover">
        <div class="flex-1">
            <p class="text-lg font-bold text-brand-950">{{ $lapangan->nama }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ $tanggal->translatedFormat('l, j F Y') }}</p>
            <p class="text-sm text-slate-600">{{ $jamMulai }} - {{ $jamAkhir }} ({{ $jumlah }} jam)</p>
            <p class="mt-2 text-xl font-extrabold text-brand-900">Rp{{ number_format($total, 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('booking.store') }}" class="mt-6 space-y-5">
        @csrf
        @foreach ($ids as $id)
            <input type="hidden" name="jadwal[]" value="{{ $id }}">
        @endforeach

        <div>
            <label for="nama" class="text-sm font-semibold text-brand-950">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" required
                   class="mt-2 w-full rounded-2xl border bg-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-200
                          {{ $errors->has('nama') ? 'border-red-400' : 'border-slate-200 focus:border-brand-500' }}">
            @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="no_whatsapp" class="text-sm font-semibold text-brand-950">No. WhatsApp</label>
            <input type="tel" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                   inputmode="tel" placeholder="081234567890" required
                   class="mt-2 w-full rounded-2xl border bg-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-200
                          {{ $errors->has('no_whatsapp') ? 'border-red-400' : 'border-slate-200 focus:border-brand-500' }}">
            @error('no_whatsapp') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="catatan" class="text-sm font-semibold text-brand-950">
                Catatan <span class="font-normal text-slate-500">(opsional)</span>
            </label>
            <textarea id="catatan" name="catatan" rows="3" maxlength="500"
                      class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">{{ old('catatan') }}</textarea>
            @error('catatan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="rounded-2xl bg-brand-50 p-4 text-sm text-brand-900">
            Setelah booking dibuat, kamu akan mendapat <strong>kode booking</strong>. Simpan kode itu untuk
            membayar dan mengecek status pesananmu.
        </div>

        <div class="fixed inset-x-0 bottom-[60px] z-30 border-t border-slate-200 bg-white px-5 py-3 md:static md:rounded-2xl md:border md:shadow-sm">
            <div class="mx-auto flex max-w-3xl items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-slate-500">Total</p>
                    <p class="text-xl font-extrabold text-brand-900">Rp{{ number_format($total, 0, ',', '.') }}</p>
                </div>
                <button type="submit"
                        class="rounded-full bg-brand-700 px-6 py-3 font-semibold text-white transition hover:bg-brand-800">
                    Buat Booking
                </button>
            </div>
        </div>
    </form>
</div>
@endsection