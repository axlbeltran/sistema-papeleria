<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GuardarVentaRequest;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Venta;
use App\Services\VentaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VentaController extends Controller
{
    public function __construct(
        private readonly VentaService $ventaService
    ) {
    }

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('busqueda', ''));

        $ventas = Venta::query()
            ->with([
                'cliente',
                'usuario',
            ])
            ->when($busqueda !== '', function ($consulta) use ($busqueda): void {
                $consulta->where(function ($subconsulta) use ($busqueda): void {
                    $subconsulta
                        ->where('folio', 'like', "%{$busqueda}%")
                        ->orWhereHas('cliente', function ($cliente) use ($busqueda): void {
                            $cliente
                                ->where('nombre', 'like', "%{$busqueda}%")
                                ->orWhere('apellidos', 'like', "%{$busqueda}%");
                        });
                });
            })
            ->latest('fecha_venta')
            ->paginate(10)
            ->withQueryString();

        return view('ventas.index', compact('ventas', 'busqueda'));
    }

    public function create(): View
    {
        $clientes = Cliente::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->orderBy('apellidos')
            ->get();

        $productos = Producto::query()
            ->where('activo', true)
            ->where('existencias', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact(
            'clientes',
            'productos',
        ));
    }

    public function store(
        GuardarVentaRequest $request
    ): RedirectResponse {
        $venta = $this->ventaService->registrar(
            $request->validated(),
            (int) Auth::id(),
        );

        return redirect()
            ->route('ventas.show', $venta)
            ->with('exito', 'La venta fue registrada correctamente.');
    }

    public function show(Venta $venta): View
    {
        $venta->load([
            'cliente',
            'usuario',
            'detalles.producto',
        ]);

        return view('ventas.show', compact('venta'));
    }
}