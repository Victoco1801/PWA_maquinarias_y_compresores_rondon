<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CotizacionItem extends Model
{
    protected $table = 'cotizacion_items';
    protected $primaryKey = 'id';
    protected $fillable = [
        'cotizacion_id',
        'inventario_id',
        'cantidad',
        'precio'
    ];

    public function cotizacion()
    {
        return $this->belongsTo(cotizaciones::class, 'cotizacion_id');
    }

    public function inventario()
    {
        return $this->belongsTo(inventario::class, 'inventario_id');
    }
}
