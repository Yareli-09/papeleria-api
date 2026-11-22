<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ProductoController extends Controller
{
    private function reglas(?int $id = null): array
    {
        return [
            'nombre'      => 'required|string|max:120',
            'codigo'      => 'required|string|max:30|unique:productos,codigo' . ($id ? ",$id" : ''),
            'categoria'   => 'required|string|max:60',
            'marca'       => 'nullable|string|max:60',
            'descripcion' => 'nullable|string',
            'precio'      => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ];
    }

    // GET /api/v1/productos
    public function index(): JsonResponse
    {
        try {
            $productos = Producto::orderBy('id')->get();
            return response()->json([
                'success' => true,
                'message' => 'Lista de productos obtenida correctamente',
                'data'    => $productos,
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor',
            ], 500);
        }
    }

    // GET /api/v1/productos/{id}
    public function show($id): JsonResponse
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Producto encontrado',
            'data'    => $producto,
        ], 200);
    }

    // POST /api/v1/productos
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), $this->reglas());

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors'  => $validator->errors(),
            ], 400);
        }

        $producto = Producto::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Producto creado correctamente',
            'data'    => $producto,
        ], 201);
    }

    // PUT /api/v1/productos/{id}
    public function update(Request $request, $id): JsonResponse
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
            ], 404);
        }

        $validator = Validator::make($request->all(), $this->reglas($producto->id));

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors'  => $validator->errors(),
            ], 400);
        }

        $producto->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado correctamente',
            'data'    => $producto,
        ], 200);
    }

    // DELETE /api/v1/productos/{id}
    public function destroy($id): JsonResponse
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
            ], 404);
        }

        $producto->delete();

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado correctamente',
        ], 200);
    }
}