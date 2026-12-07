<?php

namespace Tests\Feature;

use App\Actions\CreateDefaultExercises;
use App\Enums\MuscleGroup;
use App\Models\Exercise;
use App\Models\User;
use App\Models\Workout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExerciseTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_default_exercise_list(): void
    {
        $this->post('/register', [
            'name' => 'Nový Uživatel',
            'email' => 'novy@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::firstWhere('email', 'novy@example.com');

        $this->assertCount(count(CreateDefaultExercises::CATALOG), $user->exercises);
    }

    public function test_exercise_list_can_be_filtered_and_searched(): void
    {
        $user = User::factory()->create();
        $user->exercises()->create(['name' => 'Bench press', 'muscle_group' => 'chest']);
        $user->exercises()->create(['name' => 'Dřep', 'muscle_group' => 'legs']);

        $this->actingAs($user)->get('/exercises?muscle=legs')
            ->assertOk()->assertSee('Dřep')->assertDontSee('Bench press');

        $this->actingAs($user)->get('/exercises?q=bench')
            ->assertOk()->assertSee('Bench press')->assertDontSee('Dřep');
    }

    public function test_user_can_create_update_and_delete_exercise(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/exercises', [
            'name' => 'Hip thrust',
            'muscle_group' => 'glutes',
            'description' => 'Zvedání pánve.',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $exercise = $user->exercises()->firstWhere('name', 'Hip thrust');
        $this->assertSame(MuscleGroup::Glutes, $exercise->muscle_group);

        $this->actingAs($user)->patch("/exercises/{$exercise->id}", [
            'name' => 'Hip thrust s činkou',
            'muscle_group' => 'glutes',
        ])->assertRedirect('/exercises');
        $this->assertSame('Hip thrust s činkou', $exercise->fresh()->name);

        $this->actingAs($user)->delete("/exercises/{$exercise->id}")->assertRedirect();
        $this->assertModelMissing($exercise);
    }

    public function test_exercise_validation(): void
    {
        $user = User::factory()->create();
        $user->exercises()->create(['name' => 'Dřep', 'muscle_group' => 'legs']);

        $this->actingAs($user)->post('/exercises', ['name' => 'Dřep', 'muscle_group' => 'neexistuje'])
            ->assertSessionHasErrors(['name', 'muscle_group']);
    }

    public function test_same_exercise_name_is_allowed_for_different_users(): void
    {
        User::factory()->create()->exercises()->create(['name' => 'Dřep', 'muscle_group' => 'legs']);
        $user = User::factory()->create();

        $this->actingAs($user)->post('/exercises', ['name' => 'Dřep', 'muscle_group' => 'legs'])
            ->assertSessionHasNoErrors();
    }

    public function test_exercise_used_in_workout_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $exercise = Exercise::factory()->for($user)->create();
        $workout = Workout::factory()->for($user)->create();
        $workout->workoutExercises()->create(['exercise_id' => $exercise->id]);

        $this->actingAs($user)->delete("/exercises/{$exercise->id}")
            ->assertSessionHas('error');

        $this->assertModelExists($exercise);
    }

    public function test_user_cannot_touch_foreign_exercise(): void
    {
        $exercise = Exercise::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->get("/exercises/{$exercise->id}/edit")->assertForbidden();
        $this->actingAs($user)->patch("/exercises/{$exercise->id}", ['name' => 'X', 'muscle_group' => 'legs'])->assertForbidden();
        $this->actingAs($user)->delete("/exercises/{$exercise->id}")->assertForbidden();
        $this->assertModelExists($exercise);
    }
}
