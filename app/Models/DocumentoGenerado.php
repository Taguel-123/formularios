<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoGenerado extends Model
{
    protected $table = 'documentos_generados'; // nombre real de la tabla

    protected $fillable = [
        'propuesta_id', 'formulario_id', 'ruta_archivo', 'generado_en',
    ];

    public function personal()
    {
        return $this->belongsToMany(Personal::class, 'propuesta_personal')
                    ->withPivot('cargo_en_propuesta')
                    ->withTimestamps();
    }
}