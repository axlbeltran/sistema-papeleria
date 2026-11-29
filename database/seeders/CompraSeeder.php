<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Compra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use App\Services\CompraService;
use Illuminate\Database\Seeder;
use RuntimeException;

class CompraSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::query()->first();

        if ($usuario === null) {
            throw new RuntimeException(
                'Debe existir al menos un usuario para registrar las compras de demostración.'
            );
        }

        $servicio = app(CompraService::class);

        $buscarProveedor = function (string $rfc): int {
            return (int) Proveedor::query()
                ->where('rfc', $rfc)
                ->firstOrFail()
                ->id;
        };

        $buscarProducto = function (string $codigo): Producto {
            return Producto::query()
                ->where('codigo', $codigo)
                ->firstOrFail();
        };

        $compras = [
            [
                'marca' => '[DEMO-COMPRA-01]',
                'proveedor_rfc' => 'DEV120315AB1',
                'fecha' => '2026-07-20 10:15:00',
                'productos' => [
                    ['codigo' => 'BIC-AZ-004', 'cantidad' => 20, 'precio' => 14.00],
                    ['codigo' => 'BIC-CR-010', 'cantidad' => 15, 'precio' => 21.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-02]',
                'proveedor_rfc' => 'DPO170512JK5',
                'fecha' => '2026-07-22 12:30:00',
                'productos' => [
                    ['codigo' => 'SCR-RAY-100', 'cantidad' => 18, 'precio' => 24.00],
                    ['codigo' => 'SCR-MEG-100', 'cantidad' => 16, 'precio' => 22.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-03]',
                'proveedor_rfc' => 'MPN160904NP7',
                'fecha' => '2026-07-24 09:45:00',
                'productos' => [
                    ['codigo' => 'PRI-ORI-042', 'cantidad' => 20, 'precio' => 38.00],
                    ['codigo' => 'MAP-TIJ-013', 'cantidad' => 12, 'precio' => 28.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-04]',
                'proveedor_rfc' => 'CEM180709EF3',
                'fecha' => '2026-07-26 16:20:00',
                'productos' => [
                    ['codigo' => 'SHA-TANK-004', 'cantidad' => 14, 'precio' => 42.00],
                    ['codigo' => 'MAP-SHA-001', 'cantidad' => 25, 'precio' => 14.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-05]',
                'proveedor_rfc' => 'PSC150821CD2',
                'fecha' => '2026-07-28 11:00:00',
                'productos' => [
                    ['codigo' => 'SCR-ECO-500', 'cantidad' => 12, 'precio' => 83.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-06]',
                'proveedor_rfc' => 'SET190318LM6',
                'fecha' => '2026-07-30 13:40:00',
                'productos' => [
                    ['codigo' => 'MAP-COL-012', 'cantidad' => 15, 'precio' => 68.00],
                    ['codigo' => 'MAP-SHA-001', 'cantidad' => 10, 'precio' => 14.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-07]',
                'proveedor_rfc' => 'AON140226GH4',
                'fecha' => '2026-08-01 10:10:00',
                'productos' => [
                    ['codigo' => 'BIC-AZ-004', 'cantidad' => 25, 'precio' => 14.00],
                    ['codigo' => 'PRI-ORI-042', 'cantidad' => 15, 'precio' => 38.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-08]',
                'proveedor_rfc' => 'SEI200611QR8',
                'fecha' => '2026-08-03 15:35:00',
                'productos' => [
                    ['codigo' => 'SCR-RAY-100', 'cantidad' => 20, 'precio' => 24.00],
                    ['codigo' => 'MAP-COL-012', 'cantidad' => 10, 'precio' => 68.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-09]',
                'proveedor_rfc' => 'GPM130823ST9',
                'fecha' => '2026-08-05 12:15:00',
                'productos' => [
                    ['codigo' => 'SCR-ECO-500', 'cantidad' => 15, 'precio' => 83.00],
                    ['codigo' => 'SCR-MEG-100', 'cantidad' => 20, 'precio' => 22.00],
                ],
            ],
            [
                'marca' => '[DEMO-COMPRA-10]',
                'proveedor_rfc' => 'CUP210127UV1',
                'fecha' => '2026-08-07 17:05:00',
                'productos' => [
                    ['codigo' => 'SHA-TANK-004', 'cantidad' => 18, 'precio' => 42.00],
                    ['codigo' => 'MAP-TIJ-013', 'cantidad' => 15, 'precio' => 28.00],
                ],
            ],
        ];

        foreach ($compras as $datosCompra) {
            if (
                Compra::query()
                    ->where('notas', 'like', $datosCompra['marca'] . '%')
                    ->exists()
            ) {
                continue;
            }

            $productos = [];
            $subtotal = 0.0;

            foreach ($datosCompra['productos'] as $item) {
                $producto = $buscarProducto($item['codigo']);

                $cantidad = (int) $item['cantidad'];
                $precio = (float) $item['precio'];

                $productos[] = [
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                ];

                $subtotal += $cantidad * $precio;
            }

            $impuesto = round($subtotal * 0.16, 2);

            $servicio->registrar([
                'proveedor_id' => $buscarProveedor(
                    $datosCompra['proveedor_rfc']
                ),
                'fecha_compra' => $datosCompra['fecha'],
                'impuesto' => $impuesto,
                'notas' => $datosCompra['marca']
                    . ' Compra generada para demostración del sistema.',
                'productos' => $productos,
            ], $usuario->id);
        }
    }
}