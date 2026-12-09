<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - UnBad Hall</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page font-sans text-slate-800 antialiased">
@php
    $menu = [
        ['Dashboard',        'admin.dashboard', '/admin',            'admin',              '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>'],
        ['Kelola Lapangan',  null,              '/admin/lapangan',   'admin/lapangan*',    '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M12 4v16M3 12h18"/>'],
        ['Kelola Jadwal',    null,              '/admin/jadwal',     'admin/jadwal*',      '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>'],
        ['Kelola Booking',   null,              '/admin/booking',    'admin/booking*',     '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>'],
        ['Kelola Pembayaran',null,              '/admin/pembayaran', 'admin/pembayaran*',  '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/>'],
        ['Laporan',          null,              '/admin/laporan',    'admin/laporan*',     '<path d="M6 3h9l4 4v14H6z"/><path d="M9 13h6M9 17h6"/>'],
                ['Pengaturan', null, '/admin/pengaturan', 'admin/pengaturan*', '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/>'],
    ];
    $menungguVerifikasi = \App\Models\Pembayaran::where('status_pembayaran', 'menunggu_verifikasi')->count();
@endphp

{{-- Latar gelap saat sidebar terbuka di HP --}}
<div id="overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

{{-- Sidebar --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-brand-900 text-white transition-transform lg:translate-x-0">
    <div class="px-6 py-6 text-xl font-extrabold">UnBad Hall</div>

    <nav class="flex-1 space-y-1 px-3">
        @foreach ($menu as [$nama, $rute, $url, $pola, $ikon])
            <a href="{{ url($url) }}"
               class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium transition
                      {{ request()->is($pola) ? 'bg-brand-700 text-white' : 'text-white/80 hover:bg-white/10' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0">{!! $ikon !!}</svg>
                {{ $nama }}
            </a>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('admin.logout') }}" class="px-3 pb-6">
        @csrf
        <button type="submit"
                class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-white/80 transition hover:bg-white/10">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
            </svg>
            Logout
        </button>
    </form>
</aside>

{{-- Konten --}}
<div class="lg:pl-64">
    <header class="flex items-center justify-between px-5 py-4 lg:px-8">
        <button id="buka-menu" type="button" aria-label="Buka menu"
                class="flex h-10 w-10 items-center justify-center rounded-xl bg-white shadow-sm lg:hidden">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" class="h-5 w-5"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <span class="hidden lg:block"></span>

        <div class="flex items-center gap-4">
            <a href="{{ url('/admin/pembayaran') }}" aria-label="Pembayaran menunggu verifikasi"
               title="{{ $menungguVerifikasi }} pembayaran menunggu verifikasi"
               class="relative flex h-10 w-10 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21a2 2 0 0 0 4 0"/>
                </svg>
                @if ($menungguVerifikasi > 0)
                    <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[11px] font-bold text-white">{{ $menungguVerifikasi }}</span>
                @endif
            </a>
            <span class="text-sm font-semibold text-slate-600">{{ auth('admin')->user()->username }}</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-700 text-sm font-bold text-white">
                {{ strtoupper(substr(auth('admin')->user()->username, 0, 1)) }}
            </span>
        </div>
    </header>

    <main class="px-5 pb-10 lg:px-8">
        @yield('content')
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    function toggleMenu(buka) {
        sidebar.classList.toggle('-translate-x-full', !buka);
        overlay.classList.toggle('hidden', !buka);
    }
    document.getElementById('buka-menu').addEventListener('click', () => toggleMenu(true));
    overlay.addEventListener('click', () => toggleMenu(false));
</script>
</body>
</html>