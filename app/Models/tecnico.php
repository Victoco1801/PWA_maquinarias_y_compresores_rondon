<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraReporte;

class tecnico extends Model
{
    

    protected $table = 'tecnico';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];
}
