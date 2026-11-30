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
                            Inventario
                        </span>
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-slate-950">
                        Productos
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Administración del catálogo, precios y existencias.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('productos.create') }}"
                class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-blue-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
            >
                <span class="text-lg transition-transform group-hover:rotate-90">
                    ＋
                </span>
                Nuevo producto
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-[1600px] space-y-6 px-5 sm:px-8">

            @if (session('exito'))
                <div
                    x-data="{ visible: true }"
                    x-show="visible"
                    x-transition
                    class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 shadow-sm"
                >
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                            <x-icon name="check" class="icono-sistema" />
                        </div>

                        <div>
                            <p class="text-sm font-black text-emerald-800">
                                Inventario actualizado
                            </p>

                            <p class="text-xs text-emerald-600">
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

            {{-- ESTADÍSTICAS --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

                <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Total
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ number_format($totalProductos) }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-blue-600">
                                Productos
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-2xl">
                            <x-icon name="package" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Disponibles
                            </p>

                            <p class="mt-2 text-3xl font-black text-emerald-600">
                                {{ number_format($productosActivos) }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-emerald-600">
                                Activos
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-2xl">
                            <x-icon name="check" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Atención
                            </p>

                            <p class="mt-2 text-3xl font-black text-amber-600">
                                {{ number_format($productosStockBajo) }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-amber-600">
                                Stock bajo
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-2xl">
                            <x-icon name="alert" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Sin existencias
                            </p>

                            <p class="mt-2 text-3xl font-black text-red-600">
                                {{ number_format($productosAgotados) }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-red-600">
                                Agotados
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-100 text-2xl">
                            <x-icon name="ban" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-5 text-white shadow-lg shadow-indigo-100 transition-all hover:-translate-y-0.5 hover:shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-indigo-200">
                                Valor inventario
                            </p>

                            <p class="mt-2 text-2xl font-black">
                                ${{ number_format((float) $valorInventario, 2) }}
                            </p>

                            <p class="mt-1 text-xs font-semibold text-indigo-200">
                                A precio de compra
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-2xl">
                            <x-icon name="dollar" class="icono-sistema" />
                        </div>
                    </div>
                </div>
            </section>


            {{-- BUSCADOR --}}
            <section
                x-data="{
                    temporizador: null,

                    buscar() {
                        clearTimeout(this.temporizador);

                        this.temporizador = setTimeout(() => {
                            this.$refs.formularioBusqueda.submit();
                        }, 400);
                    }
                }"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <div class="mb-4 flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100">
                            <x-icon name="search" class="icono-sistema" />
                        </div>

                        <div>
                            <h2 class="text-sm font-black text-slate-900">
                                Buscar productos
                            </h2>

                            <p class="text-xs text-slate-500">
                                Busca por código, nombre o marca. Los resultados se actualizan automáticamente.
                            </p>
                        </div>
                    </div>

                    @if ($busqueda !== '')
                        <span class="w-fit rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-700">
                            Filtro: "{{ $busqueda }}"
                        </span>
                    @endif
                </div>

                <form
                    x-ref="formularioBusqueda"
                    action="{{ route('productos.index') }}"
                    method="GET"
                    class="flex flex-col gap-3 sm:flex-row"
                >
                    <div class="relative flex-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <x-icon name="search" class="icono-sistema" />
                        </div>

                        <input
                            type="search"
                            name="busqueda"
                            value="{{ $busqueda }}"
                            placeholder="Código, nombre o marca..."
                            autocomplete="off"
                            x-on:input="buscar()"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-medium text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                        >
                    </div>

                    @if ($busqueda !== '')
                        <a
                            href="{{ route('productos.index') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
                        >
                            <x-icon name="close" class="icono-sistema" /> Limpiar
                        </a>
                    @endif
                </form>
            </section>


            {{-- TABLA --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-black text-slate-900">
                            Inventario de productos
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Consulta precios, categorías, existencias y estado.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>

                        <span class="text-xs font-bold text-slate-500">
                            {{ number_format($productos->total()) }}
                            {{ $productos->total() === 1 ? 'producto' : 'productos' }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Producto
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Categoría
                                </th>

                                <th class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Precio
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Inventario
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Estado
                                </th>

                                <th class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($productos as $producto)
                                <tr class="group transition-all duration-200 hover:bg-blue-50/40">

                                    {{-- PRODUCTO --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            @if ($producto->imagen)
                                                <img
                                                    src="{{ asset($producto->imagen) }}"
                                                    alt="{{ $producto->nombre }}"
                                                    class="h-14 w-14 shrink-0 rounded-2xl border border-slate-200 object-cover shadow-sm transition-transform duration-200 group-hover:scale-105"
                                                >
                                            @else
                                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-100 text-2xl transition-transform duration-200 group-hover:scale-105">
                                                    <x-icon name="package" class="icono-sistema" />
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <p class="max-w-72 truncate text-sm font-black text-slate-800">
                                                    {{ $producto->nombre }}
                                                </p>

                                                <div class="mt-1 flex flex-wrap items-center gap-2">
                                                    <span class="rounded-md bg-slate-100 px-2 py-1 font-mono text-[10px] font-bold text-slate-500">
                                                        {{ $producto->codigo }}
                                                    </span>

                                                    @if ($producto->marca)
                                                        <span class="text-xs font-semibold text-slate-400">
                                                            {{ $producto->marca }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- CATEGORÍA --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-xl bg-violet-50 px-3 py-2 text-xs font-bold text-violet-700">
                                            <x-icon name="category" class="icono-sistema" />
                                            {{ $producto->categoria->nombre }}
                                        </span>
                                    </td>

                                    {{-- PRECIO --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <p class="text-base font-black text-blue-600">
                                            ${{ number_format((float) $producto->precio_venta, 2) }}
                                        </p>

                                        <p class="mt-0.5 text-[10px] font-semibold text-slate-400">
                                            Compra:
                                            ${{ number_format((float) $producto->precio_compra, 2) }}
                                        </p>
                                    </td>

                                    {{-- STOCK --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($producto->existencias === 0)
                                            <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1.5 text-xs font-black text-red-700">
                                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                                Agotado
                                            </span>

                                            <p class="mt-1 text-[10px] font-semibold text-red-400">
                                                Mínimo: {{ $producto->stock_minimo }}
                                            </p>
                                        @elseif ($producto->tieneStockBajo())
                                            <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-black text-amber-700">
                                                <span class="relative flex h-2 w-2">
                                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-70"></span>
                                                    <span class="relative h-2 w-2 rounded-full bg-amber-500"></span>
                                                </span>

                                                {{ $producto->existencias }} disponibles
                                            </span>

                                            <p class="mt-1 text-[10px] font-semibold text-amber-500">
                                                Mínimo: {{ $producto->stock_minimo }}
                                            </p>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-black text-emerald-700">
                                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                                {{ $producto->existencias }} disponibles
                                            </span>

                                            <p class="mt-1 text-[10px] font-semibold text-slate-400">
                                                Mínimo: {{ $producto->stock_minimo }}
                                            </p>
                                        @endif
                                    </td>

                                    {{-- ESTADO --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($producto->activo)
                                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-black text-emerald-700">
                                                <x-icon name="check" class="icono-sistema" /> Activo
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-black text-slate-500">
                                                ○ Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    {{-- ACCIONES --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a
                                                href="{{ route('productos.show', $producto) }}"
                                                class="inline-flex h-9 items-center justify-center rounded-xl bg-blue-50 px-3 text-xs font-black text-blue-700 transition-all hover:-translate-y-0.5 hover:bg-blue-100"
                                            >
                                                Ver
                                            </a>

                                            <a
                                                href="{{ route('productos.edit', $producto) }}"
                                                class="inline-flex h-9 items-center justify-center rounded-xl bg-indigo-50 px-3 text-xs font-black text-indigo-700 transition-all hover:-translate-y-0.5 hover:bg-indigo-100"
                                            >
                                                Editar
                                            </a>

                                            @php($protegido = $producto->detalles_compra_exists || $producto->detalles_venta_exists)

                                            @if ($protegido && !$producto->activo)

                                                <a href="{{ route('productos.edit', $producto) }}" class="rounded-xl bg-emerald-50 px-3 py-2 text-xs font-black text-emerald-700">Habilitar</a>

                                            @else

                                            <form
                                                action="{{ route('productos.destroy', $producto) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm(this.dataset.confirmacion);"
                                                data-confirmacion="{{ $protegido ? '¿Inhabilitar este registro? Se conservará su historial y sus relaciones.' : '¿Eliminar definitivamente este registro?' }}"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex h-9 items-center justify-center rounded-xl bg-red-50 px-3 text-xs font-black text-red-600 transition-all hover:-translate-y-0.5 hover:bg-red-100"
                                                >
                                                    {{ $protegido ? 'Inhabilitar' : 'Eliminar' }}
                                                </button>
                                            </form>

                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                                            <x-icon name="package" class="icono-sistema" />
                                        </div>

                                        <h3 class="mt-4 font-black text-slate-900">
                                            No se encontraron productos
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            @if ($busqueda !== '')
                                                Intenta utilizar otro término de búsqueda.
                                            @else
                                                Todavía no hay productos registrados.
                                            @endif
                                        </p>

                                        @if ($busqueda === '')
                                            <a
                                                href="{{ route('productos.create') }}"
                                                class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-500 px-5 py-3 text-sm font-black text-white shadow-md transition hover:-translate-y-0.5 hover:bg-blue-600"
                                            >
                                                ＋ Nuevo producto
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($productos->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                        {{ $productos->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>