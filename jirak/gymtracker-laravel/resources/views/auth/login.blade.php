<x-guest-layout>
    <h1 class="text-2xl font-bold tracking-tight text-gray-900">Vítej zpět</h1>
    <p class="mt-1 text-sm text-gray-500">Přihlas se a pokračuj v tréninku.</p>

    <x-auth-session-status class="mt-4 rounded-xl bg-emerald-50 px-4 py-3" :status="session('status')" />

    @if (app()->isLocal())
        <div class="mt-5 flex gap-3 rounded-xl bg-brand-50 px-4 py-3 text-sm text-brand-900 ring-1 ring-inset ring-brand-200">
            <x-icon name="info" class="mt-0.5 size-5 text-brand-500" />
            <p>Demo účet: <strong>demo@gymtracker.test</strong> / <strong>demo1234</strong></p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-brand-600 hover:text-brand-500" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-brand-500 shadow-sm focus:ring-brand-500" name="remember">
            <span class="text-sm text-gray-600">{{ __('Remember me') }}</span>
        </label>

        <x-primary-button class="w-full py-3">{{ __('Log in') }}</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Ještě nemáš účet?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-500">Zaregistruj se</a>
    </p>
</x-guest-layout>
