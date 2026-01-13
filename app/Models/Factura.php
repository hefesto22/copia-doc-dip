<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Factura extends Model
{
    use HasFactory;

    protected $table = 'facturas';

    protected $fillable = [
        'numero_factura',
        'cai',
        'fecha_emision',
        'cliente_rtn',
        'cliente_nombre',
        'cliente_direccion',
        'subtotal_sin_isv',
        'total_isv',
        'bruto',
        'descuento',
        'total_final',
        'user_id',
        'datos_empresa_id',
    ];

    protected $casts = [
        'fecha_emision' => 'datetime',
        'subtotal_sin_isv' => 'decimal:2',
        'total_isv'        => 'decimal:2',
        'bruto'            => 'decimal:2',
        'descuento'        => 'decimal:2',
        'total_final'      => 'decimal:2',
    ];

    // Relación con usuario (quien generó la factura)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con los productos facturados
    public function productos()
    {
        return $this->hasMany(ProductosFactura::class);
    }

    public function empresa()
    {
        return $this->belongsTo(\App\Models\DatosEmpresa::class, 'datos_empresa_id');
    }
}
