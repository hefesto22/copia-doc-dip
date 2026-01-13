<?php

namespace App\Policies\Traits;

use App\Models\User;

trait OwnedPrivateDataPolicy
{
    /**
     * Determina si el usuario puede ver un registro.
     *
     * - Administrador: acceso total
     * - Propietario: sus registros + subusuarios
     * - Usuario normal: sus registros
     * - Encargado: depende del modelo
     */
    public function view(User $user, $model): bool
    {
        if ($user->role_id === 3) {
            // Si es Encargado, puede ver solo Facturas
            return get_class($model) === \App\Models\Factura::class;
        }

        if ($user->role_id === 1) {
            return true;
        }

        if ($user->role_id === 2) {
            $subordinateUserIds = $user->subusuarios()->pluck('id')->toArray();
            return $model->user_id === $user->id || in_array($model->user_id, $subordinateUserIds);
        }

        return $model->user_id === $user->id;
    }

    /**
     * Determina si puede ver la lista general (index).
     */
    public function viewAny(User $user): bool
    {
        if ($user->role_id === 3) {
            // Puede listar solo Facturas
            return true;
        }

        return true;
    }

    /**
     * Determina si puede crear un registro.
     */
    public function create(User $user): bool
    {
        // Encargado no puede crear nada
        return $user->role_id !== 3;
    }

    /**
     * Determina si puede actualizar un registro.
     */
    public function update(User $user, $model): bool
    {
        return $user->role_id !== 3 && $this->view($user, $model);
    }

    /**
     * Determina si puede eliminar un registro.
     */
    public function delete(User $user, $model): bool
    {
        return $user->role_id !== 3 && $this->view($user, $model);
    }

    /**
     * Determina si puede restaurar un registro eliminado.
     */
    public function restore(User $user, $model): bool
    {
        return $user->role_id !== 3;
    }

    /**
     * Determina si puede eliminar permanentemente un registro.
     */
    public function forceDelete(User $user, $model): bool
    {
        return $user->role_id !== 3;
    }
}
