<select {{ $attributes->merge(['class' => 'rounded-xl border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500']) }}>
    {{ $slot }}
</select>
