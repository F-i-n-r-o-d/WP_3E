{{-- Flash zprávy ze session ('success' / 'error'), samy zmizí. --}}
@foreach (['success' => ['check', 'bg-gray-900 text-white', 'text-emerald-400'], 'error' => ['warning', 'bg-red-600 text-white', 'text-white']] as $key => [$icon, $classes, $iconClasses])
    @if (session($key))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, {{ $key === 'error' ? 6000 : 3500 }})" x-show="show"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0 translate-y-2"
             class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-xl px-4 py-3 text-sm shadow-lg {{ $classes }}" role="status">
            <x-icon :name="$icon" class="mt-0.5 size-5 {{ $iconClasses }}" />
            <p class="flex-1">{{ session($key) }}</p>
            <button type="button" @click="show = false" class="opacity-70 hover:opacity-100" aria-label="Zavřít">
                <x-icon name="x" class="size-4" />
            </button>
        </div>
    @endif
@endforeach
