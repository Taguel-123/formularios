<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    public function index()
    {
        return Convocatoria::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entidad_convocante' => 'required|string',
            'nro_convocatoria' => 'required|string',
            'cuce' => 'required|string',
            'tipo_convocatoria' => 'nullable|string',
            'objeto_contratacion' => 'required|string',
            'lugar_entrega' => 'nullable|string',
            'fecha_apertura' => 'nullable|date',
            'hora_apertura' => 'nullable',
            'resolucion_administrativa_nro' => 'nullable|string',
            'resolucion_fecha' => 'nullable|date',
            'plazo_validez_dias' => 'nullable|integer',
        ]);

        return Convocatoria::create($validated);
    }

    public function show(Convocatoria $convocatoria)
    {
        return $convocatoria->load('propuestas');
    }

    public function update(Request $request, Convocatoria $convocatoria)
    {
        $validated = $request->validate([
            'entidad_convocante' => 'sometimes|string',
            'nro_convocatoria' => 'sometimes|string',
            'cuce' => 'sometimes|string',
            'tipo_convocatoria' => 'nullable|string',
            'objeto_contratacion' => 'sometimes|string',
            'lugar_entrega' => 'nullable|string',
            'fecha_apertura' => 'nullable|date',
            'hora_apertura' => 'nullable',
            'resolucion_administrativa_nro' => 'nullable|string',
            'resolucion_fecha' => 'nullable|date',
            'plazo_validez_dias' => 'nullable|integer',
        ]);

        $convocatoria->update($validated);
        return $convocatoria;
    }

    public function destroy(Convocatoria $convocatoria)
    {
        $convocatoria->delete();
        return response()->noContent();
    }
}