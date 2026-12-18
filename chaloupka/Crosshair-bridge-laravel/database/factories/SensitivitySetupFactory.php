<?php

namespace Database\Factories;

use App\Models\SensitivitySetup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SensitivitySetup>
 */
class SensitivitySetupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'source_game' => fake()->randomElement(['cs2', 'val', 'ow', 'apex', 'cod', 'r6', 'fn']),
            'sens' => fake()->randomFloat(2, 0.2, 3),
            'dpi' => fake()->randomElement([400, 800, 1600]),
            'target_dpi' => null,
        ];
    }

    /**
     * A setup that converts to a new mouse DPI as well.
     */
    public function withTargetDpi(int $targetDpi = 1600): static
    {
        return $this->state(fn (array $attributes) => [
            'target_dpi' => $targetDpi,
        ]);
    }
}
