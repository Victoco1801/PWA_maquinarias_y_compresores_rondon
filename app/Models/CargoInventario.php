<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargoInventario extends Model
{

    protected $table = 'cargo_inventario';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'compra_id',
        'proveedor_id',
        'item_id',
        'cantidad',
        'costo_unitario',
        'usuario_id',
        'nota_entrega',
        'nota'
    ];

    public function compra()
    {
        return $this->belongsTo(CompraInventario::class, 'compra_id');
    }

    public function inventario()
    {
        return $this->belongsTo(inventario::class, 'item_id');
    }

    public function usuario()
    {
        return $this->belongsTo(usuarios::class, 'usuario_id');
    }
}
