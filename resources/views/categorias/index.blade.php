<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Categorías
            </h2>

            <a
                href="{{ route('categorias.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
            >
                Nueva categoría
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

            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Nombre
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Descripción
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
                            @forelse ($categorias as $categoria)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">
                                        {{ $categoria->nombre }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $categoria->descripcion ?: 'Sin descripción' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($categoria->activo)
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Activa
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                Inactiva
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <a
                                            href="{{ route('categorias.show', $categoria) }}"
                                            class="mr-3 text-blue-600 hover:text-blue-900"
                                        >
                                            Ver
                                        </a>

                                        <a
                                            href="{{ route('categorias.edit', $categoria) }}"
                                            class="mr-3 text-indigo-600 hover:text-indigo-900"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('categorias.destroy', $categoria) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría?');"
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
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                        No hay categorías registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $categorias->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>