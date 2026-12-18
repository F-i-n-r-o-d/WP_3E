<?php

namespace App\Services;

use App\Enums\MuscleGroup;
use App\Models\Exercise;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * FP13–FP16 – statistiky uživatele. Vše se počítá agregačními dotazy v DB.
 */
class Statistics
{
    public function __construct(private User $user) {}

    public static function for(User $user): self
    {
        return new self($user);
    }

    /** Série uživatele spojené s cvikem a tréninkem. */
    private function sets(): Builder
    {
        return DB::table('workout_sets')
            ->join('workout_exercises', 'workout_exercises.id', '=', 'workout_sets.workout_exercise_id')
            ->join('workouts', 'workouts.id', '=', 'workout_exercises.workout_id')
            ->join('exercises', 'exercises.id', '=', 'workout_exercises.exercise_id')
            ->where('workouts.user_id', $this->user->id);
    }

    /**
     * FP13 + FP14 – souhrnná čísla.
     *
     * @return array{workouts: int, this_week: int, this_month: int, sets: int, volume: float, volume_month: float}
     */
    public function summary(): array
    {
        $today = Carbon::today();
        $workouts = $this->user->workouts();

        $totals = $this->sets()
            ->selectRaw('COUNT(*) AS sets, COALESCE(SUM(workout_sets.weight * workout_sets.reps), 0) AS volume')
            ->first();

        return [
            'workouts' => (clone $workouts)->count(),
            'this_week' => (clone $workouts)->where('performed_on', '>=', $today->copy()->startOfWeek()->toDateString())->count(),
            'this_month' => (clone $workouts)->where('performed_on', '>=', $today->copy()->startOfMonth()->toDateString())->count(),
            'sets' => (int) $totals->sets,
            'volume' => (float) $totals->volume,
            'volume_month' => (float) $this->sets()
                ->where('workouts.performed_on', '>=', $today->copy()->startOfMonth()->toDateString())
                ->sum(DB::raw('workout_sets.weight * workout_sets.reps')),
        ];
    }

    /**
     * FP14 – objem a počet tréninků po týdnech (posledních N týdnů, včetně prázdných).
     *
     * @return Collection<int, array{label: string, start: string, volume: float, workouts: int}>
     */
    public function weekly(int $weeks = 12): Collection
    {
        $from = Carbon::today()->startOfWeek()->subWeeks($weeks - 1);

        $volumeByDay = $this->sets()
            ->where('workouts.performed_on', '>=', $from->toDateString())
            ->groupBy('workouts.performed_on')
            ->selectRaw('workouts.performed_on AS day, SUM(workout_sets.weight * workout_sets.reps) AS volume')
            ->pluck('volume', 'day');

        $workoutDays = $this->user->workouts()
            ->where('performed_on', '>=', $from->toDateString())
            ->pluck('performed_on');

        return collect(range(0, $weeks - 1))->map(function (int $i) use ($from, $volumeByDay, $workoutDays) {
            $start = $from->copy()->addWeeks($i);
            $end = $start->copy()->endOfWeek();
            $inWeek = fn ($day) => Carbon::parse($day)->between($start, $end);

            return [
                'label' => $start->format('j. n.'),
                'start' => $start->toDateString(),
                'volume' => (float) $volumeByDay->filter(fn ($v, $day) => $inWeek($day))->sum(),
                'workouts' => $workoutDays->filter($inWeek)->count(),
            ];
        });
    }

    /**
     * FP16 – rozložení sérií podle svalových partií (za posledních N dní).
     *
     * @return Collection<int, array{group: MuscleGroup, sets: int}>
     */
    public function muscleDistribution(int $days = 30): Collection
    {
        $counts = $this->sets()
            ->where('workouts.performed_on', '>=', Carbon::today()->subDays($days - 1)->toDateString())
            ->groupBy('exercises.muscle_group')
            ->selectRaw('exercises.muscle_group AS muscle_group, COUNT(*) AS sets')
            ->pluck('sets', 'muscle_group');

        return collect(MuscleGroup::cases())
            ->map(fn (MuscleGroup $g) => ['group' => $g, 'sets' => (int) ($counts[$g->value] ?? 0)])
            ->filter(fn (array $row) => $row['sets'] > 0)
            ->sortByDesc('sets')
            ->values();
    }

    /**
     * FP15 – osobní rekordy: maximální váha a odhad 1RM (Epley) pro každý cvik.
     *
     * @return Collection<int, object{exercise_id: int, name: string, muscle_group: MuscleGroup, best_weight: float, best_1rm: float, sessions: int, last_on: string}>
     */
    public function personalRecords(?int $limit = null): Collection
    {
        return $this->sets()
            ->where('workout_sets.weight', '>', 0)
            ->groupBy('exercises.id', 'exercises.name', 'exercises.muscle_group')
            ->selectRaw('exercises.id AS exercise_id, exercises.name, exercises.muscle_group,
                MAX(workout_sets.weight) AS best_weight,
                MAX(workout_sets.weight * (1 + workout_sets.reps / 30.0)) AS best_1rm,
                COUNT(DISTINCT workouts.id) AS sessions,
                MAX(workouts.performed_on) AS last_on')
            ->orderByDesc('best_weight')
            ->when($limit, fn (Builder $q) => $q->limit($limit))
            ->get()
            ->map(function (object $row) {
                $row->muscle_group = MuscleGroup::from($row->muscle_group);
                $row->best_weight = (float) $row->best_weight;
                $row->best_1rm = (float) $row->best_1rm;

                return $row;
            });
    }

    /**
     * FP15 – rekordy pro konkrétní cviky (pro zobrazení v detailu tréninku).
     *
     * @param  array<int>  $exerciseIds
     * @return Collection<int, float> exercise_id => max váha
     */
    public function bestWeights(array $exerciseIds): Collection
    {
        return $this->sets()
            ->whereIn('exercises.id', $exerciseIds)
            ->groupBy('exercises.id')
            ->selectRaw('exercises.id AS id, MAX(workout_sets.weight) AS best')
            ->pluck('best', 'id')
            ->map(fn ($v) => (float) $v);
    }

    /**
     * FP16 – vývoj výkonu u cviku v čase (po trénincích).
     *
     * @return Collection<int, array{date: string, label: string, best_weight: float, best_1rm: float, volume: float, best_reps: int}>
     */
    public function exerciseProgress(Exercise $exercise): Collection
    {
        return $this->sets()
            ->where('exercises.id', $exercise->id)
            ->groupBy('workouts.id', 'workouts.performed_on')
            ->orderBy('workouts.performed_on')
            ->selectRaw('workouts.performed_on AS day,
                MAX(workout_sets.weight) AS best_weight,
                MAX(workout_sets.weight * (1 + workout_sets.reps / 30.0)) AS best_1rm,
                MAX(workout_sets.reps) AS best_reps,
                SUM(workout_sets.weight * workout_sets.reps) AS volume')
            ->get()
            ->map(fn (object $row) => [
                'date' => $row->day,
                'label' => Carbon::parse($row->day)->format('j. n.'),
                'best_weight' => (float) $row->best_weight,
                'best_1rm' => round((float) $row->best_1rm, 1),
                'best_reps' => (int) $row->best_reps,
                'volume' => (float) $row->volume,
            ]);
    }
}
