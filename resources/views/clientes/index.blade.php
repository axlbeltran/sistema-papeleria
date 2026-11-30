<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-2xl shadow-lg shadow-blue-500/20">
                    <x-icon name="users" class="icono-sistema" />
                </div>

                <div>
                    <div class="mb-1 flex items-center gap-2">
                        <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-blue-700">
                            CRM
                        </span>

                        <span class="text-xs font-medium text-gray-400">
                            Gestión comercial
                        </span>
                    </div>

                    <h2 class="text-3xl font-black tracking-tight text-gray-900">
                        Clientes
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Administra la información y contacto de tus clientes.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('clientes.create') }}"
                class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/20 transition duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-500/30 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                <span class="text-xl leading-none transition group-hover:rotate-90">
                    +
                </span>
                Nuevo cliente
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('exito'))
                <div
                    x-data="{ visible: true }"
                    x-show="visible"
                    x-transition
                    class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800 shadow-sm"
                >
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-500 font-black text-white">
                            <x-icon name="check" class="icono-sistema" />
                        </div>

                        <span>{{ session('exito') }}</span>
                    </div>

                    <button
                        type="button"
                        x-on:click="visible = false"
                        class="rounded-lg px-2 py-1 text-lg text-emerald-700 transition hover:bg-emerald-100"
                    >
                        ×
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-blue-100/60 dark:bg-blue-900/40"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-600">
                                Registrados
                            </p>

                            <p class="mt-2 text-3xl font-black text-gray-900">
                                {{ $clientes->total() }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Clientes encontrados
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-xl text-white shadow-md shadow-blue-500/20">
                            <x-icon name="users" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-emerald-100/60 dark:bg-emerald-900/40"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">
                                Estado
                            </p>

                            <p class="mt-2 text-2xl font-black text-gray-900">
                                Activos
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Directorio disponible
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500 text-xl text-white shadow-md shadow-emerald-500/20">
                            <x-icon name="check" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-100/60 dark:bg-violet-900/40"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-violet-600">
                                Búsqueda
                            </p>

                            <p class="mt-2 text-2xl font-black text-gray-900">
                                En vivo
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Resultados automáticos
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-500 text-xl text-white shadow-md shadow-violet-500/20">
                            <x-icon name="search" class="icono-sistema" />
                        </div>
                    </div>
                </div>
            </div>

            <div
                x-data="{
                    temporizador: null,
                    buscar() {
                        clearTimeout(this.temporizador);

                        this.temporizador = setTimeout(() => {
                            this.$refs.formularioBusqueda.submit();
                        }, 400);
                    }
                }"
                class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
            >
                <div class="border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white px-6 py-5 dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100">
                                    <x-icon name="search" class="icono-sistema" />
                                </div>

                                <h3 class="font-bold text-gray-900">
                                    Buscar clientes
                                </h3>
                            </div>

                            <p class="mt-2 text-sm text-gray-500">
                                Busca por nombre, apellidos, RFC, correo o teléfono.
                            </p>
                        </div>

                        @if ($busqueda !== '')
                            <div class="inline-flex w-fit items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                <span class="h-2 w-2 animate-pulse rounded-full bg-blue-500"></span>
                                Filtro: {{ $busqueda }}
                            </div>
                        @endif
                    </div>
                </div>

                <form
                    x-ref="formularioBusqueda"
                    action="{{ route('clientes.index') }}"
                    method="GET"
                    class="p-6"
                >
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg
                                    class="h-5 w-5 text-gray-400"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.8"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"
                                    />
                                </svg>
                            </div>

                            <input
                                type="search"
                                name="busqueda"
                                value="{{ $busqueda }}"
                                placeholder="Escribe para buscar un cliente..."
                                autocomplete="off"
                                x-on:input="buscar()"
                                class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 pl-11 pr-4 text-sm text-gray-900 shadow-sm transition duration-200 placeholder:text-gray-400 hover:bg-white focus:border-blue-500 focus:bg-white focus:ring-blue-500"
                            >
                        </div>

                        @if ($busqueda !== '')
                            <a
                                href="{{ route('clientes.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-bold text-gray-700 shadow-sm transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                            >
                                × Limpiar
                            </a>
                        @endif
                    </div>

                    <p class="mt-3 flex items-center gap-2 text-xs text-gray-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        La búsqueda se ejecuta automáticamente mientras escribes.
                    </p>
                </form>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-gray-200 bg-gradient-to-r from-slate-50 via-white to-blue-50/40 px-6 py-5 sm:flex-row sm:items-center sm:justify-between dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div>
                        <h3 class="text-lg font-black text-gray-900">
                            Directorio de clientes
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Información de contacto y estado de tus clientes.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                        {{ $clientes->total() }}
                        {{ $clientes->total() === 1 ? 'cliente' : 'clientes' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50/80 dark:bg-slate-900">
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Cliente
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    RFC
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Teléfono
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Estado
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($clientes as $cliente)
                                <tr class="group transition duration-200 hover:bg-blue-50/40 dark:hover:bg-slate-800">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500 text-sm font-black uppercase text-white shadow-sm transition duration-300 group-hover:scale-110">
                                                {{ mb_substr($cliente->nombre, 0, 1) }}{{ mb_substr($cliente->apellidos ?? '', 0, 1) }}
                                            </div>

                                            <div>
                                                <p class="font-bold text-gray-900">
                                                    {{ $cliente->nombre_completo }}
                                                </p>

                                                <p class="mt-1 flex items-center gap-1.5 text-sm text-gray-500">
                                                    <span><x-icon name="mail" class="icono-sistema" /></span>
                                                    {{ $cliente->correo ?: 'Sin correo registrado' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($cliente->rfc)
                                            <span class="rounded-lg bg-gray-100 px-2.5 py-1.5 font-mono text-xs font-bold text-gray-700">
                                                {{ $cliente->rfc }}
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-400">
                                                Sin RFC
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-700">
                                        {{ $cliente->telefono ?: 'Sin teléfono' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($cliente->activo)
                                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-bold text-gray-600">
                                                <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('clientes.show', $cliente) }}"
                                                class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:-translate-y-0.5 hover:bg-blue-600 hover:text-white hover:shadow-md"
                                            >
                                                Ver
                                            </a>

                                            <a
                                                href="{{ route('clientes.edit', $cliente) }}"
                                                class="rounded-lg bg-violet-50 px-3 py-2 text-xs font-bold text-violet-700 transition hover:-translate-y-0.5 hover:bg-violet-600 hover:text-white hover:shadow-md"
                                            >
                                                Editar
                                            </a>

                                            @php($protegido = $cliente->ventas_exists)

                                            @if ($protegido && !$cliente->activo)

                                                <a href="{{ route('clientes.edit', $cliente) }}" class="rounded-xl bg-emerald-50 px-3 py-2 text-xs font-black text-emerald-700">Habilitar</a>

                                            @else

                                            <form
                                                action="{{ route('clientes.destroy', $cliente) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm(this.dataset.confirmacion);"
                                                data-confirmacion="{{ $protegido ? '¿Inhabilitar este registro? Se conservará su historial y sus relaciones.' : '¿Eliminar definitivamente este registro?' }}"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:-translate-y-0.5 hover:bg-red-600 hover:text-white hover:shadow-md"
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
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-2xl">
                                            <x-icon name="search" class="icono-sistema" />
                                        </div>

                                        <p class="mt-4 text-lg font-bold text-gray-900">
                                            No se encontraron clientes
                                        </p>

                                        <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                                            @if ($busqueda !== '')
                                                No encontramos coincidencias para "{{ $busqueda }}". Prueba con otro término.
                                            @else
                                                Todavía no hay clientes registrados en el sistema.
                                            @endif
                                        </p>

                                        @if ($busqueda === '')
                                            <a
                                                href="{{ route('clientes.create') }}"
                                                class="mt-5 inline-flex rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-700"
                                            >
                                                Registrar primer cliente
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($clientes->hasPages())
                    <div class="border-t border-gray-200 bg-gray-50/60 px-6 py-4 dark:bg-slate-900">
                        {{ $clientes->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>