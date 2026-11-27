<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class facturacion extends Model
{

    protected $table = 'recibos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'codigo',
        'estado',
        'metodo_pago',
        'monto_pendiente',
        'total',
        'comprobante',
        'observaciones',
        'cliente_id',
        'cotizacion_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(cliente::class, 'cliente_id');
    }

    public function inventario()
    {
        return $this->belongsTo(inventario::class, 'inventario_id');
    }

    public function items()
    {
        return $this->hasMany(ReciboItem::class, 'recibo_id');
    }

    public function cotizacion()
    {
        return $this->belongsTo(cotizaciones::class, 'cotizacion_id');
    }
}
