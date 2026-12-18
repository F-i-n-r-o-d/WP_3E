<?php

namespace App\Support;

/**
 * Formátování čísel pro české UI (desetinná čárka, mezera jako oddělovač tisíců).
 */
class Format
{
    /** Váha v kg: 82.5 → "82,5", 100.0 → "100". */
    public static function weight(float|int|string|null $kg): string
    {
        $kg = (float) $kg;
        $decimals = fmod($kg, 1.0) === 0.0 ? 0 : (fmod($kg * 10, 1.0) === 0.0 ? 1 : 2);

        return number_format($kg, $decimals, ',', ' ');
    }

    /** Objem (kg) – celé číslo s oddělovačem tisíců: 12345.6 → "12 346". */
    public static function volume(float|int|string|null $kg): string
    {
        return number_format(round((float) $kg), 0, ',', ' ');
    }

    /** Velký objem zkráceně: 12345 → "12,3 t". */
    public static function tonnes(float|int|string|null $kg): string
    {
        $kg = (float) $kg;

        return $kg >= 1000
            ? number_format($kg / 1000, 1, ',', ' ').' t'
            : self::volume($kg).' kg';
    }
}
