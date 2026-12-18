<?php

namespace Database\Seeders;

use App\Models\Crosshair;
use App\Models\SensitivitySetup;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Crosshair::factory()->for($user)->create(['name' => 'Můj CS2 crosshair']);
        Crosshair::factory()->for($user)->valorant()->create(['name' => 'Valorant tečka']);
        SensitivitySetup::factory()->for($user)->create(['name' => 'Hlavní myš', 'source_game' => 'cs2', 'sens' => 1.5, 'dpi' => 800]);
    }
}
