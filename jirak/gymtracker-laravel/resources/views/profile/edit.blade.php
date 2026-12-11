@php
    $bmi = ($user->body_weight && $user->height) ? $user->body_weight / (($user->height / 100) ** 2) : null;
    $workoutCount = $user->workouts()->count();
@endphp

<x-app-layout>
    <x-slot name="title">Profil</x-slot>

    <x-page-header title="Profil" subtitle="Správa účtu, tělesných údajů a zabezpečení." />

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Souhrn profilu --}}
        <aside class="lg:col-span-1">
            <div class="card overflow-hidden">
                <div class="h-20 bg-gradient-to-r from-gray-900 via-gray-800 to-brand-700"></div>
                <div class="-mt-10 px-5 pb-5">
                    <span class="flex size-20 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 text-3xl font-bold uppercase text-white ring-4 ring-white">
                        {{ mb_substr($user->name, 0, 1) }}
                    </span>
                    <h2 class="mt-3 text-lg font-semibold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>

                    <dl class="mt-5 grid grid-cols-2 gap-3 text-center">
                        @foreach ([
                            ['Hmotnost', $user->body_weight ? \App\Support\Format::weight($user->body_weight).' kg' : '—'],
                            ['Výška', $user->height ? $user->height.' cm' : '—'],
                            ['BMI', $bmi ? number_format($bmi, 1, ',', ' ') : '—'],
                            ['Tréninků', $workoutCount],
                        ] as [$label, $value])
                            <div class="rounded-xl bg-gray-50 px-3 py-2.5">
                                <dt class="text-xs font-medium text-gray-500">{{ $label }}</dt>
                                <dd class="tabular mt-0.5 font-semibold text-gray-900">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <p class="mt-4 flex items-center gap-1.5 text-xs text-gray-500">
                        <x-icon name="calendar" class="size-4" />
                        Členem od {{ $user->created_at->translatedFormat('j. F Y') }}
                    </p>
                </div>
            </div>
        </aside>

        <div class="min-w-0 space-y-6 lg:col-span-2">
            <div class="card p-5 sm:p-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="card p-5 sm:p-6">
                @include('profile.partials.update-password-form')
            </div>

            <div class="card p-5 ring-red-200 sm:p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
