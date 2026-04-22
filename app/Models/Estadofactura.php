<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estadofactura extends Model
{
    protected $table = 'estadofacturas';

    protected $fillable = [
        'nombre', 
        'descripcion',
    ];
}
