<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ChecksGpsAccuracy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlantSpotRequest extends FormRequest
{
    use ChecksGpsAccuracy;

    public function authorize(): bool
    {
        return true; // routa je chráněná middlewarem "auth"
    }

    public function rules(): array
    {
        return [
            'gbif_key'        => ['required', 'integer', 'min:1'],
            'scientific_name' => ['required', 'string', 'max:255'],
            'common_name'     => ['nullable', 'string', 'max:255'],
            'family'          => ['nullable', 'string', 'max:255'],
            'genus'           => ['nullable', 'string', 'max:255'],
            'latitude'        => ['required', 'numeric', 'between:-90,90'],
            'longitude'       => ['required', 'numeric', 'between:-180,180'],
            'accuracy'        => [Rule::requiredIf(fn () => config('herbgo.require_nearby')), 'nullable', 'numeric', 'min:0'],
            'photo'           => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ];
    }
}
