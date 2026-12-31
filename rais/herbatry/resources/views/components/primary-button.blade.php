<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2.5 bg-herb-600 border border-transparent rounded-lg font-semibold text-sm text-white  hover:bg-herb-700 focus:bg-herb-700 active:bg-herb-800 focus:outline-none focus:ring-2 focus:ring-herb-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
