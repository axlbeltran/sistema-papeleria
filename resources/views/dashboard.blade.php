<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>
                <h1 class="text-3xl font-black tracking-tight text-slate-950 md:text-4xl">
                    ¡Hola, {{ Auth::user()->name }}! <x-icon name="hand" class="icono-sistema" />
                </h1>

                <p class="mt-2 text-sm font-medium text-slate-500">
                    Aquí tienes el resumen actual de tu papelería.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm">
                <x-icon name="calendar" class="icono-sistema" />
                {{ now()->format('d/m/Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-[1600px] space-y-7 px-5 sm:px-8">

            {{-- MÉTRICAS --}}
            <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Ventas --}}
                <a
                    href="{{ route('ventas.index') }}"
                    class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-100"
                >
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full border-[16px] border-emerald-50 transition duration-500 group-hover:scale-110"></div>

                    <div class="relative">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-2xl">
                            <x-icon name="dollar" class="icono-sistema" />
                        </div>

                        <p class="mt-5 text-sm font-bold text-slate-600">
                            Ventas del día
                        </p>

                        <p class="mt-1 text-3xl font-black text-emerald-600">
                            ${{ number_format((float) $ventasDelDia, 2) }}
                        </p>

                        <p class="mt-3 text-xs font-semibold text-slate-500">
                            {{ number_format($cantidadVentasDelDia) }}
                            {{ $cantidadVentasDelDia === 1 ? 'venta registrada' : 'ventas registradas' }}
                        </p>

                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <span class="text-xs font-bold text-emerald-600">
                                Ver ventas →
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Productos --}}
                <a
                    href="{{ route('productos.index') }}"
                    class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-100"
                >
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full border-[16px] border-blue-50"></div>

                    <div class="relative">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-2xl">
                            <x-icon name="package" class="icono-sistema" />
                        </div>

                        <p class="mt-5 text-sm font-bold text-slate-600">
                            Productos registrados
                        </p>

                        <p class="mt-1 text-3xl font-black text-blue-600">
                            {{ number_format($totalProductos) }}
                        </p>

                        <p class="mt-3 text-xs font-bold text-blue-600">
                            ● {{ number_format($productosActivos) }} activos
                        </p>

                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <span class="text-xs font-bold text-blue-600">
                                Ver productos →
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Clientes --}}
                <a
                    href="{{ route('clientes.index') }}"
                    class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-100"
                >
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full border-[16px] border-violet-50"></div>

                    <div class="relative">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-2xl">
                            <x-icon name="users" class="icono-sistema" />
                        </div>

                        <p class="mt-5 text-sm font-bold text-slate-600">
                            Clientes
                        </p>

                        <p class="mt-1 text-3xl font-black text-violet-600">
                            {{ number_format($totalClientes) }}
                        </p>

                        <p class="mt-3 text-xs font-semibold text-slate-500">
                            Directorio registrado
                        </p>

                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <span class="text-xs font-bold text-violet-600">
                                Ver directorio →
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Stock --}}
                <a
                    href="{{ route('productos.index') }}"
                    class="group relative overflow-hidden rounded-2xl border border-red-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-red-100"
                >
                    <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full border-[16px] border-red-50"></div>

                    <div class="relative">
                        <div class="flex items-start justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-100 text-2xl">
                                <x-icon name="alert" class="icono-sistema" />
                            </div>

                            @if ($productosStockBajo > 0)
                                <span class="relative flex h-3 w-3">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span>
                                    <span class="relative inline-flex h-3 w-3 rounded-full bg-red-500"></span>
                                </span>
                            @endif
                        </div>

                        <p class="mt-5 text-sm font-bold text-red-600">
                            Stock bajo
                        </p>

                        <p class="mt-1 text-3xl font-black text-red-600">
                            {{ number_format($productosStockBajo) }}
                        </p>

                        <p class="mt-3 text-xs font-bold text-red-500">
                            {{ $productosStockBajo > 0 ? 'Requieren atención' : 'Inventario saludable' }}
                        </p>

                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <span class="text-xs font-bold text-red-600">
                                Ver alertas →
                            </span>
                        </div>
                    </div>
                </a>
            </section>


            @include('components.dashboard-analytics')

            {{-- INVENTARIO + ACCESOS --}}
            <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-800 via-slate-900 to-slate-950 p-8 text-white shadow-xl shadow-slate-900/10 xl:col-span-2">

                    <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="absolute bottom-0 left-1/3 h-48 w-48 rounded-full bg-fuchsia-400/20 blur-3xl"></div>

                    <div class="relative">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-2xl backdrop-blur">
                            <x-icon name="chart" class="icono-sistema" />
                        </div>

                        <p class="mt-5 text-sm font-bold text-indigo-100">
                            Valor estimado del inventario
                        </p>

                        <p class="mt-2 text-4xl font-black tracking-tight sm:text-5xl">
                            ${{ number_format((float) $valorInventario, 2) }}
                        </p>

                        <p class="mt-4 max-w-2xl text-sm leading-6 text-indigo-100">
                            Valor calculado utilizando el precio de compra y las existencias actuales de todos los productos registrados.
                        </p>

                        <a
                            href="{{ route('productos.index') }}"
                            class="mt-7 inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-sm font-bold text-white backdrop-blur transition hover:bg-white/25"
                        >
                            Ver inventario completo →
                        </a>
                    </div>
                </div>


                {{-- Accesos rápidos --}}
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-black text-slate-900">
                        Accesos rápidos
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Funciones frecuentes del sistema.
                    </p>

                    <div class="mt-5 grid grid-cols-2 gap-3">

                        <a
                            href="{{ route('compras.index') }}"
                            class="group rounded-2xl bg-orange-50 p-4 transition hover:-translate-y-0.5 hover:bg-orange-100"
                        >
                            <div class="text-2xl transition group-hover:scale-110">
                                <x-icon name="cart" class="icono-sistema" />
                            </div>

                            <p class="mt-3 text-sm font-black text-slate-800">
                                Compras
                            </p>

                            <p class="mt-1 text-[11px] font-bold text-orange-600">
                                Ver entradas →
                            </p>
                        </a>

                        <a
                            href="{{ route('proveedores.index') }}"
                            class="group rounded-2xl bg-violet-50 p-4 transition hover:-translate-y-0.5 hover:bg-violet-100"
                        >
                            <div class="text-2xl transition group-hover:scale-110">
                                <x-icon name="truck" class="icono-sistema" />
                            </div>

                            <p class="mt-3 text-sm font-black text-slate-800">
                                Proveedores
                            </p>

                            <p class="mt-1 text-[11px] font-bold text-violet-600">
                                Ver directorio →
                            </p>
                        </a>

                        <a
                            href="{{ route('categorias.index') }}"
                            class="group rounded-2xl bg-amber-50 p-4 transition hover:-translate-y-0.5 hover:bg-amber-100"
                        >
                            <div class="text-2xl transition group-hover:scale-110">
                                <x-icon name="category" class="icono-sistema" />
                            </div>

                            <p class="mt-3 text-sm font-black text-slate-800">
                                Categorías
                            </p>

                            <p class="mt-1 text-[11px] font-bold text-amber-600">
                                {{ number_format($totalCategorias) }} registradas
                            </p>
                        </a>

                        <a
                            href="{{ route('ventas.create') }}"
                            class="group rounded-2xl bg-emerald-50 p-4 transition hover:-translate-y-0.5 hover:bg-emerald-100"
                        >
                            <div class="text-2xl transition group-hover:scale-110">
                                <x-icon name="card" class="icono-sistema" />
                            </div>

                            <p class="mt-3 text-sm font-black text-slate-800">
                                Punto de venta
                            </p>

                            <p class="mt-1 text-[11px] font-bold text-emerald-600">
                                Registrar venta →
                            </p>
                        </a>
                    </div>
                </div>
            </section>


            {{-- ACTIVIDAD --}}
            <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                {{-- Últimas ventas --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100">
                                <x-icon name="money" class="icono-sistema" />
                            </div>

                            <div>
                                <h3 class="font-black text-slate-900">
                                    Últimas ventas
                                </h3>

                                <p class="text-xs text-slate-500">
                                    Actividad comercial reciente
                                </p>
                            </div>
                        </div>

                        <a
                            href="{{ route('ventas.index') }}"
                            class="rounded-xl bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100"
                        >
                            Ver todas →
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($ultimasVentas as $venta)
                            <a
                                href="{{ route('ventas.show', $venta) }}"
                                class="group flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-emerald-50/50"
                            >
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                        <x-icon name="receipt" class="icono-sistema" />
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-black text-slate-800">
                                            {{ $venta->folio }}
                                        </p>

                                        <p class="truncate text-xs text-slate-500">
                                            {{ $venta->cliente?->nombre_completo ?? 'Público general' }}
                                            · {{ $venta->fecha_venta->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm font-black text-emerald-600">
                                        ${{ number_format((float) $venta->total, 2) }}
                                    </p>

                                    <span class="text-xs text-slate-400">
                                        ›
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <div class="text-4xl">
                                    <x-icon name="receipt" class="icono-sistema" />
                                </div>

                                <p class="mt-3 text-sm font-semibold text-slate-500">
                                    No hay ventas registradas.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>


                {{-- Stock bajo --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100">
                                <x-icon name="alert" class="icono-sistema" />
                            </div>

                            <div>
                                <h3 class="font-black text-slate-900">
                                    Productos con stock bajo
                                </h3>

                                <p class="text-xs text-slate-500">
                                    Alertas actuales del inventario
                                </p>
                            </div>
                        </div>

                        <a
                            href="{{ route('productos.index') }}"
                            class="rounded-xl bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100"
                        >
                            Ver todos →
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($productosConStockBajo as $producto)
                            <a
                                href="{{ route('productos.show', $producto) }}"
                                class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-red-50/60"
                            >
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-lg">
                                        <x-icon name="package" class="icono-sistema" />
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-black text-slate-800">
                                            {{ $producto->nombre }}
                                        </p>

                                        <p class="truncate text-xs text-slate-500">
                                            {{ $producto->categoria->nombre }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-600">
                                        {{ $producto->existencias }} disponibles
                                    </span>

                                    <p class="mt-1 text-[10px] font-semibold text-slate-400">
                                        Mínimo: {{ $producto->stock_minimo }}
                                    </p>
                                </div>
                            </a>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <div class="text-4xl">
                                    <x-icon name="check-circle" class="icono-sistema" />
                                </div>

                                <p class="mt-3 font-bold text-emerald-600">
                                    Inventario saludable
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    No existen productos con stock bajo.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>


            {{-- PRODUCTOS RECIENTES --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100">
                            <x-icon name="package" class="icono-sistema" />
                        </div>

                        <div>
                            <h3 class="font-black text-slate-900">
                                Productos recientes
                            </h3>

                            <p class="text-xs text-slate-500">
                                Últimos artículos agregados al catálogo
                            </p>
                        </div>
                    </div>

                    <a
                        href="{{ route('productos.index') }}"
                        class="rounded-xl bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100"
                    >
                        Ver todos →
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($ultimosProductos as $producto)
                        <a
                            href="{{ route('productos.show', $producto) }}"
                            class="group flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-blue-50/40"
                        >
                            <div class="flex min-w-0 items-center gap-4">

                                @if ($producto->imagen)
                                    <img
                                        src="{{ asset($producto->imagen) }}"
                                        alt="{{ $producto->nombre }}"
                                        class="h-11 w-11 shrink-0 rounded-xl object-cover"
                                    >
                                @else
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xl transition-transform group-hover:scale-110">
                                        <x-icon name="package" class="icono-sistema" />
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-black text-slate-800">
                                        {{ $producto->nombre }}
                                    </p>

                                    <p class="truncate text-xs text-slate-500">
                                        {{ $producto->codigo }}
                                        ·
                                        {{ $producto->categoria->nombre }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="font-black text-slate-900">
                                    ${{ number_format((float) $producto->precio_venta, 2) }}
                                </p>

                                <p class="text-xs font-medium text-slate-500">
                                    {{ $producto->existencias }} disponibles
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="px-6 py-12 text-center text-sm text-slate-500">
                            No hay productos registrados.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>