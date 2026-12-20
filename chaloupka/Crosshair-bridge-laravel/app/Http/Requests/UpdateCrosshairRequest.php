<?php

namespace App\Http\Requests;

use App\Models\Crosshair;
use App\Policies\CrosshairPolicy;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Changes a saved crosshair. With only a name it renames the crosshair (the "My crosshairs" page),
 * with a game it also replaces the values (Save changes on the crosshair page).
 */
class UpdateCrosshairRequest extends StoreCrosshairRequest
{
    /**
     * Only the owner may change a crosshair, see {@see CrosshairPolicy}.
     */
    public function authorize(): bool
    {
        $crosshair = $this->route('crosshair');

        return $crosshair instanceof Crosshair && $this->user()->can('update', $crosshair);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if (! $this->has('game')) {
            return ['name' => ['required', 'string', 'max:60']];
        }

        return parent::rules();
    }

    /**
     * Whether the request replaces the crosshair's values, not only its name.
     */
    public function changesSettings(): bool
    {
        return $this->has('game');
    }
}
