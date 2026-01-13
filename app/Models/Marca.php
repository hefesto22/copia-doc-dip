<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Marca extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'user_id',
        'estado',
    ];

    /**
     * Relación: una marca pertenece a un usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

        public function reparaciones()
    {
        return $this->hasMany(Reparacion::class);
    }
}
