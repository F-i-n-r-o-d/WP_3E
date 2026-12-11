@props(['active' => false, 'icon' => null])

<a {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition '.($active ? 'bg-white/10 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white')]) }}>
    @if ($icon)<x-icon :name="$icon" class="size-[18px]" />@endif
    {{ $slot }}
</a>
