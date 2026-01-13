<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Credito extends Model
{
    use HasFactory;

    protected $table = 'creditos';

    protected $fillable = [
        'user_id',
        'nombre',
        'periodicidad_pago',
        'fecha_pago',
        'tasa_interes',
        'cedula',
        'monto',
        'meses',
        'cuota',
        'cuota_original',
        'antes_de_abono',
        'saldo_actual',
        'monto_pagado',
        'fecha_ultimo_pago',
        'estado',
        'garantia',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'fecha_ultimo_pago' => 'datetime',
        'fecha_registro' => 'datetime',
        'saldo_actual' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'monto' => 'decimal:2',
        'cuota_mensual' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function imagenes()
    {
        return $this->hasOne(\App\Models\CreditoImagen::class, 'credito_id');
    }

    public function pagosCuotas()
    {
        return $this->hasMany(PagoCuota::class);
    }

    public function recalcularUltimaCuota()
    {
        $nuevoSaldo = round($this->saldo_actual, 2);
    
        // Determinar si la cuota actual supera o iguala el saldo
        if ($this->cuota >= $nuevoSaldo) {
            // Usar tasa efectiva según periodicidad
            $tasaMensual = $this->tasa_interes / 100;
    
            $tasaPorPeriodo = match ($this->periodicidad_pago) {
                'mensual'   => pow(1 + $tasaMensual, 1) - 1,
                'quincenal' => 0.05,
                'semanal'   => 0.025,
                default     => $tasaMensual,
            };
    
            $interes = round($nuevoSaldo * $tasaPorPeriodo, 2);
            $cuotaFinal = round($nuevoSaldo + $interes, 2);
    
            $this->update([
                'cuota' => $cuotaFinal,
            ]);
        } else {
            // Restaurar cuota original si no es la última cuota
            if (!is_null($this->cuota_original)) {
                $this->update([
                    'cuota' => $this->cuota_original,
                ]);
            }
        }
    }      
    // ─── Agregado: eliminar imágenes al borrar el crédito ──────────────

protected static function boot()
{
    parent::boot();

    static::deleting(function ($credito) {
        $imagenes = $credito->imagenes;

        if ($imagenes) {
            $archivos = collect([
                $imagenes->ruta_cedula,
                $imagenes->ruta_contrato,
                $imagenes->ruta_garantia,
            ])->filter(); // Elimina nulos

            // Eliminar los archivos existentes
            foreach ($archivos as $archivo) {
                if (Storage::disk('public')->exists($archivo)) {
                    Storage::disk('public')->delete($archivo);
                }
            }

            // Eliminar carpeta si queda vacía
            $primerArchivo = $archivos->first();
            if ($primerArchivo) {
                $carpeta = dirname($primerArchivo);
                if (
                    Storage::disk('public')->exists($carpeta) &&
                    count(Storage::disk('public')->allFiles($carpeta)) === 0
                ) {
                    Storage::disk('public')->deleteDirectory($carpeta);
                }
            }

            // Eliminar el registro de imagenes
            $imagenes->delete();
        }
    });
}


}
