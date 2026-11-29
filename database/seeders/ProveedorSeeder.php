<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        $proveedores = [
            [
                'nombre_empresa' => 'Distribuidora Escolar del Valle',
                'nombre_contacto' => 'Mariana Hernández López',
                'rfc' => 'DEV120315AB1',
                'telefono' => '5528417369',
                'correo' => 'ventas.distribuidoraescolar@gmail.com',
                'direccion' => 'Av. Tollocan 1450, Col. Universidad',
                'ciudad' => 'Toluca',
                'estado' => 'Estado de México',
                'codigo_postal' => '50130',
                'notas' => 'Proveedor de artículos escolares, cuadernos y material de escritura.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Papeles y Suministros del Centro',
                'nombre_contacto' => 'Ricardo Gómez Martínez',
                'rfc' => 'PSC150821CD2',
                'telefono' => '5619348275',
                'correo' => 'papeles.suministros.centro@gmail.com',
                'direccion' => 'Av. Central 620, Col. Industrial',
                'ciudad' => 'Ecatepec de Morelos',
                'estado' => 'Estado de México',
                'codigo_postal' => '55430',
                'notas' => 'Distribución de papel bond, hojas tamaño carta y consumibles de oficina.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Comercializadora Escolar Mexiquense',
                'nombre_contacto' => 'Paola Jiménez Vargas',
                'rfc' => 'CEM180709EF3',
                'telefono' => '5547281936',
                'correo' => 'comercializadora.mexiquense@gmail.com',
                'direccion' => 'Calle Independencia 342, Col. Centro',
                'ciudad' => 'Metepec',
                'estado' => 'Estado de México',
                'codigo_postal' => '52140',
                'notas' => 'Proveedor mayorista de útiles escolares y material para oficina.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Abastecedora de Oficina del Norte',
                'nombre_contacto' => 'Jorge Alberto Ramírez',
                'rfc' => 'AON140226GH4',
                'telefono' => '5638174925',
                'correo' => 'abastecedora.oficina.norte@gmail.com',
                'direccion' => 'Av. Gustavo Baz 810, Col. Industrial',
                'ciudad' => 'Tlalnepantla de Baz',
                'estado' => 'Estado de México',
                'codigo_postal' => '54030',
                'notas' => 'Proveedor de consumibles, escritura y material administrativo.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Distribuciones Papelera Oriente',
                'nombre_contacto' => 'Andrea Torres Salgado',
                'rfc' => 'DPO170512JK5',
                'telefono' => '5571936482',
                'correo' => 'papelera.oriente@gmail.com',
                'direccion' => 'Av. Chimalhuacán 455, Col. Benito Juárez',
                'ciudad' => 'Nezahualcóyotl',
                'estado' => 'Estado de México',
                'codigo_postal' => '57000',
                'notas' => 'Especialista en papel, cuadernos y productos de archivo.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Suministros Educativos Texcoco',
                'nombre_contacto' => 'Eduardo Sánchez Ruiz',
                'rfc' => 'SET190318LM6',
                'telefono' => '5627384916',
                'correo' => 'suministros.texcoco@gmail.com',
                'direccion' => 'Calle Juárez Sur 186, Col. Centro',
                'ciudad' => 'Texcoco',
                'estado' => 'Estado de México',
                'codigo_postal' => '56100',
                'notas' => 'Distribuidor regional de material escolar y artículos para dibujo.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Mayorista de Papelería Naucalpan',
                'nombre_contacto' => 'Laura Mendoza Castillo',
                'rfc' => 'MPN160904NP7',
                'telefono' => '5583627194',
                'correo' => 'mayorista.naucalpan@gmail.com',
                'direccion' => 'Av. Primero de Mayo 980, Col. Industrial',
                'ciudad' => 'Naucalpan de Juárez',
                'estado' => 'Estado de México',
                'codigo_postal' => '53500',
                'notas' => 'Manejo de marcas BIC, Maped, Sharpie, Scribe y adhesivos.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Soluciones Escolares Izcalli',
                'nombre_contacto' => 'Gabriela Flores Méndez',
                'rfc' => 'SEI200611QR8',
                'telefono' => '5551829364',
                'correo' => 'soluciones.escolares.izcalli@gmail.com',
                'direccion' => 'Av. Constitución 735, Col. Centro Urbano',
                'ciudad' => 'Cuautitlán Izcalli',
                'estado' => 'Estado de México',
                'codigo_postal' => '54700',
                'notas' => 'Proveedor de material didáctico y productos escolares.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Grupo Papelero Metropolitana',
                'nombre_contacto' => 'Miguel Ángel Ortega',
                'rfc' => 'GPM130823ST9',
                'telefono' => '5649173825',
                'correo' => 'grupo.papelero.metropolitana@gmail.com',
                'direccion' => 'Blvd. Adolfo López Mateos 418, Col. El Potrero',
                'ciudad' => 'Atizapán de Zaragoza',
                'estado' => 'Estado de México',
                'codigo_postal' => '52975',
                'notas' => 'Proveedor de papel, impresión, archivo y productos de oficina.',
                'activo' => true,
            ],
            [
                'nombre_empresa' => 'Central de Útiles y Papelería',
                'nombre_contacto' => 'Daniela Reyes Moreno',
                'rfc' => 'CUP210127UV1',
                'telefono' => '5536948172',
                'correo' => 'central.utiles.papeleria@gmail.com',
                'direccion' => 'Av. Cuauhtémoc 512, Col. Centro',
                'ciudad' => 'Chalco',
                'estado' => 'Estado de México',
                'codigo_postal' => '56600',
                'notas' => 'Proveedor general de útiles escolares y artículos de temporada.',
                'activo' => true,
            ],
        ];

        foreach ($proveedores as $proveedor) {
            Proveedor::updateOrCreate(
                ['rfc' => $proveedor['rfc']],
                $proveedor
            );
        }
    }
}