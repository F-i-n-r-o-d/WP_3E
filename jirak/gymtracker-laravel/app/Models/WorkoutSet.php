<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['position', 'weight', 'reps'])]
class WorkoutSet extends Model
{
    protected function casts(): array
    {
        return [
            'weight' => 'float',
            'reps' => 'integer',
        ];
    }

    public function workoutExercise(): BelongsTo
    {
        return $this->belongsTo(WorkoutExercise::class);
    }

    public function volume(): float
    {
        return $this->weight * $this->reps;
    }
}
