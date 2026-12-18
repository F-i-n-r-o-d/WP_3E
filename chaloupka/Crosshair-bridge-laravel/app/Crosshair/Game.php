<?php

namespace App\Crosshair;

/**
 * One game of the crosshair converter. Each game is its own class, so adding a game
 * means adding a class and listing it in {@see Games}, without touching the other games.
 *
 * The same games exist in TypeScript (resources/js/lib/crosshair/games) for the live preview.
 * The PHP side checks what users save.
 */
interface Game
{
    /**
     * The id used in the database and in the browser: cs2, val, ow or custom.
     */
    public function id(): string;

    /**
     * The values a new crosshair of this game starts with.
     *
     * @return array<string, int|float|string>
     */
    public function defaults(): array;

    /**
     * Laravel validation rules for each value, keyed like {@see defaults()}.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array;

    /**
     * Whether the game has a share code that {@see parseCode()} can read.
     */
    public function hasCode(): bool;

    /**
     * Reads a share code into the game's values.
     *
     * @return array<string, int|float|string>
     *
     * @throws CodeException when the text is not a valid code of this game
     */
    public function parseCode(string $code): array;
}
