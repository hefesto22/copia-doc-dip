<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagoCuota extends Model
{
    use HasFactory;

    protected $table = 'pagos_cuotas';

    protected $fillable = [
        'credito_id',
        'user_id',         // Quién registró el pago
        'monto_pagado',
        'fecha_pago',
        'es_cuota_normal', // ✅ Nuevo campo agregado
    ];

    protected $casts = [
        'monto_pagado'     => 'decimal:2',
        'fecha_pago'       => 'date',
        'user_id'          => 'integer',
        'es_cuota_normal'  => 'boolean', // ✅ Cast del nuevo campo
    ];

    /**
     * El pago pertenece a un crédito.
     */
    public function credito()
    {
        return $this->belongsTo(Credito::class);
    }

    /**
     * El pago fue registrado por un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
