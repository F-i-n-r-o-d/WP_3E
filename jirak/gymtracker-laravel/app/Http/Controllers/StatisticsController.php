<?php

namespace App\Http\Controllers;

use App\Services\Statistics;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * FP13–FP16 – stránka statistik.
 */
class StatisticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $stats = Statistics::for($user);
        $records = $stats->personalRecords();

        // cviky, které mají nějakou historii – pro výběr grafu vývoje
        $trackable = $user->exercises()
            ->whereHas('workoutExercises.sets')
            ->orderBy('name')
            ->get();

        $selected = $trackable->firstWhere('id', (int) $request->query('exercise'))
            ?? $trackable->firstWhere('id', $records->first()?->exercise_id)
            ?? $trackable->first();

        $days = in_array((int) $request->query('days'), [7, 30, 90, 365], true) ? (int) $request->query('days') : 30;

        return view('statistics.index', [
            'summary' => $stats->summary(),
            'weekly' => $stats->weekly(12),
            'muscles' => $stats->muscleDistribution($days),
            'days' => $days,
            'records' => $records,
            'trackable' => $trackable,
            'selected' => $selected,
            'progress' => $selected ? $stats->exerciseProgress($selected) : collect(),
        ]);
    }
}
