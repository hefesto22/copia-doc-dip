<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Marca;

class Computadora extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'categoria_id',
        'marca_id',
        'modelo', 
        'procesador', // ahora string
        'disco',      // ahora string
        'ram',        // ahora string
        'precio',
        'costo',
        'isv',
        'cantidad',
        'estado',
        'user_id',
    ];

    // Relaciones

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }
}
