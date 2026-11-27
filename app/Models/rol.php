<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rol extends Model
{

    protected $table = 'rol';
    protected $fillable = ['nombre', 'descripcion'];

    public function usuarios()
    {
        return $this->hasMany(usuarios::class, 'rol_id');
    }

}
