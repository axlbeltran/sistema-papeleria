<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            [
                'nombre' => 'Guadalupe',
                'apellidos' => 'Ramírez Aguilar',
                'rfc' => 'RAAG010101AB1',
                'telefono' => '5518472639',
                'correo' => 'guadalupe.ramirez.aguilar@gmail.com',
                'direccion' => 'Av. Independencia 214, Col. Centro',
                'ciudad' => 'Toluca',
                'estado' => 'Estado de México',
                'codigo_postal' => '50000',
                'notas' => 'Cliente frecuente de artículos escolares.',
                'activo' => true,
            ],
            [
                'nombre' => 'Thania',
                'apellidos' => 'Cerón Quiroz',
                'rfc' => 'CEQT020202CD2',
                'telefono' => '5629381745',
                'correo' => 'thania.ceron.quiroz@gmail.com',
                'direccion' => 'Calle Morelos 87, Col. San Mateo',
                'ciudad' => 'Metepec',
                'estado' => 'Estado de México',
                'codigo_postal' => '52140',
                'notas' => 'Compra regularmente material de oficina.',
                'activo' => true,
            ],
            [
                'nombre' => 'Carlo',
                'apellidos' => 'Souverbielle Camacho',
                'rfc' => 'SOCC030303EF3',
                'telefono' => '5547168293',
                'correo' => 'carlo.souverbielle.camacho@gmail.com',
                'direccion' => 'Av. Gustavo Baz 341, Col. Centro',
                'ciudad' => 'Tlalnepantla de Baz',
                'estado' => 'Estado de México',
                'codigo_postal' => '54000',
                'notas' => 'Cliente de productos de papelería y tecnología.',
                'activo' => true,
            ],
            [
                'nombre' => 'Axel',
                'apellidos' => 'Muñoz Beltrán',
                'rfc' => 'MUBA040404GH4',
                'telefono' => '5615837246',
                'correo' => 'axel.munoz.beltran@gmail.com',
                'direccion' => 'Av. Primero de Mayo 156, Col. Centro',
                'ciudad' => 'Naucalpan de Juárez',
                'estado' => 'Estado de México',
                'codigo_postal' => '53000',
                'notas' => 'Cliente frecuente.',
                'activo' => true,
            ],
            [
                'nombre' => 'Fernanda',
                'apellidos' => 'López Martínez',
                'rfc' => 'LOMF050505JK5',
                'telefono' => '5537294816',
                'correo' => 'fernanda.lopez.martinez@gmail.com',
                'direccion' => 'Av. Central 428, Col. Jardines',
                'ciudad' => 'Ecatepec de Morelos',
                'estado' => 'Estado de México',
                'codigo_postal' => '55070',
                'notas' => 'Compra principalmente material escolar.',
                'activo' => true,
            ],
            [
                'nombre' => 'Diego',
                'apellidos' => 'Hernández García',
                'rfc' => 'HEGD060606LM6',
                'telefono' => '5682147395',
                'correo' => 'diego.hernandez.garcia@gmail.com',
                'direccion' => 'Calle Lago Azul 93, Col. Metropolitana',
                'ciudad' => 'Nezahualcóyotl',
                'estado' => 'Estado de México',
                'codigo_postal' => '57730',
                'notas' => 'Cliente de artículos escolares y de dibujo.',
                'activo' => true,
            ],
            [
                'nombre' => 'Valeria',
                'apellidos' => 'Sánchez Torres',
                'rfc' => 'SATV070707NP7',
                'telefono' => '5559362814',
                'correo' => 'valeria.sanchez.torres@gmail.com',
                'direccion' => 'Blvd. Adolfo López Mateos 265, Col. México Nuevo',
                'ciudad' => 'Atizapán de Zaragoza',
                'estado' => 'Estado de México',
                'codigo_postal' => '52966',
                'notas' => 'Compra artículos para oficina.',
                'activo' => true,
            ],
            [
                'nombre' => 'Sebastián',
                'apellidos' => 'Morales Ruiz',
                'rfc' => 'MORS080808QR8',
                'telefono' => '5624719358',
                'correo' => 'sebastian.morales.ruiz@gmail.com',
                'direccion' => 'Av. Cuauhtémoc 178, Col. Centro',
                'ciudad' => 'Chalco',
                'estado' => 'Estado de México',
                'codigo_postal' => '56600',
                'notas' => 'Cliente ocasional.',
                'activo' => true,
            ],
            [
                'nombre' => 'Daniela',
                'apellidos' => 'Romero Castillo',
                'rfc' => 'ROCD090909ST9',
                'telefono' => '5573184629',
                'correo' => 'daniela.romero.castillo@gmail.com',
                'direccion' => 'Av. Constitución 319, Col. Cumbria',
                'ciudad' => 'Cuautitlán Izcalli',
                'estado' => 'Estado de México',
                'codigo_postal' => '54740',
                'notas' => 'Compra materiales para proyectos escolares.',
                'activo' => true,
            ],
            [
                'nombre' => 'Alejandro',
                'apellidos' => 'Vargas Mendoza',
                'rfc' => 'VAMA101010UV1',
                'telefono' => '5648291736',
                'correo' => 'alejandro.vargas.mendoza@gmail.com',
                'direccion' => 'Calle Allende 124, Col. Centro',
                'ciudad' => 'Texcoco',
                'estado' => 'Estado de México',
                'codigo_postal' => '56100',
                'notas' => 'Cliente frecuente de consumibles de oficina.',
                'activo' => true,
            ],
        ];

        foreach ($clientes as $cliente) {
            Cliente::updateOrCreate(
                ['correo' => $cliente['correo']],
                $cliente
            );
        }
    }
}