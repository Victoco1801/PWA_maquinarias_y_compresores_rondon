<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class compresor extends Model
{
    protected $table = 'compresor';

    protected $primaryKey = 'id';

    protected $fillable = [
        'modelo',
        'potencia',
        'marca_id',
        'cliente_id',
    ];

    public function cliente()
    {
        return $this->belongsTo(cliente::class, 'cliente_id');
    }

    public function cotizaciones()
    {
        return $this->hasMany(cotizaciones::class, 'compresor_id');
    }

    public function visitasTecnicas()
    {
        return $this->hasMany(visita_tecnica::class, 'compresor_id');
    }

    public function marca()
    {
        return $this->belongsTo(marca::class, 'marca_id');
    }

    public function ordenesServicio()
    {
        return $this->hasMany(orden_servicio::class);
    }

    public function preAlertas(): HasMany
    {
        return $this->hasMany(PreAlerta::class, 'compresor_id');
    }
}
