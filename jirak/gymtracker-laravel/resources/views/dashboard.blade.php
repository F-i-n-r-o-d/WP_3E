<x-app-layout>
    <x-slot name="title">Přehled</x-slot>

    <x-page-header :title="'Ahoj, '.Auth::user()->name" subtitle="Přehled tréninků a statistik se připravuje." />
</x-app-layout>
