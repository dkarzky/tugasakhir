<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    <main class="mx-auto flex min-h-screen max-w-3xl flex-col items-center justify-center px-6 text-center">
        <h1 class="text-4xl font-black tracking-tight sm:text-5xl">{{ config('app.name', 'Kedai Tuan Muda') }}</h1>
        <p class="mt-4 max-w-xl text-sm text-stone-600 sm:text-base">
            Sistem manajemen toko untuk pemilik, kasir, dan mitra penitip.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            @if (Route::has('login'))
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="rounded-xl bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black"
                    >
                        Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-xl bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-black"
                    >
                        Log In
                    </a>

                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-xl border border-stone-300 bg-white px-5 py-2.5 text-sm font-semibold text-stone-800 transition hover:bg-stone-50"
                        >
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </main>
</body>
</html>
