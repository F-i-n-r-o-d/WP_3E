@props(['icon' => 'dumbbell', 'title'])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center px-6 py-12 text-center']) }}>
    <span class="flex size-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500">
        <x-icon :name="$icon" class="size-7" />
    </span>
    <h3 class="mt-4 font-semibold text-gray-900">{{ $title }}</h3>
    <div class="mt-1 max-w-sm text-sm text-gray-500">{{ $slot }}</div>
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
