<?php

namespace App\Policies\Traits;

use App\Models\User;

trait DenegarAccesoRol4
{
    protected function denegarSiRol4(User $user): bool
    {
        return $user->role_id !== 4;
    }

    protected function denegarSiRol4Y(...$conditions): bool
    {
        return $this->denegarSiRol4(...$conditions) && collect($conditions)->every(fn ($result) => $result === true);
    }
}
