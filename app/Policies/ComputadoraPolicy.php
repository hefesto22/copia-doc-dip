<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Computadora;
use App\Policies\Traits\OwnedByUserPolicy;
use App\Policies\Traits\DenegarAccesoRol4;

class ComputadoraPolicy
{
    use OwnedByUserPolicy;
    use DenegarAccesoRol4;

    public function viewAny(User $user): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function view(User $user, Computadora $computadora): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $computadora);
    }

    public function create(User $user): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function update(User $user, Computadora $computadora): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $computadora);
    }

    public function delete(User $user, Computadora $computadora): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $computadora);
    }

    public function restore(User $user, Computadora $computadora): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function forceDelete(User $user, Computadora $computadora): bool
    {
        return $this->denegarSiRol4($user);
    }

    /**
     * Reaplica la lógica de OwnedByUserPolicy manualmente.
     */
    protected function puedeVer(User $user, Computadora $computadora): bool
    {
        if ($user->role_id === 1) return true;

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $computadora->user_id === $user->id || in_array($computadora->user_id, $subIds);
        }

        return $computadora->user_id === $user->id;
    }
}
