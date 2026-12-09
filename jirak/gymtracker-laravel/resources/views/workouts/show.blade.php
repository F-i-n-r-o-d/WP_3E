@php
    use App\Enums\MuscleGroup;
    use App\Support\Format;

    $exerciseCount = $workout->workoutExercises->count();
@endphp

<x-app-layout>
    <x-slot name="title">{{ $workout->name }}</x-slot>

    <x-page-header :title="$workout->name" :back="route('workouts.index')">
        <x-slot name="actions">
            <x-button-link :href="route('workouts.edit', $workout)" variant="secondary" icon="pencil">Upravit</x-button-link>
            <form method="POST" action="{{ route('workouts.destroy', $workout) }}" onsubmit="return confirm('Opravdu smazat celý trénink včetně všech sérií?')">
                @csrf
                @method('DELETE')
                <x-secondary-button type="submit" icon="trash" class="text-red-600 hover:bg-red-50">Smazat</x-secondary-button>
            </form>
        </x-slot>
    </x-page-header>

    {{-- Souhrn tréninku --}}
    <div class="-mt-3 mb-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-gray-500">
        <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /> {{ ucfirst($workout->performed_on->translatedFormat('l j. F Y')) }}</span>
        <span class="inline-flex items-center gap-1.5"><x-icon name="list" class="size-4" /> {{ $exerciseCount }} {{ $exerciseCount === 1 ? 'cvik' : ($exerciseCount >= 2 && $exerciseCount <= 4 ? 'cviky' : 'cviků') }}</span>
        <span class="inline-flex items-center gap-1.5"><x-icon name="bolt" class="size-4" /> {{ $workout->setCount() }} sérií</span>
        <span class="inline-flex items-center gap-1.5 font-semibold text-gray-900"><x-icon name="scale" class="size-4 text-gray-500" /> {{ Format::volume($workout->volume()) }} kg objem</span>
    </div>

    @if ($workout->note)
        <div class="mb-6 rounded-2xl border-l-4 border-brand-400 bg-brand-50/60 px-4 py-3 text-sm italic text-gray-700">{{ $workout->note }}</div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-3">
        {{-- Cviky a série --}}
        <div class="min-w-0 space-y-4 lg:col-span-2">
            @forelse ($workout->workoutExercises as $we)
                @php
                    $record = $records[$we->exercise_id] ?? 0;
                    $isRecord = $we->sets->isNotEmpty() && $we->bestWeight() > 0 && $we->bestWeight() >= $record;
                    $last = $previous[$we->exercise_id] ?? collect();
                    $template = $we->sets->last() ?? $last->first();
                    $addBag = $errors->getBag('add_set_'.$we->id);
                @endphp

                <article id="exercise-{{ $we->id }}" x-data="{ changing: false }" class="card scroll-mt-24">
                    <header class="flex items-start gap-3 px-4 py-4 sm:px-5">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-gray-900 text-sm font-bold text-white">{{ $loop->iteration }}</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-semibold text-gray-900">{{ $we->exercise->name }}</h2>
                                <x-muscle-badge :group="$we->exercise->muscle_group" />
                                @if ($isRecord)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                        <x-icon name="trophy" class="size-3.5" /> Rekord
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                @if ($record > 0)
                                    Osobní rekord: <span class="font-semibold text-gray-700">{{ Format::weight($record) }} kg</span>
                                @endif
                                @if ($last->isNotEmpty())
                                    <span class="mx-1 text-gray-300">·</span>
                                    Minule ({{ \Illuminate\Support\Carbon::parse($last->first()->performed_on)->translatedFormat('j. n.') }}):
                                    <span class="tabular font-medium text-gray-700">{{ $last->map(fn ($s) => ($s->weight > 0 ? Format::weight($s->weight).'×' : '').$s->reps)->join(', ') }}</span>
                                @endif
                            </p>
                        </div>

                        {{-- Menu cviku --}}
                        <x-dropdown align="right" width="w-48">
                            <x-slot name="trigger">
                                <button type="button" class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700" aria-label="Možnosti cviku">
                                    <svg class="size-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 3a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM10 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM11.5 15.5a1.5 1.5 0 10-3 0 1.5 1.5 0 003 0z" /></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <button type="button" @click="changing = true" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><x-icon name="pencil" class="size-4 text-gray-400" /> Změnit cvik</button>
                                @unless ($loop->first)
                                    <form method="POST" action="{{ route('workout-exercises.move', [$we, 'up']) }}">
                                        @csrf @method('PATCH')
                                        <button class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><x-icon name="chevron-up" class="size-4 text-gray-400" /> Posunout výš</button>
                                    </form>
                                @endunless
                                @unless ($loop->last)
                                    <form method="POST" action="{{ route('workout-exercises.move', [$we, 'down']) }}">
                                        @csrf @method('PATCH')
                                        <button class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><x-icon name="chevron-down" class="size-4 text-gray-400" /> Posunout níž</button>
                                    </form>
                                @endunless
                                <form method="POST" action="{{ route('workout-exercises.destroy', $we) }}" onsubmit="return confirm(@js('Odebrat cvik „'.$we->exercise->name.'“ i s jeho sériemi?'))">
                                    @csrf @method('DELETE')
                                    <button class="flex w-full items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50"><x-icon name="trash" class="size-4" /> Odebrat z tréninku</button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </header>

                    {{-- Změna cviku (FP11) --}}
                    <form x-show="changing" x-cloak method="POST" action="{{ route('workout-exercises.update', $we) }}" class="flex gap-2 border-t border-gray-100 bg-brand-50/50 px-4 py-3 sm:px-5">
                        @csrf @method('PATCH')
                        <x-select name="exercise_id" class="min-w-0 flex-1 py-2 text-sm" aria-label="Nový cvik" required>
                            @foreach ($exerciseOptions as $group => $items)
                                <optgroup label="{{ MuscleGroup::from($group)->label() }}">
                                    @foreach ($items as $exercise)
                                        <option value="{{ $exercise->id }}" @selected($exercise->id === $we->exercise_id)>{{ $exercise->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </x-select>
                        <button class="rounded-lg bg-brand-500 p-2 text-white hover:bg-brand-600" aria-label="Uložit"><x-icon name="check" class="size-4" /></button>
                        <button type="button" @click="changing = false" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100" aria-label="Zrušit"><x-icon name="x" class="size-4" /></button>
                    </form>

                    {{-- Série --}}
                    @if ($we->sets->isNotEmpty())
                        <div class="border-t border-gray-100">
                            <div class="grid grid-cols-[2.5rem_1fr_1fr_1fr_4.5rem] items-center gap-2 bg-gray-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-gray-500 sm:px-5">
                                <span>Série</span><span>Váha</span><span>Opak.</span><span class="text-right">Objem</span><span></span>
                            </div>

                            @foreach ($we->sets as $set)
                                @php $setBag = $errors->getBag('set_'.$set->id); @endphp
                                <div x-data="{ editing: {{ $setBag->any() ? 'true' : 'false' }} }" class="border-t border-gray-100 first:border-0">
                                    {{-- zobrazení --}}
                                    <div x-show="!editing" class="tabular grid grid-cols-[2.5rem_1fr_1fr_1fr_4.5rem] items-center gap-2 px-4 py-2.5 text-sm sm:px-5">
                                        <span class="flex size-6 items-center justify-center rounded-md bg-gray-100 text-xs font-bold text-gray-600">{{ $loop->iteration }}</span>
                                        <span class="font-semibold text-gray-900">{{ $set->weight > 0 ? Format::weight($set->weight).' kg' : 'vlastní váha' }}</span>
                                        <span class="text-gray-700">{{ $set->reps }}×</span>
                                        <span class="text-right text-gray-500">{{ $set->weight > 0 ? Format::volume($set->volume()) : '—' }}</span>
                                        <span class="flex justify-end gap-0.5">
                                            <button type="button" @click="editing = true" class="rounded-md p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700" aria-label="Upravit sérii"><x-icon name="pencil" class="size-4" /></button>
                                            <form method="POST" action="{{ route('sets.destroy', $set) }}">
                                                @csrf @method('DELETE')
                                                <button class="rounded-md p-1.5 text-gray-400 transition hover:bg-red-50 hover:text-red-600" aria-label="Smazat sérii"><x-icon name="trash" class="size-4" /></button>
                                            </form>
                                        </span>
                                    </div>

                                    {{-- úprava --}}
                                    <form x-show="editing" x-cloak method="POST" action="{{ route('sets.update', $set) }}" class="bg-brand-50/50 px-4 py-2.5 sm:px-5">
                                        @csrf @method('PATCH')
                                        <div class="grid grid-cols-[2.5rem_1fr_1fr_auto] items-center gap-2">
                                            <span class="flex size-6 items-center justify-center rounded-md bg-brand-100 text-xs font-bold text-brand-700">{{ $loop->iteration }}</span>
                                            <x-text-input name="weight" type="text" inputmode="decimal" class="w-full py-1.5 text-sm" :value="$setBag->any() ? old('weight') : Format::weight($set->weight)" aria-label="Váha (kg)" />
                                            <x-text-input name="reps" type="number" inputmode="numeric" min="1" class="w-full py-1.5 text-sm" :value="$setBag->any() ? old('reps') : $set->reps" aria-label="Opakování" />
                                            <span class="flex gap-1">
                                                <button class="rounded-lg bg-brand-500 p-2 text-white hover:bg-brand-600" aria-label="Uložit"><x-icon name="check" class="size-4" /></button>
                                                <button type="button" @click="editing = false" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100" aria-label="Zrušit"><x-icon name="x" class="size-4" /></button>
                                            </span>
                                        </div>
                                        @if ($setBag->any())
                                            <p class="mt-1.5 text-xs text-red-600">{{ $setBag->first() }}</p>
                                        @endif
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Přidat sérii (předvyplněno podle poslední série / minulého tréninku) --}}
                    <form method="POST" action="{{ route('sets.store', $we) }}" class="rounded-b-2xl border-t border-dashed border-gray-200 bg-gray-50/60 px-4 py-3 sm:px-5">
                        @csrf
                        <div class="flex items-end gap-2">
                            <label class="flex-1">
                                <span class="text-xs font-medium text-gray-500">Váha (kg)</span>
                                <x-text-input name="weight" type="text" inputmode="decimal" class="mt-1 block w-full py-2 text-sm" placeholder="0"
                                    :value="$addBag->any() ? old('weight') : ($template ? Format::weight($template->weight) : '')" required />
                            </label>
                            <label class="flex-1">
                                <span class="text-xs font-medium text-gray-500">Opakování</span>
                                <x-text-input name="reps" type="number" inputmode="numeric" min="1" class="mt-1 block w-full py-2 text-sm" placeholder="10"
                                    :value="$addBag->any() ? old('reps') : $template?->reps" required />
                            </label>
                            <x-primary-button class="shrink-0 py-2" icon="plus"><span class="hidden sm:inline">Přidat sérii</span><span class="sm:hidden">Série</span></x-primary-button>
                        </div>
                        @if ($addBag->any())
                            <ul class="mt-2 space-y-0.5 text-xs text-red-600">
                                @foreach ($addBag->all() as $message)<li>{{ $message }}</li>@endforeach
                            </ul>
                        @endif
                    </form>
                </article>
            @empty
                <div class="card">
                    <x-empty-state title="Trénink je zatím prázdný" icon="dumbbell">
                        Vyber první cvik v panelu <span class="hidden lg:inline">vpravo</span><span class="lg:hidden">níže</span> a začni zapisovat série.
                    </x-empty-state>
                </div>
            @endforelse
        </div>

        {{-- Přidat cvik (FP9) --}}
        <aside class="min-w-0 lg:sticky lg:top-24">
            <x-card title="Přidat cvik" subtitle="Ze seznamu tvých cviků">
                <form method="POST" action="{{ route('workouts.exercises.store', $workout) }}" class="space-y-3">
                    @csrf
                    <x-select name="exercise_id" class="block w-full" required>
                        <option value="">Vyber cvik…</option>
                        @foreach ($exerciseOptions as $group => $items)
                            <optgroup label="{{ MuscleGroup::from($group)->label() }}">
                                @foreach ($items as $exercise)
                                    <option value="{{ $exercise->id }}">{{ $exercise->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('exercise_id')" />
                    <x-primary-button class="w-full" icon="plus">Přidat do tréninku</x-primary-button>
                </form>
                <p class="mt-4 text-xs text-gray-500">
                    Chybí ti cvik?
                    <a href="{{ route('exercises.create') }}" class="font-medium text-brand-600 hover:text-brand-500">Vytvoř nový</a>.
                </p>
            </x-card>
        </aside>
    </div>
</x-app-layout>
