<?php

namespace Database\Factories;

use App\Enums\MuscleGroup;
use App\Models\Exercise;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exercise>
 */
class ExerciseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => ucfirst($this->faker->unique()->words(2, true)),
            'muscle_group' => $this->faker->randomElement(MuscleGroup::cases()),
            'description' => $this->faker->optional()->sentence(),
        ];
    }
}
