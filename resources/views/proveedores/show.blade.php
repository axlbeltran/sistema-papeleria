<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Detalle del proveedor
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Información completa del proveedor.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white p-6 shadow-xl sm:rounded-lg">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Empresa
                        </p>

                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ $proveedor->nombre_empresa }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Contacto
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->nombre_contacto ?: 'Sin contacto' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            RFC
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->rfc ?: 'Sin RFC' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Teléfono
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->telefono ?: 'Sin teléfono' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Correo
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->correo ?: 'Sin correo' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Código postal
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->codigo_postal ?: 'Sin código postal' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-sm font-medium text-gray-500">
                            Dirección
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->direccion ?: 'Sin dirección' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Ciudad
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->ciudad ?: 'Sin ciudad' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Estado
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->estado ?: 'Sin estado' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Estado del registro
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-sm font-medium text-gray-500">
                            Notas
                        </p>

                        <p class="mt-1 whitespace-pre-line text-gray-900">
                            {{ $proveedor->notas ?: 'Sin notas' }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a
                        href="{{ route('proveedores.index') }}"
                        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Regresar
                    </a>

                    <a
                        href="{{ route('proveedores.edit', $proveedor) }}"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>