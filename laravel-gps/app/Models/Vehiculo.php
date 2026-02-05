<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $fillable = ['placa', 'tipo', 'estado'];

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }
}
