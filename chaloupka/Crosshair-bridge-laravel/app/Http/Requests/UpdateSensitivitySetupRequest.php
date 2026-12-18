<?php

namespace App\Http\Requests;

use App\Models\SensitivitySetup;
use App\Policies\SensitivitySetupPolicy;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Changes a saved sensitivity setup. With only a name it renames the setup (the "Moje citlivosti" page),
 * with a game it also replaces the values (Save changes on the sensitivity page).
 */
class UpdateSensitivitySetupRequest extends StoreSensitivitySetupRequest
{
    /**
     * Only the owner may change a setup, see {@see SensitivitySetupPolicy}.
     */
    public function authorize(): bool
    {
        $setup = $this->route('setup');

        return $setup instanceof SensitivitySetup && $this->user()->can('update', $setup);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if (! $this->changesValues()) {
            return ['name' => ['required', 'string', 'max:60']];
        }

        return parent::rules();
    }

    /**
     * Whether the request replaces the setup's values, not only its name.
     */
    public function changesValues(): bool
    {
        return $this->has('source_game');
    }
}
