<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = Categoria::query()
            ->pluck('id', 'nombre');

        $categoriaId = function (string $nombre) use ($categorias): int {
            $id = $categorias->get($nombre);

            if ($id === null) {
                throw new RuntimeException(
                    "La categoría '{$nombre}' no existe. Ejecuta primero CategoriaSeeder."
                );
            }

            return (int) $id;
        };

        $productos = [
            [
                'categoria_id' => $categoriaId('Escritura'),
                'codigo' => 'BIC-AZ-004',
                'nombre' => 'Bolígrafo BIC Cristal Punto Fino Azul 4 piezas',
                'marca' => 'BIC',
                'descripcion' => 'Paquete con 4 bolígrafos BIC Cristal de tinta azul y punto fino.',
                'precio_compra' => 14.00,
                'precio_venta' => 19.00,
                'existencias' => 38,
                'stock_minimo' => 10,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Escritura'),
                'codigo' => 'BIC-CR-010',
                'nombre' => 'Bolígrafo BIC Cristal Punto Mediano 10 piezas',
                'marca' => 'BIC',
                'descripcion' => 'Presentación de 10 bolígrafos BIC Cristal de punto mediano.',
                'precio_compra' => 21.00,
                'precio_venta' => 27.00,
                'existencias' => 26,
                'stock_minimo' => 8,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Cuadernos y libretas'),
                'codigo' => 'SCR-RAY-100',
                'nombre' => 'Cuaderno Profesional Scribe Escolar Raya 100 hojas',
                'marca' => 'Scribe',
                'descripcion' => 'Cuaderno profesional de raya con 100 hojas y espiral.',
                'precio_compra' => 24.00,
                'precio_venta' => 32.00,
                'existencias' => 30,
                'stock_minimo' => 8,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Cuadernos y libretas'),
                'codigo' => 'SCR-MEG-100',
                'nombre' => 'Cuaderno Profesional Scribe Mega Cuadro Chico 100 hojas',
                'marca' => 'Scribe',
                'descripcion' => 'Cuaderno profesional Scribe Mega de cuadro chico con 100 hojas.',
                'precio_compra' => 22.00,
                'precio_venta' => 29.00,
                'existencias' => 24,
                'stock_minimo' => 7,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Adhesivos'),
                'codigo' => 'PRI-ORI-042',
                'nombre' => 'Lápiz Adhesivo Pritt Original 42 g',
                'marca' => 'Pritt',
                'descripcion' => 'Adhesivo en barra para papel, cartón, tareas y manualidades.',
                'precio_compra' => 38.00,
                'precio_venta' => 48.00,
                'existencias' => 32,
                'stock_minimo' => 8,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Corte'),
                'codigo' => 'MAP-TIJ-013',
                'nombre' => 'Tijeras Escolares Maped 13 cm',
                'marca' => 'Maped',
                'descripcion' => 'Tijeras escolares Maped de 13 cm en colores surtidos.',
                'precio_compra' => 28.00,
                'precio_venta' => 37.00,
                'existencias' => 20,
                'stock_minimo' => 5,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Marcadores y resaltadores'),
                'codigo' => 'SHA-TANK-004',
                'nombre' => 'Resaltadores Sharpie Tank 4 piezas',
                'marca' => 'Sharpie',
                'descripcion' => 'Paquete de cuatro resaltadores Sharpie Tank de colores surtidos.',
                'precio_compra' => 42.00,
                'precio_venta' => 55.00,
                'existencias' => 21,
                'stock_minimo' => 6,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Accesorios escolares'),
                'codigo' => 'MAP-SHA-001',
                'nombre' => 'Sacapuntas Maped Shaker 1 pieza',
                'marca' => 'Maped',
                'descripcion' => 'Sacapuntas compacto Maped Shaker con depósito.',
                'precio_compra' => 14.00,
                'precio_venta' => 19.00,
                'existencias' => 35,
                'stock_minimo' => 10,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Papel'),
                'codigo' => 'SCR-ECO-500',
                'nombre' => 'Hojas Blancas Scribe Ecológico Carta 500 hojas',
                'marca' => 'Scribe',
                'descripcion' => 'Paquete de 500 hojas blancas tamaño carta para impresión y copiado.',
                'precio_compra' => 83.00,
                'precio_venta' => 106.00,
                'existencias' => 18,
                'stock_minimo' => 5,
                'activo' => true,
            ],
            [
                'categoria_id' => $categoriaId('Dibujo y color'),
                'codigo' => 'MAP-COL-012',
                'nombre' => 'Lápices de Colores Maped 12 piezas',
                'marca' => 'Maped',
                'descripcion' => 'Caja de 12 lápices de colores Maped para uso escolar y artístico.',
                'precio_compra' => 68.00,
                'precio_venta' => 89.00,
                'existencias' => 22,
                'stock_minimo' => 6,
                'activo' => true,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::updateOrCreate(
                ['codigo' => $producto['codigo']],
                $producto
            );
        }
    }
}