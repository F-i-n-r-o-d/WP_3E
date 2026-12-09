{{-- Řádek tréninku v seznamu (vyžaduje eager-loaded workoutExercises.exercise a .sets) --}}
@php
    $groups = $workout->workoutExercises->map(fn ($we) => $we->exercise->muscle_group)->unique(fn ($g) => $g->value)->take(4);
@endphp

<a href="{{ route('workouts.show', $workout) }}" class="group flex items-center gap-4 border-b border-gray-100 px-5 py-4 transition last:border-0 hover:bg-gray-50">
    <div class="flex w-12 shrink-0 flex-col items-center rounded-xl bg-gray-100 py-1.5 text-center transition group-hover:bg-brand-50">
        <span class="text-[11px] font-semibold uppercase text-gray-500 group-hover:text-brand-600">{{ $workout->performed_on->translatedFormat('D') }}</span>
        <span class="tabular text-lg font-bold leading-tight text-gray-900">{{ $workout->performed_on->format('j') }}</span>
    </div>

    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <h3 class="truncate font-semibold text-gray-900">{{ $workout->name }}</h3>
            <span class="hidden text-xs text-gray-400 sm:inline">{{ $workout->performed_on->translatedFormat('j. F Y') }}</span>
        </div>
        <p class="mt-0.5 truncate text-sm text-gray-500">
            @if ($workout->workoutExercises->isEmpty())
                Bez cviků
            @else
                {{ $workout->workoutExercises->pluck('exercise.name')->join(', ') }}
            @endif
        </p>
        @if ($groups->isNotEmpty())
            <div class="mt-1.5 flex flex-wrap gap-1">
                @foreach ($groups as $group)
                    <x-muscle-badge :group="$group" />
                @endforeach
            </div>
        @endif
    </div>

    <div class="hidden shrink-0 text-right sm:block">
        <p class="tabular text-sm font-semibold text-gray-900">{{ \App\Support\Format::volume($workout->volume()) }} kg</p>
        <p class="text-xs text-gray-500">{{ $workout->setCount() }} sérií</p>
    </div>
    <x-icon name="chevron-right" class="size-5 text-gray-300 transition group-hover:translate-x-0.5 group-hover:text-gray-500" />
</a>
