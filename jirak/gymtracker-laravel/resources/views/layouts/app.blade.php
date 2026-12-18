<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-100">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#09090b">

        <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name', 'Gym Tracker') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans text-gray-900 antialiased">
        <div class="min-h-full">
            @include('layouts.navigation')

            {{-- Starý Breeze header (stránky profilu) --}}
            @isset($header)
                <header class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 lg:px-8">
                    {{ $header }}
                </header>
            @endisset

            <main class="mx-auto max-w-6xl px-4 pb-28 pt-6 sm:px-6 sm:pt-8 lg:px-8 md:pb-12">
                {{ $slot }}
            </main>
        </div>

        {{-- Flash zprávy --}}
        <div class="pointer-events-none fixed inset-x-0 bottom-24 z-50 flex flex-col items-center gap-2 px-4 md:bottom-6">
            <x-flash />
        </div>

        {{-- Spodní lišta na mobilu (NFP4 – ovládání jednou rukou v posilovně) --}}
        <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden">
            <div class="mx-auto flex max-w-md items-end px-2">
                <x-tab-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">Přehled</x-tab-link>
                <x-tab-link :href="route('workouts.index')" :active="request()->routeIs('workouts.*') && ! request()->routeIs('workouts.create')" icon="calendar">Tréninky</x-tab-link>
                <div class="flex flex-1 justify-center">
                    <a href="{{ route('workouts.create') }}" class="-mt-5 flex size-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-lg shadow-brand-500/40 ring-4 ring-white transition active:scale-95" aria-label="Nový trénink">
                        <x-icon name="plus" class="size-7" />
                    </a>
                </div>
                <x-tab-link :href="route('exercises.index')" :active="request()->routeIs('exercises.*')" icon="list">Cviky</x-tab-link>
                <x-tab-link :href="route('statistics')" :active="request()->routeIs('statistics')" icon="chart">Statistiky</x-tab-link>
            </div>
        </nav>
    </body>
</html>
