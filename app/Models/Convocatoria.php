<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Convocatoria extends Model
{
    protected $fillable = [
        'entidad_convocante', 'nro_convocatoria', 'cuce', 'tipo_convocatoria',
        'objeto_contratacion', 'lugar_entrega', 'fecha_apertura', 'hora_apertura',
        'resolucion_administrativa_nro', 'resolucion_fecha', 'plazo_validez_dias',
    ];

    public function propuestas()
    {
        return $this->hasMany(Propuesta::class);
    }
}