<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Vygeneruje realistickou historii: split Push / Pull / Nohy 3× týdně
 * s postupným navyšováním vah (progressive overload).
 */
class DemoWorkoutSeeder extends Seeder
{
    private const WEEKS = 12;

    /**
     * [název cviku, počáteční váha, přírůstek za týden, série, opakování od–do]
     * Váha 0 = vlastní váha (u planku jsou „opakování“ sekundy).
     */
    private const PLAN = [
        'Push' => [
            ['Bench press', 70, 1.25, 4, [5, 8]],
            ['Tlaky nad hlavu', 40, 0.625, 3, [6, 8]],
            ['Bench press na šikmé lavici', 55, 1.0, 3, [8, 10]],
            ['Upažování s jednoručkami', 8, 0.25, 3, [12, 15]],
            ['Stahování kladky na triceps', 25, 0.5, 3, [10, 12]],
        ],
        'Pull' => [
            ['Mrtvý tah', 110, 2.5, 3, [4, 6]],
            ['Shyby', 0, 0, 4, [6, 10]],
            ['Přítahy velké činky v předklonu', 60, 1.25, 3, [8, 10]],
            ['Face pull', 20, 0.5, 3, [12, 15]],
            ['Bicepsový zdvih s velkou činkou', 30, 0.5, 3, [8, 12]],
        ],
        'Nohy' => [
            ['Dřep', 90, 2.5, 4, [5, 8]],
            ['Rumunský mrtvý tah', 80, 1.25, 3, [8, 10]],
            ['Leg press', 160, 5, 3, [10, 12]],
            ['Výpony na lýtka', 60, 1.25, 3, [12, 15]],
            ['Plank', 0, 0, 3, [45, 75]],
        ],
    ];

    private const NOTES = [
        'Skvělý pocit, síla roste.',
        'Málo spánku, šlo to ztuha.',
        'Nový osobní rekord!',
        'Rychlý trénink před prací.',
        null, null, null, null,
    ];

    public function run(User $user): void
    {
        // jedna transakce = výrazně rychlejší zápis do SQLite
        DB::transaction(fn () => $this->generate($user));
    }

    private function generate(User $user): void
    {
        mt_srand(42); // deterministická data

        $exercises = $user->exercises()->pluck('id', 'name');
        $types = array_keys(self::PLAN);
        $start = Carbon::today()->startOfWeek()->subWeeks(self::WEEKS - 1);
        $session = 0;

        for ($week = 0; $week < self::WEEKS; $week++) {
            foreach ([0, 2, 4] as $dayOffset) { // Po, St, Pá
                $date = $start->copy()->addWeeks($week)->addDays($dayOffset);

                if ($date->isAfter(Carbon::today()) || mt_rand(1, 100) <= 8) {
                    continue; // budoucnost nebo vynechaný trénink
                }

                $type = $types[$session++ % count($types)];

                $workout = $user->workouts()->create([
                    'name' => $type,
                    'performed_on' => $date,
                    'note' => self::NOTES[mt_rand(0, count(self::NOTES) - 1)],
                ]);

                foreach (self::PLAN[$type] as $position => [$name, $base, $step, $sets, [$minReps, $maxReps]]) {
                    $workoutExercise = $workout->workoutExercises()->create([
                        'exercise_id' => $exercises[$name],
                        'position' => $position + 1,
                    ]);

                    $weight = $base > 0 ? $this->roundToPlate($base + $step * $week) : 0;
                    $progress = intdiv($week, 3); // vlastní váha: víc opakování

                    $rows = [];
                    for ($set = 1; $set <= $sets; $set++) {
                        $reps = mt_rand($minReps, $maxReps);
                        if ($base == 0) {
                            $reps = min($maxReps + 4, $reps + $progress);
                        }

                        $rows[] = [
                            'position' => $set,
                            // poslední série bývá o kus lehčí
                            'weight' => $set === $sets && $weight > 20 ? $this->roundToPlate($weight * 0.9) : $weight,
                            'reps' => $reps,
                        ];
                    }

                    $workoutExercise->sets()->createMany($rows);
                }
            }
        }
    }

    private function roundToPlate(float $kg): float
    {
        return round($kg / 2.5) * 2.5;
    }
}
