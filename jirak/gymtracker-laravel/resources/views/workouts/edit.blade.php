<x-app-layout>
    <x-slot name="title">Upravit trénink</x-slot>

    <div class="mx-auto max-w-2xl">
        <x-page-header title="Upravit trénink" :subtitle="$workout->name" :back="route('workouts.show', $workout)" />

        <form method="POST" action="{{ route('workouts.update', $workout) }}" class="card p-5 sm:p-6">
            @csrf
            @method('PATCH')
            @include('workouts.partials.form')

            <div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-5">
                <x-button-link :href="route('workouts.show', $workout)" variant="ghost">Zrušit</x-button-link>
                <x-primary-button icon="check">Uložit změny</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
