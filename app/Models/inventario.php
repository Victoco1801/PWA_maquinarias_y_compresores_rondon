<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class inventario extends Model
{

    protected $table = 'inventario';
    protected $primaryKey = 'id';
    protected $fillable = [
        'codigo',
        'medida',
        'nombre',
        'cantidad',
        'costo',
        'venta1',
        'venta2',
        'venta3',
        'venta4',
        'stock_minimo',
        'stock_maximo',
        'descripcion',
        'proveedor_id',
        'categoria_item_id',
    ];
    public function proveedor()
    {
        return $this->belongsTo(proveedor::class, 'proveedor_id');
    }

    public function cargosInventario()
    {
        return $this->hasMany(CargoInventario::class, 'item_id');
    }

    public function categoriaItem()
    {
        return $this->belongsTo(categoriaItem::class, 'categoria_item_id');
    }

    public function cotizaciones()
    {
        return $this->hasMany(cotizaciones::class, 'inventario_id');
    }
}
