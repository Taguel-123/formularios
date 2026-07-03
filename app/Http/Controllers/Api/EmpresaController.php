<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    // GET /api/empresas
    public function index()
    {
        return Empresa::all();
    }

    // POST /api/empresas
    public function store(Request $request)
    {
        $validated = $request->validate([
            'razon_social' => 'required|string|max:255',
            'nit' => 'required|string|unique:empresas,nit',
            'tipo_organizacion' => 'nullable|string',
            'direccion' => 'nullable|string',
            'ciudad' => 'nullable|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        return Empresa::create($validated);
    }

    // GET /api/empresas/{id}
    public function show(Empresa $empresa)
    {
        return $empresa->load('personal', 'propuestas');
    }

    // PUT /api/empresas/{id}
    public function update(Request $request, Empresa $empresa)
    {
        $validated = $request->validate([
            'razon_social' => 'sometimes|string|max:255',
            'nit' => 'sometimes|string|unique:empresas,nit,' . $empresa->id,
            'tipo_organizacion' => 'nullable|string',
            'direccion' => 'nullable|string',
            'ciudad' => 'nullable|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        $empresa->update($validated);
        return $empresa;
    }

    // DELETE /api/empresas/{id}
    public function destroy(Empresa $empresa)
    {
        $empresa->delete();
        return response()->noContent();
    }
}