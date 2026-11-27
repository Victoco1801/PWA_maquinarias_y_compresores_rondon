<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categoriaItem extends Model
{

    protected $table = 'categoria_item';
    protected $primaryKey = 'id';
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion'
    ];

    public function inventario()
    {
        return $this->hasMany(inventario::class, 'categoria_item_id');
    }
}
