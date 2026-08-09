<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Compra;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CompraService
{
    /**
     * @param array{
     *     proveedor_id: int,
     *     fecha_compra: string,
     *     impuesto?: float|int|string|null,
     *     notas?: string|null,
     *     productos: array<int, array{
     *         producto_id: int,
     *         cantidad: int,
     *         precio_unitario: float|int|string
     *     }>
     * } $datos
     */
    public function registrar(array $datos, int $usuarioId): Compra
    {
        return DB::transaction(function () use ($datos, $usuarioId): Compra {
            $productosCompra = $datos['productos'];

            if ($productosCompra === []) {
                throw new RuntimeException(
                    'La compra debe incluir al menos un producto.'
                );
            }

            $compra = Compra::query()->create([
                'proveedor_id' => $datos['proveedor_id'],
                'usuario_id' => $usuarioId,
                'folio' => 'TEMP-' . Str::upper(Str::random(20)),
                'fecha_compra' => $datos['fecha_compra'],
                'subtotal' => 0,
                'impuesto' => 0,
                'total' => 0,
                'estado' => 'completada',
                'notas' => $datos['notas'] ?? null,
            ]);

            $subtotalCompra = 0.0;

            foreach ($productosCompra as $productoCompra) {
                $producto = Producto::query()
                    ->lockForUpdate()
                    ->findOrFail($productoCompra['producto_id']);

                $cantidad = (int) $productoCompra['cantidad'];
                $precioUnitario = round(
                    (float) $productoCompra['precio_unitario'],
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

                $subtotalDetalle = round(
                    $cantidad * $precioUnitario,
                    2
                );

                $compra->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotalDetalle,
                ]);

                $producto->update([
                    'existencias' => $producto->existencias + $cantidad,
                    'precio_compra' => $precioUnitario,
                ]);

                $subtotalCompra += $subtotalDetalle;
            }

            $subtotalCompra = round($subtotalCompra, 2);
            $impuesto = round((float) ($datos['impuesto'] ?? 0), 2);
            $total = round($subtotalCompra + $impuesto, 2);

            if ($impuesto < 0) {
                throw new RuntimeException(
                    'El impuesto no puede ser negativo.'
                );
            }

            $compra->update([
                'folio' => $this->generarFolio($compra),
                'subtotal' => $subtotalCompra,
                'impuesto' => $impuesto,
                'total' => $total,
            ]);

            return $compra->load([
                'proveedor',
                'usuario',
                'detalles.producto',
            ]);
        }, 3);
    }

    private function generarFolio(Compra $compra): string
    {
        $fecha = $compra->fecha_compra->format('Ymd');
        $numero = str_pad(
            (string) $compra->id,
            6,
            '0',
            STR_PAD_LEFT
        );

        return "COMP-{$fecha}-{$numero}";
    }
}
