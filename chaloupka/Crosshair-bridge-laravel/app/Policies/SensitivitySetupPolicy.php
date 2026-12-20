<?php

namespace App\Policies;

use App\Models\SensitivitySetup;
use App\Models\User;

/**
 * A saved sensitivity setup belongs to the user who saved it: nobody else can open, change or delete it.
 */
class SensitivitySetupPolicy
{
    /**
     * Determine whether the user can open the setup.
     */
    public function view(User $user, SensitivitySetup $setup): bool
    {
        return $setup->user_id === $user->id;
    }

    /**
     * Determine whether the user can rename the setup or change its values.
     */
    public function update(User $user, SensitivitySetup $setup): bool
    {
        return $setup->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the setup.
     */
    public function delete(User $user, SensitivitySetup $setup): bool
    {
        return $setup->user_id === $user->id;
    }
}
