<?php

namespace App\Crosshair\Games;

use App\Crosshair\CodeException;
use App\Crosshair\Game;
use App\Crosshair\Numbers;

/**
 * Valorant. Reads the primary crosshair (section P) of a profile code such as
 * `0;P;c;5;h;0;0l;4;0o;2;0a;1;0f;0;1b;0`. Keys missing from the code keep the game's default value.
 * The same as valorant-code.ts.
 */
class Valorant implements Game
{
    private const INT_KEYS = ['c', 'h', 't', 'd', 'z', '0b', '0t', '0l', '0g', '0v', '0o', '1b', '1t', '1l', '1g', '1v', '1o'];

    private const FLOAT_KEYS = ['o', 'a', '0a', '1a'];

    public function id(): string
    {
        return 'val';
    }

    /**
     * c = color index, u = own color, h = outlines, t/o = outline thickness/opacity, d = dot, z/a = dot size/opacity.
     * 0… are the inner lines and 1… the outer lines: b = shown, t = thickness, l = length, g = separate vertical length,
     * v = vertical length, o = offset from the center, a = opacity. scale = convert from 1080p to the target resolution.
     */
    public function defaults(): array
    {
        return [
            'c' => 0, 'u' => '#ffffff', 'h' => 1, 't' => 1, 'o' => 0.5, 'd' => 0, 'z' => 2, 'a' => 1,
            '0b' => 1, '0t' => 2, '0l' => 6, '0g' => 0, '0v' => 6, '0o' => 3, '0a' => 0.8,
            '1b' => 1, '1t' => 2, '1l' => 2, '1g' => 0, '1v' => 2, '1o' => 10, '1a' => 0.35,
            'scale' => 0,
        ];
    }

    /**
     * The limits of Valorant's own settings, which are also the limits of the sliders.
     */
    public function rules(): array
    {
        $toggle = ['required', 'integer', 'in:0,1'];
        $opacity = ['required', 'numeric', 'between:0,1'];

        $rules = [
            'c' => ['required', 'integer', 'between:0,8'],
            'u' => ['required', 'string', 'regex:/^#[0-9a-f]{6}$/i'],
            'h' => $toggle,
            't' => ['required', 'integer', 'between:1,6'],
            'o' => $opacity,
            'd' => $toggle,
            'z' => ['required', 'integer', 'between:1,6'],
            'a' => $opacity,
            'scale' => $toggle,
        ];
        foreach (['0', '1'] as $line) {
            $rules["{$line}b"] = $toggle;
            $rules["{$line}t"] = ['required', 'integer', 'between:0,10'];
            $rules["{$line}l"] = ['required', 'integer', 'between:0,20'];
            $rules["{$line}g"] = $toggle;
            $rules["{$line}v"] = ['required', 'integer', 'between:0,20'];
            $rules["{$line}o"] = ['required', 'integer', $line === '0' ? 'between:0,20' : 'between:0,40'];
            $rules["{$line}a"] = $opacity;
        }

        return $rules;
    }

    public function hasCode(): bool
    {
        return true;
    }

    public function parseCode(string $code): array
    {
        $code = trim($code);
        if (preg_match('/^\d+;/', $code) !== 1) {
            throw new CodeException('This does not look like a Valorant code. A code starts with a number and a semicolon, like 0;P;c;5;…');
        }

        $primary = $this->primarySection(array_map('trim', explode(';', $code)));
        $values = $this->defaults();

        foreach (self::INT_KEYS as $key) {
            $number = Numbers::leadingNumber($primary[$key] ?? '');
            if ($number !== null) {
                $values[$key] = Numbers::round($number);
            }
        }
        foreach (self::FLOAT_KEYS as $key) {
            $number = Numbers::leadingNumber($primary[$key] ?? '');
            if ($number !== null) {
                $values[$key] = $number;
            }
        }
        if (isset($primary['u']) && preg_match('/^[0-9a-f]{6}/i', $primary['u']) === 1) {
            $values['u'] = '#'.strtolower(substr($primary['u'], 0, 6));
        }
        if (! array_key_exists('0g', $primary)) {
            $values['0v'] = $values['0l'];
        }
        if (! array_key_exists('1g', $primary)) {
            $values['1v'] = $values['1l'];
        }
        $values['c'] = Numbers::clamp((int) $values['c'], 0, 8);

        return $values;
    }

    /**
     * Splits the code into sections (G = general, P = primary, A = aim down sights, S = sniper)
     * and returns the key-value pairs of section P.
     *
     * @param  list<string>  $tokens
     * @return array<string, string>
     */
    private function primarySection(array $tokens): array
    {
        $sections = ['G' => [], 'P' => [], 'A' => [], 'S' => []];
        $current = 'G';

        for ($i = 1; $i < count($tokens);) {
            $token = $tokens[$i];
            if (in_array($token, ['P', 'A', 'S'], true)) {
                $current = $token;
                $i++;

                continue;
            }
            if ($token === '') {
                $i++;

                continue;
            }
            $sections[$current][$token] = $tokens[$i + 1] ?? '';
            $i += 2;
        }

        return $sections['P'];
    }
}
