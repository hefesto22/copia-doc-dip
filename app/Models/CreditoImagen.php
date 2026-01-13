<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditoImagen extends Model
{
    use HasFactory;

    protected $table = 'credito_imagenes';

    protected $fillable = [
        'credito_id',
        'ruta_cedula',
        'ruta_contrato',
        'ruta_garantia',
    ];
    

    // 🔥 Relación: una imagen pertenece a un crédito
    public function credito()
    {
        return $this->belongsTo(Credito::class, 'credito_id');
    }
}
