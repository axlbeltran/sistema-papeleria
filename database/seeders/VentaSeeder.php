<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use App\Services\VentaService;
use Illuminate\Database\Seeder;
use RuntimeException;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::query()->first();

        if ($usuario === null) {
            throw new RuntimeException(
                'Debe existir al menos un usuario para registrar las ventas de demostración.'
            );
        }

        $servicio = app(VentaService::class);

        $buscarCliente = function (string $correo): int {
            return (int) Cliente::query()
                ->where('correo', $correo)
                ->firstOrFail()
                ->id;
        };

        $buscarProducto = function (string $codigo): Producto {
            return Producto::query()
                ->where('codigo', $codigo)
                ->firstOrFail();
        };

        $ventas = [
            [
                'marca' => '[DEMO-VENTA-01]',
                'cliente' => 'guadalupe.ramirez.aguilar@gmail.com',
                'fecha' => '2026-08-01 09:20:00',
                'metodo' => 'efectivo',
                'productos' => [
                    ['codigo' => 'SCR-RAY-100', 'cantidad' => 2],
                    ['codigo' => 'BIC-AZ-004', 'cantidad' => 2],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-02]',
                'cliente' => 'thania.ceron.quiroz@gmail.com',
                'fecha' => '2026-08-02 12:10:00',
                'metodo' => 'tarjeta',
                'productos' => [
                    ['codigo' => 'PRI-ORI-042', 'cantidad' => 1],
                    ['codigo' => 'MAP-TIJ-013', 'cantidad' => 1],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-03]',
                'cliente' => 'carlo.souverbielle.camacho@gmail.com',
                'fecha' => '2026-08-03 15:30:00',
                'metodo' => 'transferencia',
                'productos' => [
                    ['codigo' => 'SCR-ECO-500', 'cantidad' => 2],
                    ['codigo' => 'SHA-TANK-004', 'cantidad' => 1],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-04]',
                'cliente' => 'axel.beltran@gmail.com',
                'fecha' => '2026-08-04 11:45:00',
                'metodo' => 'efectivo',
                'productos' => [
                    ['codigo' => 'MAP-COL-012', 'cantidad' => 1],
                    ['codigo' => 'MAP-SHA-001', 'cantidad' => 2],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-05]',
                'cliente' => 'fernanda.lopez.martinez@gmail.com',
                'fecha' => '2026-08-05 10:25:00',
                'metodo' => 'tarjeta',
                'productos' => [
                    ['codigo' => 'SCR-MEG-100', 'cantidad' => 3],
                    ['codigo' => 'BIC-CR-010', 'cantidad' => 1],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-06]',
                'cliente' => 'diego.hernandez.garcia@gmail.com',
                'fecha' => '2026-08-06 17:10:00',
                'metodo' => 'efectivo',
                'productos' => [
                    ['codigo' => 'MAP-TIJ-013', 'cantidad' => 1],
                    ['codigo' => 'PRI-ORI-042', 'cantidad' => 2],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-07]',
                'cliente' => 'valeria.sanchez.torres@gmail.com',
                'fecha' => '2026-08-07 13:20:00',
                'metodo' => 'transferencia',
                'productos' => [
                    ['codigo' => 'SHA-TANK-004', 'cantidad' => 2],
                    ['codigo' => 'BIC-AZ-004', 'cantidad' => 3],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-08]',
                'cliente' => 'sebastian.morales.ruiz@gmail.com',
                'fecha' => '2026-08-08 09:50:00',
                'metodo' => 'efectivo',
                'productos' => [
                    ['codigo' => 'SCR-RAY-100', 'cantidad' => 2],
                    ['codigo' => 'MAP-COL-012', 'cantidad' => 1],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-09]',
                'cliente' => 'daniela.romero.castillo@gmail.com',
                'fecha' => '2026-08-08 16:30:00',
                'metodo' => 'tarjeta',
                'productos' => [
                    ['codigo' => 'SCR-ECO-500', 'cantidad' => 1],
                    ['codigo' => 'MAP-SHA-001', 'cantidad' => 3],
                ],
            ],
            [
                'marca' => '[DEMO-VENTA-10]',
                'cliente' => 'alejandro.vargas.mendoza@gmail.com',
                'fecha' => '2026-08-09 11:15:00',
                'metodo' => 'efectivo',
                'productos' => [
                    ['codigo' => 'BIC-CR-010', 'cantidad' => 2],
                    ['codigo' => 'PRI-ORI-042', 'cantidad' => 1],
                    ['codigo' => 'SCR-MEG-100', 'cantidad' => 1],
                ],
            ],
        ];

        foreach ($ventas as $datosVenta) {
            if (
                Venta::query()
                    ->where('notas', 'like', $datosVenta['marca'] . '%')
                    ->exists()
            ) {
                continue;
            }

            $productos = [];
            $subtotal = 0.0;

            foreach ($datosVenta['productos'] as $item) {
                $producto = $buscarProducto($item['codigo']);

                $cantidad = (int) $item['cantidad'];
                $precio = (float) $producto->precio_venta;

                $productos[] = [
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                ];

                $subtotal += $cantidad * $precio;
            }

            $impuesto = round($subtotal * 0.16, 2);
            $total = round($subtotal + $impuesto, 2);

            $pagoRecibido = match ($datosVenta['metodo']) {
                'efectivo' => ceil($total / 50) * 50,
                default => $total,
            };

            $servicio->registrar([
                'cliente_id' => $buscarCliente($datosVenta['cliente']),
                'fecha_venta' => $datosVenta['fecha'],
                'impuesto' => $impuesto,
                'pago_recibido' => $pagoRecibido,
                'metodo_pago' => $datosVenta['metodo'],
                'notas' => $datosVenta['marca']
                    . ' Venta generada para demostración del sistema.',
                'productos' => $productos,
            ], $usuario->id);
        }
    }
}