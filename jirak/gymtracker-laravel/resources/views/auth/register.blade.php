<x-guest-layout>
    <h1 class="text-2xl font-bold tracking-tight text-gray-900">Založ si účet</h1>
    <p class="mt-1 text-sm text-gray-500">Dostaneš připravený seznam 25 cviků, který si můžeš upravit.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="mt-1.5 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="new-password" />
            </div>
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="mt-1.5 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="-mt-3 sm:col-span-2" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="-mt-3 sm:col-span-2" />
        </div>

        <x-primary-button class="w-full py-3">{{ __('Register') }}</x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        {{ __('Already registered?') }}
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-500">{{ __('Log in') }}</a>
    </p>
</x-guest-layout>
