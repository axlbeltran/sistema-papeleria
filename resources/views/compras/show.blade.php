<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 text-2xl shadow-lg shadow-orange-200">
                    <x-icon name="package" class="icono-sistema" />
                </div>

                <div>
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-orange-700">
                        Entrada de inventario
                    </span>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Detalle de compra
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Consulta completa de la mercancía recibida.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('compras.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-50"
            >
                ← Regresar a compras
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-5 sm:px-8">

            @if (session('exito'))
                <div
                    x-data="{ visible: true }"
                    x-show="visible"
                    x-transition
                    class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 shadow-sm"
                >
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <x-icon name="check" class="icono-sistema" />
                        </div>

                        <div>
                            <p class="text-sm font-black text-emerald-800">
                                Compra registrada
                            </p>

                            <p class="mt-0.5 text-xs text-emerald-600">
                                {{ session('exito') }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="visible = false"
                        class="rounded-lg p-2 text-emerald-500 transition hover:bg-emerald-100"
                    >
                        <x-icon name="close" class="icono-sistema" />
                    </button>
                </div>
            @endif

            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-orange-500 via-orange-500 to-amber-500 px-7 py-7 text-white">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/20 text-3xl ring-1 ring-white/30">
                                <x-icon name="receipt" class="icono-sistema" />
                            </div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-orange-100">
                                    Folio de compra
                                </p>

                                <h2 class="mt-1 text-2xl font-black tracking-tight sm:text-3xl">
                                    {{ $compra->folio }}
                                </h2>

                                <p class="mt-1 text-sm font-medium text-orange-100">
                                    {{ $compra->fecha_compra->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-black ring-1 ring-white/30">
                            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                            {{ ucfirst($compra->estado) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 divide-y divide-slate-100 md:grid-cols-3 md:divide-x md:divide-y-0">
                    <div class="p-6">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100">
                                <x-icon name="truck" class="icono-sistema" />
                            </div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Proveedor
                                </p>

                                <p class="mt-1 font-black text-slate-900">
                                    {{ $compra->proveedor->nombre_empresa }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100">
                                <x-icon name="user" class="icono-sistema" />
                            </div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Registró
                                </p>

                                <p class="mt-1 font-black text-slate-900">
                                    {{ $compra->usuario->name }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                                <x-icon name="calendar" class="icono-sistema" />
                            </div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Fecha de entrada
                                </p>

                                <p class="mt-1 font-black text-slate-900">
                                    {{ $compra->fecha_compra->format('d/m/Y') }}
                                </p>

                                <p class="mt-0.5 text-xs font-medium text-slate-500">
                                    {{ $compra->fecha_compra->format('H:i') }} hrs.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            @if ($compra->notas)
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex gap-3">
                        <div class="text-xl">
                            <x-icon name="document" class="icono-sistema" />
                        </div>

                        <div>
                            <p class="text-xs font-black uppercase tracking-wider text-amber-700">
                                Notas de la compra
                            </p>

                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-amber-950">
                                {{ $compra->notas }}
                            </p>
                        </div>
                    </div>
                </section>
            @endif

            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100">
                            <x-icon name="package" class="icono-sistema" />
                        </div>

                        <div>
                            <h3 class="font-black text-slate-900">
                                Productos recibidos
                            </h3>

                            <p class="mt-0.5 text-xs text-slate-500">
                                Mercancía incluida en esta entrada.
                            </p>
                        </div>
                    </div>

                    <div class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-black text-slate-600">
                        {{ number_format($compra->detalles->sum('cantidad')) }}
                        unidades
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Código
                                </th>

                                <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Producto
                                </th>

                                <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Cantidad
                                </th>

                                <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Costo unitario
                                </th>

                                <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Importe
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($compra->detalles as $detalle)
                                <tr class="transition duration-200 hover:bg-orange-50/40">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="rounded-lg bg-slate-100 px-2.5 py-1.5 font-mono text-xs font-bold text-slate-600">
                                            {{ $detalle->producto->codigo }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-black text-slate-800">
                                            {{ $detalle->producto->nombre }}
                                        </p>

                                        <p class="mt-1 text-xs font-medium text-slate-400">
                                            {{ $detalle->producto->marca ?: 'Sin marca' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <span class="inline-flex min-w-10 justify-center rounded-xl bg-orange-100 px-3 py-2 text-sm font-black text-orange-700">
                                            {{ number_format($detalle->cantidad) }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-bold text-slate-600">
                                        ${{ number_format((float) $detalle->precio_unitario, 2) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-base font-black text-slate-900">
                                        ${{ number_format((float) $detalle->subtotal, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-[1fr_430px]">
                    <div class="border-b border-slate-100 bg-slate-50/60 p-6 lg:border-b-0 lg:border-r">
                        <div class="flex gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-xl">
                                <x-icon name="check" class="icono-sistema" />
                            </div>

                            <div>
                                <h3 class="font-black text-slate-900">
                                    Entrada completada
                                </h3>

                                <p class="mt-2 max-w-lg text-sm leading-6 text-slate-500">
                                    Los productos de esta compra fueron registrados como entrada de inventario y sus existencias fueron actualizadas.
                                </p>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-black text-emerald-700">
                                        <x-icon name="check" class="icono-sistema" /> Inventario actualizado
                                    </span>

                                    <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-black text-orange-700">
                                        <x-icon name="package" class="icono-sistema" /> {{ number_format($compra->detalles->count()) }} productos
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <p class="mb-5 text-[10px] font-black uppercase tracking-widest text-slate-400">
                            Resumen financiero
                        </p>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-slate-500">
                                    Subtotal
                                </span>

                                <span class="font-black text-slate-900">
                                    ${{ number_format((float) $compra->subtotal, 2) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-slate-500">
                                    Impuesto
                                </span>

                                <span class="font-black text-slate-900">
                                    ${{ number_format((float) $compra->impuesto, 2) }}
                                </span>
                            </div>

                            <div class="border-t border-dashed border-slate-200 pt-4">
                                <div class="rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 p-5 text-white shadow-lg shadow-orange-100">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-orange-100">
                                        Total de compra
                                    </p>

                                    <p class="mt-2 text-right text-3xl font-black tracking-tight">
                                        ${{ number_format((float) $compra->total, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex justify-start border-t border-slate-200 pt-6">
                <a
                    href="{{ route('compras.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50"
                >
                    ← Volver al historial
                </a>
            </div>
        </div>
    </div>
</x-app-layout>