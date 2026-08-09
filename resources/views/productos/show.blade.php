<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Detalle del producto
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Información completa del producto.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white p-6 shadow-xl sm:rounded-lg">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                    <div>
                        @if ($producto->imagen)
                            <img
                                src="{{ asset('storage/' . $producto->imagen) }}"
                                alt="{{ $producto->nombre }}"
                                class="w-full rounded-lg object-cover"
                            >
                        @else
                            <div class="flex h-64 items-center justify-center rounded-lg bg-gray-100 text-gray-500">
                                Sin imagen
                            </div>
                        @endif
                    </div>

                    <div class="space-y-5 md:col-span-2">
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Nombre
                            </p>

                            <p class="mt-1 text-xl font-semibold text-gray-900">
                                {{ $producto->nombre }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Código
                                </p>

                                <p class="mt-1 text-gray-900">
                                    {{ $producto->codigo }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Categoría
                                </p>

                                <p class="mt-1 text-gray-900">
                                    {{ $producto->categoria->nombre }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Marca
                                </p>

                                <p class="mt-1 text-gray-900">
                                    {{ $producto->marca ?: 'Sin marca' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Estado
                                </p>

                                <p class="mt-1 text-gray-900">
                                    {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Precio de compra
                                </p>

                                <p class="mt-1 text-gray-900">
                                    ${{ number_format((float) $producto->precio_compra, 2) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Precio de venta
                                </p>

                                <p class="mt-1 text-gray-900">
                                    ${{ number_format((float) $producto->precio_venta, 2) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Existencias
                                </p>

                                <p class="mt-1 text-gray-900">
                                    {{ $producto->existencias }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Stock mínimo
                                </p>

                                <p class="mt-1 text-gray-900">
                                    {{ $producto->stock_minimo }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Descripción
                            </p>

                            <p class="mt-1 whitespace-pre-line text-gray-900">
                                {{ $producto->descripcion ?: 'Sin descripción' }}
                            </p>
                        </div>

                        @if ($producto->tieneStockBajo())
                            <div class="rounded-md bg-red-100 px-4 py-3 text-red-800">
                                Este producto tiene existencias iguales o menores al stock mínimo.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a
                        href="{{ route('productos.index') }}"
                        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Regresar
                    </a>

                    <a
                        href="{{ route('productos.edit', $producto) }}"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>