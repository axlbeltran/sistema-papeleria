<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarProveedorRequest;
use App\Http\Requests\GuardarProveedorRequest;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('busqueda', ''));

        $proveedores = Proveedor::query()
            ->withExists('compras')
            ->when($busqueda !== '', function ($consulta) use ($busqueda): void {
                $consulta->where(function ($subconsulta) use ($busqueda): void {
                    $subconsulta
                        ->where('nombre_empresa', 'like', "%{$busqueda}%")
                        ->orWhere('nombre_contacto', 'like', "%{$busqueda}%")
                        ->orWhere('rfc', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%")
                        ->orWhere('telefono', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre_empresa')
            ->paginate(10)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'busqueda'));
    }

    public function create(): View
    {
        return view('proveedores.create');
    }

    public function store(GuardarProveedorRequest $request): RedirectResponse
    {
        Proveedor::create($request->validated());

        return redirect()
            ->route('proveedores.index')
            ->with('exito', 'El proveedor fue registrado correctamente.');
    }

    public function show(Proveedor $proveedor): View
    {
        return view('proveedores.show', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor): View
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(
        ActualizarProveedorRequest $request,
        Proveedor $proveedor
    ): RedirectResponse {
        $proveedor->update($request->validated());

        return redirect()
            ->route('proveedores.index')
            ->with('exito', 'El proveedor fue actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        if ($proveedor->compras()->exists()) {
            $proveedor->update([
                'activo' => false,
            ]);

            return redirect()
                ->route('proveedores.index')
                ->with('exito', 'El proveedor fue desactivado porque tiene compras relacionadas. Su historial se conserva.');
        }

        $proveedor->delete();

        return redirect()
            ->route('proveedores.index')
            ->with('exito', 'El proveedor fue eliminado correctamente.');
    }
}