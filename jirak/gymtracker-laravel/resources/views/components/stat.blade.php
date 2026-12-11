@props(['label', 'value', 'hint' => null, 'icon' => 'bolt', 'accent' => 'brand'])

@php
$accents = [
    'brand' => 'bg-brand-50 text-brand-600',
    'sky' => 'bg-sky-50 text-sky-600',
    'emerald' => 'bg-emerald-50 text-emerald-600',
    'violet' => 'bg-violet-50 text-violet-600',
];
@endphp

{{-- Na mobilu ikona nad textem (úzké dlaždice 2×2), od sm vedle sebe --}}
<div {{ $attributes->merge(['class' => 'card flex min-w-0 flex-col gap-3 p-4 sm:flex-row sm:items-start sm:gap-4 sm:p-5']) }}>
    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl sm:size-11 {{ $accents[$accent] ?? $accents['brand'] }}">
        <x-icon :name="$icon" class="size-5 sm:size-6" />
    </span>
    <div class="min-w-0">
        <p class="truncate text-sm font-medium text-gray-500">{{ $label }}</p>
        <p class="tabular mt-0.5 truncate text-2xl font-bold tracking-tight text-gray-900">{{ $value }}</p>
        @if ($hint)
            <p class="mt-0.5 line-clamp-2 text-xs text-gray-500">{{ $hint }}</p>
        @endif
    </div>
</div>
