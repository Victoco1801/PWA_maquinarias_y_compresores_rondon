<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraInventario extends Model
{
    protected $table = 'compras_inventario';

    protected $fillable = [
        'proveedor_id',
        'usuario_id',
        'monto_total',
        'monto_pagado',
        'estado',
        'nota_entrega',
        'nota',
    ];

    protected $casts = [
        'monto_total' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
    ];

    public function proveedor()
    {
        return $this->belongsTo(proveedor::class, 'proveedor_id');
    }

    public function usuario()
    {
        return $this->belongsTo(usuarios::class, 'usuario_id');
    }

    public function cargos()
    {
        return $this->hasMany(CargoInventario::class, 'compra_id');
    }
}
