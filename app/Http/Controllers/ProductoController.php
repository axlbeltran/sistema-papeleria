<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarProductoRequest;
use App\Http\Requests\GuardarProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('busqueda', ''));

        $productos = Producto::query()
            ->withExists(['detallesCompra', 'detallesVenta'])
            ->with('categoria')
            ->when($busqueda !== '', function ($consulta) use ($busqueda): void {
                $consulta->where(function ($subconsulta) use ($busqueda): void {
                    $subconsulta
                        ->where('codigo', 'like', "%{$busqueda}%")
                        ->orWhere('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('marca', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $totalProductos = Producto::query()->count();

        $productosActivos = Producto::query()
            ->where('activo', true)
            ->count();

        $productosStockBajo = Producto::query()
            ->whereColumn('existencias', '<=', 'stock_minimo')
            ->where('existencias', '>', 0)
            ->count();

        $productosAgotados = Producto::query()
            ->where('existencias', 0)
            ->count();

        $valorInventario = (float) Producto::query()
            ->selectRaw(
                'COALESCE(SUM(precio_compra * existencias), 0) AS valor'
            )
            ->value('valor');

        return view('productos.index', compact(
            'productos',
            'busqueda',
            'totalProductos',
            'productosActivos',
            'productosStockBajo',
            'productosAgotados',
            'valorInventario',
        ));
    }

    public function create(): View
    {
        $categorias = Categoria::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('productos.create', compact('categorias'));
    }

    public function store(GuardarProductoRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');

            $nombreArchivo = Str::uuid()->toString()
                . '.'
                . $imagen->getClientOriginalExtension();

            $imagen->move(
                public_path('imagenes/productos'),
                $nombreArchivo
            );

            $datos['imagen'] = 'imagenes/productos/' . $nombreArchivo;
        }

        Producto::query()->create($datos);

        return redirect()
            ->route('productos.index')
            ->with('exito', 'El producto fue registrado correctamente.');
    }

    public function show(Producto $producto): View
    {
        $producto->load('categoria');

        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto): View
    {
        $categorias = Categoria::query()
            ->where('activo', true)
            ->orWhere('id', $producto->categoria_id)
            ->orderBy('nombre')
            ->get();

        return view('productos.edit', compact(
            'producto',
            'categorias',
        ));
    }

    public function update(
        ActualizarProductoRequest $request,
        Producto $producto
    ): RedirectResponse {
        $datos = $request->validated();

        if ($request->hasFile('imagen')) {
            if (
                $producto->imagen !== null
                && File::exists(public_path($producto->imagen))
            ) {
                File::delete(public_path($producto->imagen));
            }

            $imagen = $request->file('imagen');

            $nombreArchivo = Str::uuid()->toString()
                . '.'
                . $imagen->getClientOriginalExtension();

            $imagen->move(
                public_path('imagenes/productos'),
                $nombreArchivo
            );

            $datos['imagen'] = 'imagenes/productos/' . $nombreArchivo;
        }

        $producto->update($datos);

        return redirect()
            ->route('productos.index')
            ->with('exito', 'El producto fue actualizado correctamente.');
    }

public function destroy(Producto $producto): RedirectResponse
{
    $tieneVentas = $producto->detallesVenta()->exists();

    $tieneCompras = $producto->detallesCompra()->exists();

    if ($tieneVentas || $tieneCompras) {
        $producto->update([
            'activo' => false,
        ]);

        return redirect()
            ->route('productos.index')
            ->with(
                'exito',
                'El producto tiene movimientos registrados. Fue desactivado para conservar su historial.'
            );
    }

    $imagen = $producto->imagen;

    $producto->delete();

    if (
        $imagen !== null
        && File::exists(public_path($imagen))
    ) {
        File::delete(public_path($imagen));
    }

    return redirect()
        ->route('productos.index')
        ->with(
            'exito',
            'El producto fue eliminado correctamente.'
        );
}
}