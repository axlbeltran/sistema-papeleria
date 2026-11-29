<?php

declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class ConsultaProductoController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $datos = $request->validate(['codigo' => ['required','string','max:255']]);
        $producto = Producto::query()->with('categoria')->where('codigo', trim($datos['codigo']))->where('activo', true)->first();
        if (!$producto) return response()->json(['message' => 'Producto no encontrado o inactivo.'], 404);
        return response()->json([
            'nombre' => $producto->nombre, 'codigo' => $producto->codigo,
            'marca' => $producto->marca, 'categoria' => $producto->categoria?->nombre,
            'precio' => $producto->precio_venta, 'stock' => $producto->existencias,
            'minimo' => $producto->stock_minimo,
            'imagen' => $producto->imagen ? asset($producto->imagen) : null,
        ])->header('Cache-Control', 'no-store');
    }
}
