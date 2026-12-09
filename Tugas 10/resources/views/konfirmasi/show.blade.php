@extends('layouts.customer')

@section('title', 'Konfirmasi Booking - UnBad Hall')

@section('content')
@php
    $p = $booking->pembayaran;
    $metodeAwal = old('metode', $p?->metode ?? 'qris');
@endphp

<div class="mx-auto max-w-3xl px-5 pb-32 pt-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('booking.show', $booking->kode_booking) }}" aria-label="Kembali"
           class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-brand-900 shadow-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <span class="text-lg font-bold text-brand-900">UnBad Hall</span>
        <span class="w-10"></span>
    </div>

    <h1 class="mt-6 text-3xl font-extrabold text-brand-950">Konfirmasi Booking</h1>

    @if (session('sukses'))
        <div class="mt-4 rounded-2xl bg-brand-50 p-4 text-sm font-medium text-brand-900">{{ session('sukses') }}</div>
    @endif
    @if (session('gagal'))
        <div class="mt-4 rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
    @endif

    {{-- Ringkasan --}}
    <div class="mt-5 flex gap-4 rounded-2xl bg-white p-4 shadow-sm">
        <img src="{{ $lapangan->foto ? asset('storage/'.$lapangan->foto) : asset('images/lapangan.jpeg') }}"
             alt="{{ $lapangan->nama }}" class="h-24 w-28 shrink-0 rounded-xl object-cover">
        <div class="flex-1">
            <p class="text-xs text-slate-500">{{ $booking->kode_booking }}</p>
            <p class="text-lg font-bold text-brand-950">{{ $lapangan->nama }}</p>
            <p class="text-sm text-slate-600">{{ $tanggal->translatedFormat('l, j F Y') }}</p>
            <p class="text-sm text-slate-600">{{ $jamMulai }} - {{ $jamAkhir }} ({{ $jumlah }} jam)</p>
            <p class="mt-1 text-xl font-extrabold text-brand-900">Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</p>
        </div>
    </div>

    <p class="mt-3 text-sm text-slate-600">Atas nama <strong>{{ $booking->pelanggan->nama }}</strong></p>

    @if ($keadaan === 'dibatalkan')
        <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm text-red-700">Booking ini sudah dibatalkan.</div>

    @elseif ($keadaan === 'kedaluwarsa')
        <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm text-red-700">
            Batas waktu pembayaran sudah lewat. Silakan buat booking baru.
            <a href="{{ route('booking') }}" class="font-semibold underline">Booking lagi</a>
        </div>

    @elseif ($keadaan === 'lunas')
        <div class="mt-5 rounded-2xl bg-brand-50 p-4 text-sm font-medium text-brand-900">
            Pembayaran sudah dikonfirmasi. Sampai jumpa di UnBad Hall!
        </div>

    @elseif ($keadaan === 'menunggu')
        <div class="mt-5 rounded-2xl bg-amber-50 p-4 text-sm text-amber-800">
            Bukti pembayaran sudah terkirim dan <strong>menunggu verifikasi admin</strong>.
            Cek status kapan saja lewat menu Cek Booking.
        </div>

    @else
        @if ($p?->status_pembayaran === 'ditolak')
            <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm text-red-700">
                Bukti pembayaran sebelumnya <strong>ditolak</strong>@if ($p->catatan_admin): {{ $p->catatan_admin }}@endif. Silakan unggah bukti yang benar.
            </div>
        @endif

        <form method="POST" action="{{ route('konfirmasi.store', $booking->kode_booking) }}"
              enctype="multipart/form-data" class="mt-6">
            @csrf

            <h2 class="text-sm font-semibold text-brand-950">Metode Pembayaran</h2>
            <div class="mt-2 grid grid-cols-3 gap-2">
                @foreach (['qris' => 'QRIS', 'transfer_bank' => 'Transfer Bank', 'e_wallet' => 'E-Wallet'] as $nilai => $nama)
                    <label class="cursor-pointer">
                        <input type="radio" name="metode" value="{{ $nilai }}" class="metode peer sr-only"
                               {{ $metodeAwal === $nilai ? 'checked' : '' }}>
                        <span class="block rounded-xl border border-slate-200 bg-white py-3 text-center text-sm font-semibold text-slate-600 transition
                                     peer-checked:border-brand-700 peer-checked:bg-brand-50 peer-checked:text-brand-800">
                            {{ $nama }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('metode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

            <div class="mt-4 rounded-2xl bg-white p-4 text-sm shadow-sm">
                <div data-panel="qris">
                    @if ($info['ada_qris'])
                        <img src="{{ asset('images/qris.png') }}" alt="QRIS" class="mx-auto h-56 w-56 object-contain">
                        <p class="mt-2 text-center text-slate-500">Scan lalu bayar sesuai total.</p>
                    @else
                        <p class="text-slate-500">QRIS belum tersedia. Pilih metode lain.</p>
                    @endif
                </div>
                <div data-panel="transfer_bank" class="hidden space-y-1">
                    <p class="text-slate-500">Transfer ke:</p>
                    <p class="font-bold text-brand-950">{{ $info['bank'] }} {{ $info['rekening'] }}</p>
                    <p class="text-slate-600">a.n. {{ $info['atas_nama'] }}</p>
                </div>
                <div data-panel="e_wallet" class="hidden space-y-1">
                    <p class="text-slate-500">Kirim ke:</p>
                    <p class="font-bold text-brand-950">{{ $info['ewallet_nama'] }} {{ $info['ewallet_nomor'] }}</p>
                    <p class="text-slate-600">a.n. {{ $info['atas_nama'] }}</p>
                </div>
            </div>

            @if ($info['petunjuk'])
                <p class="mt-3 rounded-2xl bg-brand-50 p-4 text-sm text-brand-900">{{ $info['petunjuk'] }}</p>
            @endif

            <label for="bukti" class="mt-5 block text-sm font-semibold text-brand-950">
                Unggah Bukti Transfer <span class="font-normal text-slate-500">(JPG/PNG/WEBP, maks. 2 MB)</span>
            </label>
            <input type="file" id="bukti" name="bukti" accept="image/jpeg,image/png,image/webp" required
                   class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white p-3 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-brand-700 file:px-4 file:py-2 file:font-semibold file:text-white">
            @error('bukti') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

            <div class="fixed inset-x-0 bottom-[60px] z-30 border-t border-slate-200 bg-white px-5 py-3 md:static md:mt-6 md:rounded-2xl md:border md:shadow-sm">
                <div class="mx-auto flex max-w-3xl items-center justify-between gap-4">
                    <div>
                        <p class="text-xs text-slate-500">Total Pembayaran</p>
                        <p class="text-xl font-extrabold text-brand-900">Rp{{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                    </div>
                    <button type="submit"
                            class="rounded-full bg-brand-700 px-6 py-3 font-semibold text-white transition hover:bg-brand-800">
                        Kirim Bukti
                    </button>
                </div>
            </div>
        </form>

        <script>
        (function () {
            const radios = document.querySelectorAll('.metode');
            const panels = document.querySelectorAll('[data-panel]');
            function tampil() {
                const dipilih = document.querySelector('.metode:checked')?.value;
                panels.forEach(p => p.classList.toggle('hidden', p.dataset.panel !== dipilih));
            }
            radios.forEach(r => r.addEventListener('change', tampil));
            tampil();
        })();
        </script>
    @endif
</div>
@endsection