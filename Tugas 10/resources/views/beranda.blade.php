@extends('layouts.customer')

@section('title', 'UnBad Hall - Sewa Lapangan Badminton')

@section('content')

{{-- HERO --}}
<section class="bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 pb-24 text-white md:rounded-b-[2.5rem] md:pb-28">
    @include('partials.customer-topnav')

    <div class="mx-auto max-w-6xl px-5 pb-6 pt-10 md:pt-16">
        <h1 class="text-5xl font-extrabold tracking-tight md:text-6xl">
            UnBad <span class="text-brand-200">Hall</span>
        </h1>
        <p class="mt-3 text-2xl font-bold md:text-3xl">Play. Book. Manage.</p>
        <p class="mt-5 max-w-md text-white/90">
            Sewa lapangan badminton dengan mudah dan cepat!
        </p>

        <a href="{{ url('/booking') }}"
           class="mt-8 inline-flex items-center gap-2 rounded-full bg-brand-700 px-6 py-3 font-semibold text-white shadow-lg shadow-black/20 transition hover:bg-brand-500">
            Booking Sekarang
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </a>
    </div>
</section>

{{-- INFO STRIP --}}
<div class="mx-auto -mt-16 max-w-6xl px-5">
    <div class="grid grid-cols-2 gap-4 rounded-3xl bg-white p-5 shadow-xl shadow-slate-900/10 md:grid-cols-4">
        <div>
            <p class="text-xl font-bold text-brand-900">{{ $jumlahLapangan }}</p>
            <p class="text-sm text-slate-500">Lapangan</p>
        </div>
        <div>
            <p class="text-xl font-bold text-brand-900">Rental</p>
            <p class="text-sm text-slate-500">Sepatu</p>
        </div>
        <div>
            <p class="text-xl font-bold text-brand-900">Rental</p>
            <p class="text-sm text-slate-500">Raket</p>
        </div>
        <div>
            <p class="text-xl font-bold text-brand-900">Rp{{ number_format($hargaMulai, 0, ',', '.') }}</p>
            <p class="text-sm text-slate-500">/Jam</p>
        </div>
    </div>
</div>

{{-- FASILITAS --}}
<section id="fasilitas" class="mx-auto max-w-6xl scroll-mt-6 px-5 pt-14">
    <h2 class="text-2xl font-bold text-brand-950">Fasilitas</h2>
    <p class="mt-1 text-slate-500">Yang kamu dapatkan di setiap lapangan.</p>

    @if ($fasilitas->isEmpty())
        <p class="mt-5 rounded-2xl bg-white p-5 text-slate-500">Informasi fasilitas belum tersedia.</p>
    @else
        <ul class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($fasilitas as $item)
                <li class="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                             stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                    </span>
                    <span class="text-sm font-medium">{{ $item }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</section>

{{-- TENTANG --}}
<section id="tentang" class="mx-auto max-w-6xl scroll-mt-6 px-5 py-14">
    <div class="rounded-3xl bg-brand-50 p-6 md:p-8">
        <h2 class="text-2xl font-bold text-brand-950">Tentang UnBad Hall</h2>
        <p class="mt-3 max-w-2xl text-slate-600">
            UnBad Hall adalah tempat penyewaan lapangan bulutangkis. Pilih lapangan, pilih jam,
            lalu booking tanpa perlu membuat akun.
        </p>

        <dl class="mt-5 space-y-1 text-sm">
            <div class="flex gap-2">
                <dt class="w-32 font-semibold text-brand-900">Jam operasional</dt>
                <dd>{{ $jamBuka }} - {{ $jamTutup }} WIB, setiap hari</dd>
            </div>
            @if ($infoTambahan)
                <div class="flex gap-2">
                    <dt class="w-32 font-semibold text-brand-900">Info</dt>
                    <dd>{{ $infoTambahan }}</dd>
                </div>
            @endif
        </dl>

        @if ($noKontak)
            <a href="https://wa.me/{{ $noKontak }}" target="_blank" rel="noopener"
               class="mt-6 inline-flex rounded-full border border-brand-700 px-5 py-2.5 text-sm font-semibold text-brand-700 transition hover:bg-brand-700 hover:text-white">
                Hubungi via WhatsApp
            </a>
        @endif
    </div>
</section>

@endsection