<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutExercise;
use App\Models\WorkoutSet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkoutTest extends TestCase
{
    use RefreshDatabase;

    private function userWithExercise(): array
    {
        $user = User::factory()->create();
        $exercise = Exercise::factory()->for($user)->create(['name' => 'Bench press', 'muscle_group' => 'chest']);

        return [$user, $exercise];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/workouts')->assertRedirect('/login');
        $this->get('/statistics')->assertRedirect('/login');
    }

    public function test_full_workout_logging_flow(): void
    {
        [$user, $exercise] = $this->userWithExercise();

        // FP8 – vytvoření tréninku
        $this->actingAs($user)->post('/workouts', [
            'name' => 'Push',
            'performed_on' => '2026-11-20',
            'note' => 'Dobrý den',
        ])->assertRedirect();
        $workout = $user->workouts()->first();
        $this->assertSame('2026-11-20', $workout->performed_on->toDateString());

        // FP9 – přidání cviku
        $this->actingAs($user)->post("/workouts/{$workout->id}/exercises", ['exercise_id' => $exercise->id])
            ->assertRedirect();
        $we = $workout->workoutExercises()->first();

        // FP10 – série (desetinná čárka je povolená)
        $this->actingAs($user)->post("/workout-exercises/{$we->id}/sets", ['weight' => '82,5', 'reps' => 8]);
        $this->actingAs($user)->post("/workout-exercises/{$we->id}/sets", ['weight' => '80', 'reps' => 10]);

        $sets = $we->sets()->get();
        $this->assertSame([82.5, 80.0], $sets->pluck('weight')->all());
        $this->assertSame([1, 2], $sets->pluck('position')->all());

        // FP11 – úprava a smazání série
        $this->actingAs($user)->patch("/sets/{$sets[0]->id}", ['weight' => '85', 'reps' => 6]);
        $this->assertSame(85.0, $sets[0]->fresh()->weight);

        $this->actingAs($user)->delete("/sets/{$sets[0]->id}");
        $this->assertSame(1, $we->sets()->first()->position); // přečíslování

        // detail tréninku se vykreslí
        $this->actingAs($user)->get("/workouts/{$workout->id}")
            ->assertOk()->assertSee('Bench press')->assertSee('80 kg');
    }

    public function test_set_validation(): void
    {
        [$user, $exercise] = $this->userWithExercise();
        $workout = Workout::factory()->for($user)->create();
        $we = $workout->workoutExercises()->create(['exercise_id' => $exercise->id]);

        $this->actingAs($user)->post("/workout-exercises/{$we->id}/sets", ['weight' => '-5', 'reps' => 0])
            ->assertSessionHasErrorsIn("add_set_{$we->id}", ['weight', 'reps']);

        $this->assertSame(0, $we->sets()->count());
    }

    public function test_workout_can_copy_exercises_from_previous_one(): void
    {
        [$user, $exercise] = $this->userWithExercise();
        $previous = Workout::factory()->for($user)->create();
        $previous->workoutExercises()->create(['exercise_id' => $exercise->id, 'position' => 1]);

        $this->actingAs($user)->post('/workouts', [
            'name' => 'Push',
            'performed_on' => today()->toDateString(),
            'copy_from' => $previous->id,
        ]);

        $new = $user->workouts()->latest('id')->first();
        $this->assertSame([$exercise->id], $new->workoutExercises->pluck('exercise_id')->all());
    }

    public function test_exercises_can_be_reordered(): void
    {
        [$user, $exercise] = $this->userWithExercise();
        $other = Exercise::factory()->for($user)->create();
        $workout = Workout::factory()->for($user)->create();
        $first = $workout->workoutExercises()->create(['exercise_id' => $exercise->id, 'position' => 1]);
        $second = $workout->workoutExercises()->create(['exercise_id' => $other->id, 'position' => 2]);

        $this->actingAs($user)->patch("/workout-exercises/{$second->id}/move/up");

        $this->assertSame([$second->id, $first->id], $workout->workoutExercises()->pluck('id')->all());
    }

    public function test_exercise_in_workout_can_be_changed(): void
    {
        [$user, $exercise] = $this->userWithExercise();
        $other = Exercise::factory()->for($user)->create();
        $workout = Workout::factory()->for($user)->create();
        $we = $workout->workoutExercises()->create(['exercise_id' => $exercise->id]);
        $we->sets()->create(['weight' => 50, 'reps' => 10, 'position' => 1]);

        $this->actingAs($user)->patch("/workout-exercises/{$we->id}", ['exercise_id' => $other->id])->assertRedirect();

        $this->assertSame($other->id, $we->fresh()->exercise_id);
        $this->assertSame(1, $we->sets()->count()); // série zůstaly

        // cizí uživatel cvik změnit nesmí
        $intruder = User::factory()->create();
        $foreign = Exercise::factory()->for($intruder)->create();
        $this->actingAs($intruder)->patch("/workout-exercises/{$we->id}", ['exercise_id' => $foreign->id])->assertForbidden();
    }

    public function test_deleting_workout_cascades_to_sets(): void
    {
        [$user, $exercise] = $this->userWithExercise();
        $workout = Workout::factory()->for($user)->create();
        $we = $workout->workoutExercises()->create(['exercise_id' => $exercise->id]);
        $we->sets()->create(['weight' => 50, 'reps' => 10, 'position' => 1]);

        $this->actingAs($user)->delete("/workouts/{$workout->id}")->assertRedirect('/workouts');

        $this->assertSame(0, WorkoutExercise::count());
        $this->assertSame(0, WorkoutSet::count());
        $this->assertModelExists($exercise);
    }

    public function test_user_cannot_access_foreign_workout_data(): void
    {
        [$owner, $exercise] = $this->userWithExercise();
        $workout = Workout::factory()->for($owner)->create();
        $we = $workout->workoutExercises()->create(['exercise_id' => $exercise->id]);
        $set = $we->sets()->create(['weight' => 50, 'reps' => 10, 'position' => 1]);

        $intruder = User::factory()->create();
        $ownExercise = Exercise::factory()->for($intruder)->create();

        $this->actingAs($intruder)->get("/workouts/{$workout->id}")->assertForbidden();
        $this->actingAs($intruder)->patch("/workouts/{$workout->id}", ['name' => 'X', 'performed_on' => '2026-01-01'])->assertForbidden();
        $this->actingAs($intruder)->delete("/workouts/{$workout->id}")->assertForbidden();
        $this->actingAs($intruder)->post("/workouts/{$workout->id}/exercises", ['exercise_id' => $ownExercise->id])->assertForbidden();
        $this->actingAs($intruder)->post("/workout-exercises/{$we->id}/sets", ['weight' => 1, 'reps' => 1])->assertForbidden();
        $this->actingAs($intruder)->patch("/sets/{$set->id}", ['weight' => 1, 'reps' => 1])->assertForbidden();
        $this->actingAs($intruder)->delete("/sets/{$set->id}")->assertForbidden();

        $this->assertSame(50.0, $set->fresh()->weight);
    }

    public function test_cannot_add_foreign_exercise_to_own_workout(): void
    {
        $user = User::factory()->create();
        $workout = Workout::factory()->for($user)->create();
        $foreign = Exercise::factory()->create();

        $this->actingAs($user)->post("/workouts/{$workout->id}/exercises", ['exercise_id' => $foreign->id])
            ->assertSessionHasErrors('exercise_id');
    }

    public function test_deleting_account_removes_all_training_data(): void
    {
        [$user, $exercise] = $this->userWithExercise();
        $workout = Workout::factory()->for($user)->create();
        $we = $workout->workoutExercises()->create(['exercise_id' => $exercise->id]);
        $we->sets()->create(['weight' => 50, 'reps' => 10, 'position' => 1]);

        $this->actingAs($user)->delete('/profile', ['password' => 'password'])->assertRedirect('/');

        $this->assertSame(0, Workout::count());
        $this->assertSame(0, Exercise::count());
        $this->assertSame(0, WorkoutSet::count());
    }
}
