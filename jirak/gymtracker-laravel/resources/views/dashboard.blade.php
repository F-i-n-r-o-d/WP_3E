@php
    use App\Support\Format;

    $hour = now()->hour;
    $greeting = $hour < 10 ? 'Dobré ráno' : ($hour < 18 ? 'Dobrý den' : 'Dobrý večer');
    $weekGoal = 3;
    $weekProgress = min(100, round($summary['this_week'] / $weekGoal * 100));
@endphp

<x-app-layout>
    <x-slot name="title">Přehled</x-slot>

    {{-- Hero --}}
    <section class="relative mb-6 overflow-hidden rounded-3xl bg-gray-950 px-6 py-7 text-white sm:px-8 sm:py-9">
        <div class="pointer-events-none absolute -right-20 -top-24 size-72 rounded-full bg-brand-500/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 right-40 size-60 rounded-full bg-brand-700/20 blur-3xl"></div>

        <div class="relative flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="text-sm font-medium text-brand-300">{{ ucfirst(now()->translatedFormat('l j. F')) }}</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight sm:text-4xl">{{ $greeting }}, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
                <p class="mt-2 max-w-md text-sm text-gray-400">
                    @if ($summary['this_week'] >= $weekGoal)
                        Tento týden máš splněno – {{ $summary['this_week'] }} tréninky. Skvělá práce!
                    @elseif ($recent->isEmpty())
                        Začni svůj první trénink a sleduj, jak rosteš.
                    @else
                        Tento týden {{ $summary['this_week'] }} z {{ $weekGoal }} tréninků. Poslední: {{ $recent->first()->performed_on->diffForHumans() }}.
                    @endif
                </p>
            </div>

            <div class="flex w-full flex-col gap-4 sm:w-auto sm:flex-row sm:items-center">
                <div class="min-w-48">
                    <div class="flex justify-between text-xs font-medium text-gray-400">
                        <span>Týdenní cíl</span>
                        <span class="tabular text-white">{{ $summary['this_week'] }}/{{ $weekGoal }}</span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10">
                        <div class="h-full rounded-full bg-gradient-to-r from-brand-400 to-brand-500" style="width: {{ $weekProgress }}%"></div>
                    </div>
                </div>
                <a href="{{ route('workouts.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-500/30 transition hover:bg-brand-400">
                    <x-icon name="plus" class="size-5" /> Začít trénink
                </a>
            </div>
        </div>
    </section>

    {{-- FP13, FP14 – souhrn --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat label="Tréninků celkem" :value="$summary['workouts']" icon="dumbbell" :hint="$summary['this_month'].' tento měsíc'" />
        <x-stat label="Tento týden" :value="$summary['this_week']" icon="fire" accent="sky" hint="tréninků od pondělí" />
        <x-stat label="Objem za měsíc" :value="Format::tonnes($summary['volume_month'])" icon="scale" accent="emerald" hint="váha × opakování" />
        <x-stat label="Sérií celkem" :value="number_format($summary['sets'], 0, ',', ' ')" icon="bolt" accent="violet" :hint="Format::tonnes($summary['volume']).' celkový objem'" />
    </div>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-5">
        {{-- Poslední tréninky --}}
        <x-card title="Poslední tréninky" class="min-w-0 lg:col-span-3" :padding="false">
            <x-slot name="actions">
                <a href="{{ route('workouts.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-500">
                    Vše <x-icon name="chevron-right" class="size-4" />
                </a>
            </x-slot>

            @forelse ($recent as $workout)
                @include('workouts.partials.row', ['workout' => $workout])
            @empty
                <x-empty-state title="Zatím žádný trénink" icon="calendar">
                    Vytvoř první trénink a zapiš do něj cviky a série.
                    <x-slot name="action">
                        <x-button-link :href="route('workouts.create')" icon="plus">Nový trénink</x-button-link>
                    </x-slot>
                </x-empty-state>
            @endforelse
        </x-card>

        <div class="min-w-0 space-y-6 lg:col-span-2">
            {{-- FP14 – objem po týdnech --}}
            <x-card title="Objem po týdnech" subtitle="Posledních 8 týdnů">
                <x-chart class="h-44" :config="[
                    'type' => 'bar',
                    'unit' => 'kg',
                    'data' => [
                        'labels' => $weekly->pluck('label'),
                        'datasets' => [[
                            'label' => 'Objem',
                            'data' => $weekly->pluck('volume'),
                            'backgroundColor' => '#f97316',
                            'hoverBackgroundColor' => '#ea580c',
                            'borderRadius' => 6,
                            'maxBarThickness' => 28,
                        ]],
                    ],
                ]" />
            </x-card>

            {{-- FP15 – rekordy --}}
            <x-card title="Osobní rekordy" :padding="false">
                <x-slot name="actions">
                    <a href="{{ route('statistics') }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-500">
                        Statistiky <x-icon name="chevron-right" class="size-4" />
                    </a>
                </x-slot>

                <ul class="divide-y divide-gray-100">
                    @forelse ($records as $i => $record)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <span @class([
                                'flex size-8 shrink-0 items-center justify-center rounded-lg text-sm font-bold',
                                'bg-amber-100 text-amber-700' => $i === 0,
                                'bg-gray-100 text-gray-600' => $i > 0,
                            ])>
                                @if ($i === 0)<x-icon name="trophy" class="size-4" />@else{{ $i + 1 }}@endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('statistics', ['exercise' => $record->exercise_id]) }}" class="block truncate text-sm font-medium text-gray-900 hover:text-brand-600">{{ $record->name }}</a>
                                <x-muscle-badge :group="$record->muscle_group" class="mt-0.5" />
                            </div>
                            <span class="tabular text-right text-sm font-bold text-gray-900">{{ Format::weight($record->best_weight) }} <span class="font-medium text-gray-500">kg</span></span>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-gray-500">Rekordy se objeví po prvních sériích.</li>
                    @endforelse
                </ul>
            </x-card>
        </div>
    </div>
</x-app-layout>
