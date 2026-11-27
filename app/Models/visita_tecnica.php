<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class visita_tecnica extends Model
{
    protected $table = 'visita_tecnica';

    protected $fillable = [
        'cliente_id',
        'hora_visita',
        'fecha_visita',
        'observaciones',
        'motivo',
        'estado',
        'modalidad',
        'notificacion_enviada',
        'notificacion_dia_visita_enviada',
        'direcion',
        'tecnico_id',
        'compresor_id',
        'user_id',
    ];

    public function tecnico()
    {
        return $this->belongsTo(tecnico::class, 'tecnico_id');
    }

    public function user()
    {
        return $this->belongsTo(usuarios::class, 'user_id');
    }

    public function cliente()
    {
        return $this->belongsTo(cliente::class, 'cliente_id');
    }

    public function compresor()
    {
        return $this->belongsTo(compresor::class, 'compresor_id');
    }
}
