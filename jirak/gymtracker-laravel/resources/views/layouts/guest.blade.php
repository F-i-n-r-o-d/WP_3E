<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#09090b">

        <title>{{ config('app.name', 'Gym Tracker') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full bg-gray-950 font-sans text-gray-900 antialiased">
        <div class="relative flex min-h-full flex-col items-center justify-center overflow-hidden px-4 py-12">
            {{-- dekorativní záře --}}
            <div class="pointer-events-none absolute -top-40 left-1/2 h-[480px] w-[720px] -translate-x-1/2 rounded-full bg-brand-500/20 blur-3xl"></div>

            <a href="/" class="relative mb-8 flex items-center gap-3">
                <x-application-logo class="size-12" />
                <span class="text-2xl font-bold tracking-tight text-white">Gym<span class="text-brand-400">Tracker</span></span>
            </a>

            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl shadow-black/40 sm:p-8">
                {{ $slot }}
            </div>

            <p class="relative mt-8 text-sm text-gray-500">Zapisuj tréninky. Sleduj progres. Překonávej rekordy.</p>
        </div>
    </body>
</html>
