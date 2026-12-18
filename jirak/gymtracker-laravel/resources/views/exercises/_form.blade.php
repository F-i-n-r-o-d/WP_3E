{{-- Formulář cviku (create/edit) – svalová partie jako dlaždice --}}
@php use App\Enums\MuscleGroup; @endphp

<div class="space-y-6">
    <div>
        <x-input-label for="name" value="Název cviku" />
        <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $exercise->name)" required maxlength="100" autofocus placeholder="např. Bench press" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <fieldset>
        <legend class="text-sm font-medium text-gray-700">Svalová partie</legend>
        <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-4">
            @foreach (MuscleGroup::cases() as $group)
                <label class="relative cursor-pointer">
                    <input type="radio" name="muscle_group" value="{{ $group->value }}" class="peer sr-only" required
                        @checked(old('muscle_group', $exercise->muscle_group?->value) === $group->value)>
                    <span class="flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm font-medium text-gray-700 transition hover:border-gray-300 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-800 peer-checked:ring-1 peer-checked:ring-brand-500 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500">
                        <span class="size-2.5 rounded-full" style="background: {{ $group->color() }}"></span>
                        {{ $group->label() }}
                    </span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('muscle_group')" class="mt-2" />
    </fieldset>

    <div>
        <x-input-label for="description" value="Popis / technika (nepovinné)" />
        <x-textarea id="description" name="description" class="mt-1.5 block w-full" maxlength="1000" placeholder="Krátký popis provedení…">{{ old('description', $exercise->description) }}</x-textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>
</div>
