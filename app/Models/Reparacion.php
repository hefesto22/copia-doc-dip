<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reparacion extends Model
{
    protected $table = 'reparaciones';

    protected $fillable = [
        'user_id',
        'telefono',
        'nombre',
        'tipo_equipo',
        'marca_id',
        'modelo',
        'observaciones',
        'pieza_necesaria',
        'costo_piezas',
        'mano_obra',
        'anticipo',
        'total',
        'restante', // Nuevo campo agregado
        'fecha_registro',
        'fecha_retiro',
        'estado',
    ];

    protected $casts = [
        'fecha_registro' => 'datetime',
        'fecha_retiro' => 'datetime',
        'costo_piezas' => 'decimal:2',
        'mano_obra' => 'decimal:2',
        'anticipo' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Relación con la marca.
     */
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }
    protected static function booted()
    {
        static::creating(function ($reparacion) {
            $reparacion->total = ($reparacion->costo_piezas ?? 0) + ($reparacion->mano_obra ?? 0);
            $reparacion->restante = $reparacion->total - ($reparacion->anticipo ?? 0);
        });

        static::updating(function ($reparacion) {
            $reparacion->total = ($reparacion->costo_piezas ?? 0) + ($reparacion->mano_obra ?? 0);
            $reparacion->restante = $reparacion->total - ($reparacion->anticipo ?? 0);
        });
    }
    public function setTipoEquipoAttribute($value)
    {
        $this->attributes['tipo_equipo'] = strtoupper($value);
    }
}
