<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 text-2xl shadow-lg shadow-orange-200">
                    📦
                </div>

                <div>
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-orange-700">
                        Entrada de inventario
                    </span>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Registrar compra
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Registra mercancía recibida y actualiza automáticamente las existencias.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('compras.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-50 hover:shadow-md"
            >
                ← Volver a compras
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <div class="flex gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100">
                            ⚠️
                        </div>

                        <div>
                            <p class="text-sm font-black text-red-800">
                                No se pudo registrar la compra
                            </p>

                            <p class="mt-1 text-xs text-red-600">
                                Revisa los siguientes datos antes de continuar.
                            </p>

                            <ul class="mt-3 space-y-1 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form
                action="{{ route('compras.store') }}"
                method="POST"
                id="formulario_compra"
                class="space-y-7"
            >
                @csrf

                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-orange-50 via-amber-50/60 to-white px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-xl">
                                🧾
                            </div>

                            <div>
                                <h2 class="font-black text-slate-900">
                                    Información general
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-500">
                                    Indica quién suministra la mercancía y cuándo fue recibida.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label
                                    for="proveedor_id"
                                    class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                                >
                                    Proveedor
                                </label>

                                <select
                                    id="proveedor_id"
                                    name="proveedor_id"
                                    required
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700 shadow-sm transition focus:border-orange-400 focus:bg-white focus:ring-orange-400"
                                >
                                    <option value="">
                                        Selecciona un proveedor
                                    </option>

                                    @foreach ($proveedores as $proveedor)
                                        <option
                                            value="{{ $proveedor->id }}"
                                            @selected(old('proveedor_id') == $proveedor->id)
                                        >
                                            {{ $proveedor->nombre_empresa }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="mt-2 text-xs text-slate-400">
                                    Empresa que suministra los productos de esta entrada.
                                </p>

                                @error('proveedor_id')
                                    <p class="mt-2 text-xs font-bold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label
                                    for="fecha_compra"
                                    class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                                >
                                    Fecha y hora
                                </label>

                                <input
                                    type="datetime-local"
                                    id="fecha_compra"
                                    name="fecha_compra"
                                    value="{{ old('fecha_compra', now()->format('Y-m-d\TH:i')) }}"
                                    required
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700 shadow-sm transition focus:border-orange-400 focus:bg-white focus:ring-orange-400"
                                >

                                <p class="mt-2 text-xs text-slate-400">
                                    Momento en que se registra la entrada al inventario.
                                </p>

                                @error('fecha_compra')
                                    <p class="mt-2 text-xs font-bold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label
                                    for="notas"
                                    class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                                >
                                    Notas
                                    <span class="normal-case tracking-normal text-slate-400">
                                        — opcional
                                    </span>
                                </label>

                                <textarea
                                    id="notas"
                                    name="notas"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Ej. Mercancía recibida completa, número de factura, observaciones..."
                                    class="block w-full resize-none rounded-xl border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700 shadow-sm transition focus:border-orange-400 focus:bg-white focus:ring-orange-400"
                                >{{ old('notas') }}</textarea>

                                @error('notas')
                                    <p class="mt-2 text-xs font-bold text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </section>

                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-amber-50 to-white px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-xl">
                                🛒
                            </div>

                            <div>
                                <h2 class="font-black text-slate-900">
                                    Productos de la compra
                                </h2>

                                <p class="mt-0.5 text-xs text-slate-500">
                                    Selecciona la mercancía recibida, cantidades y costos.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6">
                        <x-selector-productos
                            :productos="$productos"
                            nombre-campo="productos"
                            texto-precio="Precio de compra"
                            texto-vacio="Agrega los productos incluidos en esta compra."
                        />
                    </div>
                </div>

                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="grid grid-cols-1 lg:grid-cols-[1fr_430px]">
                        <div class="border-b border-slate-100 bg-slate-50/60 p-6 lg:border-b-0 lg:border-r">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-xl">
                                    📈
                                </div>

                                <div>
                                    <h3 class="font-black text-slate-900">
                                        Actualización de inventario
                                    </h3>

                                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">
                                        Al confirmar esta compra, las cantidades registradas se agregarán a las existencias actuales de cada producto.
                                    </p>

                                    <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-black text-emerald-700">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        Entrada de stock
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <p class="mb-5 text-[10px] font-black uppercase tracking-widest text-slate-400">
                                Resumen de compra
                            </p>

                            <div class="space-y-5">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-slate-500">
                                        Subtotal
                                    </span>

                                    <span
                                        id="texto_subtotal"
                                        class="text-lg font-black text-slate-900"
                                    >
                                        $0.00
                                    </span>
                                </div>

                                <div>
                                    <div class="mb-2 flex items-center justify-between">
                                        <label
                                            for="impuesto"
                                            class="text-sm font-bold text-slate-500"
                                        >
                                            Impuesto
                                        </label>

                                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                            MXN
                                        </span>
                                    </div>

                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 font-black text-slate-400">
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
                                            class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-8 pr-4 text-right text-sm font-black text-slate-800 shadow-sm transition focus:border-orange-400 focus:bg-white focus:ring-orange-400"
                                        >
                                    </div>

                                    @error('impuesto')
                                        <p class="mt-2 text-xs font-bold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="border-t border-dashed border-slate-200 pt-5">
                                    <div class="rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 p-5 text-white shadow-lg shadow-orange-100">
                                        <div class="flex items-end justify-between gap-4">
                                            <div>
                                                <p class="text-[10px] font-black uppercase tracking-widest text-orange-100">
                                                    Total de compra
                                                </p>

                                                <p class="mt-1 text-xs text-orange-100">
                                                    Importe final
                                                </p>
                                            </div>

                                            <span
                                                id="texto_total"
                                                class="text-3xl font-black tracking-tight"
                                            >
                                                $0.00
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <a
                        href="{{ route('compras.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
                    >
                        ✕ Cancelar
                    </a>

                    <button
                        type="submit"
                        id="boton_registrar_compra"
                        class="group inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-orange-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
                    >
                        <span>✓</span>
                        Registrar compra
                        <span class="transition-transform group-hover:translate-x-1">
                            →
                        </span>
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
            const botonRegistrar = document.getElementById('boton_registrar_compra');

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

                    return;
                }

                botonRegistrar.disabled = true;
                botonRegistrar.classList.add('opacity-70', 'cursor-not-allowed');
                botonRegistrar.innerHTML = '<span>⏳</span> Registrando compra...';
            });

            recalcular();
        });
    </script>
</x-app-layout>