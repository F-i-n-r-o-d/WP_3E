<x-app-layout>
    <x-slot name="title">Nový cvik</x-slot>

    <div class="mx-auto max-w-2xl">
        <x-page-header title="Nový cvik" subtitle="Přidej cvik do svého seznamu." :back="route('exercises.index')" />

        <form method="POST" action="{{ route('exercises.store') }}" class="card p-5 sm:p-6">
            @csrf
            @include('exercises._form')

            <div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-5">
                <x-button-link :href="route('exercises.index')" variant="ghost">Zrušit</x-button-link>
                <x-primary-button icon="check">Uložit cvik</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
