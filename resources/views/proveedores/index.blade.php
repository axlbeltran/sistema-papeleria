<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Proveedores
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administración de proveedores de la papelería.
                </p>
            </div>

            <a
                href="{{ route('proveedores.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-700"
            >
                Nuevo proveedor
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('exito'))
                <div class="mb-6 rounded-md bg-green-100 px-4 py-3 text-green-800">
                    {{ session('exito') }}
                </div>
            @endif

            <div class="mb-6 rounded-lg bg-white p-5 shadow">
                <form
                    action="{{ route('proveedores.index') }}"
                    method="GET"
                    class="flex flex-col gap-3 sm:flex-row"
                >
                    <input
                        type="search"
                        name="busqueda"
                        value="{{ $busqueda }}"
                        placeholder="Buscar por empresa, contacto, RFC, correo o teléfono"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <button
                        type="submit"
                        class="rounded-md bg-gray-800 px-5 py-2 text-sm font-semibold text-white hover:bg-gray-900"
                    >
                        Buscar
                    </button>

                    @if ($busqueda !== '')
                        <a
                            href="{{ route('proveedores.index') }}"
                            class="rounded-md border border-gray-300 px-5 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                        >
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Empresa
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Contacto
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    RFC
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Teléfono
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Estado
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($proveedores as $proveedor)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">
                                            {{ $proveedor->nombre_empresa }}
                                        </div>

                                        <div class="text-sm text-gray-500">
                                            {{ $proveedor->correo ?: 'Sin correo' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $proveedor->nombre_contacto ?: 'Sin contacto' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $proveedor->rfc ?: 'Sin RFC' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $proveedor->telefono ?: 'Sin teléfono' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($proveedor->activo)
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Activo
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <a
                                            href="{{ route('proveedores.show', $proveedor) }}"
                                            class="mr-3 text-blue-600 hover:text-blue-900"
                                        >
                                            Ver
                                        </a>

                                        <a
                                            href="{{ route('proveedores.edit', $proveedor) }}"
                                            class="mr-3 text-indigo-600 hover:text-indigo-900"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('proveedores.destroy', $proveedor) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar este proveedor?');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        No hay proveedores registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $proveedores->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>