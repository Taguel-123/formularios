<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Propuesta extends Model
{
    protected $fillable = [
        'convocatoria_id', 'empresa_id', 'representante_legal_id',
        'fecha_presentacion', 'monto_bs', 'monto_en_letras', 'estado',
    ];

    public function convocatoria()
    {
        return $this->belongsTo(Convocatoria::class);
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function representanteLegal()
    {
        return $this->belongsTo(Personal::class, 'representante_legal_id');
    }

    public function personal()
    {
        return $this->belongsToMany(Personal::class, 'propuesta_personals')
                     ->withPivot('cargo_en_propuesta')
                     ->withTimestamps();
    }

    public function documentosGenerados()
    {
        return $this->hasMany(DocumentoGenerado::class);
    }
}