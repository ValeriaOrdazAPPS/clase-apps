<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirante extends Model
{
    protected $fillable = [
    'nombre_completo',
    'correo',
    'pregunta',
    'respuesta',
    'telefono',
    ];
}
