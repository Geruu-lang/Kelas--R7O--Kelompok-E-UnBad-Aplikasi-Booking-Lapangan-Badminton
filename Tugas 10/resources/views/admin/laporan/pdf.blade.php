<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $laporan['judul'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 18px; margin: 0; color: #0b5d3b; }
        .sub { color: #64748b; margin: 2px 0 14px; }
        .ringkasan td { padding: 4px 14px 4px 0; }
        .ringkasan .nilai { font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.data th { background: #0b5d3b; color: #fff; text-align: left; padding: 6px 8px; }
        table.data td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        .kosong { text-align: center; color: #64748b; padding: 16px; }
        .kaki { margin-top: 18px; color: #94a3b8; font-size: 9px; }
    </style>
</head>
<body>
    <h1>UnBad Hall - {{ $laporan['judul'] }}</h1>
    <p class="sub">Periode: {{ $periode }}</p>

    <table class="ringkasan">
        @foreach ($laporan['ringkasan'] as $label => $nilai)
            <tr><td>{{ $label }}</td><td class="nilai">{{ $nilai }}</td></tr>
        @endforeach
    </table>

    <table class="data">
        <thead>
            <tr>@foreach ($laporan['kolom'] as $k)<th>{{ $k }}</th>@endforeach</tr>
        </thead>
        <tbody>
            @forelse ($laporan['baris'] as $baris)
                <tr>@foreach ($baris as $sel)<td>{{ $sel }}</td>@endforeach</tr>
            @empty
                <tr><td class="kosong" colspan="{{ count($laporan['kolom']) }}">Belum ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="kaki">Dicetak {{ $dicetak }} WIB</p>
</body>
</html>