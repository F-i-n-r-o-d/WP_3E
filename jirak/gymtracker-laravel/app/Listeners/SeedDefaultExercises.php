<?php

namespace App\Listeners;

use App\Actions\CreateDefaultExercises;
use App\Models\User;
use Illuminate\Auth\Events\Registered;

/**
 * Nový uživatel dostane po registraci výchozí seznam cviků (FP4).
 * Listener je registrován automaticky (event discovery).
 */
class SeedDefaultExercises
{
    public function __construct(private CreateDefaultExercises $createDefaultExercises) {}

    public function handle(Registered $event): void
    {
        if ($event->user instanceof User) {
            ($this->createDefaultExercises)($event->user);
        }
    }
}
