<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'user_id',
        'estado',
    ];

    /**
     * Relación con el usuario que la registró.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
