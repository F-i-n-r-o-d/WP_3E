<x-app-layout>
    <x-slot name="title">Upravit cvik</x-slot>

    <div class="mx-auto max-w-2xl">
        <x-page-header title="Upravit cvik" :subtitle="$exercise->name" :back="route('exercises.index')" />

        <form method="POST" action="{{ route('exercises.update', $exercise) }}" class="card p-5 sm:p-6">
            @csrf
            @method('PATCH')
            @include('exercises._form')

            <div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-5">
                <x-button-link :href="route('exercises.index')" variant="ghost">Zrušit</x-button-link>
                <x-primary-button icon="check">Uložit změny</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
