<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class proveedor extends Model
{


    protected $table = 'proveedor';
    protected $primaryKey = 'id';
    protected $fillable = [
        'razon_social',
        'linea',
        'contacto',
        'identificacion',
        'email',
        'direccion',
        'alias',
        'nombre',
        'cargo',
        'cedula',
        'movil',
        'telefono'
    ];
    public function inventarios()
    {
        return $this->hasMany(inventario::class, 'proveedor_id');
    }
}
