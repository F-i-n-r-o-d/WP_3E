<?php

namespace App\Crosshair\Games;

use App\Crosshair\CodeException;
use App\Crosshair\Game;

/**
 * The custom crosshair editor: every value is in pixels of the target resolution. It has no share code.
 */
class Custom implements Game
{
    /**
     * The largest size in pixels. The editor is filled from any other game at up to 4K,
     * so its values can be larger than its sliders allow.
     */
    private const MAX_PIXELS = 2000;

    public function id(): string
    {
        return 'custom';
    }

    public function defaults(): array
    {
        return [
            'color' => '#ffffff',
            'alpha' => 100,
            'thickness' => 2,
            'length' => 5,
            'gap' => 2,
            'tStyle' => 0,
            'dot' => 0,
            'dotSize' => 2,
            'dotAlpha' => 100,
            'outlineMode' => 1,
            'outlineWidth' => 1,
            'outlineColor' => '#000000',
            'outlineAlpha' => 60,
            'outer' => 0,
            'oThickness' => 2,
            'oLength' => 3,
            'oGap' => 10,
            'oAlpha' => 50,
            'circle' => 0,
            'cRadius' => 14,
            'cThickness' => 1,
        ];
    }

    public function rules(): array
    {
        $color = ['required', 'string', 'regex:/^#[0-9a-f]{6}$/i'];
        $percent = ['required', 'integer', 'between:0,100'];
        $pixels = ['required', 'integer', 'between:0,'.self::MAX_PIXELS];
        $toggle = ['required', 'integer', 'in:0,1'];

        return [
            'color' => $color,
            'alpha' => $percent,
            'thickness' => $pixels,
            'length' => $pixels,
            'gap' => ['required', 'integer', 'between:-'.self::MAX_PIXELS.','.self::MAX_PIXELS],
            'tStyle' => $toggle,
            'dot' => $toggle,
            'dotSize' => $pixels,
            'dotAlpha' => $percent,
            'outlineMode' => ['required', 'integer', 'in:0,1,2'],
            'outlineWidth' => $pixels,
            'outlineColor' => $color,
            'outlineAlpha' => $percent,
            'outer' => $toggle,
            'oThickness' => $pixels,
            'oLength' => $pixels,
            'oGap' => $pixels,
            'oAlpha' => $percent,
            'circle' => $toggle,
            'cRadius' => $pixels,
            'cThickness' => $pixels,
        ];
    }

    public function hasCode(): bool
    {
        return false;
    }

    public function parseCode(string $code): array
    {
        throw new CodeException('This game has no share code.');
    }
}
