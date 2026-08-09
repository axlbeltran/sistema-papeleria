<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ActualizarProductoRequest;
use App\Http\Requests\Api\GuardarProductoRequest;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $busqueda = trim((string) $request->query('busqueda', ''));

        $productos = Producto::query()
            ->with('categoria:id,nombre')
            ->when($busqueda !== '', function ($consulta) use ($busqueda): void {
                $consulta->where(function ($subconsulta) use ($busqueda): void {
                    $subconsulta
                        ->where('codigo', 'like', "%{$busqueda}%")
                        ->orWhere('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('marca', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(10);

        return response()->json([
            'mensaje' => 'Productos consultados correctamente.',
            'datos' => $productos->items(),
            'paginacion' => [
                'pagina_actual' => $productos->currentPage(),
                'ultima_pagina' => $productos->lastPage(),
                'por_pagina' => $productos->perPage(),
                'total' => $productos->total(),
            ],
        ], 200);
    }

    public function store(
        GuardarProductoRequest $request
    ): JsonResponse {
        $producto = Producto::query()->create(
            $request->validated()
        );

        $producto->load('categoria:id,nombre');

        return response()->json([
            'mensaje' => 'Producto registrado correctamente.',
            'datos' => $producto,
        ], 201);
    }

    public function show(Producto $producto): JsonResponse
    {
        $producto->load('categoria:id,nombre');

        return response()->json([
            'mensaje' => 'Producto consultado correctamente.',
            'datos' => $producto,
        ], 200);
    }

    public function update(
        ActualizarProductoRequest $request,
        Producto $producto
    ): JsonResponse {
        $datos = $request->validated();

        if (
            array_key_exists('precio_compra', $datos)
            || array_key_exists('precio_venta', $datos)
        ) {
            $precioCompra = (float) (
                $datos['precio_compra']
                ?? $producto->precio_compra
            );

            $precioVenta = (float) (
                $datos['precio_venta']
                ?? $producto->precio_venta
            );

            if ($precioVenta < $precioCompra) {
                return response()->json([
                    'mensaje' => 'Los datos proporcionados no son válidos.',
                    'errores' => [
                        'precio_venta' => [
                            'El precio de venta debe ser mayor o igual al precio de compra.',
                        ],
                    ],
                ], 422);
            }
        }

        $producto->update($datos);
        $producto->load('categoria:id,nombre');

        return response()->json([
            'mensaje' => 'Producto actualizado correctamente.',
            'datos' => $producto,
        ], 200);
    }

    public function destroy(Producto $producto): JsonResponse
    {
        if (
            $producto->detallesCompra()->exists()
            || $producto->detallesVenta()->exists()
        ) {
            return response()->json([
                'mensaje' => 'El producto no puede eliminarse porque tiene movimientos registrados.',
            ], 409);
        }

        $producto->delete();

        return response()->json([
            'mensaje' => 'Producto eliminado correctamente.',
        ], 200);
    }
}