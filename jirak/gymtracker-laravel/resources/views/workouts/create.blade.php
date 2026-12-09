<x-app-layout>
    <x-slot name="title">Nový trénink</x-slot>

    <div class="mx-auto max-w-2xl">
        <x-page-header title="Nový trénink" subtitle="Po vytvoření přidáš cviky a série." :back="route('workouts.index')" />

        <form method="POST" action="{{ route('workouts.store') }}" class="card p-5 sm:p-6">
            @csrf
            @include('workouts.partials.form')

            <div class="mt-8 flex justify-end gap-3 border-t border-gray-100 pt-5">
                <x-button-link :href="route('workouts.index')" variant="ghost">Zrušit</x-button-link>
                <x-primary-button icon="check">Vytvořit trénink</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
