<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-green-600 text-2xl shadow-lg shadow-emerald-200">
                    <x-icon name="card" class="icono-sistema" />
                </div>

                <div>
                    <div class="mb-1">
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-emerald-700">
                            Punto de venta
                        </span>
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-slate-950">
                        Ventas
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Historial de ventas y salidas de inventario.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('ventas.create') }}"
                class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
            >
                <span class="text-lg transition-transform duration-200 group-hover:rotate-90">
                    ＋
                </span>
                Nueva venta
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
                                Venta registrada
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


            {{-- RESUMEN --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Ventas registradas
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ number_format($ventas->total()) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-2xl">
                            <x-icon name="receipt" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Página actual
                            </p>

                            <p class="mt-2 text-3xl font-black text-green-600">
                                {{ number_format($ventas->currentPage()) }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-100 text-2xl">
                            <x-icon name="clipboard" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <a
                    href="{{ route('ventas.create') }}"
                    class="group rounded-2xl bg-gradient-to-br from-emerald-500 to-green-600 p-5 text-white shadow-lg shadow-emerald-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-xl"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-100">
                                Acción rápida
                            </p>

                            <p class="mt-2 text-lg font-black">
                                Registrar venta
                            </p>

                            <p class="mt-1 text-xs text-emerald-100">
                                Abrir punto de venta
                            </p>
                        </div>

                        <div class="text-3xl transition-transform group-hover:scale-110">
                            <x-icon name="money" class="icono-sistema" />
                        </div>
                    </div>
                </a>
            </section>


            {{-- BUSCADOR --}}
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
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100">
                            <x-icon name="search" class="icono-sistema" />
                        </div>

                        <div>
                            <h2 class="text-sm font-black text-slate-900">
                                Buscar ventas
                            </h2>

                            <p class="text-xs text-slate-500">
                                Filtra automáticamente por folio o nombre del cliente.
                            </p>
                        </div>
                    </div>

                    @if ($busqueda !== '')
                        <span class="w-fit rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                            Filtro: "{{ $busqueda }}"
                        </span>
                    @endif
                </div>

                <form
                    x-ref="formulario"
                    action="{{ route('ventas.index') }}"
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
                            placeholder="Escribe un folio o nombre de cliente..."
                            autocomplete="off"
                            x-on:input="buscar()"
                            class="w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-medium text-slate-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
                        >
                    </div>

                    @if ($busqueda !== '')
                        <a
                            href="{{ route('ventas.index') }}"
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
                            Historial de ventas
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Operaciones comerciales registradas en el sistema.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                        <span class="text-xs font-bold text-slate-500">
                            {{ number_format($ventas->total()) }}
                            {{ $ventas->total() === 1 ? 'registro' : 'registros' }}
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
                                    Cliente
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Fecha
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Método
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
                            @forelse ($ventas as $venta)
                                <tr class="group transition-all duration-200 hover:bg-emerald-50/40">

                                    {{-- Folio --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-lg transition-transform duration-200 group-hover:scale-110">
                                                <x-icon name="receipt" class="icono-sistema" />
                                            </div>

                                            <div>
                                                <p class="font-mono text-sm font-black text-slate-800">
                                                    {{ $venta->folio }}
                                                </p>

                                                <span class="mt-1 inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider text-emerald-700">
                                                    {{ ucfirst($venta->estado) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>


                                    {{-- Cliente --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 text-sm font-black text-violet-600">
                                                @if ($venta->cliente)
                                                    {{ mb_substr($venta->cliente->nombre, 0, 1) }}
                                                @else
                                                    <x-icon name="user" class="icono-sistema" />
                                                @endif
                                            </div>

                                            <div>
                                                <p class="max-w-64 truncate text-sm font-bold text-slate-800">
                                                    {{ $venta->cliente?->nombre_completo ?? 'Público general' }}
                                                </p>

                                                @if ($venta->cliente?->correo)
                                                    <p class="mt-0.5 max-w-64 truncate text-xs text-slate-400">
                                                        {{ $venta->cliente->correo }}
                                                    </p>
                                                @else
                                                    <p class="mt-0.5 text-xs text-slate-400">
                                                        Venta sin cliente asociado
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>


                                    {{-- Fecha --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <p class="text-sm font-bold text-slate-700">
                                            {{ $venta->fecha_venta->format('d/m/Y') }}
                                        </p>

                                        <p class="mt-0.5 text-xs text-slate-400">
                                            {{ $venta->fecha_venta->format('H:i') }} hrs
                                        </p>
                                    </td>


                                    {{-- Método --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @php
                                            $metodoPago = strtolower((string) $venta->metodo_pago);

                                            $estilosMetodo = match ($metodoPago) {
                                                'efectivo' => [
                                                    'icono' => 'money',
                                                    'clases' => 'bg-emerald-100 text-emerald-700',
                                                ],
                                                'tarjeta' => [
                                                    'icono' => 'card',
                                                    'clases' => 'bg-blue-100 text-blue-700',
                                                ],
                                                'transferencia' => [
                                                    'icono' => 'bank',
                                                    'clases' => 'bg-violet-100 text-violet-700',
                                                ],
                                                default => [
                                                    'icono' => 'dollar',
                                                    'clases' => 'bg-slate-100 text-slate-700',
                                                ],
                                            };
                                        @endphp

                                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-black {{ $estilosMetodo['clases'] }}">
                                            <span><x-icon :name="$estilosMetodo['icono']" class="icono-sistema" /></span>
                                            {{ ucfirst($venta->metodo_pago) }}
                                        </span>
                                    </td>


                                    {{-- Total --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <p class="text-base font-black text-emerald-600">
                                            ${{ number_format((float) $venta->total, 2) }}
                                        </p>

                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                            Venta total
                                        </p>
                                    </td>


                                    {{-- Acción --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a
                                            href="{{ route('ventas.show', $venta) }}"
                                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-2.5 text-xs font-black text-emerald-700 transition-all duration-200 hover:-translate-y-0.5 hover:bg-emerald-100 hover:shadow-md"
                                        >
                                            Ver detalle
                                            <span>→</span>
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-100 text-3xl">
                                            <x-icon name="card" class="icono-sistema" />
                                        </div>

                                        <h3 class="mt-4 font-black text-slate-900">
                                            No se encontraron ventas
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            @if ($busqueda !== '')
                                                Intenta buscar con otro folio o cliente.
                                            @else
                                                Registra la primera venta del sistema.
                                            @endif
                                        </p>

                                        @if ($busqueda === '')
                                            <a
                                                href="{{ route('ventas.create') }}"
                                                class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-black text-white shadow-md transition hover:-translate-y-0.5 hover:bg-emerald-600"
                                            >
                                                ＋ Nueva venta
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($ventas->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                        {{ $ventas->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>