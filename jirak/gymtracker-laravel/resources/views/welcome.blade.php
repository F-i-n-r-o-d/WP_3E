<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#09090b">
        <title>{{ config('app.name', 'Gym Tracker') }} – deník tréninků</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-gray-950 font-sans text-white antialiased">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute -top-48 left-1/2 h-[560px] w-[900px] -translate-x-1/2 rounded-full bg-brand-500/25 blur-3xl"></div>

            <header class="relative mx-auto flex max-w-6xl items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
                <a href="/" class="flex items-center gap-2.5">
                    <x-application-logo class="size-9" />
                    <span class="text-lg font-bold tracking-tight">Gym<span class="text-brand-400">Tracker</span></span>
                </a>
                <nav class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-gray-300 transition hover:text-white">Přihlásit se</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-gray-900 transition hover:bg-gray-200">Registrace</a>
                </nav>
            </header>

            <main class="relative mx-auto max-w-6xl px-4 pb-20 pt-12 sm:px-6 sm:pt-20 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs font-medium text-brand-300 ring-1 ring-inset ring-white/10">
                        <x-icon name="bolt" class="size-3.5" /> Tvůj tréninkový deník
                    </span>
                    <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-6xl">
                        Zapisuj tréninky.<br>
                        <span class="bg-gradient-to-r from-brand-300 via-brand-400 to-brand-600 bg-clip-text text-transparent">Sleduj, jak rosteš.</span>
                    </h1>
                    <p class="mx-auto mt-6 max-w-xl text-lg text-gray-400">
                        Série, váhy a opakování na pár ťuknutí přímo v posilovně. Statistiky, osobní rekordy a grafy progresu ti ukážou, že se dřina vyplácí.
                    </p>
                    <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-brand-500/30 transition hover:bg-brand-400">
                            Začít zdarma <x-icon name="chevron-right" class="size-5" />
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl px-6 py-3.5 font-semibold text-gray-300 ring-1 ring-inset ring-white/15 transition hover:bg-white/5 hover:text-white">
                            Už mám účet
                        </a>
                    </div>
                </div>

                <div class="mx-auto mt-20 grid max-w-5xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['calendar', 'Zápis tréninků', 'Cviky, série, váha a opakování. Vidíš i to, co jsi dal minule.'],
                        ['list', 'Vlastní cviky', '25 připravených cviků podle svalových partií, které si upravíš.'],
                        ['trophy', 'Osobní rekordy', 'Maximální váhy a odhad 1RM u každého cviku.'],
                        ['chart', 'Statistiky', 'Objem po týdnech, rozložení partií a graf progresu.'],
                    ] as [$icon, $title, $text])
                        <div class="rounded-2xl bg-white/[0.03] p-5 ring-1 ring-inset ring-white/10">
                            <span class="flex size-10 items-center justify-center rounded-xl bg-brand-500/15 text-brand-400">
                                <x-icon :name="$icon" class="size-5" />
                            </span>
                            <h2 class="mt-4 font-semibold">{{ $title }}</h2>
                            <p class="mt-1 text-sm text-gray-400">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </main>
        </div>
    </body>
</html>
