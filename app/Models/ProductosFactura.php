<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductosFactura extends Model
{
    use HasFactory;

    protected $table = 'productosfactura';

    protected $fillable = [
        'factura_id',
        'tipo',
        'referencia_id',
        'cantidad',
        'precio_unitario',
        'porcentaje_isv',
        'total_isv',
        'subtotal',
        'total',
        'costo',

    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'porcentaje_isv'  => 'decimal:2',
        'total_isv'       => 'decimal:2',
        'subtotal'        => 'decimal:2',
        'total'           => 'decimal:2',
        'costo' => 'decimal:2',

    ];

    // Relación inversa con la factura
    public function factura()
    {
        return $this->belongsTo(Factura::class);
    }

    // Relación dinámica con el producto real (según tipo)
    public function producto()
    {
        return match ($this->tipo) {
            'producto'    => \App\Models\Producto::find($this->referencia_id),
            'computadora' => \App\Models\Computadora::find($this->referencia_id),
            'consola'     => \App\Models\Consola::find($this->referencia_id),
            default       => null,
        };
    }

    // Nombre del producto, acceso rápido
    public function getNombreAttribute()
    {
        return $this->producto()?->nombre ?? 'Desconocido';
    }
}
