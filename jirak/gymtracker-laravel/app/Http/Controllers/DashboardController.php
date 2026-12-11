<?php

namespace App\Http\Controllers;

use App\Services\Statistics;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $stats = Statistics::for($user);

        return view('dashboard', [
            'summary' => $stats->summary(),
            'weekly' => $stats->weekly(8),
            'records' => $stats->personalRecords(5),
            'recent' => $user->workouts()
                ->with(['workoutExercises.exercise', 'workoutExercises.sets'])
                ->orderByDesc('performed_on')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
