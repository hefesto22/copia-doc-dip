<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consola extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'categoria_id',
        'marca_id',
        'user_id',
        'cantidad_mandos',
        'stock',
        'precio',
        'costo',
        'isv',
        'estado',
    ];

    // Relación con categoría
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    // Relación con marca
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    // Relación con usuario que la registró
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
