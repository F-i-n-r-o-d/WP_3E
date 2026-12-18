<?php

namespace App\Crosshair;

/**
 * Number helpers that round exactly like the TypeScript version, so both sides read a code the same way.
 */
class Numbers
{
    /**
     * Rounds like JavaScript's Math.round: halves go up, so -2.5 becomes -2 (PHP's round() gives -3).
     */
    public static function round(float $value): int
    {
        return (int) floor($value + 0.5);
    }

    /**
     * Rounds halves to the even neighbour, like CS2 does when it converts old codes.
     */
    public static function roundHalfEven(float $value): int
    {
        $floor = floor($value);
        if (abs($value - $floor - 0.5) < 1e-9) {
            return (int) ($floor % 2 === 0 ? $floor : $floor + 1);
        }

        return self::round($value);
    }

    public static function clamp(int $value, int $min, int $max): int
    {
        return min($max, max($min, $value));
    }

    public static function hex(int $red, int $green, int $blue): string
    {
        return sprintf('#%02x%02x%02x', $red, $green, $blue);
    }

    /**
     * Reads the number at the start of a text, like JavaScript's parseFloat: "4px" is 4, "abc" is null.
     */
    public static function leadingNumber(string $text): ?float
    {
        if (preg_match('/^\s*[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?/', $text, $match) !== 1) {
            return null;
        }

        return (float) $match[0];
    }
}
