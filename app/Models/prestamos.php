<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class prestamos extends Model
{
    public function cliente()
    {
        return $this->belongsTo(cliente::class, 'cliente_id');
    }
}
