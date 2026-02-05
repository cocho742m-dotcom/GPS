<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $fillable = [
        'vehiculo_id',
        'buque_id',
        'bodega',
        'tipo_movimiento',
        'fecha_ingreso',
        'fecha_salida',
        'latitud',
        'longitud',
        'velocidad',
        'foto_base64',
        'observaciones'
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function buque()
    {
        return $this->belongsTo(Buque::class);
    }
}
