<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Panel principal
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Bienvenido, {{ Auth::user()->name }}. Este es el resumen general de la papelería.
            </p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <a
                    href="{{ route('ventas.index') }}"
                    class="rounded-xl border border-emerald-200 bg-emerald-50 p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                >
                    <p class="text-sm font-medium text-emerald-700">
                        Ventas del día
                    </p>

                    <p class="mt-3 text-3xl font-bold text-emerald-900">
                        ${{ number_format((float) $ventasDelDia, 2) }}
                    </p>

                    <p class="mt-2 text-sm text-emerald-700">
                        {{ number_format($cantidadVentasDelDia) }} ventas registradas
                    </p>
                </a>

                <a
                    href="{{ route('productos.index') }}"
                    class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                >
                    <p class="text-sm font-medium text-gray-500">
                        Total de productos
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ number_format($totalProductos) }}
                    </p>

                    <p class="mt-2 text-sm text-indigo-600">
                        {{ number_format($productosActivos) }} productos activos
                    </p>
                </a>

                <a
                    href="{{ route('clientes.index') }}"
                    class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                >
                    <p class="text-sm font-medium text-gray-500">
                        Clientes
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ number_format($totalClientes) }}
                    </p>

                    <p class="mt-2 text-sm text-indigo-600">
                        Administrar clientes
                    </p>
                </a>

                <a
                    href="{{ route('productos.index') }}"
                    class="rounded-xl border border-red-200 bg-red-50 p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                >
                    <p class="text-sm font-medium text-red-700">
                        Productos con stock bajo
                    </p>

                    <p class="mt-3 text-3xl font-bold text-red-900">
                        {{ number_format($productosStockBajo) }}
                    </p>

                    <p class="mt-2 text-sm text-red-700">
                        Requieren atención
                    </p>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <a
                    href="{{ route('categorias.index') }}"
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md"
                >
                    <p class="text-sm font-medium text-gray-500">
                        Categorías
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        {{ number_format($totalCategorias) }}
                    </p>
                </a>

                <a
                    href="{{ route('proveedores.index') }}"
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md"
                >
                    <p class="text-sm font-medium text-gray-500">
                        Proveedores
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        {{ number_format($totalProveedores) }}
                    </p>
                </a>

                <a
                    href="{{ route('compras.index') }}"
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md"
                >
                    <p class="text-sm font-medium text-gray-500">
                        Entradas de inventario
                    </p>

                    <p class="mt-2 text-sm font-semibold text-indigo-600">
                        Consultar compras
                    </p>
                </a>

                <a
                    href="{{ route('ventas.create') }}"
                    class="rounded-xl border border-indigo-200 bg-indigo-50 p-5 shadow-sm transition hover:shadow-md"
                >
                    <p class="text-sm font-medium text-indigo-700">
                        Punto de venta
                    </p>

                    <p class="mt-2 text-sm font-semibold text-indigo-800">
                        Registrar nueva venta
                    </p>
                </a>
            </div>

            <section class="rounded-xl bg-gradient-to-r from-indigo-700 to-indigo-500 p-6 text-white shadow-lg">
                <p class="text-sm font-medium text-indigo-100">
                    Valor estimado del inventario
                </p>

                <p class="mt-2 text-4xl font-bold">
                    ${{ number_format((float) $valorInventario, 2) }}
                </p>

                <p class="mt-2 text-sm text-indigo-100">
                    Calculado con el precio de compra y las existencias actuales.
                </p>
            </section>

            <div class="grid grid-cols-1 gap-8 xl:grid-cols-2">
                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">
                                Últimas ventas
                            </h3>

                            <p class="text-sm text-gray-500">
                                Actividad comercial reciente.
                            </p>
                        </div>

                        <a
                            href="{{ route('ventas.index') }}"
                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                        >
                            Ver todas
                        </a>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse ($ultimasVentas as $venta)
                            <a
                                href="{{ route('ventas.show', $venta) }}"
                                class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-gray-50"
                            >
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-gray-900">
                                        {{ $venta->folio }}
                                    </p>

                                    <p class="truncate text-sm text-gray-500">
                                        {{ $venta->cliente?->nombre_completo ?? 'Público general' }}
                                        · {{ $venta->fecha_venta->format('d/m/Y H:i') }}
                                    </p>
                                </div>

                                <p class="whitespace-nowrap font-semibold text-emerald-700">
                                    ${{ number_format((float) $venta->total, 2) }}
                                </p>
                            </a>
                        @empty
                            <div class="px-6 py-10 text-center text-gray-500">
                                No hay ventas registradas.
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">
                                Alertas de inventario
                            </h3>

                            <p class="text-sm text-gray-500">
                                Productos con existencias bajas.
                            </p>
                        </div>

                        <a
                            href="{{ route('productos.index') }}"
                            class="text-sm font-semibold text-red-600 hover:text-red-800"
                        >
                            Revisar
                        </a>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @forelse ($productosConStockBajo as $producto)
                            <a
                                href="{{ route('productos.show', $producto) }}"
                                class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-red-50"
                            >
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-gray-900">
                                        {{ $producto->nombre }}
                                    </p>

                                    <p class="truncate text-sm text-gray-500">
                                        {{ $producto->categoria->nombre }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                        {{ $producto->existencias }} disponibles
                                    </span>

                                    <p class="mt-2 text-xs text-gray-500">
                                        Mínimo: {{ $producto->stock_minimo }}
                                    </p>
                                </div>
                            </a>
                        @empty
                            <div class="px-6 py-10 text-center text-gray-500">
                                No hay alertas de inventario.
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <div>
                        <h3 class="font-semibold text-gray-900">
                            Productos recientes
                        </h3>

                        <p class="text-sm text-gray-500">
                            Últimos productos registrados.
                        </p>
                    </div>

                    <a
                        href="{{ route('productos.index') }}"
                        class="text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                    >
                        Ver todos
                    </a>
                </div>

                <div class="divide-y divide-gray-200">
                    @forelse ($ultimosProductos as $producto)
                        <a
                            href="{{ route('productos.show', $producto) }}"
                            class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-gray-50"
                        >
                            <div class="min-w-0">
                                <p class="truncate font-medium text-gray-900">
                                    {{ $producto->nombre }}
                                </p>

                                <p class="truncate text-sm text-gray-500">
                                    {{ $producto->codigo }} · {{ $producto->categoria->nombre }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="font-semibold text-gray-900">
                                    ${{ number_format((float) $producto->precio_venta, 2) }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $producto->existencias }} disponibles
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="px-6 py-10 text-center text-gray-500">
                            No hay productos registrados.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>