<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GuardarCompraRequest;
use App\Models\Compra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Services\CompraService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CompraController extends Controller
{
    public function __construct(
        private readonly CompraService $compraService
    ) {
    }

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('busqueda', ''));

        $compras = Compra::query()
            ->with([
                'proveedor',
                'usuario',
            ])
            ->when($busqueda !== '', function ($consulta) use ($busqueda): void {
                $consulta->where(function ($subconsulta) use ($busqueda): void {
                    $subconsulta
                        ->where('folio', 'like', "%{$busqueda}%")
                        ->orWhereHas('proveedor', function ($proveedor) use ($busqueda): void {
                            $proveedor->where(
                                'nombre_empresa',
                                'like',
                                "%{$busqueda}%"
                            );
                        });
                });
            })
            ->latest('fecha_compra')
            ->paginate(10)
            ->withQueryString();

        return view('compras.index', compact('compras', 'busqueda'));
    }

    public function create(): View
    {
        $proveedores = Proveedor::query()
            ->where('activo', true)
            ->orderBy('nombre_empresa')
            ->get();

        $productos = Producto::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('compras.create', compact(
            'proveedores',
            'productos',
        ));
    }

    public function store(
        GuardarCompraRequest $request
    ): RedirectResponse {
        $compra = $this->compraService->registrar(
            $request->validated(),
            (int) Auth::id(),
        );

        return redirect()
            ->route('compras.show', $compra)
            ->with('exito', 'La compra fue registrada correctamente.');
    }

    public function show(Compra $compra): View
    {
        $compra->load([
            'proveedor',
            'usuario',
            'detalles.producto',
        ]);

        return view('compras.show', compact('compra'));
    }
}