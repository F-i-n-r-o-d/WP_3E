<?php

namespace App\Crosshair\Games;

use App\Crosshair\CodeException;
use App\Crosshair\Game;

/**
 * Overwatch 2. It has no share code: the user copies the values from the game's settings by hand.
 */
class Overwatch implements Game
{
    public function id(): string
    {
        return 'ow';
    }

    public function defaults(): array
    {
        return [
            'type' => 'cross',
            'color' => '#00ff99',
            'thickness' => 2,
            'length' => 6,
            'gap' => 4,
            'opacity' => 100,
            'outline' => 50,
            'dotSize' => 0,
            'dotOpacity' => 100,
            'scale' => 1,
        ];
    }

    /**
     * The limits of Overwatch's own settings, which are also the limits of the sliders.
     */
    public function rules(): array
    {
        $percent = ['required', 'integer', 'between:0,100'];

        return [
            'type' => ['required', 'string', 'in:cross,circle,both,dot'],
            'color' => ['required', 'string', 'regex:/^#[0-9a-f]{6}$/i'],
            'thickness' => ['required', 'integer', 'between:1,15'],
            'length' => $percent,
            'gap' => $percent,
            'opacity' => $percent,
            'outline' => $percent,
            'dotSize' => ['required', 'integer', 'between:0,30'],
            'dotOpacity' => $percent,
            'scale' => ['required', 'integer', 'in:0,1'],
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
