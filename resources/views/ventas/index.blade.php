<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Ventas</h2>

                <p class="mt-1 text-sm text-gray-500">
                    Historial de salidas de inventario.
                </p>
            </div>

            <a
                href="{{ route('ventas.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-indigo-700"
            >
                Nueva venta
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
                    action="{{ route('ventas.index') }}"
                    method="GET"
                    class="flex flex-col gap-3 sm:flex-row"
                >
                    <input
                        type="search"
                        name="busqueda"
                        value="{{ $busqueda }}"
                        placeholder="Buscar por folio o cliente"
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
                            href="{{ route('ventas.index') }}"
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
                                    Folio
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Cliente
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Fecha
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Método
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Total
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Acción
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($ventas as $venta)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">
                                        {{ $venta->folio }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $venta->cliente?->nombre_completo ?? 'Público general' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ $venta->fecha_venta->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-700">
                                        {{ ucfirst($venta->metodo_pago) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right font-semibold text-gray-900">
                                        ${{ number_format((float) $venta->total, 2) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a
                                            href="{{ route('ventas.show', $venta) }}"
                                            class="text-sm font-semibold text-indigo-600 hover:text-indigo-800"
                                        >
                                            Ver detalle
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        No hay ventas registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4">
                    {{ $ventas->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>