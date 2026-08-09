<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarProductoRequest;
use App\Http\Requests\GuardarProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('busqueda', ''));

        $productos = Producto::query()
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

        return view('productos.index', compact('productos', 'busqueda'));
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
            $datos['imagen'] = $request
                ->file('imagen')
                ->store('productos', 'public');
        }

        Producto::create($datos);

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

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(
        ActualizarProductoRequest $request,
        Producto $producto
    ): RedirectResponse {
        $datos = $request->validated();

        if ($request->hasFile('imagen')) {
            if (
                $producto->imagen !== null
                && Storage::disk('public')->exists($producto->imagen)
            ) {
                Storage::disk('public')->delete($producto->imagen);
            }

            $datos['imagen'] = $request
                ->file('imagen')
                ->store('productos', 'public');
        }

        $producto->update($datos);

        return redirect()
            ->route('productos.index')
            ->with('exito', 'El producto fue actualizado correctamente.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        if (
            $producto->imagen !== null
            && Storage::disk('public')->exists($producto->imagen)
        ) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()
            ->route('productos.index')
            ->with('exito', 'El producto fue eliminado correctamente.');
    }
}