<?php

namespace App\Http\Requests;

use App\Models\SensitivitySetup;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A sensitivity setup from the sensitivity page: its name, the game, the sensitivity and the mouse DPI.
 * The limits are the same as the page's fields (SENS_LIMITS in lib/sensitivity/state.ts).
 */
class StoreSensitivitySetupRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'source_game' => ['required', 'string', Rule::in(SensitivitySetup::GAMES)],
            'sens' => ['required', 'numeric', 'between:0.001,1000'],
            'dpi' => ['required', 'integer', 'between:50,32000'],
            'target_dpi' => ['nullable', 'integer', 'between:50,32000'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('setup name'),
            'source_game' => __('game'),
            'sens' => __('sensitivity'),
            'dpi' => __('mouse DPI'),
            'target_dpi' => __('new DPI'),
        ];
    }
}
