@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $label = [
        'menunggu_pembayaran' => ['Menunggu Bayar', 'bg-amber-100 text-amber-700'],
        'menunggu_verifikasi' => ['Menunggu', 'bg-amber-100 text-amber-700'],
        'dikonfirmasi'        => ['Dikonfirmasi', 'bg-brand-100 text-brand-800'],
        'selesai'             => ['Selesai', 'bg-brand-100 text-brand-800'],
        'dibatalkan'          => ['Dibatalkan', 'bg-red-100 text-red-700'],
    ];

    // Hitungan titik grafik (SVG 600 x 220)
    $maks = max(1, collect($grafik)->max('nilai'));
    $n = count($grafik);
    $titik = collect($grafik)->map(fn ($g, $i) => [
        'x' => 40 + $i * (520 / ($n - 1)),
        'y' => 180 - ($g['nilai'] / $maks) * 140,
        'label' => $g['label'],
        'nilai' => $g['nilai'],
    ]);
    $garis = $titik->map(fn ($t) => $t['x'] . ',' . $t['y'])->implode(' ');
    $area  = '40,180 ' . $garis . ' 560,180';
@endphp

<h1 class="text-3xl font-extrabold text-brand-950">Dashboard</h1>

{{-- Kartu statistik --}}
<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($kartu as $k)
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <p class="text-sm text-slate-500">{{ $k['judul'] }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">{!! $k['ikon'] !!}</svg>
                </span>
            </div>
            <p class="mt-1 text-2xl font-extrabold text-brand-950">{{ $k['nilai'] }}</p>
            @if ($k['delta'] !== null)
                <p class="mt-1 text-xs font-semibold {{ $k['delta'] >= 0 ? 'text-brand-700' : 'text-red-600' }}">
                    {{ $k['delta'] >= 0 ? '↑ +' : '↓ ' }}{{ $k['delta'] }}%
                    <span class="font-normal text-slate-500">dari bulan lalu</span>
                </p>
            @elseif ($k['ket'])
                <p class="mt-1 text-xs text-slate-500">{{ $k['ket'] }}</p>
            @endif
        </div>
    @endforeach
</div>

<div class="mt-4 grid gap-4 lg:grid-cols-5">
    {{-- Grafik --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm lg:col-span-3">
        <h2 class="font-bold text-brand-950">Statistik Booking</h2>
        <p class="text-xs text-slate-500">6 bulan terakhir</p>

        <svg viewBox="0 0 600 220" class="mt-3 w-full" role="img" aria-label="Grafik jumlah booking per bulan">
            @foreach ([0, 0.5, 1] as $f)
                <line x1="40" x2="560" y1="{{ 180 - $f * 140 }}" y2="{{ 180 - $f * 140 }}" class="stroke-slate-100" stroke-width="1"/>
                <text x="32" y="{{ 184 - $f * 140 }}" text-anchor="end" font-size="11" class="fill-slate-400">{{ round($maks * $f) }}</text>
            @endforeach

            <polygon points="{{ $area }}" class="fill-brand-100" opacity="0.6"/>
            <polyline points="{{ $garis }}" fill="none" class="stroke-brand-700" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/>

            @foreach ($titik as $t)
                <circle cx="{{ $t['x'] }}" cy="{{ $t['y'] }}" r="4" class="fill-white stroke-brand-700" stroke-width="2"/>
                <text x="{{ $t['x'] }}" y="{{ $t['y'] - 10 }}" text-anchor="middle" font-size="11" font-weight="600" class="fill-brand-900">{{ $t['nilai'] }}</text>
                <text x="{{ $t['x'] }}" y="205" text-anchor="middle" font-size="12" class="fill-slate-500">{{ $t['label'] }}</text>
            @endforeach
        </svg>
    </div>

    {{-- Booking terbaru --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm lg:col-span-2">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-brand-950">Booking Terbaru</h2>
            <a href="{{ url('/admin/booking') }}" class="text-xs font-semibold text-brand-700 hover:underline">Lihat Semua →</a>
        </div>

        @forelse ($terbaru as $b)
            @php
                $slots = $b->jadwal->sortBy('jam_mulai')->values();
                $p = $slots->first();
                $s = $label[$b->status_booking];
            @endphp
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-brand-950">{{ $b->kode_booking }}</p>
                    <p class="truncate text-xs text-slate-500">
                        {{ $b->pelanggan->nama }}
                        @if ($p) · {{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('j M') }}, {{ substr($p->jam_mulai, 0, 5) }}-{{ substr($slots->last()->jam_selesai, 0, 5) }} @endif
                    </p>
                </div>
                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $s[1] }}">{{ $s[0] }}</span>
            </div>
        @empty
            <p class="mt-4 text-sm text-slate-500">Belum ada booking.</p>
        @endforelse
    </div>
</div>
@endsection