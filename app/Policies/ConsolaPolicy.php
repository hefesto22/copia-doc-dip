<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Consola;
use App\Policies\Traits\OwnedByUserPolicy;
use App\Policies\Traits\DenegarAccesoRol4;

class ConsolaPolicy
{
    use OwnedByUserPolicy;
    use DenegarAccesoRol4;

    public function viewAny(User $user): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function view(User $user, Consola $consola): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $consola);
    }

    public function create(User $user): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function update(User $user, Consola $consola): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $consola);
    }

    public function delete(User $user, Consola $consola): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $consola);
    }

    public function restore(User $user, Consola $consola): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function forceDelete(User $user, Consola $consola): bool
    {
        return $this->denegarSiRol4($user);
    }

    /**
     * Reaplica la lógica del OwnedByUserPolicy manualmente.
     */
    protected function puedeVer(User $user, Consola $consola): bool
    {
        if ($user->role_id === 1) return true;

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $consola->user_id === $user->id || in_array($consola->user_id, $subIds);
        }

        return $consola->user_id === $user->id;
    }
}
