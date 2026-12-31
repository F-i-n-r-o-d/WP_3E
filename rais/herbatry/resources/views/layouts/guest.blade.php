<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#FAF9F6">

        <title>{{ config('app.name', 'HerbGo') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600|source-serif-4:400,400i,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink antialiased bg-paper">
        <div class="min-h-screen flex flex-col justify-center items-center px-5 py-10">
            <a href="/" class="flex flex-col items-center text-center">
                <x-application-logo class="w-9 h-9 text-herb-600" />
                <span class="mt-3 font-serif text-3xl font-semibold tracking-tight text-herb-600">HerbGo</span>
                <span class="mt-1 text-sm text-gray-600">Terénní atlas rostlin kolem vás</span>
            </a>

            <div class="w-full sm:max-w-md mt-8 px-6 py-6 bg-white border border-line rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
