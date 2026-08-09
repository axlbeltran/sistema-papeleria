<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Venta;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $inicioDia = now()->startOfDay();
        $finDia = now()->endOfDay();

        $totalCategorias = Categoria::query()->count();
        $totalProductos = Producto::query()->count();
        $totalProveedores = Proveedor::query()->count();
        $totalClientes = Cliente::query()->count();

        $productosActivos = Producto::query()
            ->where('activo', true)
            ->count();

        $productosStockBajo = Producto::query()
            ->whereColumn('existencias', '<=', 'stock_minimo')
            ->count();

        $valorInventario = Producto::query()
            ->selectRaw('COALESCE(SUM(precio_compra * existencias), 0) AS total')
            ->value('total');

        $ventasDelDia = Venta::query()
            ->whereBetween('fecha_venta', [$inicioDia, $finDia])
            ->where('estado', 'completada')
            ->sum('total');

        $cantidadVentasDelDia = Venta::query()
            ->whereBetween('fecha_venta', [$inicioDia, $finDia])
            ->where('estado', 'completada')
            ->count();

        $ultimosProductos = Producto::query()
            ->with('categoria')
            ->latest()
            ->limit(5)
            ->get();

        $productosConStockBajo = Producto::query()
            ->with('categoria')
            ->whereColumn('existencias', '<=', 'stock_minimo')
            ->orderBy('existencias')
            ->limit(5)
            ->get();

        $ultimasVentas = Venta::query()
            ->with([
                'cliente',
                'usuario',
            ])
            ->latest('fecha_venta')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalCategorias',
            'totalProductos',
            'totalProveedores',
            'totalClientes',
            'productosActivos',
            'productosStockBajo',
            'valorInventario',
            'ventasDelDia',
            'cantidadVentasDelDia',
            'ultimosProductos',
            'productosConStockBajo',
            'ultimasVentas',
        ));
    }
}