<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Factura;
use App\Policies\Traits\OwnedPrivateDataPolicy;

class FacturaPolicy
{
    use OwnedPrivateDataPolicy;

    public function viewAny(User $user): bool
    {
        return $user->role_id !== 4;
    }

    public function view(User $user, Factura $factura): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $factura);
    }

    public function create(User $user): bool
    {
        return $user->role_id !== 4 && $this->puedeCrear($user);
    }

    public function update(User $user, Factura $factura): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $factura);
    }

    public function delete(User $user, Factura $factura): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $factura);
    }

    public function restore(User $user, Factura $factura): bool
    {
        return $user->role_id !== 4;
    }

    public function forceDelete(User $user, Factura $factura): bool
    {
        return $user->role_id !== 4;
    }

    protected function puedeVer(User $user, Factura $factura): bool
    {
        if ($user->role_id === 1) return true;

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $factura->user_id === $user->id || in_array($factura->user_id, $subIds);
        }

        if ($user->role_id === 3) {
            return true; // Encargado puede ver todas
        }

        return $factura->user_id === $user->id;
    }

    protected function puedeCrear(User $user): bool
    {
        return !in_array($user->role_id, [3, 4]);
    }
}
