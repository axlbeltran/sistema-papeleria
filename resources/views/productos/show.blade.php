<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-2xl shadow-lg shadow-blue-200">
                    <x-icon name="package" class="icono-sistema" />
                </div>

                <div>
                    <div class="mb-1">
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-blue-700">
                            Ficha de producto
                        </span>
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-slate-950">
                        {{ $producto->nombre }}
                    </h1>

                    <p class="mt-1 font-mono text-xs font-bold text-slate-400">
                        {{ $producto->codigo }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('productos.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50"
                >
                    ← Volver
                </a>

                <a
                    href="{{ route('productos.edit', $producto) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 px-5 py-2.5 text-sm font-black text-white shadow-lg shadow-blue-200 transition-all hover:-translate-y-0.5 hover:shadow-xl"
                >
                    <x-icon name="edit" class="icono-sistema" /> Editar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-[1400px] space-y-6 px-5 sm:px-8">

            <section id="etiquetas-producto" class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-800" data-codigo="{{ $producto->codigo }}" data-nombre="{{ $producto->nombre }}" data-precio="{{ number_format((float) $producto->precio_venta, 2) }}">
                <h2 class="text-lg font-bold">Etiquetas de código de barras</h2>
                <div id="etiqueta-preview" class="my-4 overflow-x-auto"></div>
                <p id="etiqueta-error" role="alert" class="text-sm text-red-600"></p>
                <label for="etiqueta-cantidad">Número de etiquetas (1 a 100)</label>
                <input id="etiqueta-cantidad" type="number" min="1" max="100" step="1" value="1" class="rounded-lg border-slate-300 dark:bg-slate-900">
                <button id="etiqueta-imprimir" type="button" class="rounded-lg bg-blue-600 px-4 py-2 font-bold text-white">Imprimir etiquetas</button>
            </section>
            <script src="{{ asset('js/etiquetas.js') }}" defer></script>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- IMAGEN --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex min-h-[380px] items-center justify-center bg-gradient-to-br from-slate-50 to-blue-50 p-6">
                        @if ($producto->imagen)
                            <img
                                src="{{ asset($producto->imagen) }}"
                                alt="{{ $producto->nombre }}"
                                class="max-h-[360px] w-full rounded-2xl object-contain"
                            >
                        @else
                            <div class="text-center">
                                <div class="text-7xl">
                                    <x-icon name="package" class="icono-sistema" />
                                </div>

                                <p class="mt-4 font-black text-slate-700">
                                    Sin imagen
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    Puedes agregarla desde Editar.
                                </p>
                            </div>
                        @endif
                    </div>
                </section>


                {{-- INFORMACIÓN --}}
                <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm lg:col-span-2">

                    <div class="border-b border-slate-100 px-6 py-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <span class="inline-flex items-center gap-2 rounded-xl bg-violet-50 px-3 py-2 text-xs font-black text-violet-700">
                                    <x-icon name="category" class="icono-sistema" /> {{ $producto->categoria->nombre }}
                                </span>

                                <h2 class="mt-4 text-2xl font-black text-slate-900">
                                    {{ $producto->nombre }}
                                </h2>

                                <p class="mt-2 text-sm font-semibold text-slate-400">
                                    {{ $producto->marca ?: 'Sin marca registrada' }}
                                </p>
                            </div>

                            @if ($producto->activo)
                                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-100 px-4 py-2 text-xs font-black text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Activo
                                </span>
                            @else
                                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-xs font-black text-slate-500">
                                    <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                                    Inactivo
                                </span>
                            @endif
                        </div>
                    </div>


                    {{-- PRECIOS --}}
                    <div class="grid grid-cols-1 gap-4 border-b border-slate-100 p-6 sm:grid-cols-3">

                        <div class="rounded-2xl bg-slate-50 p-5">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Precio compra
                            </p>

                            <p class="mt-2 text-2xl font-black text-slate-700">
                                ${{ number_format((float) $producto->precio_compra, 2) }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-blue-50 p-5">
                            <p class="text-[10px] font-black uppercase tracking-wider text-blue-500">
                                Precio venta
                            </p>

                            <p class="mt-2 text-2xl font-black text-blue-600">
                                ${{ number_format((float) $producto->precio_venta, 2) }}
                            </p>
                        </div>

                        @php
                            $ganancia = (float) $producto->precio_venta
                                - (float) $producto->precio_compra;

                            $porcentajeGanancia = (float) $producto->precio_compra > 0
                                ? ($ganancia / (float) $producto->precio_compra) * 100
                                : 0;
                        @endphp

                        <div class="rounded-2xl bg-emerald-50 p-5">
                            <p class="text-[10px] font-black uppercase tracking-wider text-emerald-500">
                                Margen estimado
                            </p>

                            <p class="mt-2 text-2xl font-black text-emerald-600">
                                ${{ number_format($ganancia, 2) }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-emerald-500">
                                {{ number_format($porcentajeGanancia, 1) }}%
                            </p>
                        </div>
                    </div>


                    {{-- STOCK --}}
                    <div class="grid grid-cols-1 gap-4 border-b border-slate-100 p-6 sm:grid-cols-2">

                        <div class="rounded-2xl border border-slate-100 p-5">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Existencias actuales
                            </p>

                            <div class="mt-3 flex items-end gap-2">
                                <span class="text-4xl font-black text-slate-900">
                                    {{ number_format($producto->existencias) }}
                                </span>

                                <span class="pb-1 text-xs font-bold text-slate-400">
                                    unidades
                                </span>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-100 p-5">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Stock mínimo
                            </p>

                            <div class="mt-3 flex items-end gap-2">
                                <span class="text-4xl font-black text-amber-600">
                                    {{ number_format($producto->stock_minimo) }}
                                </span>

                                <span class="pb-1 text-xs font-bold text-slate-400">
                                    unidades
                                </span>
                            </div>
                        </div>
                    </div>


                    {{-- DESCRIPCIÓN --}}
                    <div class="p-6">
                        <p class="text-xs font-black uppercase tracking-wider text-slate-400">
                            Descripción
                        </p>

                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                            {{ $producto->descripcion ?: 'Este producto no tiene una descripción registrada.' }}
                        </p>
                    </div>
                </section>
            </div>


            {{-- ALERTA DE STOCK --}}
            @if ($producto->existencias === 0)
                <section class="flex items-center gap-4 rounded-2xl border border-red-200 bg-red-50 p-5">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-100 text-2xl">
                        <x-icon name="ban" class="icono-sistema" />
                    </div>

                    <div>
                        <p class="font-black text-red-800">
                            Producto agotado
                        </p>

                        <p class="mt-1 text-sm text-red-600">
                            Actualmente no existen unidades disponibles para venta.
                        </p>
                    </div>
                </section>
            @elseif ($producto->tieneStockBajo())
                <section class="flex items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-2xl">
                        <x-icon name="alert" class="icono-sistema" />
                    </div>

                    <div>
                        <p class="font-black text-amber-800">
                            Stock bajo
                        </p>

                        <p class="mt-1 text-sm text-amber-600">
                            Las existencias son iguales o menores al stock mínimo establecido.
                        </p>
                    </div>
                </section>
            @else
                <section class="flex items-center gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-2xl">
                        <x-icon name="check" class="icono-sistema" />
                    </div>

                    <div>
                        <p class="font-black text-emerald-800">
                            Inventario saludable
                        </p>

                        <p class="mt-1 text-sm text-emerald-600">
                            Las existencias se encuentran por encima del stock mínimo.
                        </p>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>