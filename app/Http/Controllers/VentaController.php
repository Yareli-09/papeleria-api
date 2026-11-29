<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
   public function index()
{
    $ventas = Venta::with(['cliente', 'detalles.producto'])
        ->latest('fecha')
        ->get();

    return response()->json([
        'data' => $ventas,
    ]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => ['nullable', 'exists:clientes,id'],
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'estado' => ['nullable', 'string', 'max:30'],
        ]);

        $venta = DB::transaction(function () use ($validated) {
            $producto = Producto::findOrFail($validated['producto_id']);
            $cantidad = (int) $validated['cantidad'];
            $precioUnitario = (float) $producto->precio;
            $subtotal = $precioUnitario * $cantidad;

            $venta = Venta::create([
                'cliente_id' => $validated['cliente_id'] ?? null,
                'fecha' => now(),
                'total' => $subtotal,
                'estado' => $validated['estado'] ?? 'completada',
            ]);

            DetalleVenta::create([
                'venta_id' => $venta->id,
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'subtotal' => $subtotal,
            ]);

            if ($producto->stock !== null) {
                $producto->decrement('stock', $cantidad);
            }

            return $venta->load(['cliente', 'detalles.producto']);
        });

        return response()->json([
            'message' => 'Venta registrada correctamente',
            'data' => $venta,
        ], 201);
    }

    public function show($id)
    {
        $venta = Venta::with(['cliente', 'detalles.producto'])->findOrFail($id);

        return response()->json([
            'data' => $venta,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'cliente_id' => ['nullable', 'exists:clientes,id'],
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'estado' => ['nullable', 'string', 'max:30'],
        ]);

        $venta = DB::transaction(function () use ($validated, $id) {
            $venta = Venta::with('detalles')->findOrFail($id);
            $detalleAnterior = $venta->detalles->first();

            if ($detalleAnterior && $detalleAnterior->producto_id) {
                $prodAnterior = Producto::find($detalleAnterior->producto_id);
                if ($prodAnterior && $prodAnterior->stock !== null) {
                    $prodAnterior->increment('stock', (int) $detalleAnterior->cantidad);
                }
            }

            $producto = Producto::findOrFail($validated['producto_id']);
            $cantidad = (int) $validated['cantidad'];
            $precioUnitario = (float) $producto->precio;
            $subtotal = $precioUnitario * $cantidad;

            $venta->update([
                'cliente_id' => $validated['cliente_id'] ?? null,
                'total' => $subtotal,
                'estado' => $validated['estado'] ?? $venta->estado ?? 'completada',
            ]);

            if ($detalleAnterior) {
                $detalleAnterior->update([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotal,
                ]);
            } else {
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotal,
                ]);
            }

            if ($producto->stock !== null) {
                $producto->decrement('stock', $cantidad);
            }

            return $venta->load(['cliente', 'detalles.producto']);
        });

        return response()->json([
            'message' => 'Venta actualizada correctamente',
            'data' => $venta,
        ]);
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $venta = Venta::with('detalles')->findOrFail($id);

            foreach ($venta->detalles as $det) {
                if ($det->producto_id) {
                    $prod = Producto::find($det->producto_id);
                    if ($prod && $prod->stock !== null) {
                        $prod->increment('stock', (int) $det->cantidad);
                    }
                }
            }

            $venta->detalles()->delete();
            $venta->delete();
        });

        return response()->json([
            'message' => 'Venta eliminada correctamente',
        ]);
    }
}