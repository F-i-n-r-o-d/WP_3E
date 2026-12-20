<?php

namespace Database\Factories;

use App\Models\Crosshair;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Crosshair>
 */
class CrosshairFactory extends Factory
{
    /**
     * Define the model's default state: a CS2 crosshair with the default values of the crosshair page.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'game' => 'cs2',
            'settings' => [
                'screenHeight' => 1080,
                'color' => fake()->randomElement(['#00ffff', '#00ff00', '#ffff00', '#ff00ff']),
                'alpha' => 255,
                'thickness' => fake()->numberBetween(1, 4),
                'length' => fake()->numberBetween(3, 10),
                'gap' => fake()->numberBetween(-2, 4),
                'dot' => 0,
                'tStyle' => 0,
                'outlineMode' => 1,
                'outlineWidth' => 1,
                'outlineColor' => '#000000',
                'outlineAlpha' => 255,
            ],
            'code' => null,
        ];
    }

    /**
     * A Valorant crosshair loaded from a share code (the sample code of the crosshair page).
     */
    public function valorant(): static
    {
        return $this->state(fn (array $attributes) => [
            'game' => 'val',
            'settings' => [
                'c' => 5, 'u' => '#ffffff', 'h' => 0, 't' => 1, 'o' => 0.5, 'd' => 0, 'z' => 2, 'a' => 1,
                '0b' => 1, '0t' => 2, '0l' => 4, '0g' => 0, '0v' => 4, '0o' => 2, '0a' => 1,
                '1b' => 0, '1t' => 2, '1l' => 2, '1g' => 0, '1v' => 2, '1o' => 10, '1a' => 0.35,
                'scale' => 0,
            ],
            'code' => '0;P;c;5;h;0;0l;4;0o;2;0a;1;0f;0;1b;0',
        ]);
    }
}
