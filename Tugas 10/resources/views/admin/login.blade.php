<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - UnBad Hall</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page font-sans text-slate-800 antialiased">
<div class="flex min-h-screen">

    {{-- Panel kiri (hanya desktop) --}}
    <div class="relative hidden w-5/12 items-center justify-center overflow-hidden lg:flex">
        <img src="{{ asset('images/lapangan.jpeg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-brand-950/85"></div>
        <div class="relative px-10 text-center text-white">
            <p class="text-5xl font-extrabold tracking-tight">UnBad Hall</p>
            <p class="mt-3 text-lg font-medium text-white/90">Play. Book. Manage.</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="flex flex-1 items-center justify-center bg-white px-6 py-10">
        <div class="w-full max-w-md">
            <p class="mb-6 text-2xl font-extrabold text-brand-900 lg:hidden">UnBad Hall</p>

            <h1 class="text-3xl font-extrabold text-brand-950">Admin Login</h1>
            <p class="mt-2 text-slate-500">Masuk untuk mengelola sistem UnBad Hall</p>

            <form method="POST" action="{{ route('admin.login.proses') }}" class="mt-8 space-y-4">
                @csrf

                <div>
                    <label for="username" class="sr-only">Username</label>
                    <div class="relative">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400">
                            <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
                        </svg>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               placeholder="Username" required autofocus autocomplete="username" maxlength="50"
                               class="w-full rounded-2xl border bg-white py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-brand-200
                                      {{ $errors->any() ? 'border-red-400' : 'border-slate-200 focus:border-brand-500' }}">
                    </div>
                </div>

                <div>
                    <label for="password" class="sr-only">Password</label>
                    <div class="relative">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400">
                            <rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                        </svg>
                        <input type="password" id="password" name="password"
                               placeholder="Password" required autocomplete="current-password" maxlength="100"
                               class="w-full rounded-2xl border bg-white py-3 pl-12 pr-12 focus:outline-none focus:ring-2 focus:ring-brand-200
                                      {{ $errors->any() ? 'border-red-400' : 'border-slate-200 focus:border-brand-500' }}">
                        <button type="button" id="toggle-pw" aria-label="Tampilkan password"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-700">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <p class="rounded-2xl bg-red-50 p-3 text-sm font-medium text-red-700">{{ $errors->first() }}</p>
                @endif

                @if (session('status'))
                    <p class="rounded-2xl bg-brand-50 p-3 text-sm font-medium text-brand-900">{{ session('status') }}</p>
                @endif

                <button type="submit"
                        class="w-full rounded-2xl bg-brand-700 py-3 font-semibold text-white transition hover:bg-brand-800">
                    Login
                </button>
            </form>

            <p class="mt-6 text-center text-sm">
                <a href="{{ route('beranda') }}" class="font-medium text-brand-700 hover:underline">Kembali ke Beranda</a>
            </p>
        </div>
    </div>
</div>

<script>
    const pw = document.getElementById('password');
    document.getElementById('toggle-pw').addEventListener('click', () => {
        pw.type = pw.type === 'password' ? 'text' : 'password';
    });
</script>
</body>
</html>