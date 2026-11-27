<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraReporte;

class marca extends Model
{


    protected $table = 'marca_com';
    protected $primaryKey = 'id';
    protected $fillable = [
        'marca',
        'descripcion',
    ];
}
