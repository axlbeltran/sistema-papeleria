<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class VentaService
{
    /**
     * @param array{
     *     cliente_id?: int|null,
     *     fecha_venta: string,
     *     impuesto?: float|int|string|null,
     *     pago_recibido: float|int|string,
     *     metodo_pago: string,
     *     notas?: string|null,
     *     productos: array<int, array{
     *         producto_id: int,
     *         cantidad: int,
     *         precio_unitario: float|int|string
     *     }>
     * } $datos
     */
    public function registrar(array $datos, int $usuarioId): Venta
    {
        return DB::transaction(function () use ($datos, $usuarioId): Venta {
            CajaService::bloquear();
            $caja = CajaService::abierta();
            $fecha = now();
            $productosVenta = $datos['productos'];

            if ($productosVenta === []) {
                throw new RuntimeException(
                    'La venta debe incluir al menos un producto.'
                );
            }

            $venta = Venta::query()->create([
                'cliente_id' => $datos['cliente_id'] ?? null,
                'usuario_id' => $usuarioId,
                'folio' => 'TEMP-' . Str::upper(Str::random(20)),
                'fecha_venta' => $fecha,
                'caja_id' => $caja && $caja->fecha === $fecha->toDateString() ? $caja->id : null,
                'subtotal' => 0,
                'impuesto' => 0,
                'total' => 0,
                'pago_recibido' => 0,
                'cambio' => 0,
                'metodo_pago' => $datos['metodo_pago'],
                'estado' => 'completada',
                'notas' => $datos['notas'] ?? null,
            ]);

            $subtotalVenta = 0.0;

            foreach ($productosVenta as $productoVenta) {
                $producto = Producto::query()
                    ->lockForUpdate()
                    ->findOrFail($productoVenta['producto_id']);

                $cantidad = (int) $productoVenta['cantidad'];
                $precioUnitario = round(
                    (float) $productoVenta['precio_unitario'],
                    2
                );

                if ($cantidad <= 0) {
                    throw new RuntimeException(
                        'La cantidad de cada producto debe ser mayor que cero.'
                    );
                }

                if ($precioUnitario < 0) {
                    throw new RuntimeException(
                        'El precio unitario no puede ser negativo.'
                    );
                }

                if ($producto->existencias < $cantidad) {
                    throw new RuntimeException(
                        "No hay existencias suficientes del producto {$producto->nombre}. "
                        . "Disponibles: {$producto->existencias}."
                    );
                }

                $subtotalDetalle = round(
                    $cantidad * $precioUnitario,
                    2
                );

                $venta->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotalDetalle,
                ]);

                $producto->decrement('existencias', $cantidad);

                $subtotalVenta += $subtotalDetalle;
            }

            $subtotalVenta = round($subtotalVenta, 2);
            $impuesto = round((float) ($datos['impuesto'] ?? 0), 2);
            $total = round($subtotalVenta + $impuesto, 2);
            $pagoRecibido = round((float) $datos['pago_recibido'], 2);

            if ($impuesto < 0) {
                throw new RuntimeException(
                    'El impuesto no puede ser negativo.'
                );
            }

            if ($pagoRecibido < $total) {
                throw new RuntimeException(
                    'El pago recibido no puede ser menor que el total de la venta.'
                );
            }

            $cambio = round($pagoRecibido - $total, 2);

            $venta->update([
                'folio' => $this->generarFolio($venta),
                'subtotal' => $subtotalVenta,
                'impuesto' => $impuesto,
                'total' => $total,
                'pago_recibido' => $pagoRecibido,
                'cambio' => $cambio,
            ]);

            return $venta->load([
                'cliente',
                'usuario',
                'detalles.producto',
            ]);
        }, 3);
    }

    private function generarFolio(Venta $venta): string
    {
        $fecha = $venta->fecha_venta->format('Ymd');

        $numero = str_pad(
            (string) $venta->id,
            6,
            '0',
            STR_PAD_LEFT
        );

        return "VENT-{$fecha}-{$numero}";
    }
}