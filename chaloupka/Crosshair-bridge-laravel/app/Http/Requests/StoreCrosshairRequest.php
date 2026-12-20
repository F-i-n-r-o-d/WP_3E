<?php

namespace App\Http\Requests;

use App\Crosshair\Game;
use App\Crosshair\Games;
use App\Rules\ShareCode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use LogicException;

/**
 * A crosshair from the crosshair page: its name, game, the game's values and the share code it was loaded from.
 * The values are checked with the rules of the chosen game class.
 */
class StoreCrosshairRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:60'],
            'game' => ['required', 'string', Rule::in(Games::ids())],
            'settings' => ['required', 'array'],
            'code' => ['nullable', 'string', 'max:500'],
        ];

        $game = $this->game();
        if ($game === null) {
            return $rules;
        }

        foreach ($game->rules() as $key => $keyRules) {
            $rules["settings.{$key}"] = $keyRules;
        }
        $rules['code'][] = $game->hasCode() ? new ShareCode($game) : 'prohibited';

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('crosshair name'),
            'code' => __('share code'),
            'settings.*' => __('crosshair value'),
        ];
    }

    /**
     * The game the crosshair is for, or null if the request names none or an unknown one.
     */
    public function game(): ?Game
    {
        return Games::find((string) $this->input('game'));
    }

    /**
     * The game after validation, when the request is known to name one of the games.
     */
    public function validatedGame(): Game
    {
        return Games::find((string) $this->validated('game'))
            ?? throw new LogicException('The game is validated before it is used.');
    }

    /**
     * The validated values, only the game's own keys, as numbers or texts like the game's defaults.
     *
     * @return array<string, int|float|string>
     */
    public function settings(Game $game): array
    {
        $settings = [];
        foreach ($game->defaults() as $key => $default) {
            $value = $this->validated('settings.'.$key);
            $settings[$key] = is_string($default) ? (string) $value : $value + 0;
        }

        return $settings;
    }

    /**
     * The validated share code, or null when there is none.
     */
    public function code(): ?string
    {
        $code = trim((string) $this->validated('code'));

        return $code === '' ? null : $code;
    }
}
