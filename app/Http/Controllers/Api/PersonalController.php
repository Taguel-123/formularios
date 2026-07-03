<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index()
    {
        return Personal::with('empresa')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'cargo' => 'nullable|string',
            'apellido_paterno' => 'nullable|string',
            'apellido_materno' => 'nullable|string',
            'nombres' => 'required|string',
            'cedula_identidad' => 'nullable|string',
            'lugar_emision_ci' => 'nullable|string',
        ]);

        return Personal::create($validated);
    }

    public function show(Personal $personal)
    {
        return $personal->load('empresa', 'propuestas');
    }

    public function update(Request $request, Personal $personal)
    {
        $validated = $request->validate([
            'empresa_id' => 'sometimes|exists:empresas,id',
            'cargo' => 'nullable|string',
            'apellido_paterno' => 'nullable|string',
            'apellido_materno' => 'nullable|string',
            'nombres' => 'sometimes|string',
            'cedula_identidad' => 'nullable|string',
            'lugar_emision_ci' => 'nullable|string',
        ]);

        $personal->update($validated);
        return $personal;
    }

    public function destroy(Personal $personal)
    {
        $personal->delete();
        return response()->noContent();
    }
}