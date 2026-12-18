<?php

namespace App\Models;

use Database\Factories\WorkoutFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['name', 'performed_on', 'note'])]
class Workout extends Model
{
    /** @use HasFactory<WorkoutFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'performed_on' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workoutExercises(): HasMany
    {
        return $this->hasMany(WorkoutExercise::class)->orderBy('position');
    }

    public function sets(): HasManyThrough
    {
        return $this->hasManyThrough(WorkoutSet::class, WorkoutExercise::class);
    }

    /**
     * FP14 – objem tréninku (Σ váha × opakování).
     * Předpokládá načtené workoutExercises.sets (eager loading, NFP5).
     */
    public function volume(): float
    {
        return $this->workoutExercises->sum(fn (WorkoutExercise $we) => $we->volume());
    }

    public function setCount(): int
    {
        return $this->workoutExercises->sum(fn (WorkoutExercise $we) => $we->sets->count());
    }
}
