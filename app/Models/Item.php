<?php
// app/Models/Item.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items'; // mismo alias usado en fromSub()
    protected $primaryKey = 'uid';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'uid', 'id', 'nombre', 'precio', 'isv', 'cantidad', 'categoria_id', 'tipo', 'user_id',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}


