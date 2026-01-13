<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class DatosEmpresa extends Model
{
    protected $table = 'datos_empresa';

    protected $fillable = [
        'nombre',
        'rtn',
        'cai',
        'telefono',
        'direccion',
        'email',
        'lema',
        'rango_desde',
        'rango_hasta',
        'numero_actual',
        'fecha_limite_emision',
        'user_id',
    ];

    protected $casts = [
        'fecha_limite_emision' => 'date',
    ];

    /**
     * Usuario que registró los datos de la empresa.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Genera el siguiente número de factura en formato SAR.
     */
    public function generarSiguienteNumeroFactura(): string|null
    {
        $actual = $this->numero_actual ?? $this->rango_desde;

        $prefijo = substr($actual, 0, -8);
        $correlativo = intval(substr($actual, -8)) + 1;

        $nuevo = $prefijo . str_pad($correlativo, 8, '0', STR_PAD_LEFT);

        if ($nuevo > $this->rango_hasta) {
            return null; // Ya se pasó del rango autorizado
        }

        // Actualizamos y guardamos
        $this->numero_actual = $nuevo;
        $this->save();

        return $nuevo;
    }
}
