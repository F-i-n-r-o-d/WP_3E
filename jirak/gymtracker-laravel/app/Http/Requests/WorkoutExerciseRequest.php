<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkoutExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        // přidání cviku do tréninku (store) i záměna cviku (update)
        $workout = $this->route('workout') ?? $this->route('workoutExercise')->workout;

        return $this->user()->can('update', $workout);
    }

    public function rules(): array
    {
        return [
            // jen cviky z vlastního seznamu
            'exercise_id' => [
                'required', 'integer',
                Rule::exists('exercises', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }
}
