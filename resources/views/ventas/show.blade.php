<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Detalle de venta
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Consulta completa de la venta registrada.
                </p>
            </div>

            <a
                href="{{ route('ventas.index') }}"
                class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
                Regresar a ventas
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            @if (session('exito'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-green-800">
                    {{ session('exito') }}
                </div>
            @endif

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Folio</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ $venta->folio }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Cliente</p>
                        <p class="mt-1 text-gray-900">
                            {{ $venta->cliente?->nombre_completo ?? 'Público general' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Registró</p>
                        <p class="mt-1 text-gray-900">
                            {{ $venta->usuario->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Fecha</p>
                        <p class="mt-1 text-gray-900">
                            {{ $venta->fecha_venta->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Método de pago</p>
                        <p class="mt-1 text-gray-900">
                            {{ ucfirst($venta->metodo_pago) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Estado</p>
                        <p class="mt-1">
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                {{ ucfirst($venta->estado) }}
                            </span>
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm font-medium text-gray-500">Notas</p>
                        <p class="mt-1 whitespace-pre-line text-gray-900">
                            {{ $venta->notas ?: 'Sin notas' }}
                        </p>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Productos vendidos
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Código
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Producto
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Cantidad
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Precio unitario
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($venta->detalles as $detalle)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $detalle->producto->codigo }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900">
                                            {{ $detalle->producto->nombre }}
                                        </p>

                                        <p class="text-sm text-gray-500">
                                            {{ $detalle->producto->marca ?: 'Sin marca' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-gray-700">
                                        {{ number_format($detalle->cantidad) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-gray-700">
                                        ${{ number_format((float) $detalle->precio_unitario, 2) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right font-semibold text-gray-900">
                                        ${{ number_format((float) $detalle->subtotal, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="ml-auto max-w-md space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold text-gray-900">
                            ${{ number_format((float) $venta->subtotal, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Impuesto</span>
                        <span class="font-semibold text-gray-900">
                            ${{ number_format((float) $venta->impuesto, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                        <span class="text-lg font-semibold text-gray-900">Total</span>
                        <span class="text-3xl font-bold text-indigo-700">
                            ${{ number_format((float) $venta->total, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Pago recibido</span>
                        <span class="font-semibold text-gray-900">
                            ${{ number_format((float) $venta->pago_recibido, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between rounded-lg bg-green-50 px-4 py-4">
                        <span class="font-semibold text-green-800">Cambio</span>
                        <span class="text-2xl font-bold text-green-800">
                            ${{ number_format((float) $venta->cambio, 2) }}
                        </span>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>