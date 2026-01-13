<?php

namespace App\Policies;

use App\Models\User;
use App\Models\DatosEmpresa;
use App\Policies\Traits\OwnedPrivateDataPolicy;

class DatosEmpresaPolicy
{
    use OwnedPrivateDataPolicy;

    public function viewAny(User $user): bool
    {
        return $user->role_id !== 4;
    }

    public function view(User $user, DatosEmpresa $model): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->role_id !== 4 && $this->puedeCrear($user);
    }

    public function update(User $user, DatosEmpresa $model): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $model);
    }

    public function delete(User $user, DatosEmpresa $model): bool
    {
        return $user->role_id !== 4 && $this->puedeVer($user, $model);
    }

    public function restore(User $user, DatosEmpresa $model): bool
    {
        return $user->role_id !== 4;
    }

    public function forceDelete(User $user, DatosEmpresa $model): bool
    {
        return $user->role_id !== 4;
    }

    protected function puedeVer(User $user, DatosEmpresa $model): bool
    {
        if ($user->role_id === 1) return true;

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $model->user_id === $user->id || in_array($model->user_id, $subIds);
        }

        return $model->user_id === $user->id;
    }

    protected function puedeCrear(User $user): bool
    {
        return $user->role_id !== 3; // igual que en el trait original
    }
}
