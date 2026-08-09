<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Detalle del cliente
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Información completa del cliente.
            </p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Nombre completo
                        </p>

                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ $cliente->nombre_completo }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            RFC
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->rfc ?: 'Sin RFC' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Teléfono
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->telefono ?: 'Sin teléfono' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Correo
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->correo ?: 'Sin correo' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-sm font-medium text-gray-500">
                            Dirección
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->direccion ?: 'Sin dirección' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Ciudad
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->ciudad ?: 'Sin ciudad' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Estado
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->estado ?: 'Sin estado' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Código postal
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->codigo_postal ?: 'Sin código postal' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Estado del registro
                        </p>

                        <p class="mt-1 text-gray-900">
                            {{ $cliente->activo ? 'Activo' : 'Inactivo' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-sm font-medium text-gray-500">
                            Notas
                        </p>

                        <p class="mt-1 whitespace-pre-line text-gray-900">
                            {{ $cliente->notas ?: 'Sin notas' }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a
                        href="{{ route('clientes.index') }}"
                        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Regresar
                    </a>

                    <a
                        href="{{ route('clientes.edit', $cliente) }}"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>