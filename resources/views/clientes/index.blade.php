<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Clientes
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administración de clientes de la papelería.
                </p>
            </div>

            <a
                href="{{ route('clientes.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-700"
            >
                Nuevo cliente
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('exito'))
                <div class="mb-6 rounded-md bg-green-100 px-4 py-3 text-green-800">
                    {{ session('exito') }}
                </div>
            @endif

            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <form
                    action="{{ route('clientes.index') }}"
                    method="GET"
                    class="flex flex-col gap-3 sm:flex-row"
                >
                    <input
                        type="search"
                        name="busqueda"
                        value="{{ $busqueda }}"
                        placeholder="Buscar por nombre, RFC, correo o teléfono"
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
                            href="{{ route('clientes.index') }}"
                            class="rounded-md border border-gray-300 px-5 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                        >
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Cliente
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    RFC
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Teléfono
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Estado
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($clientes as $cliente)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">
                                            {{ $cliente->nombre_completo }}
                                        </div>

                                        <div class="text-sm text-gray-500">
                                            {{ $cliente->correo ?: 'Sin correo' }}
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $cliente->rfc ?: 'Sin RFC' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $cliente->telefono ?: 'Sin teléfono' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($cliente->activo)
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
                                            href="{{ route('clientes.show', $cliente) }}"
                                            class="mr-3 text-blue-600 hover:text-blue-900"
                                        >
                                            Ver
                                        </a>

                                        <a
                                            href="{{ route('clientes.edit', $cliente) }}"
                                            class="mr-3 text-indigo-600 hover:text-indigo-900"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('clientes.destroy', $cliente) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');"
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
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                        No hay clientes registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $clientes->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>