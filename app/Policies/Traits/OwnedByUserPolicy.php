<?php

namespace App\Policies\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Auth;


trait OwnedByUserPolicy
{
    public function view(User $user, $model): bool
    {
        return $user->role_id === 1 || $model->user_id === $user->id;
    }

    public function update(User $user, $model): bool
    {
        if ($user->role_id === 1) return true;
    
        // Si es propietario, puede editar lo de sus subusuarios
        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $model->user_id === $user->id || in_array($model->user_id, $subIds);
        }
    
        return $model->user_id === $user->id;
    }

    public function delete(User $user, $model): bool
    {
        if ($user->role_id === 1) return true;
    
        if ($user->role_id === 2) {
            $subIds = $user->subusuarios()->pluck('id')->toArray();
            return $model->user_id === $user->id || in_array($model->user_id, $subIds);
        }
    
        return $model->user_id === $user->id;
    }
    
    public function restore(User $user, $model): bool
    {
        return $this->delete($user, $model);
    }

    public function forceDelete(User $user, $model): bool
    {
        return $this->delete($user, $model);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }
}
