<?php

namespace App\Policies;

use App\Models\User;

class DashboardPolicy
{
    /**
     * Determina si el usuario puede acceder al Dashboard.
     */
    public function view(User $user): bool
    {
        return $user->role_id !== 4;
    }
}
