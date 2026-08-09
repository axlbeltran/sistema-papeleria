<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Productos
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Administración del catálogo e inventario.
                </p>
            </div>

            <a
                href="{{ route('productos.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-700"
            >
                Nuevo producto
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
                    action="{{ route('productos.index') }}"
                    method="GET"
                    class="flex flex-col gap-3 sm:flex-row"
                >
                    <input
                        type="search"
                        name="busqueda"
                        value="{{ $busqueda }}"
                        placeholder="Buscar por código, nombre o marca"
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
                            href="{{ route('productos.index') }}"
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
                                    Producto
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Categoría
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Precio
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    Existencias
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
                            @forelse ($productos as $producto)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            @if ($producto->imagen)
                                                <img
                                                    src="{{ asset('storage/' . $producto->imagen) }}"
                                                    alt="{{ $producto->nombre }}"
                                                    class="h-12 w-12 rounded-md object-cover"
                                                >
                                            @else
                                                <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100 text-xs text-gray-500">
                                                    Sin imagen
                                                </div>
                                            @endif

                                            <div>
                                                <div class="font-medium text-gray-900">
                                                    {{ $producto->nombre }}
                                                </div>

                                                <div class="text-sm text-gray-500">
                                                    {{ $producto->codigo }}
                                                    @if ($producto->marca)
                                                        · {{ $producto->marca }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $producto->categoria->nombre }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        ${{ number_format((float) $producto->precio_venta, 2) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($producto->tieneStockBajo())
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                {{ $producto->existencias }} disponibles
                                            </span>
                                        @else
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                {{ $producto->existencias }} disponibles
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($producto->activo)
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
                                            href="{{ route('productos.show', $producto) }}"
                                            class="mr-3 text-blue-600 hover:text-blue-900"
                                        >
                                            Ver
                                        </a>

                                        <a
                                            href="{{ route('productos.edit', $producto) }}"
                                            class="mr-3 text-indigo-600 hover:text-indigo-900"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('productos.destroy', $producto) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');"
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
                                        No hay productos registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $productos->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>