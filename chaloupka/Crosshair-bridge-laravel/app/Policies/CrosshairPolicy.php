<?php

namespace App\Policies;

use App\Models\Crosshair;
use App\Models\User;

/**
 * A saved crosshair belongs to the user who saved it: nobody else can open, change or delete it.
 */
class CrosshairPolicy
{
    /**
     * Determine whether the user can open the crosshair.
     */
    public function view(User $user, Crosshair $crosshair): bool
    {
        return $crosshair->user_id === $user->id;
    }

    /**
     * Determine whether the user can rename the crosshair or change its values.
     */
    public function update(User $user, Crosshair $crosshair): bool
    {
        return $crosshair->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the crosshair.
     */
    public function delete(User $user, Crosshair $crosshair): bool
    {
        return $crosshair->user_id === $user->id;
    }
}
