<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarClienteRequest;
use App\Http\Requests\GuardarClienteRequest;
use App\Models\Cliente;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('busqueda', ''));

        $clientes = Cliente::query()
            ->when($busqueda !== '', function ($consulta) use ($busqueda): void {
                $consulta->where(function ($subconsulta) use ($busqueda): void {
                    $subconsulta
                        ->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('apellidos', 'like', "%{$busqueda}%")
                        ->orWhere('rfc', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%")
                        ->orWhere('telefono', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->orderBy('apellidos')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'busqueda'));
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(GuardarClienteRequest $request): RedirectResponse
    {
        Cliente::query()->create($request->validated());

        return redirect()
            ->route('clientes.index')
            ->with('exito', 'El cliente fue registrado correctamente.');
    }

    public function show(Cliente $cliente): View
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(
        ActualizarClienteRequest $request,
        Cliente $cliente
    ): RedirectResponse {
        $cliente->update($request->validated());

        return redirect()
            ->route('clientes.index')
            ->with('exito', 'El cliente fue actualizado correctamente.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        $tieneVentas = Venta::query()
            ->where('cliente_id', $cliente->id)
            ->exists();

        if ($tieneVentas) {
            $cliente->update([
                'activo' => false,
            ]);

            return redirect()
                ->route('clientes.index')
                ->with('exito', 'El cliente fue desactivado porque tiene ventas relacionadas. Su historial se conserva.');
        }

        $cliente->delete();

        return redirect()
            ->route('clientes.index')
            ->with('exito', 'El cliente fue eliminado correctamente.');
    }
}