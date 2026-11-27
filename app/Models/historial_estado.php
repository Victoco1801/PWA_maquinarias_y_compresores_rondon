<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class historial_estado extends Model
{
    protected $table = 'historial_estado';

    protected $fillable = [
        'orden_servicio_id',
        'estado_anterior',
        'estado_nuevo',
        'usuario_id',
        'observaciones',
    ];
}
