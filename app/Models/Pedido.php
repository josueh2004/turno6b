<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id', 
        'formapago_id',
        'estadofactura_id',
        'perfil_id',
        'fecha_emision',
        'total',
    ];
}
