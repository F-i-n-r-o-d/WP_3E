<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkoutSetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // chyby se zobrazí jen u formuláře daného cviku / série
        $this->errorBag = $this->route('set')
            ? 'set_'.$this->route('set')->id
            : 'add_set_'.$this->route('workoutExercise')->id;
    }

    /** Po chybě zpět ke správnému cviku na stránce. */
    protected function getRedirectUrl(): string
    {
        $workoutExercise = $this->route('workoutExercise') ?? $this->route('set')->workoutExercise;

        return route('workouts.show', $workoutExercise->workout_id).'#exercise-'.$workoutExercise->id;
    }

    public function rules(): array
    {
        return [
            'weight' => ['required', 'numeric', 'min:0', 'max:1000'],
            'reps' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }
}
