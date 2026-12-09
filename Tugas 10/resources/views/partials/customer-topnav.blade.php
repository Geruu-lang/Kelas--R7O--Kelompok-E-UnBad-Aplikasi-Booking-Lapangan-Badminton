<header class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5">
    <a href="{{ route('beranda') }}" class="flex items-center gap-2 text-xl font-bold">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7">
            <circle cx="12" cy="18" r="3"/>
            <path d="M12 15 6 4M12 15l6-11M12 15V3"/>
        </svg>
        UnBad Hall
    </a>

    <nav class="flex items-center gap-5 text-sm font-medium">
        <a href="{{ route('beranda') }}" class="border-b-2 border-white pb-1">Beranda</a>
        <a href="{{ route('beranda') }}#fasilitas" class="pb-1 text-white/80 hover:text-white">Fasilitas</a>
        <a href="{{ route('beranda') }}#tentang" class="pb-1 text-white/80 hover:text-white">Tentang</a>

        <a href="{{ url('/booking') }}" class="hidden pb-1 text-white/80 hover:text-white md:inline">Booking</a>
        <a href="{{ url('/cek-booking') }}" class="hidden pb-1 text-white/80 hover:text-white md:inline">Cek Booking</a>

       <a href="{{ url('/admin/login') }}" aria-label="Login Admin" title="Login Admin"
            class="flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-brand-900">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
            </svg>
        </a>
    </nav>
</header>