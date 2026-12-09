@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-extrabold text-brand-950">Laporan</h1>

    <div class="flex flex-wrap items-center gap-2">
        <form method="GET" action="{{ route('admin.laporan') }}">
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()"
                   class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium">
        </form>
        <a href="{{ route('admin.laporan.pdf', ['jenis' => $jenis, 'bulan' => $bulan]) }}"
           class="rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
            Export Laporan (PDF)
        </a>
    </div>
</div>

<div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($daftarJenis as $kode => $nama)
        <a href="{{ route('admin.laporan', ['jenis' => $kode, 'bulan' => $bulan]) }}"
           class="rounded-2xl border-2 bg-white p-4 text-center text-sm font-semibold shadow-sm transition
                  {{ $jenis === $kode ? 'border-brand-700 text-brand-800' : 'border-transparent text-slate-600 hover:border-brand-200' }}">
            {{ $nama }}
        </a>
    @endforeach
</div>

<div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($laporan['ringkasan'] as $label => $nilai)
        <div class="rounded-2xl bg-white p-4 shadow-sm">
            <p class="text-xs text-slate-500">{{ $label }}</p>
            <p class="mt-1 text-xl font-extrabold text-brand-950">{{ $nilai }}</p>
        </div>
    @endforeach
</div>

<div class="mt-4 overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full min-w-[640px] text-left text-sm">
        <thead class="border-b border-slate-100 text-slate-500">
            <tr>
                @foreach ($laporan['kolom'] as $k)
                    <th class="px-4 py-3 font-semibold">{{ $k }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['baris'] as $baris)
                <tr class="border-b border-slate-50 last:border-0">
                    @foreach ($baris as $sel)
                        <td class="px-4 py-3">{{ $sel }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($laporan['kolom']) }}" class="px-4 py-8 text-center text-slate-500">
                    Belum ada data pada periode ini.
                </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection