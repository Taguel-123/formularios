<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = [
        'razon_social', 'tipo_organizacion', 'nit',
        'matricula_numero', 'matricula_anterior',
        'direccion', 'ciudad', 'pais', 'telefono', 'fax', 'email',
    ];

    public function personal()
    {
        return $this->hasMany(Personal::class);
    }

    public function propuestas()
    {
        return $this->hasMany(Propuesta::class);
    }
}