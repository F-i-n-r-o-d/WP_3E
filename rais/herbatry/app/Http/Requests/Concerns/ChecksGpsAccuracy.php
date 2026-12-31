<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Contracts\Validation\Validator;

trait ChecksGpsAccuracy
{
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $max = config('herbgo.max_accuracy_m');

            if (config('herbgo.require_nearby')
                && $this->filled('accuracy')
                && (float) $this->input('accuracy') > $max) {
                $v->errors()->add(
                    'accuracy',
                    'Signál GPS je příliš slabý (±'.round((float) $this->input('accuracy')).' m). '
                    .'Je potřeba přesnost do '.$max.' m – zkuste to na volném prostranství.'
                );
            }
        });
    }
}
