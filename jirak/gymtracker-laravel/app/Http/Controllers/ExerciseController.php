<?php

namespace App\Http\Controllers;

use App\Enums\MuscleGroup;
use App\Http\Requests\ExerciseRequest;
use App\Models\Exercise;
use App\Services\Statistics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * FP4–FP7 – správa seznamu cviků.
 */
class ExerciseController extends Controller
{
    public function index(Request $request): View
    {
        $group = MuscleGroup::tryFrom((string) $request->query('muscle'));
        $search = (string) $request->query('q', '');

        $exercises = $request->user()->exercises()
            ->ofMuscleGroup($group)
            ->search($search)
            ->withCount('workoutExercises')
            ->orderBy('name')
            ->get();

        $counts = $request->user()->exercises()
            ->selectRaw('muscle_group, COUNT(*) AS total')
            ->groupBy('muscle_group')
            ->pluck('total', 'muscle_group');

        return view('exercises.index', [
            'exercises' => $exercises,
            'records' => Statistics::for($request->user())->bestWeights($exercises->pluck('id')->all()),
            'activeGroup' => $group,
            'search' => $search,
            'counts' => $counts,
        ]);
    }

    public function create(Request $request): View
    {
        return view('exercises.create', [
            'exercise' => new Exercise(['muscle_group' => MuscleGroup::tryFrom((string) $request->query('muscle'))]),
        ]);
    }

    public function store(ExerciseRequest $request): RedirectResponse
    {
        $exercise = $request->user()->exercises()->create($request->validated());

        return to_route('exercises.index', ['muscle' => $exercise->muscle_group->value])
            ->with('success', "Cvik „{$exercise->name}“ byl přidán.");
    }

    public function edit(Exercise $exercise): View
    {
        Gate::authorize('update', $exercise);

        return view('exercises.edit', ['exercise' => $exercise]);
    }

    public function update(ExerciseRequest $request, Exercise $exercise): RedirectResponse
    {
        Gate::authorize('update', $exercise);

        $exercise->update($request->validated());

        return to_route('exercises.index')->with('success', "Cvik „{$exercise->name}“ byl upraven.");
    }

    public function destroy(Exercise $exercise): RedirectResponse
    {
        Gate::authorize('delete', $exercise);

        // NFP7 – cvik s historií nesmažeme, přišli bychom o záznamy tréninků
        if ($exercise->workoutExercises()->exists()) {
            return back()->with('error', "Cvik „{$exercise->name}“ nelze smazat, protože je použitý v trénincích.");
        }

        $exercise->delete();

        return back()->with('success', "Cvik „{$exercise->name}“ byl smazán.");
    }
}
