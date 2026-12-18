<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use App\Models\Workout;
use App\Services\Statistics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_statistics_are_computed_correctly(): void
    {
        $user = User::factory()->create();
        $bench = Exercise::factory()->for($user)->create(['name' => 'Bench press', 'muscle_group' => 'chest']);

        foreach ([[today()->subDays(7), [[80, 5], [80, 5]]], [today(), [[85, 3], [70, 10]]]] as [$date, $sets]) {
            $workout = Workout::factory()->for($user)->create(['performed_on' => $date]);
            $we = $workout->workoutExercises()->create(['exercise_id' => $bench->id]);
            foreach ($sets as $i => [$weight, $reps]) {
                $we->sets()->create(['weight' => $weight, 'reps' => $reps, 'position' => $i + 1]);
            }
        }

        // cizí data se nesmí započítat
        Workout::factory()->create();

        $stats = Statistics::for($user);
        $summary = $stats->summary();

        $this->assertSame(2, $summary['workouts']);
        $this->assertSame(4, $summary['sets']);
        $this->assertEqualsWithDelta(80 * 5 * 2 + 85 * 3 + 70 * 10, $summary['volume'], 0.001);

        $record = $stats->personalRecords()->first();
        $this->assertSame(85.0, $record->best_weight);
        // 85 × (1 + 3/30) = 93,5 > 70 × (1 + 10/30) = 93,3
        $this->assertEqualsWithDelta(85 * (1 + 3 / 30), $record->best_1rm, 0.001);

        $progress = $stats->exerciseProgress($bench);
        $this->assertSame([80.0, 85.0], $progress->pluck('best_weight')->all());

        $this->assertSame(4, $stats->muscleDistribution(30)->firstWhere('group.value', 'chest')['sets']);
    }

    public function test_pages_render_for_new_user_without_data(): void
    {
        $user = User::factory()->create();

        foreach (['/dashboard', '/workouts', '/workouts/create', '/exercises', '/statistics', '/profile'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }

    public function test_pages_render_with_demo_data(): void
    {
        $this->seed();
        $user = User::firstWhere('email', 'demo@gymtracker.test');
        $workout = $user->workouts()->first();

        foreach (['/dashboard', '/workouts', '/workouts/'.$workout->id, '/exercises', '/statistics', '/statistics?days=7'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }
}
