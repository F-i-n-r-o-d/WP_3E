<?php

namespace App\Http\Controllers;

use App\Enums\MuscleGroup;
use App\Http\Requests\WorkoutRequest;
use App\Models\Workout;
use App\Models\WorkoutSet;
use App\Services\Statistics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * FP8, FP11, FP12 – tréninky.
 */
class WorkoutController extends Controller
{
    /** FP12 – historie tréninků seřazená podle data. */
    public function index(Request $request): View
    {
        $workouts = $request->user()->workouts()
            ->with(['workoutExercises.exercise', 'workoutExercises.sets'])
            ->orderByDesc('performed_on')
            ->orderByDesc('id')
            ->paginate(12);

        return view('workouts.index', ['workouts' => $workouts]);
    }

    public function create(Request $request): View
    {
        return view('workouts.create', [
            'workout' => new Workout(['performed_on' => today(), 'name' => '']),
            'recent' => $request->user()->workouts()
                ->withCount('workoutExercises')
                ->orderByDesc('performed_on')
                ->limit(10)
                ->get(),
        ]);
    }

    public function store(WorkoutRequest $request): RedirectResponse
    {
        $workout = DB::transaction(function () use ($request) {
            $workout = $request->user()->workouts()->create($request->safe()->except('copy_from'));

            // převzetí cviků (bez sérií) z dřívějšího tréninku
            if ($sourceId = $request->validated('copy_from')) {
                $source = Workout::with('workoutExercises')->find($sourceId);
                $workout->workoutExercises()->createMany(
                    $source->workoutExercises->map->only(['exercise_id', 'position'])->all()
                );
            }

            return $workout;
        });

        return to_route('workouts.show', $workout)->with('success', 'Trénink byl vytvořen. Přidejte cviky a série.');
    }

    public function show(Request $request, Workout $workout): View
    {
        Gate::authorize('view', $workout);

        $workout->load(['workoutExercises.exercise', 'workoutExercises.sets']);

        $exerciseIds = $workout->workoutExercises->pluck('exercise_id')->unique()->all();

        return view('workouts.show', [
            'workout' => $workout,
            'records' => Statistics::for($request->user())->bestWeights($exerciseIds),
            'previous' => $this->previousPerformance($workout, $exerciseIds),
            'exerciseOptions' => $request->user()->exercises()
                ->orderBy('name')
                ->get()
                ->groupBy(fn ($e) => $e->muscle_group->value)
                ->sortBy(fn ($items, $group) => array_search($group, array_column(MuscleGroup::cases(), 'value'))),
        ]);
    }

    public function edit(Workout $workout): View
    {
        Gate::authorize('update', $workout);

        return view('workouts.edit', ['workout' => $workout]);
    }

    public function update(WorkoutRequest $request, Workout $workout): RedirectResponse
    {
        Gate::authorize('update', $workout);

        $workout->update($request->safe()->except('copy_from'));

        return to_route('workouts.show', $workout)->with('success', 'Trénink byl upraven.');
    }

    public function destroy(Workout $workout): RedirectResponse
    {
        Gate::authorize('delete', $workout);

        $workout->delete(); // série a cviky v tréninku se smažou kaskádou (NFP7)

        return to_route('workouts.index')->with('success', "Trénink „{$workout->name}“ byl smazán.");
    }

    /**
     * Série z posledního předchozího tréninku pro každý cvik („minule“) –
     * pomáhá při zápisu v posilovně. Jeden dotaz pro všechny cviky.
     *
     * @param  array<int>  $exerciseIds
     * @return Collection<int, Collection<int, WorkoutSet>>
     */
    private function previousPerformance(Workout $workout, array $exerciseIds)
    {
        if ($exerciseIds === []) {
            return collect();
        }

        return WorkoutSet::query()
            ->select('workout_sets.*', 'workout_exercises.exercise_id', 'workouts.performed_on', 'workouts.id as source_workout_id')
            ->join('workout_exercises', 'workout_exercises.id', '=', 'workout_sets.workout_exercise_id')
            ->join('workouts', 'workouts.id', '=', 'workout_exercises.workout_id')
            ->where('workouts.user_id', $workout->user_id)
            ->where('workouts.id', '!=', $workout->id)
            ->where('workouts.performed_on', '<=', $workout->performed_on)
            ->whereIn('workout_exercises.exercise_id', $exerciseIds)
            ->orderByDesc('workouts.performed_on')
            ->orderByDesc('workouts.id')
            ->orderBy('workout_sets.position')
            ->limit(500)
            ->get()
            ->groupBy('exercise_id')
            // nechat jen sérii z nejnovějšího tréninku daného cviku
            ->map(fn ($sets) => $sets->where('source_workout_id', $sets->first()->source_workout_id)->values());
    }
}
