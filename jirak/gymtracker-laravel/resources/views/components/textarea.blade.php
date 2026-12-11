<textarea {{ $attributes->merge(['rows' => 3, 'class' => 'rounded-xl border-gray-300 shadow-sm placeholder:text-gray-400 focus:border-brand-500 focus:ring-brand-500']) }}>{{ $slot }}</textarea>
