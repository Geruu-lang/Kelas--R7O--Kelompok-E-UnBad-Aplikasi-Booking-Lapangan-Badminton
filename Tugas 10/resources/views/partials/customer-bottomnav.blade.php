@php
    $menu = [
        ['label' => 'Beranda',     'url' => '/',            'aktif' => request()->is('/'),
         'ikon' => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>'],
        ['label' => 'Booking',     'url' => '/booking',     'aktif' => request()->is('booking*'),
         'ikon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>'],
        ['label' => 'Cek Booking', 'url' => '/cek-booking', 'aktif' => request()->is('cek-booking*'),
         'ikon' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>'],
        ['label' => 'Jadwal',      'url' => '/jadwal',      'aktif' => request()->is('jadwal*'),
         'ikon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
    ];
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white md:hidden">
    <ul class="mx-auto grid max-w-md grid-cols-4">
        @foreach ($menu as $item)
            <li>
                <a href="{{ url($item['url']) }}"
                   class="flex flex-col items-center gap-1 py-2.5 text-xs font-medium
                          {{ $item['aktif'] ? 'text-brand-700' : 'text-slate-500' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                        {!! $item['ikon'] !!}
                    </svg>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>