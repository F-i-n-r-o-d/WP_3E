<?php

namespace App\Enums;

/**
 * FP5 – svalová partie cviku.
 *
 * Hodnoty se ukládají do DB (anglický klíč), popisky a barvy slouží pro UI.
 * Třídy Tailwindu jsou zde celé, aby je JIT kompilátor našel (tailwind.config.js → ./app/**).
 */
enum MuscleGroup: string
{
    case Chest = 'chest';
    case Back = 'back';
    case Shoulders = 'shoulders';
    case Biceps = 'biceps';
    case Triceps = 'triceps';
    case Legs = 'legs';
    case Glutes = 'glutes';
    case Core = 'core';

    public function label(): string
    {
        return match ($this) {
            self::Chest => 'Hrudník',
            self::Back => 'Záda',
            self::Shoulders => 'Ramena',
            self::Biceps => 'Biceps',
            self::Triceps => 'Triceps',
            self::Legs => 'Nohy',
            self::Glutes => 'Hýždě',
            self::Core => 'Břicho',
        };
    }

    /** Barva pro grafy (Chart.js). */
    public function color(): string
    {
        return match ($this) {
            self::Chest => '#f43f5e',
            self::Back => '#0ea5e9',
            self::Shoulders => '#f59e0b',
            self::Biceps => '#8b5cf6',
            self::Triceps => '#d946ef',
            self::Legs => '#10b981',
            self::Glutes => '#ec4899',
            self::Core => '#14b8a6',
        };
    }

    /** Třídy odznaku (badge) v UI. */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Chest => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            self::Back => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            self::Shoulders => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Biceps => 'bg-violet-50 text-violet-700 ring-violet-600/20',
            self::Triceps => 'bg-fuchsia-50 text-fuchsia-700 ring-fuchsia-600/20',
            self::Legs => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::Glutes => 'bg-pink-50 text-pink-700 ring-pink-600/20',
            self::Core => 'bg-teal-50 text-teal-700 ring-teal-600/20',
        };
    }

    /** @return array<string, string> hodnota => popisek */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
