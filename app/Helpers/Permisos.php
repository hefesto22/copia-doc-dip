<?php

// app/Helpers/Permisos.php
namespace App\Helpers;

use App\Models\User;

class Permisos
{
    public static function puedeGestionar(User $user, int $ownerId): bool
    {
        if (! $user->relationLoaded('subusuarios')) {
            $user->load('subusuarios');
        }

        if ($user->role_id === 1) {
            return true;
        }

        if ($user->role_id === 2) {
            $subIds = $user->subusuarios->pluck('id')->toArray();
            return $user->id === $ownerId || in_array($ownerId, $subIds);
        }

        return $user->id === $ownerId;
    }
}

