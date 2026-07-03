<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Propuesta;
use Illuminate\Http\Request;

class PropuestaController extends Controller
{
    public function index()
    {
        return Propuesta::with('empresa', 'convocatoria')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'convocatoria_id' => 'required|exists:convocatorias,id',
            'empresa_id' => 'required|exists:empresas,id',
            'representante_legal_id' => 'nullable|exists:personal,id',
            'fecha_presentacion' => 'nullable|date',
            'monto_bs' => 'nullable|numeric',
            'monto_en_letras' => 'nullable|string',
            'estado' => 'nullable|string',
        ]);

        return Propuesta::create($validated);
    }

    public function show(Propuesta $propuesta)
    {
        return $propuesta->load('empresa', 'convocatoria', 'representanteLegal', 'personal', 'documentosGenerados');
    }

    public function update(Request $request, Propuesta $propuesta)
    {
        $validated = $request->validate([
            'convocatoria_id' => 'sometimes|exists:convocatorias,id',
            'empresa_id' => 'sometimes|exists:empresas,id',
            'representante_legal_id' => 'nullable|exists:personal,id',
            'fecha_presentacion' => 'nullable|date',
            'monto_bs' => 'nullable|numeric',
            'monto_en_letras' => 'nullable|string',
            'estado' => 'nullable|string',
        ]);

        $propuesta->update($validated);
        return $propuesta;
    }

    public function destroy(Propuesta $propuesta)
    {
        $propuesta->delete();
        return response()->noContent();
    }
}