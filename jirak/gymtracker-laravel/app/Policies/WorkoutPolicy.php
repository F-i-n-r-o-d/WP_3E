<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Workout;

/**
 * NFP2 – uživatel smí pracovat jen se svými tréninky
 * (a tím i s cviky a sériemi v nich).
 */
class WorkoutPolicy
{
    public function view(User $user, Workout $workout): bool
    {
        return $workout->user_id === $user->id;
    }

    public function update(User $user, Workout $workout): bool
    {
        return $workout->user_id === $user->id;
    }

    public function delete(User $user, Workout $workout): bool
    {
        return $workout->user_id === $user->id;
    }
}
