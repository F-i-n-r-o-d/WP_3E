<?php

namespace App\Rules;

use App\Crosshair\CodeException;
use App\Crosshair\Game;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * The value must be a share code the game can read (NFR-05: codes are checked on the server too).
 */
class ShareCode implements ValidationRule
{
    public function __construct(private Game $game) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $this->game->parseCode((string) $value);
        } catch (CodeException $e) {
            $fail(__($e->getMessage(), $e->replace));
        }
    }
}
