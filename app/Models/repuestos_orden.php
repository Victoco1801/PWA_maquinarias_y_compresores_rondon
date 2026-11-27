<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class repuestos_orden extends Model
{
    protected $table = 'repuestos_orden';

    protected $fillable = [
        'orden_servicio_id',
        'inventario_id',
        'cantidad',
        'costo_unitario',
        'precio_key',
        'usuario_id',
    ];

    public function inventario()
    {
        return $this->belongsTo(inventario::class, 'inventario_id');
    }

    public function orden()
    {
        return $this->belongsTo(orden_servicio::class, 'orden_servicio_id');
    }
}
