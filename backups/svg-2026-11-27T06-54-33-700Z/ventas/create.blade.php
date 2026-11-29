<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-green-600 text-2xl shadow-lg shadow-emerald-200">
                    💳
                </div>

                <div>
                    <div class="mb-1">
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-emerald-700">
                            Punto de venta
                        </span>
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-slate-950">
                        Nueva venta
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Registra productos y descuenta automáticamente las existencias.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('ventas.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50 hover:shadow-md"
            >
                ← Volver a ventas
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-[1600px] px-5 sm:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-lg">
                            ⚠️
                        </div>

                        <div>
                            <h3 class="text-sm font-black text-red-800">
                                Revisa la información de la venta
                            </h3>

                            <ul class="mt-2 space-y-1 text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form
                action="{{ route('ventas.store') }}"
                method="POST"
                id="formulario_venta"
                class="space-y-6"
            >
                @csrf

                <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                    {{-- COLUMNA PRINCIPAL --}}
                    <div class="space-y-6 xl:col-span-2">

                        {{-- DATOS DE VENTA --}}
                        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                            <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50 to-white px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                                        🧾
                                    </div>

                                    <div>
                                        <h2 class="font-black text-slate-900">
                                            Información de la venta
                                        </h2>

                                        <p class="text-xs text-slate-500">
                                            Cliente, fecha y forma de pago.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                                {{-- Cliente --}}
                                <div>
                                    <label
                                        for="cliente_id"
                                        class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                                    >
                                        Cliente
                                    </label>

                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-lg">
                                            👤
                                        </div>

                                        <select
                                            id="cliente_id"
                                            name="cliente_id"
                                            class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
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
                                    </div>

                                    <p class="mt-2 text-xs text-slate-400">
                                        Puedes dejarlo como público general.
                                    </p>

                                    @error('cliente_id')
                                        <p class="mt-2 text-xs font-bold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Fecha --}}
                                <div>
                                    <label
                                        for="fecha_venta"
                                        class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                                    >
                                        Fecha y hora
                                    </label>

                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                            📅
                                        </div>

                                        <input
                                            type="datetime-local"
                                            id="fecha_venta"
                                            name="fecha_venta"
                                            value="{{ old('fecha_venta', now()->format('Y-m-d\TH:i')) }}"
                                            required
                                            class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
                                        >
                                    </div>

                                    @error('fecha_venta')
                                        <p class="mt-2 text-xs font-bold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Método de pago --}}
                                <div
                                    x-data="{ metodo: '{{ old('metodo_pago', 'efectivo') }}' }"
                                    class="md:col-span-2"
                                >
                                    <label
                                        for="metodo_pago"
                                        class="mb-3 block text-xs font-black uppercase tracking-wider text-slate-500"
                                    >
                                        Método de pago
                                    </label>

                                    <input
                                        type="hidden"
                                        id="metodo_pago"
                                        name="metodo_pago"
                                        x-model="metodo"
                                    >

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                                        <button
                                            type="button"
                                            @click="metodo = 'efectivo'; document.getElementById('metodo_pago').dispatchEvent(new Event('change'))"
                                            :class="metodo === 'efectivo'
                                                ? 'border-emerald-400 bg-emerald-50 ring-2 ring-emerald-100'
                                                : 'border-slate-200 bg-white hover:bg-slate-50'"
                                            class="group rounded-2xl border p-4 text-left transition-all duration-200 hover:-translate-y-0.5"
                                        >
                                            <div class="flex items-center justify-between">
                                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                                                    💵
                                                </div>

                                                <div
                                                    x-show="metodo === 'efectivo'"
                                                    class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-500 text-[10px] font-black text-white"
                                                >
                                                    ✓
                                                </div>
                                            </div>

                                            <p class="mt-3 text-sm font-black text-slate-800">
                                                Efectivo
                                            </p>

                                            <p class="mt-1 text-xs text-slate-400">
                                                Calcula cambio.
                                            </p>
                                        </button>

                                        <button
                                            type="button"
                                            @click="metodo = 'tarjeta'; document.getElementById('metodo_pago').dispatchEvent(new Event('change'))"
                                            :class="metodo === 'tarjeta'
                                                ? 'border-blue-400 bg-blue-50 ring-2 ring-blue-100'
                                                : 'border-slate-200 bg-white hover:bg-slate-50'"
                                            class="group rounded-2xl border p-4 text-left transition-all duration-200 hover:-translate-y-0.5"
                                        >
                                            <div class="flex items-center justify-between">
                                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-xl">
                                                    💳
                                                </div>

                                                <div
                                                    x-show="metodo === 'tarjeta'"
                                                    class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-500 text-[10px] font-black text-white"
                                                >
                                                    ✓
                                                </div>
                                            </div>

                                            <p class="mt-3 text-sm font-black text-slate-800">
                                                Tarjeta
                                            </p>

                                            <p class="mt-1 text-xs text-slate-400">
                                                Pago exacto.
                                            </p>
                                        </button>

                                        <button
                                            type="button"
                                            @click="metodo = 'transferencia'; document.getElementById('metodo_pago').dispatchEvent(new Event('change'))"
                                            :class="metodo === 'transferencia'
                                                ? 'border-violet-400 bg-violet-50 ring-2 ring-violet-100'
                                                : 'border-slate-200 bg-white hover:bg-slate-50'"
                                            class="group rounded-2xl border p-4 text-left transition-all duration-200 hover:-translate-y-0.5"
                                        >
                                            <div class="flex items-center justify-between">
                                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-xl">
                                                    🏦
                                                </div>

                                                <div
                                                    x-show="metodo === 'transferencia'"
                                                    class="flex h-5 w-5 items-center justify-center rounded-full bg-violet-500 text-[10px] font-black text-white"
                                                >
                                                    ✓
                                                </div>
                                            </div>

                                            <p class="mt-3 text-sm font-black text-slate-800">
                                                Transferencia
                                            </p>

                                            <p class="mt-1 text-xs text-slate-400">
                                                Pago exacto.
                                            </p>
                                        </button>
                                    </div>

                                    @error('metodo_pago')
                                        <p class="mt-2 text-xs font-bold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Notas --}}
                                <div class="md:col-span-2">
                                    <label
                                        for="notas"
                                        class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                                    >
                                        Notas
                                    </label>

                                    <textarea
                                        id="notas"
                                        name="notas"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Información adicional de la venta..."
                                        class="block w-full resize-none rounded-xl border-slate-200 bg-slate-50 p-4 text-sm text-slate-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
                                    >{{ old('notas') }}</textarea>

                                    @error('notas')
                                        <p class="mt-2 text-xs font-bold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </section>


                        {{-- PRODUCTOS --}}
                        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                            <div class="border-b border-slate-100 bg-gradient-to-r from-blue-50 to-white px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-lg">
                                        📦
                                    </div>

                                    <div>
                                        <h2 class="font-black text-slate-900">
                                            Productos de la venta
                                        </h2>

                                        <p class="text-xs text-slate-500">
                                            Selecciona artículos, cantidades y precios.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <x-selector-productos
                                    :productos="$productos"
                                    nombre-campo="productos"
                                    texto-precio="Precio de venta"
                                    texto-vacio="Agrega los productos que formarán parte de la venta."
                                    tipo-precio="venta"
                                    :validar-existencias="true"
                                />
                            </div>
                        </section>
                    </div>


                    {{-- COLUMNA RESUMEN --}}
                    <div class="xl:col-span-1">
                        <div class="sticky top-28 space-y-5">

                            <section class="overflow-hidden rounded-3xl border border-emerald-200 bg-white shadow-lg shadow-emerald-100/50">
                                <div class="bg-gradient-to-r from-emerald-500 to-green-600 px-6 py-5 text-white">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-100">
                                                Resumen
                                            </p>

                                            <h2 class="mt-1 text-xl font-black">
                                                Total de venta
                                            </h2>
                                        </div>

                                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-2xl backdrop-blur">
                                            💰
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-5 p-6">

                                    {{-- Subtotal --}}
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold text-slate-500">
                                            Subtotal
                                        </span>

                                        <span
                                            id="texto_subtotal"
                                            class="text-lg font-black text-slate-800"
                                        >
                                            $0.00
                                        </span>
                                    </div>

                                    {{-- Impuesto --}}
                                    <div>
                                        <label
                                            for="impuesto"
                                            class="mb-2 flex items-center justify-between text-xs font-black uppercase tracking-wider text-slate-500"
                                        >
                                            <span>Impuesto</span>
                                            <span class="font-medium normal-case text-slate-400">
                                                MXN
                                            </span>
                                        </label>

                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 font-bold text-slate-400">
                                                $
                                            </span>

                                            <input
                                                type="number"
                                                id="impuesto"
                                                name="impuesto"
                                                value="{{ old('impuesto', '0.00') }}"
                                                min="0"
                                                step="0.01"
                                                required
                                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-8 pr-4 text-right font-bold text-slate-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
                                            >
                                        </div>

                                        @error('impuesto')
                                            <p class="mt-2 text-xs font-bold text-red-600">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Total --}}
                                    <div class="rounded-2xl bg-emerald-50 p-5">
                                        <div class="flex items-center justify-between gap-4">
                                            <span class="text-sm font-black uppercase tracking-wider text-emerald-700">
                                                Total
                                            </span>

                                            <span
                                                id="texto_total"
                                                class="text-3xl font-black tracking-tight text-emerald-600"
                                            >
                                                $0.00
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Pago --}}
                                    <div>
                                        <label
                                            for="pago_recibido"
                                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                                        >
                                            Pago recibido
                                        </label>

                                        <div class="relative">
                                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 font-bold text-slate-400">
                                                $
                                            </span>

                                            <input
                                                type="number"
                                                id="pago_recibido"
                                                name="pago_recibido"
                                                value="{{ old('pago_recibido', '0.00') }}"
                                                min="0"
                                                step="0.01"
                                                required
                                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-8 pr-4 text-right text-lg font-black text-slate-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
                                            >
                                        </div>

                                        @error('pago_recibido')
                                            <p class="mt-2 text-xs font-bold text-red-600">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Cambio --}}
                                    <div class="rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 p-5 text-white shadow-lg">
                                        <p class="text-[10px] font-black uppercase tracking-[0.18em] text-slate-400">
                                            Cambio
                                        </p>

                                        <div class="mt-2 flex items-center justify-between">
                                            <span class="text-2xl">
                                                💵
                                            </span>

                                            <span
                                                id="texto_cambio"
                                                class="text-3xl font-black tracking-tight text-emerald-400"
                                            >
                                                $0.00
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </section>


                            {{-- Seguridad/información --}}
                            <section class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                                <div class="flex gap-3">
                                    <div class="text-xl">
                                        ℹ️
                                    </div>

                                    <div>
                                        <p class="text-sm font-black text-blue-800">
                                            Control de inventario
                                        </p>

                                        <p class="mt-1 text-xs leading-5 text-blue-600">
                                            Al finalizar la venta, las existencias de los productos se descuentan automáticamente.
                                        </p>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>


                {{-- ACCIONES --}}
                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">

                    <a
                        href="{{ route('ventas.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
                    >
                        ✕ Cancelar
                    </a>

                    <button
                        type="submit"
                        class="group inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-emerald-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
                    >
                        <span class="text-lg">
                            ✓
                        </span>

                        Finalizar venta

                        <span class="transition-transform duration-200 group-hover:translate-x-1">
                            →
                        </span>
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