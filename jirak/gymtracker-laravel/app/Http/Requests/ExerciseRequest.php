<?php

namespace App\Http\Requests;

use App\Enums\MuscleGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExerciseRequest extends FormRequest
{
    /** Autorizace úprav řeší ExercisePolicy v controlleru. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('exercises')
                    ->where('user_id', $this->user()->id)
                    ->ignore($this->route('exercise')),
            ],
            'muscle_group' => ['required', Rule::enum(MuscleGroup::class)],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Cvik s tímto názvem už ve svém seznamu máte.',
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'název'];
    }
}
