@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-herb-500 focus:ring-herb-500 rounded-lg ']) }}>
