<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cobrar extends Model
{
    protected $table = 'cobrar';
    protected $primaryKey = 'id';
    protected $fillable = [
        'numero_nota',
        'metodo_pago',
        'fecha_factura',
        'total',
        'observaciones',
        'facturacion_id'
    ];

    public function facturacion()
    {
        return $this->belongsTo(facturacion::class, 'facturacion_id');
    }
}
