<?php

namespace App\Policies;

use App\Models\Exercise;
use App\Models\User;

/**
 * NFP2 – uživatel smí pracovat jen se svými cviky.
 */
class ExercisePolicy
{
    public function view(User $user, Exercise $exercise): bool
    {
        return $exercise->user_id === $user->id;
    }

    public function update(User $user, Exercise $exercise): bool
    {
        return $exercise->user_id === $user->id;
    }

    public function delete(User $user, Exercise $exercise): bool
    {
        return $exercise->user_id === $user->id;
    }
}
