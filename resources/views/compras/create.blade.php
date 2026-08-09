<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Registrar compra
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Registra una entrada de productos al inventario.
            </p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form
                action="{{ route('compras.store') }}"
                method="POST"
                id="formulario_compra"
                class="space-y-8"
            >
                @csrf

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Información general
                    </h3>

                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label
                                for="proveedor_id"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Proveedor
                            </label>

                            <select
                                id="proveedor_id"
                                name="proveedor_id"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Selecciona un proveedor</option>

                                @foreach ($proveedores as $proveedor)
                                    <option
                                        value="{{ $proveedor->id }}"
                                        @selected(old('proveedor_id') == $proveedor->id)
                                    >
                                        {{ $proveedor->nombre_empresa }}
                                    </option>
                                @endforeach
                            </select>

                            @error('proveedor_id')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label
                                for="fecha_compra"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Fecha y hora
                            </label>

                            <input
                                type="datetime-local"
                                id="fecha_compra"
                                name="fecha_compra"
                                value="{{ old('fecha_compra', now()->format('Y-m-d\TH:i')) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('fecha_compra')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label
                                for="notas"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Notas
                            </label>

                            <textarea
                                id="notas"
                                name="notas"
                                rows="3"
                                maxlength="1000"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('notas') }}</textarea>

                            @error('notas')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </section>

                <x-selector-productos
                    :productos="$productos"
                    nombre-campo="productos"
                    texto-precio="Precio de compra"
                    texto-vacio="Agrega los productos incluidos en esta compra."
                />

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="ml-auto max-w-md space-y-5">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">
                                Subtotal
                            </span>

                            <span
                                id="texto_subtotal"
                                class="font-semibold text-gray-900"
                            >
                                $0.00
                            </span>
                        </div>

                        <div>
                            <label
                                for="impuesto"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Impuesto
                            </label>

                            <input
                                type="number"
                                id="impuesto"
                                name="impuesto"
                                value="{{ old('impuesto', '0.00') }}"
                                min="0"
                                step="0.01"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 text-right shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('impuesto')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between border-t border-gray-200 pt-5">
                            <span class="text-lg font-semibold text-gray-900">
                                Total
                            </span>

                            <span
                                id="texto_total"
                                class="text-3xl font-bold text-indigo-700"
                            >
                                $0.00
                            </span>
                        </div>
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('compras.index') }}"
                        class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Registrar compra
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const formulario = document.getElementById('formulario_compra');
            const campoImpuesto = document.getElementById('impuesto');
            const textoSubtotal = document.getElementById('texto_subtotal');
            const textoTotal = document.getElementById('texto_total');

            let subtotalActual = 0;

            const formatoMoneda = (valor) => {
                return new Intl.NumberFormat('es-MX', {
                    style: 'currency',
                    currency: 'MXN',
                }).format(valor);
            };

            const recalcular = () => {
                const impuesto = Number(campoImpuesto.value || 0);
                const total = subtotalActual + impuesto;

                textoSubtotal.textContent = formatoMoneda(subtotalActual);
                textoTotal.textContent = formatoMoneda(total);
            };

            document.addEventListener('productos-actualizados', (evento) => {
                subtotalActual = Number(evento.detail.subtotal || 0);
                recalcular();
            });

            campoImpuesto.addEventListener('input', recalcular);

            formulario.addEventListener('submit', (evento) => {
                const camposProducto = formulario.querySelectorAll(
                    'input[name^="productos["][name$="[producto_id]"]'
                );

                if (camposProducto.length === 0) {
                    evento.preventDefault();

                    alert('Agrega al menos un producto antes de registrar la compra.');
                }
            });

            recalcular();
        });
    </script>
</x-app-layout>