<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Escritura',
                'descripcion' => 'Bolígrafos, lápices, plumas y artículos para escritura.',
                'activo' => true,
            ],
            [
                'nombre' => 'Cuadernos y libretas',
                'descripcion' => 'Cuadernos escolares, profesionales y libretas.',
                'activo' => true,
            ],
            [
                'nombre' => 'Papel',
                'descripcion' => 'Hojas, papel bond y consumibles para impresión.',
                'activo' => true,
            ],
            [
                'nombre' => 'Adhesivos',
                'descripcion' => 'Pegamentos, lápices adhesivos y productos para pegar.',
                'activo' => true,
            ],
            [
                'nombre' => 'Corte',
                'descripcion' => 'Tijeras y artículos escolares para corte.',
                'activo' => true,
            ],
            [
                'nombre' => 'Marcadores y resaltadores',
                'descripcion' => 'Marcadores, plumones y resaltadores de colores.',
                'activo' => true,
            ],
            [
                'nombre' => 'Dibujo y color',
                'descripcion' => 'Colores y materiales para dibujo y actividades artísticas.',
                'activo' => true,
            ],
            [
                'nombre' => 'Accesorios escolares',
                'descripcion' => 'Sacapuntas, borradores y accesorios de uso escolar.',
                'activo' => true,
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(
                ['nombre' => $categoria['nombre']],
                $categoria
            );
        }
    }
}