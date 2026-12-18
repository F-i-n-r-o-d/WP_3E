<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workout>
 */
class WorkoutFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => $this->faker->randomElement(['Push', 'Pull', 'Nohy', 'Celé tělo']),
            'performed_on' => $this->faker->dateTimeBetween('-2 months', 'now'),
            'note' => $this->faker->optional()->sentence(),
        ];
    }
}
