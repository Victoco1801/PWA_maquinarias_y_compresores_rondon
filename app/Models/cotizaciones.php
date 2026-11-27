<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cotizaciones extends Model
{

    protected $table = 'cotizaciones';
    protected $primaryKey = 'id';
    protected $fillable = [
        'estado',
        'total',
        'observaciones',
        'codigo',
        'cliente_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(cliente::class, 'cliente_id');
    }

    public function compresor()
    {
        return $this->belongsTo(compresor::class, 'compresor_id');
    }

    public function inventario()
    {
        return $this->belongsTo(inventario::class, 'inventario_id');
    }

    public function items()
    {
        return $this->hasMany(\App\Models\CotizacionItem::class, 'cotizacion_id');
    }
}
