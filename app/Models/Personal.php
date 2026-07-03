<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    protected $table = 'personal'; // le decimos el nombre real de la tabla

    protected $fillable = [
        'empresa_id', 'cargo', 'apellido_paterno', 'apellido_materno',
        'nombres', 'cedula_identidad', 'lugar_emision_ci',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function propuestas()
    {
        return $this->belongsToMany(Propuesta::class, 'propuesta_personal')
                    ->withPivot('cargo_en_propuesta')
                    ->withTimestamps();
    }
}