<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Categoria;
use App\Policies\Traits\OwnedByUserPolicy;
use App\Policies\Traits\DenegarAccesoRol4;

class CategoriaPolicy
{
    use OwnedByUserPolicy;
    use DenegarAccesoRol4;

    public function viewAny(User $user): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function view(User $user, Categoria $categoria): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $categoria);
    }

    public function create(User $user): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function update(User $user, Categoria $categoria): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $categoria);
    }

    public function delete(User $user, Categoria $categoria): bool
    {
        return $this->denegarSiRol4($user) && $this->puedeVer($user, $categoria);
    }

    public function restore(User $user, Categoria $categoria): bool
    {
        return $this->denegarSiRol4($user);
    }

    public function forceDelete(User $user, Categoria $categoria): bool
    {
        return $this->denegarSiRol4($user);
    }

    /**
     * Reaplica la lógica del OwnedByUserPolicy manualmente.
     */
    protected function puedeVer(User $user, Categoria $categoria): bool
    {
        if ($user->role_id === 1) return true;

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $categoria->user_id === $user->id || in_array($categoria->user_id, $subIds);
        }

        return $categoria->user_id === $user->id;
    }
}
