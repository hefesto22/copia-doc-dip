<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Permite ver la lista solo si el usuario no es de rol restringido.
     */
    public function viewAny(User $user): bool
    {
        // Rol 4 no puede ver la lista de usuarios
        if ($user->role_id === 4) {
            return false;
        }

        return true;
    }


    /**
     * Permite ver un usuario, excepto si el usuario autenticado es rol 2
     * y el modelo que quiere ver es un admin (rol 1).
     */
    public function view(User $authUser, User $model): bool
    {
        if ($authUser->role?->id === 2 && $model->role?->id === 1) {
            return false;
        }

        return true;
    }

    /**
     * Permite crear usuarios solo si no es rol 2.
     */
    public function create(User $user): bool
    {
        return $user->role?->id !== 2;
    }

    /**
     * Permite actualizar solo si no está intentando editar a un admin siendo rol 2.
     */
    public function update(User $authUser, User $model): bool
    {
        if ($authUser->role?->id === 2 && $model->role?->id === 1) {
            return false;
        }

        return true;
    }

    /**
     * Permite eliminar solo si no está intentando borrar a un admin siendo rol 2.
     */
    public function delete(User $authUser, User $model): bool
    {
        if ($authUser->role_id === 1) {
            return true; // Admin puede eliminar a cualquiera
        }

        if ($authUser->role_id === 2 && $model->role_id === 3) {
            return true; // Propietario solo a clientes
        }

        return false;
    }




    /**
     * Restaurar — puedes aplicar misma lógica si usas soft deletes.
     */
    public function restore(User $authUser, User $model): bool
    {
        return $this->delete($authUser, $model);
    }

    /**
     * Eliminar permanentemente — misma lógica que delete.
     */
    public function forceDelete(User $authUser, User $model): bool
    {
        return $this->delete($authUser, $model);
    }
}
