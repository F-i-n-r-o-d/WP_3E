<?php

namespace App\Crosshair;

use App\Crosshair\Games\Cs2;
use App\Crosshair\Games\Custom;
use App\Crosshair\Games\Overwatch;
use App\Crosshair\Games\Valorant;

/**
 * The list of games of the crosshair converter.
 */
class Games
{
    /**
     * @var list<class-string<Game>>
     */
    private const GAMES = [Cs2::class, Valorant::class, Overwatch::class, Custom::class];

    /**
     * @return array<string, Game> keyed by id
     */
    public static function all(): array
    {
        $games = [];
        foreach (self::GAMES as $class) {
            $game = new $class;
            $games[$game->id()] = $game;
        }

        return $games;
    }

    /**
     * @return list<string>
     */
    public static function ids(): array
    {
        return array_keys(self::all());
    }

    public static function find(string $id): ?Game
    {
        return self::all()[$id] ?? null;
    }
}
