<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Punto de venta
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Registra una venta y descuenta automáticamente las existencias.
            </p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form
                action="{{ route('ventas.store') }}"
                method="POST"
                id="formulario_venta"
                class="space-y-8"
            >
                @csrf

                <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Información de la venta
                    </h3>

                    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label
                                for="cliente_id"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Cliente
                            </label>

                            <select
                                id="cliente_id"
                                name="cliente_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">
                                    Público general
                                </option>

                                @foreach ($clientes as $cliente)
                                    <option
                                        value="{{ $cliente->id }}"
                                        @selected(old('cliente_id') == $cliente->id)
                                    >
                                        {{ $cliente->nombre_completo }}
                                    </option>
                                @endforeach
                            </select>

                            @error('cliente_id')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label
                                for="fecha_venta"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Fecha y hora
                            </label>

                            <input
                                type="datetime-local"
                                id="fecha_venta"
                                name="fecha_venta"
                                value="{{ old('fecha_venta', now()->format('Y-m-d\TH:i')) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('fecha_venta')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label
                                for="metodo_pago"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Método de pago
                            </label>

                            <select
                                id="metodo_pago"
                                name="metodo_pago"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option
                                    value="efectivo"
                                    @selected(old('metodo_pago', 'efectivo') === 'efectivo')
                                >
                                    Efectivo
                                </option>

                                <option
                                    value="tarjeta"
                                    @selected(old('metodo_pago') === 'tarjeta')
                                >
                                    Tarjeta
                                </option>

                                <option
                                    value="transferencia"
                                    @selected(old('metodo_pago') === 'transferencia')
                                >
                                    Transferencia
                                </option>
                            </select>

                            @error('metodo_pago')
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
                    texto-precio="Precio de venta"
                    texto-vacio="Agrega los productos que formarán parte de la venta."
                    tipo-precio="venta"
                    :validar-existencias="true"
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

                        <div>
                            <label
                                for="pago_recibido"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Pago recibido
                            </label>

                            <input
                                type="number"
                                id="pago_recibido"
                                name="pago_recibido"
                                value="{{ old('pago_recibido', '0.00') }}"
                                min="0"
                                step="0.01"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 text-right shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('pago_recibido')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between rounded-lg bg-green-50 px-4 py-4">
                            <span class="font-semibold text-green-800">
                                Cambio
                            </span>

                            <span
                                id="texto_cambio"
                                class="text-2xl font-bold text-green-800"
                            >
                                $0.00
                            </span>
                        </div>
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('ventas.index') }}"
                        class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-md bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Finalizar venta
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const formulario = document.getElementById('formulario_venta');
            const campoImpuesto = document.getElementById('impuesto');
            const campoPago = document.getElementById('pago_recibido');
            const campoMetodoPago = document.getElementById('metodo_pago');

            const textoSubtotal = document.getElementById('texto_subtotal');
            const textoTotal = document.getElementById('texto_total');
            const textoCambio = document.getElementById('texto_cambio');

            let subtotalActual = 0;
            let totalActual = 0;

            const formatoMoneda = (valor) => {
                return new Intl.NumberFormat('es-MX', {
                    style: 'currency',
                    currency: 'MXN',
                }).format(valor);
            };

            const recalcular = () => {
                const impuesto = Number(campoImpuesto.value || 0);
                const pago = Number(campoPago.value || 0);

                totalActual = subtotalActual + impuesto;

                const cambio = Math.max(pago - totalActual, 0);

                textoSubtotal.textContent = formatoMoneda(subtotalActual);
                textoTotal.textContent = formatoMoneda(totalActual);
                textoCambio.textContent = formatoMoneda(cambio);
            };

            const ajustarPagoNoEfectivo = () => {
                if (campoMetodoPago.value !== 'efectivo') {
                    campoPago.value = totalActual.toFixed(2);
                }

                recalcular();
            };

            document.addEventListener(
                'productos-actualizados',
                (evento) => {
                    subtotalActual = Number(
                        evento.detail.subtotal || 0
                    );

                    recalcular();
                    ajustarPagoNoEfectivo();
                }
            );

            campoImpuesto.addEventListener('input', () => {
                recalcular();
                ajustarPagoNoEfectivo();
            });

            campoPago.addEventListener('input', recalcular);
            campoMetodoPago.addEventListener(
                'change',
                ajustarPagoNoEfectivo
            );

            formulario.addEventListener('submit', (evento) => {
                const camposProducto = formulario.querySelectorAll(
                    'input[name^="productos["][name$="[producto_id]"]'
                );

                if (camposProducto.length === 0) {
                    evento.preventDefault();

                    alert(
                        'Agrega al menos un producto antes de finalizar la venta.'
                    );

                    return;
                }

                const pagoRecibido = Number(
                    campoPago.value || 0
                );

                if (pagoRecibido < totalActual) {
                    evento.preventDefault();

                    alert(
                        'El pago recibido no puede ser menor que el total.'
                    );
                }
            });

            recalcular();
        });
    </script>
</x-app-layout>