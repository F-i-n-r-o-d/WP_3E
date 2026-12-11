<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-gray-950 pt-[env(safe-area-inset-top)]">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <x-application-logo class="size-9" />
                    <span class="text-lg font-bold tracking-tight text-white">Gym<span class="text-brand-400">Tracker</span></span>
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">Přehled</x-nav-link>
                    <x-nav-link :href="route('workouts.index')" :active="request()->routeIs('workouts.*')" icon="calendar">Tréninky</x-nav-link>
                    <x-nav-link :href="route('exercises.index')" :active="request()->routeIs('exercises.*')" icon="list">Cviky</x-nav-link>
                    <x-nav-link :href="route('statistics')" :active="request()->routeIs('statistics')" icon="chart">Statistiky</x-nav-link>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('workouts.create') }}" class="hidden items-center gap-1.5 rounded-xl bg-brand-500 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-400 md:inline-flex">
                    <x-icon name="plus" class="size-4" /> Nový trénink
                </a>

                <x-dropdown align="right" width="w-60">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 rounded-full p-0.5 pe-2 text-sm font-medium text-gray-300 transition hover:bg-white/5 hover:text-white focus:outline-none" aria-label="Uživatelské menu">
                            <span class="flex size-8 items-center justify-center rounded-full bg-gradient-to-br from-gray-600 to-gray-800 text-xs font-bold uppercase text-white ring-1 ring-white/10">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span class="hidden max-w-32 truncate sm:block">{{ Auth::user()->name }}</span>
                            <x-icon name="chevron-down" class="hidden size-4 sm:block" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-gray-100 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                            <x-icon name="user" class="size-4 text-gray-400" /> Profil
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-start text-sm text-gray-700 transition hover:bg-gray-50">
                                <x-icon name="logout" class="size-4 text-gray-400" /> Odhlásit se
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
