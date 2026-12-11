@props(['active' => false, 'icon'])

{{-- Položka spodní mobilní lišty (NFP4) --}}
<a {{ $attributes->merge(['class' => 'flex flex-1 flex-col items-center gap-1 py-2 text-[11px] font-medium transition '.($active ? 'text-brand-600' : 'text-gray-500 hover:text-gray-900')]) }}>
    <x-icon :name="$icon" class="size-6" />
    {{ $slot }}
</a>
