<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formulario extends Model
{
    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'ruta_plantilla', 'orden',
    ];

    public function documentosGenerados()
    {
        return $this->hasMany(DocumentoGenerado::class);
    }
}