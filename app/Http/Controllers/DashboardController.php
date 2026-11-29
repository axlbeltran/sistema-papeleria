<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Carbon\CarbonImmutable;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $inicioDia = now()->startOfDay();
        $finDia = now()->endOfDay();
        $totalCategorias = Categoria::query()->count();
        $totalProductos = Producto::query()->count();
        $totalProveedores = Proveedor::query()->count();
        $totalClientes = Cliente::query()->count();
        $productosActivos = Producto::query()->where('activo', true)->count();
        $productosStockBajo = Producto::query()->whereColumn('existencias', '<=', 'stock_minimo')->count();
        $valorInventario = Producto::query()->selectRaw('COALESCE(SUM(precio_compra * existencias), 0) AS total')->value('total');
        $ventasDelDia = Venta::query()->whereBetween('fecha_venta', [$inicioDia, $finDia])->where('estado', 'completada')->sum('total');
        $cantidadVentasDelDia = Venta::query()->whereBetween('fecha_venta', [$inicioDia, $finDia])->where('estado', 'completada')->count();
        $ultimosProductos = Producto::query()->with('categoria')->latest()->limit(5)->get();
        $productosConStockBajo = Producto::query()->with('categoria')->whereColumn('existencias', '<=', 'stock_minimo')->orderBy('existencias')->limit(5)->get();
        $ultimasVentas = Venta::query()->with(['cliente', 'usuario'])->latest('fecha_venta')->limit(5)->get();

        $request->validate([
            'periodo' => 'nullable|in:hoy,7,15,30,mes,anio,personalizado',
            'desde' => 'required_if:periodo,personalizado|nullable|date_format:Y-m-d',
            'hasta' => 'required_if:periodo,personalizado|nullable|date_format:Y-m-d|after_or_equal:desde|before_or_equal:today',
        ]);
        $periodo = $request->input('periodo', '30');
        $hoy = CarbonImmutable::today();
        $desde = match ($periodo) {
            'hoy' => $hoy,
            '7', '15', '30' => $hoy->subDays((int) $periodo - 1),
            'mes' => $hoy->startOfMonth(),
            'anio' => $hoy->startOfYear(),
            'personalizado' => CarbonImmutable::parse($request->input('desde'))->startOfDay(),
            default => $hoy->subDays(29),
        };
        $hasta = $periodo === 'personalizado' ? CarbonImmutable::parse($request->input('hasta'))->endOfDay() : $hoy->endOfDay();
        if ($desde->diffInDays($hasta) > 366) {
            throw \Illuminate\Validation\ValidationException::withMessages(['hasta' => 'Selecciona un periodo de hasta 366 dias.']);
        }
        $ventas = DB::table('ventas')->where('ventas.estado', 'completada')->whereBetween('ventas.fecha_venta', [$desde, $hasta]);
        $compras = DB::table('compras')->where('estado', 'completada')->whereBetween('fecha_compra', [$desde, $hasta]);
        $detalle = DB::table('detalle_ventas as d')->join('ventas as v', 'v.id', '=', 'd.venta_id')->join('productos as p', 'p.id', '=', 'd.producto_id')->where('v.estado', 'completada')->whereBetween('v.fecha_venta', [$desde, $hasta]);
        $ingresos = (float) (clone $ventas)->sum('total');
        $cantidad = (clone $ventas)->count();
        $ganancia = (float) (clone $detalle)->selectRaw('COALESCE(SUM(d.subtotal - d.cantidad * p.precio_compra),0) AS importe')->value('importe');
        $dias = (int) $desde->startOfDay()->diffInDays($hasta->startOfDay()) + 1;
        $anterior = (float) DB::table('ventas')->where('estado','completada')->whereBetween('fecha_venta', [$desde->subDays($dias), $desde->subSecond()])->sum('total');
        $mensual = $dias > 62;
        $formato = $mensual ? '%Y-%m' : '%Y-%m-%d';
        $serie = static function ($query, string $campo, string $importe) use ($formato) {
            return $query->selectRaw("DATE_FORMAT($campo, ?) AS periodo, SUM($importe) AS importe", [$formato])->groupBy('periodo')->pluck('importe','periodo');
        };
        $serieVentas = $serie(clone $ventas, 'fecha_venta', 'total');
        $serieCompras = $serie(clone $compras, 'fecha_compra', 'total');
        $serieGanancia = $serie(clone $detalle, 'v.fecha_venta', 'd.subtotal - d.cantidad * p.precio_compra');
        $tendencia = ['labels'=>[], 'ventas'=>[], 'compras'=>[], 'ganancia'=>[]];
        for ($dia = $mensual ? $desde->startOfMonth() : $desde; $dia <= $hasta; $dia = $mensual ? $dia->addMonth() : $dia->addDay()) {
            $key = $dia->format($mensual ? 'Y-m' : 'Y-m-d');
            $tendencia['labels'][] = $dia->format($mensual ? 'm/Y' : 'd/m');
            $tendencia['ventas'][] = (float) ($serieVentas[$key] ?? 0);
            $tendencia['compras'][] = (float) ($serieCompras[$key] ?? 0);
            $tendencia['ganancia'][] = (float) ($serieGanancia[$key] ?? 0);
        }
        $top = (clone $detalle)->selectRaw('p.id, p.nombre, SUM(d.cantidad) AS unidades, SUM(d.subtotal - d.cantidad * p.precio_compra) AS ganancia')->groupBy('p.id','p.nombre');
        $analytics = [
            'ingresos'=>$ingresos, 'compras'=>(float)(clone $compras)->sum('total'), 'ganancia'=>$ganancia,
            'cantidad'=>$cantidad, 'ticket'=>$cantidad ? $ingresos/$cantidad : 0,
            'crecimiento'=>$anterior > 0 ? ($ingresos-$anterior)/$anterior*100 : null,
            'inventarioVenta'=>(float) Producto::query()->where('activo',true)->selectRaw('COALESCE(SUM(precio_venta * existencias),0) AS importe')->value('importe'),
            'clientesActivos'=>Cliente::query()->where('activo',true)->count(),
            'tendencia'=>$tendencia,
            'productos'=>(clone $top)->orderByDesc('unidades')->limit(5)->get(),
            'rentables'=>(clone $top)->orderByDesc('ganancia')->limit(5)->get(),
            'pagos'=>(clone $ventas)->selectRaw('metodo_pago, COUNT(*) AS cantidad, SUM(total) AS importe')->groupBy('metodo_pago')->get(),
            'clientes'=>(clone $ventas)->join('clientes as c','c.id','=','ventas.cliente_id')->selectRaw("c.id, CONCAT_WS(' ',c.nombre,c.apellidos) AS nombre, COUNT(*) AS cantidad, SUM(ventas.total) AS importe")->groupBy('c.id','c.nombre','c.apellidos')->orderByDesc('importe')->limit(5)->get(),
            'caja'=>DB::table('cajas')->whereNull('cierre')->exists(),
        ];
        return view('dashboard', compact('totalCategorias','totalProductos','totalProveedores','totalClientes','productosActivos','productosStockBajo','valorInventario','ventasDelDia','cantidadVentasDelDia','ultimosProductos','productosConStockBajo','ultimasVentas','analytics','periodo','desde','hasta'));
    }
}
