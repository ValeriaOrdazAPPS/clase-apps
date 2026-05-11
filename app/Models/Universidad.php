<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Universidad extends Model
{
    protected $fillable = [
    'nombre',
    'imagen',
    'descripcion',
    'web',
    'telefono',
    'contacto',
    'youtube',
    'facebook',
    'instagram',
    ];

    //Una universidad puede tener muchas carreras
    public function carreras()
    {
        return $this->belongsToMany(
            Carrera::class,                 //modelo relacionado      
            'universidad_carreras',         //tabla intermedia o pivote
            'universidad_id',               //llave de este modelo
            'carrera_id'                    //llave de otro modelo
        );
     }      



}
