<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkoutExerciseRequest;
use App\Models\Workout;
use App\Models\WorkoutExercise;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * FP9, FP11 – cviky v tréninku.
 */
class WorkoutExerciseController extends Controller
{
    public function store(WorkoutExerciseRequest $request, Workout $workout): RedirectResponse
    {
        $workoutExercise = $workout->workoutExercises()->create([
            'exercise_id' => $request->validated('exercise_id'),
            'position' => (int) $workout->workoutExercises()->max('position') + 1,
        ]);

        return redirect(route('workouts.show', $workout).'#exercise-'.$workoutExercise->id);
    }

    /** Záměna cviku v tréninku (série zůstanou zachované). */
    public function update(WorkoutExerciseRequest $request, WorkoutExercise $workoutExercise): RedirectResponse
    {
        $workoutExercise->update($request->validated());

        return redirect(route('workouts.show', $workoutExercise->workout_id).'#exercise-'.$workoutExercise->id)
            ->with('success', 'Cvik v tréninku byl změněn.');
    }

    public function destroy(WorkoutExercise $workoutExercise): RedirectResponse
    {
        Gate::authorize('update', $workoutExercise->workout);

        $workoutExercise->delete();

        return redirect()->route('workouts.show', $workoutExercise->workout_id)
            ->with('success', 'Cvik byl z tréninku odebrán.');
    }

    /** Posun cviku v pořadí nahoru/dolů. */
    public function move(WorkoutExercise $workoutExercise, string $direction): RedirectResponse
    {
        $workout = $workoutExercise->workout;
        Gate::authorize('update', $workout);

        $items = $workout->workoutExercises()->get()->values();
        $index = $items->search(fn ($we) => $we->is($workoutExercise));
        $swapWith = $items->get($direction === 'up' ? $index - 1 : $index + 1);

        if ($swapWith) {
            // přečíslování podle aktuálního pořadí a prohození sousedů
            $order = $items->pluck('id')->all();
            [$order[$index], $order[$items->search($swapWith)]] = [$swapWith->id, $workoutExercise->id];

            foreach ($order as $position => $id) {
                WorkoutExercise::whereKey($id)->update(['position' => $position + 1]);
            }
        }

        return redirect(route('workouts.show', $workout).'#exercise-'.$workoutExercise->id);
    }
}
