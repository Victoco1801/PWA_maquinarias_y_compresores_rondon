<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReciboItem extends Model
{
    protected $table = 'recibo_items';
    protected $primaryKey = 'id';
    protected $fillable = [
        'recibo_id',
        'inventario_id',
        'cantidad',
        'precio'
    ];

    public function recibo()
    {
        return $this->belongsTo(facturacion::class, 'recibo_id');
    }

    public function inventario()
    {
        return $this->belongsTo(inventario::class, 'inventario_id');
    }
}
