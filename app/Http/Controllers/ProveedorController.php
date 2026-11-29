<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Proveedor::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'contacto' => ['nullable', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:25'],
            'correo' => ['nullable', 'email', 'max:120'],
        ]);

        $proveedor = Proveedor::create($validated);

        return response()->json([
            'message' => 'Proveedor creado correctamente',
            'data' => $proveedor,
        ], 201);
    }

    public function show($id)
    {
        return response()->json([
            'data' => Proveedor::findOrFail($id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'contacto' => ['nullable', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:25'],
            'correo' => ['nullable', 'email', 'max:120'],
        ]);

        $proveedor = Proveedor::findOrFail($id);
        $proveedor->update($validated);

        return response()->json([
            'message' => 'Proveedor actualizado correctamente',
            'data' => $proveedor,
        ]);
    }

    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->delete();

        return response()->json([
            'message' => 'Proveedor eliminado correctamente',
        ]);
    }
}