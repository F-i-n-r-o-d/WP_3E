@php
    use App\Support\Format;

    $avgVolume = $summary['workouts'] ? $summary['volume'] / $summary['workouts'] : 0;
    $muscleTotal = $muscles->sum('sets');

    $first = $progress->first();
    $lastP = $progress->last();
    $usesWeight = $progress->max('best_weight') > 0;

    // dlaždice nad grafem: [popisek, hodnota, zvýraznit zeleně?]
    $tiles = [];
    if ($first) {
        $gain = $usesWeight ? $lastP['best_weight'] - $first['best_weight'] : $lastP['best_reps'] - $first['best_reps'];
        $tiles = [
            ['Tréninků', $progress->count(), false],
            $usesWeight
                ? ['Nejlepší váha', Format::weight($progress->max('best_weight')).' kg', false]
                : ['Nejvíc opakování', $progress->max('best_reps'), false],
            $usesWeight
                ? ['Odhad 1RM', Format::weight(round($progress->max('best_1rm') * 2) / 2).' kg', false]
                : ['Naposledy', $lastP['best_reps'].' opak.', false],
            ['Zlepšení', ($gain > 0 ? '+' : '').($usesWeight ? Format::weight($gain).' kg' : $gain.' opak.'), $gain > 0],
        ];
    }
@endphp

<x-app-layout>
    <x-slot name="title">Statistiky</x-slot>

    <x-page-header title="Statistiky" subtitle="Jak se tvůj trénink vyvíjí v čase." />

    {{-- FP13, FP14 --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat label="Tréninků celkem" :value="$summary['workouts']" icon="dumbbell" :hint="$summary['this_month'].' tento měsíc · '.$summary['this_week'].' tento týden'" />
        <x-stat label="Celkový objem" :value="Format::tonnes($summary['volume'])" icon="scale" accent="emerald" :hint="Format::tonnes($summary['volume_month']).' tento měsíc'" />
        <x-stat label="Průměr na trénink" :value="Format::volume($avgVolume).' kg'" icon="bolt" accent="sky" hint="objem jednoho tréninku" />
        <x-stat label="Sérií celkem" :value="number_format($summary['sets'], 0, ',', ' ')" icon="fire" accent="violet" :hint="$summary['workouts'] ? 'Ø '.number_format($summary['sets'] / $summary['workouts'], 1, ',', ' ').' na trénink' : null" />
    </div>

    {{-- FP16 – vývoj u cviku --}}
    <x-card class="mt-6" title="Vývoj výkonu" subtitle="Nejlepší série a odhad 1RM v jednotlivých trénincích">
        <x-slot name="actions">
            @if ($trackable->isNotEmpty())
                <form method="GET" action="{{ route('statistics') }}" class="flex items-center gap-2">
                    <input type="hidden" name="days" value="{{ $days }}">
                    <x-select name="exercise" class="py-2 text-sm" onchange="this.form.submit()" aria-label="Cvik">
                        @foreach ($trackable as $exercise)
                            <option value="{{ $exercise->id }}" @selected($selected?->is($exercise))>{{ $exercise->name }}</option>
                        @endforeach
                    </x-select>
                    <noscript><x-primary-button class="py-2">Zobrazit</x-primary-button></noscript>
                </form>
            @endif
        </x-slot>

        @if ($progress->isEmpty())
            <x-empty-state title="Zatím žádná data" icon="chart">Zapiš pár sérií a uvidíš tu svůj progres.</x-empty-state>
        @else
            <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($tiles as [$label, $value, $positive])
                    <div class="rounded-xl bg-gray-50 px-4 py-3">
                        <p class="text-xs font-medium text-gray-500">{{ $label }}</p>
                        <p @class(['tabular mt-0.5 text-lg font-bold', 'text-emerald-600' => $positive, 'text-gray-900' => ! $positive])>{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <x-chart class="h-72" :config="[
                'type' => 'line',
                'unit' => $usesWeight ? 'kg' : 'opak.',
                'beginAtZero' => false,
                'data' => [
                    'labels' => $progress->pluck('label'),
                    'datasets' => $usesWeight ? [
                        [
                            'label' => 'Nejlepší váha',
                            'data' => $progress->pluck('best_weight'),
                            'borderColor' => '#f97316',
                            'backgroundColor' => 'rgba(249, 115, 22, 0.12)',
                            'fill' => true,
                            'tension' => 0.35,
                            'pointRadius' => 3,
                            'pointBackgroundColor' => '#f97316',
                        ],
                        [
                            'label' => 'Odhad 1RM',
                            'data' => $progress->pluck('best_1rm'),
                            'borderColor' => '#18181b',
                            'borderDash' => [5, 5],
                            'borderWidth' => 1.5,
                            'tension' => 0.35,
                            'pointRadius' => 0,
                        ],
                    ] : [
                        [
                            'label' => 'Nejvíc opakování v sérii',
                            'data' => $progress->pluck('best_reps'),
                            'borderColor' => '#f97316',
                            'backgroundColor' => 'rgba(249, 115, 22, 0.12)',
                            'fill' => true,
                            'tension' => 0.35,
                            'pointRadius' => 3,
                            'pointBackgroundColor' => '#f97316',
                        ],
                    ],
                ],
            ]" />
            <p class="mt-3 text-xs text-gray-400">1RM = odhad maximální váhy na jedno opakování podle Epleyho vzorce (váha × (1 + opakování / 30)).</p>
        @endif
    </x-card>

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-5">
        {{-- FP14 – týdenní objem --}}
        <x-card title="Týdenní objem" subtitle="Posledních 12 týdnů" class="min-w-0 lg:col-span-3">
            <x-chart class="h-64" :config="[
                'type' => 'bar',
                'data' => [
                    'labels' => $weekly->pluck('label'),
                    'datasets' => [[
                        'label' => 'Objem',
                        'unit' => 'kg',
                        'data' => $weekly->pluck('volume'),
                        'backgroundColor' => '#f97316',
                        'hoverBackgroundColor' => '#ea580c',
                        'borderRadius' => 6,
                        'maxBarThickness' => 32,
                    ]],
                ],
            ]" />
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach ($weekly as $week)
                    <span title="Týden od {{ $week['label'] }}: {{ $week['workouts'] }} tréninků"
                          @class([
                              'tabular flex size-7 items-center justify-center rounded-md text-xs font-semibold',
                              'bg-gray-100 text-gray-400' => $week['workouts'] === 0,
                              'bg-brand-100 text-brand-700' => $week['workouts'] > 0 && $week['workouts'] < 3,
                              'bg-brand-500 text-white' => $week['workouts'] >= 3,
                          ])>{{ $week['workouts'] }}</span>
                @endforeach
                <span class="ms-1 self-center text-xs text-gray-500">tréninků za týden</span>
            </div>
        </x-card>

        {{-- FP16 – rozložení podle partií --}}
        <x-card title="Svalové partie" :subtitle="'Podle počtu sérií · '.($days === 365 ? 'poslední rok' : 'posledních '.$days.' dní')" class="min-w-0 lg:col-span-2">
            <x-slot name="actions">
                <div class="flex rounded-lg bg-gray-100 p-0.5 text-xs font-medium">
                    @foreach ([7 => '7 d', 30 => '30 d', 90 => '90 d', 365 => 'rok'] as $value => $label)
                        <a href="{{ route('statistics', array_filter(['days' => $value, 'exercise' => $selected?->id])) }}"
                           @class(['rounded-md px-2 py-1 transition', 'bg-white text-gray-900 shadow-sm' => $days === $value, 'text-gray-500 hover:text-gray-900' => $days !== $value])>{{ $label }}</a>
                    @endforeach
                </div>
            </x-slot>

            @if ($muscles->isEmpty())
                <x-empty-state title="Žádné série" icon="chart">V tomto období nejsou zapsané žádné série.</x-empty-state>
            @else
                <x-chart class="h-52" :config="[
                    'type' => 'doughnut',
                    'unit' => 'sérií',
                    'options' => ['plugins' => ['legend' => ['display' => false]]],
                    'data' => [
                        'labels' => $muscles->map(fn ($m) => $m['group']->label()),
                        'datasets' => [[
                            'label' => 'Série',
                            'data' => $muscles->pluck('sets'),
                            'backgroundColor' => $muscles->map(fn ($m) => $m['group']->color()),
                            'borderWidth' => 2,
                            'borderColor' => '#ffffff',
                        ]],
                    ],
                ]" />
                <ul class="mt-5 space-y-2">
                    @foreach ($muscles as $m)
                        <li class="flex items-center gap-3 text-sm">
                            <span class="size-2.5 shrink-0 rounded-full" style="background: {{ $m['group']->color() }}"></span>
                            <span class="w-20 text-gray-700">{{ $m['group']->label() }}</span>
                            <span class="h-1.5 flex-1 overflow-hidden rounded-full bg-gray-100">
                                <span class="block h-full rounded-full" style="width: {{ round($m['sets'] / $muscleTotal * 100) }}%; background: {{ $m['group']->color() }}"></span>
                            </span>
                            <span class="tabular w-16 text-right text-gray-500">{{ $m['sets'] }} <span class="text-xs">({{ round($m['sets'] / $muscleTotal * 100) }} %)</span></span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>

    {{-- FP15 – osobní rekordy --}}
    <x-card class="mt-6" title="Osobní rekordy" subtitle="Maximální váha u každého cviku" :padding="false">
        @if ($records->isEmpty())
            <x-empty-state title="Zatím žádné rekordy" icon="trophy">Rekordy se počítají ze sérií se zátěží.</x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[36rem] text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-5 py-2.5">Cvik</th>
                            <th class="px-3 py-2.5 text-right">Max. váha</th>
                            <th class="px-3 py-2.5 text-right">Odhad 1RM</th>
                            <th class="px-3 py-2.5 text-right">Tréninků</th>
                            <th class="px-5 py-2.5 text-right">Naposledy</th>
                        </tr>
                    </thead>
                    <tbody class="tabular divide-y divide-gray-100">
                        @foreach ($records as $record)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-5 py-3">
                                    <a href="{{ route('statistics', ['exercise' => $record->exercise_id, 'days' => $days]) }}" class="font-medium text-gray-900 hover:text-brand-600">{{ $record->name }}</a>
                                    <x-muscle-badge :group="$record->muscle_group" class="ms-2" />
                                </td>
                                <td class="px-3 py-3 text-right font-bold text-gray-900">{{ Format::weight($record->best_weight) }} kg</td>
                                <td class="px-3 py-3 text-right text-gray-600">{{ Format::weight(round($record->best_1rm * 2) / 2) }} kg</td>
                                <td class="px-3 py-3 text-right text-gray-600">{{ $record->sessions }}</td>
                                <td class="px-5 py-3 text-right text-gray-500">{{ \Illuminate\Support\Carbon::parse($record->last_on)->translatedFormat('j. n. Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-app-layout>
