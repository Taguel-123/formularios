<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Formulario;
use Illuminate\Http\Request;

class FormularioController extends Controller
{
    public function index()
    {
        return Formulario::orderBy('orden')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|unique:formularios,codigo',
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'ruta_plantilla' => 'nullable|string',
            'orden' => 'nullable|integer',
        ]);

        return Formulario::create($validated);
    }

    public function show(Formulario $formulario)
    {
        return $formulario;
    }

    public function update(Request $request, Formulario $formulario)
    {
        $validated = $request->validate([
            'codigo' => 'sometimes|string|unique:formularios,codigo,' . $formulario->id,
            'nombre' => 'sometimes|string',
            'descripcion' => 'nullable|string',
            'ruta_plantilla' => 'nullable|string',
            'orden' => 'nullable|integer',
        ]);

        $formulario->update($validated);
        return $formulario;
    }

    public function destroy(Formulario $formulario)
    {
        $formulario->delete();
        return response()->noContent();
    }
}