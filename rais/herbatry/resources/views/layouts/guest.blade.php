<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HerbGo') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 bg-gradient-to-br from-emerald-50 via-white to-lime-50">
            <a href="/" class="flex flex-col items-center gap-2">
                <span class="flex items-center justify-center w-20 h-20 rounded-3xl bg-emerald-600 shadow-lg shadow-emerald-600/30">
                    <x-application-logo class="w-12 h-12 text-white" />
                </span>
                <span class="text-2xl font-bold tracking-tight text-emerald-800">HerbGo</span>
                <span class="text-sm text-gray-500">Mapa rostlin kolem vás</span>
            </a>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-xl shadow-emerald-900/5 ring-1 ring-gray-100 overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
