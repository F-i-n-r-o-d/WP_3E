<?php

namespace Database\Seeders;

use App\Actions\CreateDefaultExercises;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo účet s výchozími cviky a ~12 týdny tréninkové historie.
     *
     * Přihlášení: demo@gymtracker.test / demo1234
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo Sportovec',
            'email' => 'demo@gymtracker.test',
            'password' => 'demo1234',
            'body_weight' => 82.5,
            'height' => 182,
        ]);

        app(CreateDefaultExercises::class)($user);

        $this->call(DemoWorkoutSeeder::class, parameters: ['user' => $user]);
    }
}
