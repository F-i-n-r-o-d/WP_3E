@php
    use App\Enums\MuscleGroup;
    use App\Support\Format;

    $total = $counts->sum();
@endphp

<x-app-layout>
    <x-slot name="title">Cviky</x-slot>

    <x-page-header title="Cviky" subtitle="Tvůj seznam cviků – uprav si ho podle sebe.">
        <x-slot name="actions">
            <x-button-link :href="route('exercises.create', array_filter(['muscle' => $activeGroup?->value]))" icon="plus">Nový cvik</x-button-link>
        </x-slot>
    </x-page-header>

    {{-- FP7 – vyhledávání a filtr podle partie --}}
    <div class="mb-6 space-y-3">
        <form method="GET" action="{{ route('exercises.index') }}" class="relative">
            @if ($activeGroup)<input type="hidden" name="muscle" value="{{ $activeGroup->value }}">@endif
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-gray-400" />
            <x-text-input type="search" name="q" :value="$search" placeholder="Hledat cvik…" class="block w-full py-3 pl-11" />
        </form>

        <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:px-0">
            @php $chip = 'inline-flex shrink-0 items-center gap-2 rounded-full px-3.5 py-1.5 text-sm font-medium ring-1 ring-inset transition'; @endphp
            <a href="{{ route('exercises.index', array_filter(['q' => $search])) }}"
               class="{{ $chip }} {{ $activeGroup ? 'bg-white text-gray-600 ring-gray-200 hover:ring-gray-300' : 'bg-gray-900 text-white ring-gray-900' }}">
                Vše <span class="tabular text-xs opacity-60">{{ $total }}</span>
            </a>
            @foreach (MuscleGroup::cases() as $group)
                <a href="{{ route('exercises.index', array_filter(['muscle' => $group->value, 'q' => $search])) }}"
                   class="{{ $chip }} {{ $activeGroup === $group ? 'bg-gray-900 text-white ring-gray-900' : 'bg-white text-gray-600 ring-gray-200 hover:ring-gray-300' }}">
                    <span class="size-2 rounded-full" style="background: {{ $group->color() }}"></span>
                    {{ $group->label() }}
                    <span class="tabular text-xs opacity-60">{{ $counts[$group->value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>
    </div>

    @if ($exercises->isEmpty())
        <div class="card">
            <x-empty-state title="Nic nenalezeno" icon="search">
                @if ($search !== '')
                    Pro „{{ $search }}“ jsme nic nenašli.
                @else
                    V této partii zatím nemáš žádný cvik.
                @endif
                <x-slot name="action">
                    <x-button-link :href="route('exercises.create', array_filter(['muscle' => $activeGroup?->value]))" icon="plus">Přidat cvik</x-button-link>
                </x-slot>
            </x-empty-state>
        </div>
    @else
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($exercises as $exercise)
                <article class="card group flex flex-col p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="font-semibold text-gray-900">{{ $exercise->name }}</h3>
                            <x-muscle-badge :group="$exercise->muscle_group" class="mt-1" />
                        </div>
                        <div class="flex shrink-0 gap-0.5 opacity-100 transition sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100">
                            <a href="{{ route('exercises.edit', $exercise) }}" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-700" aria-label="Upravit"><x-icon name="pencil" class="size-4" /></a>
                            <form method="POST" action="{{ route('exercises.destroy', $exercise) }}" onsubmit="return confirm(@js('Smazat cvik „'.$exercise->name.'“?'))">
                                @csrf @method('DELETE')
                                <button class="rounded-lg p-1.5 text-gray-400 hover:bg-red-50 hover:text-red-600" aria-label="Smazat"><x-icon name="trash" class="size-4" /></button>
                            </form>
                        </div>
                    </div>

                    @if ($exercise->description)
                        <p class="mt-2 line-clamp-2 text-sm text-gray-500">{{ $exercise->description }}</p>
                    @endif

                    <div class="mt-auto flex items-center gap-4 pt-3 text-xs text-gray-500">
                        <span class="inline-flex items-center gap-1"><x-icon name="calendar" class="size-3.5" /> {{ $exercise->workout_exercises_count }}× v tréninku</span>
                        @if (($records[$exercise->id] ?? 0) > 0)
                            <a href="{{ route('statistics', ['exercise' => $exercise->id]) }}" class="inline-flex items-center gap-1 font-medium text-amber-700 hover:text-amber-600">
                                <x-icon name="trophy" class="size-3.5" /> {{ Format::weight($records[$exercise->id]) }} kg
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-app-layout>
