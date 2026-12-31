<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ChecksGpsAccuracy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDiscoveryRequest extends FormRequest
{
    use ChecksGpsAccuracy;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $needsGps = fn () => config('herbgo.require_nearby');

        return [
            'photo'     => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'comment'   => ['nullable', 'string', 'max:500'],
            'latitude'  => [Rule::requiredIf($needsGps), 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => [Rule::requiredIf($needsGps), 'nullable', 'numeric', 'between:-180,180'],
            'accuracy'  => [Rule::requiredIf($needsGps), 'nullable', 'numeric', 'min:0'],
        ];
    }
}
