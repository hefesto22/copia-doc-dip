<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Marca;
use App\Policies\Traits\OwnedByUserPolicy;

class MarcaPolicy
{
    use OwnedByUserPolicy;

    public function viewAny(User $user): bool
    {
        return $user->role_id !== 4;
    }

    public function view(User $user, Marca $marca): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $marca);
    }

    public function create(User $user): bool
    {
        return $user->role_id !== 4;
    }

    public function update(User $user, Marca $marca): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $marca);
    }

    public function delete(User $user, Marca $marca): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $marca);
    }

    public function restore(User $user, Marca $marca): bool
    {
        return $user->role_id !== 4;
    }

    public function forceDelete(User $user, Marca $marca): bool
    {
        return $user->role_id !== 4;
    }

    /**
     * Reimplementación manual del trait OwnedByUserPolicy.
     */
    protected function puedeVer(User $user, Marca $marca): bool
    {
        if ($user->role_id === 1) return true;

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $marca->user_id === $user->id || in_array($marca->user_id, $subIds);
        }

        return $marca->user_id === $user->id;
    }
}
