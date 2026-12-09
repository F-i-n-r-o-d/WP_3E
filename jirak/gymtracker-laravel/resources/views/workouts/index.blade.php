<x-app-layout>
    <x-slot name="title">Tréninky</x-slot>

    <x-page-header title="Tréninky" :subtitle="$workouts->total() ? 'Celkem '.$workouts->total().' zapsaných tréninků' : 'Historie tvých tréninků'">
        <x-slot name="actions">
            <x-button-link :href="route('workouts.create')" icon="plus">Nový trénink</x-button-link>
        </x-slot>
    </x-page-header>

    @if ($workouts->isEmpty())
        <div class="card">
            <x-empty-state title="Zatím žádný trénink" icon="calendar">
                Až zapíšeš první trénink, uvidíš tu celou svou historii.
                <x-slot name="action">
                    <x-button-link :href="route('workouts.create')" icon="plus">Vytvořit první trénink</x-button-link>
                </x-slot>
            </x-empty-state>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($workouts->groupBy(fn ($w) => $w->performed_on->format('Y-m')) as $month => $items)
                <section>
                    <h2 class="mb-2 flex items-baseline justify-between px-1">
                        <span class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ ucfirst(\Illuminate\Support\Carbon::parse($month.'-01')->isoFormat('MMMM YYYY')) }}</span>
                        <span class="tabular text-xs text-gray-400">{{ \App\Support\Format::tonnes($items->sum(fn ($w) => $w->volume())) }}</span>
                    </h2>
                    <div class="card overflow-hidden">
                        @foreach ($items as $workout)
                            @include('workouts.partials.row', ['workout' => $workout])
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <div class="mt-6">{{ $workouts->links() }}</div>
    @endif
</x-app-layout>
