<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkoutSetRequest;
use App\Models\WorkoutExercise;
use App\Models\WorkoutSet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * FP10, FP11 – série (váha × opakování).
 */
class WorkoutSetController extends Controller
{
    public function store(WorkoutSetRequest $request, WorkoutExercise $workoutExercise): RedirectResponse
    {
        Gate::authorize('update', $workoutExercise->workout);

        $workoutExercise->sets()->create([
            ...$request->validated(),
            'position' => (int) $workoutExercise->sets()->max('position') + 1,
        ]);

        return $this->backToExercise($workoutExercise);
    }

    public function update(WorkoutSetRequest $request, WorkoutSet $set): RedirectResponse
    {
        Gate::authorize('update', $set->workoutExercise->workout);

        $set->update($request->validated());

        return $this->backToExercise($set->workoutExercise)->with('success', 'Série byla upravena.');
    }

    public function destroy(WorkoutSet $set): RedirectResponse
    {
        $workoutExercise = $set->workoutExercise;
        Gate::authorize('update', $workoutExercise->workout);

        $set->delete();

        // přečíslování zbylých sérií 1..n
        $workoutExercise->sets()->get()->each(
            fn (WorkoutSet $s, int $i) => $s->position === $i + 1 ?: $s->update(['position' => $i + 1])
        );

        return $this->backToExercise($workoutExercise);
    }

    private function backToExercise(WorkoutExercise $workoutExercise): RedirectResponse
    {
        return redirect(route('workouts.show', $workoutExercise->workout_id).'#exercise-'.$workoutExercise->id);
    }
}
