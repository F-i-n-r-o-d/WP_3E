{{-- Formulář tréninku (create/edit) --}}
@php
    $presets = ['Push', 'Pull', 'Nohy', 'Horní polovina', 'Spodní polovina', 'Celé tělo'];
@endphp

<div class="space-y-6" x-data="{ name: @js(old('name', $workout->name)) }">
    <div>
        <x-input-label for="name" value="Název tréninku" />
        <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" x-model="name" required maxlength="100" placeholder="např. Push" autofocus />
        <div class="mt-2 flex flex-wrap gap-1.5">
            @foreach ($presets as $preset)
                <button type="button" @click="name = @js($preset)"
                        :class="name === @js($preset) ? 'bg-brand-500 text-white ring-brand-500' : 'bg-white text-gray-600 ring-gray-200 hover:ring-gray-300'"
                        class="rounded-full px-3 py-1 text-xs font-medium ring-1 ring-inset transition">
                    {{ $preset }}
                </button>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="performed_on" value="Datum" />
        <x-text-input id="performed_on" name="performed_on" type="date" class="mt-1.5 block w-full sm:w-56" :value="old('performed_on', $workout->performed_on?->toDateString())" required />
        <x-input-error :messages="$errors->get('performed_on')" class="mt-2" />
    </div>

    @isset($recent)
        @if ($recent->isNotEmpty())
            <div>
                <x-input-label for="copy_from" value="Převzít cviky z dřívějšího tréninku (nepovinné)" />
                <x-select id="copy_from" name="copy_from" class="mt-1.5 block w-full">
                    <option value="">— začít s prázdným tréninkem —</option>
                    @foreach ($recent as $item)
                        <option value="{{ $item->id }}" @selected(old('copy_from') == $item->id)>
                            {{ $item->name }} · {{ $item->performed_on->translatedFormat('j. F') }} ({{ $item->workout_exercises_count }} cviků)
                        </option>
                    @endforeach
                </x-select>
                <p class="mt-1.5 text-xs text-gray-500">Zkopírují se jen cviky, série zapíšeš nové.</p>
                <x-input-error :messages="$errors->get('copy_from')" class="mt-2" />
            </div>
        @endif
    @endisset

    <div>
        <x-input-label for="note" value="Poznámka (nepovinné)" />
        <x-textarea id="note" name="note" class="mt-1.5 block w-full" maxlength="2000" placeholder="Jak ses cítil, co zlepšit příště…">{{ old('note', $workout->note) }}</x-textarea>
        <x-input-error :messages="$errors->get('note')" class="mt-2" />
    </div>
</div>
