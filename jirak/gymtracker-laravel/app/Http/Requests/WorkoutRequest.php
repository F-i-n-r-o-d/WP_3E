<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'performed_on' => ['required', 'date', 'before_or_equal:'.now()->addYear()->toDateString()],
            'note' => ['nullable', 'string', 'max:2000'],
            // volitelně: převzít cviky z dřívějšího tréninku (jen při vytváření)
            'copy_from' => [
                'nullable', 'integer',
                Rule::exists('workouts', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'název'];
    }
}
