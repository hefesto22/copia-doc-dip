<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Credito;

class CreditoPolicy
{
    /**
     * Ver un crédito.
     */
    public function view(User $user, Credito $credito): bool
    {
        if ($user->role_id === 4) {
            return false;
        }

        if ($user->role_id === 1) {
            return true; // Admin
        }

        if ($user->role_id === 2) {
            return $credito->user_id === $user->id;
        }

        if ($user->role_id === 3) {
            // Encargado puede ver lo creado por usuarios con role_id === 2 o 3
            $creator = $credito->user; // relación user()
            return in_array($creator->role_id, [2, 3]);
        }

        // Por defecto, no puede ver
        return false;
    }

    /**
     * Ver lista de créditos.
     */
    public function viewAny(User $user): bool
    {
        return $user->role_id !== 4;
    }

    /**
     * Crear crédito.
     */
    public function create(User $user): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    /**
     * Actualizar crédito.
     */
    public function update(User $user, Credito $credito): bool
    {
        if ($user->role_id === 4) {
            return false;
        }

        if ($user->role_id === 1) {
            return true;
        }

        if ($user->role_id === 2) {
            return $credito->user_id === $user->id;
        }

        return false;
    }

    /**
     * Eliminar crédito.
     */
    public function delete(User $user, Credito $credito): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    public function restore(User $user, Credito $credito): bool
    {
        return $user->role_id === 1;
    }

    public function forceDelete(User $user, Credito $credito): bool
    {
        return $user->role_id === 1;
    }
}
