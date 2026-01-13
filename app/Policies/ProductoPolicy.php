<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Producto;

class ProductoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role_id !== 4;
    }

    public function view(User $user, Producto $producto): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $producto);
    }

    public function create(User $user): bool
    {
        return $user->role_id !== 4;
    }

    public function update(User $user, Producto $producto): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $producto);
    }

    public function delete(User $user, Producto $producto): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $producto);
    }

    public function restore(User $user, Producto $producto): bool
    {
        return $user->role_id !== 4;
    }

    public function forceDelete(User $user, Producto $producto): bool
    {
        return $user->role_id !== 4;
    }

    /**
     * Reimplementación de la lógica de propiedad.
     */
    protected function puedeVer(User $user, Producto $producto): bool
    {
        if ($user->role_id === 1) return true;

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $producto->user_id === $user->id || in_array($producto->user_id, $subIds);
        }

        return $producto->user_id === $user->id;
    }
}
