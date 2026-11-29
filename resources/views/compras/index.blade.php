<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-400 to-amber-500 text-2xl shadow-lg shadow-orange-200">
                    <x-icon name="cart" class="icono-sistema" />
                </div>

                <div>
                    <div class="mb-1 flex items-center gap-2">
                        <span class="rounded-full bg-orange-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-orange-700">
                            Inventario
                        </span>
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-slate-950">
                        Compras
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Historial de entradas y abastecimiento de inventario.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('compras.create') }}"
                class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-3 text-sm font-black text-white shadow-lg shadow-orange-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
            >
                <span class="text-lg transition-transform group-hover:rotate-90">
                    ＋
                </span>
                Nueva compra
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
                                Operación completada
                            </p>

                            <p class="text-xs text-emerald-600">
                                {{ session('exito') }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="visible = false"
                        class="rounded-lg p-2 text-emerald-500 transition hover:bg-emerald-100 hover:text-emerald-700"
                    >
                        <x-icon name="close" class="icono-sistema" />
                    </button>
                </div>
            @endif

            {{-- Resumen --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Compras registradas
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ number_format($compras->total()) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl">
                            <x-icon name="receipt" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Página actual
                            </p>

                            <p class="mt-2 text-3xl font-black text-amber-600">
                                {{ number_format($compras->currentPage()) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-2xl">
                            <x-icon name="clipboard" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <a
                    href="{{ route('compras.create') }}"
                    class="group rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 p-5 text-white shadow-lg shadow-orange-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-xl"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-orange-100">
                                Acción rápida
                            </p>

                            <p class="mt-2 text-lg font-black">
                                Registrar entrada
                            </p>

                            <p class="mt-1 text-xs text-orange-100">
                                Agregar productos al inventario
                            </p>
                        </div>

                        <div class="text-3xl transition-transform group-hover:scale-110">
                            ＋
                        </div>
                    </div>
                </a>
            </section>

            {{-- Buscador --}}
            <section
                x-data="{
                    temporizador: null,
                    buscar() {
                        clearTimeout(this.temporizador);

                        this.temporizador = setTimeout(() => {
                            this.$refs.formulario.submit();
                        }, 400);
                    }
                }"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <div class="mb-4 flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100">
                                <x-icon name="search" class="icono-sistema" />
                            </div>

                            <div>
                                <h2 class="text-sm font-black text-slate-900">
                                    Buscar compras
                                </h2>

                                <p class="text-xs text-slate-500">
                                    Filtra automáticamente por folio o proveedor.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if ($busqueda !== '')
                        <span class="w-fit rounded-full bg-orange-100 px-3 py-1.5 text-xs font-bold text-orange-700">
                            Filtro: "{{ $busqueda }}"
                        </span>
                    @endif
                </div>

                <form
                    x-ref="formulario"
                    action="{{ route('compras.index') }}"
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
                            placeholder="Escribe un folio o nombre de proveedor..."
                            autocomplete="off"
                            x-on:input="buscar()"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-medium text-slate-700 shadow-sm transition focus:border-orange-400 focus:bg-white focus:ring-orange-400"
                        >
                    </div>

                    @if ($busqueda !== '')
                        <a
                            href="{{ route('compras.index') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
                        >
                            <x-icon name="close" class="icono-sistema" /> Limpiar
                        </a>
                    @endif
                </form>
            </section>

            {{-- Tabla --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-black text-slate-900">
                            Historial de compras
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Entradas de mercancía registradas en el sistema.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>

                        <span class="text-xs font-bold text-slate-500">
                            {{ number_format($compras->total()) }}
                            {{ $compras->total() === 1 ? 'registro' : 'registros' }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Folio
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Proveedor
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Fecha
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Registró
                                </th>

                                <th class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Total
                                </th>

                                <th class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Acción
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($compras as $compra)
                                <tr class="group transition-all duration-200 hover:bg-orange-50/40">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-lg transition-transform duration-200 group-hover:scale-110">
                                                <x-icon name="receipt" class="icono-sistema" />
                                            </div>

                                            <div>
                                                <p class="font-mono text-sm font-black text-slate-800">
                                                    {{ $compra->folio }}
                                                </p>

                                                <span class="mt-1 inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider text-emerald-700">
                                                    {{ ucfirst($compra->estado) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100">
                                                <x-icon name="truck" class="icono-sistema" />
                                            </div>

                                            <div>
                                                <p class="max-w-64 truncate text-sm font-bold text-slate-800">
                                                    {{ $compra->proveedor->nombre_empresa }}
                                                </p>

                                                @if ($compra->proveedor->ciudad)
                                                    <p class="mt-0.5 text-xs text-slate-400">
                                                        <x-icon name="location" class="icono-sistema" /> {{ $compra->proveedor->ciudad }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <p class="text-sm font-bold text-slate-700">
                                            {{ $compra->fecha_compra->format('d/m/Y') }}
                                        </p>

                                        <p class="mt-0.5 text-xs text-slate-400">
                                            {{ $compra->fecha_compra->format('H:i') }} hrs
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-xs font-black text-slate-600">
                                                {{ mb_substr($compra->usuario->name, 0, 1) }}
                                            </div>

                                            <span class="max-w-40 truncate text-sm font-semibold text-slate-600">
                                                {{ $compra->usuario->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <p class="text-base font-black text-orange-600">
                                            ${{ number_format((float) $compra->total, 2) }}
                                        </p>

                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                            Compra total
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a
                                            href="{{ route('compras.show', $compra) }}"
                                            class="inline-flex items-center gap-2 rounded-xl bg-orange-50 px-4 py-2.5 text-xs font-black text-orange-700 transition-all duration-200 hover:-translate-y-0.5 hover:bg-orange-100 hover:shadow-md"
                                        >
                                            Ver detalle
                                            <span>→</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-100 text-3xl">
                                            <x-icon name="cart" class="icono-sistema" />
                                        </div>

                                        <h3 class="mt-4 font-black text-slate-900">
                                            No se encontraron compras
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            @if ($busqueda !== '')
                                                Intenta buscar con otro folio o proveedor.
                                            @else
                                                Registra la primera entrada de inventario.
                                            @endif
                                        </p>

                                        @if ($busqueda === '')
                                            <a
                                                href="{{ route('compras.create') }}"
                                                class="mt-5 inline-flex items-center gap-2 rounded-xl bg-orange-500 px-5 py-3 text-sm font-black text-white shadow-md transition hover:-translate-y-0.5 hover:bg-orange-600"
                                            >
                                                ＋ Nueva compra
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($compras->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                        {{ $compras->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>