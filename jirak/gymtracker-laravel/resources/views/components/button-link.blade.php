@props(['variant' => 'primary', 'icon' => null])

@php
$variants = [
    'primary' => 'bg-brand-500 text-white shadow-sm shadow-brand-500/20 hover:bg-brand-600 focus-visible:outline-brand-500',
    'secondary' => 'bg-white text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:outline-gray-400',
    'ghost' => 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 focus-visible:outline-gray-400',
];
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 '.$variants[$variant]]) }}>
    @if ($icon)<x-icon :name="$icon" class="size-4" />@endif
    {{ $slot }}
</a>
