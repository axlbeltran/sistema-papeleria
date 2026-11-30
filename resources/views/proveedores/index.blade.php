<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 text-2xl shadow-lg shadow-violet-500/20">
                    <x-icon name="truck" class="icono-sistema" />
                </div>

                <div>
                    <div class="mb-1 flex items-center gap-2">
                        <span class="rounded-full bg-violet-100 px-2.5 py-1 text-xs font-bold uppercase tracking-wider text-violet-700">
                            Abastecimiento
                        </span>

                        <span class="text-xs font-medium text-gray-400">
                            Gestión comercial
                        </span>
                    </div>

                    <h2 class="text-3xl font-black tracking-tight text-gray-900">
                        Proveedores
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Administra empresas, contactos y datos de abastecimiento.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('proveedores.create') }}"
                class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/20 transition duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-violet-500/30 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2"
            >
                <span class="text-xl leading-none transition group-hover:rotate-90">
                    +
                </span>

                Nuevo proveedor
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

                        <span>
                            {{ session('exito') }}
                        </span>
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

            {{-- TARJETAS SUPERIORES --}}
            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">

                <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-violet-100/60 dark:bg-violet-900/40"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-violet-600">
                                Registrados
                            </p>

                            <p class="mt-2 text-3xl font-black text-gray-900">
                                {{ $proveedores->total() }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Proveedores encontrados
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-600 text-xl text-white shadow-md shadow-violet-500/20">
                            <x-icon name="building" class="icono-sistema" />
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
                                Disponibles
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Para nuevas compras
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500 text-xl text-white shadow-md shadow-emerald-500/20">
                            <x-icon name="check" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-indigo-100/60 dark:bg-indigo-900/40"></div>

                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                                Búsqueda
                            </p>

                            <p class="mt-2 text-2xl font-black text-gray-900">
                                En vivo
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Filtrado automático
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500 text-xl text-white shadow-md shadow-indigo-500/20">
                            <x-icon name="search" class="icono-sistema" />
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
                class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
            >
                <div class="border-b border-gray-100 bg-gradient-to-r from-violet-50/70 via-white to-indigo-50/50 px-6 py-5 dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-violet-100">
                                    <x-icon name="search" class="icono-sistema" />
                                </div>

                                <h3 class="font-bold text-gray-900">
                                    Buscar proveedores
                                </h3>
                            </div>

                            <p class="mt-2 text-sm text-gray-500">
                                Busca por empresa, contacto, RFC, correo o teléfono.
                            </p>
                        </div>

                        @if ($busqueda !== '')
                            <div class="inline-flex w-fit items-center gap-2 rounded-full bg-violet-100 px-3 py-1.5 text-xs font-bold text-violet-700">
                                <span class="h-2 w-2 animate-pulse rounded-full bg-violet-500"></span>
                                Filtro: {{ $busqueda }}
                            </div>
                        @endif
                    </div>
                </div>

                <form
                    x-ref="formularioBusqueda"
                    action="{{ route('proveedores.index') }}"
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
                                placeholder="Empresa, contacto, RFC, correo o teléfono..."
                                autocomplete="off"
                                x-on:input="buscar()"
                                class="w-full rounded-xl border-gray-300 bg-gray-50 py-3 pl-11 pr-4 text-sm text-gray-900 shadow-sm transition duration-200 placeholder:text-gray-400 hover:bg-white focus:border-violet-500 focus:bg-white focus:ring-violet-500"
                            >
                        </div>

                        @if ($busqueda !== '')
                            <a
                                href="{{ route('proveedores.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-3 text-sm font-bold text-gray-700 shadow-sm transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                            >
                                × Limpiar
                            </a>
                        @endif
                    </div>

                    <p class="mt-3 flex items-center gap-2 text-xs text-gray-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Los resultados se actualizan automáticamente mientras escribes.
                    </p>
                </form>
            </section>


            {{-- TABLA --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="flex flex-col gap-3 border-b border-gray-200 bg-gradient-to-r from-slate-50 via-white to-violet-50/50 px-6 py-5 sm:flex-row sm:items-center sm:justify-between dark:bg-none dark:bg-slate-800 dark:border-slate-700">
                    <div>
                        <h3 class="text-lg font-black text-gray-900">
                            Directorio de proveedores
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Empresas, responsables y datos comerciales registrados.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-violet-100 px-3 py-1.5 text-xs font-bold text-violet-700">
                        <span class="h-2 w-2 rounded-full bg-violet-500"></span>

                        {{ $proveedores->total() }}
                        {{ $proveedores->total() === 1 ? 'proveedor' : 'proveedores' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50/80 dark:bg-slate-900">

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Empresa
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Contacto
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

                            @forelse ($proveedores as $proveedor)

                                <tr class="group transition duration-200 hover:bg-violet-50/40 dark:hover:bg-slate-800">

                                    {{-- EMPRESA --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">

                                            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-xl text-white shadow-sm transition duration-300 group-hover:scale-110">
                                                <x-icon name="building" class="icono-sistema" />
                                            </div>

                                            <div class="min-w-0">
                                                <p class="max-w-64 truncate font-bold text-gray-900">
                                                    {{ $proveedor->nombre_empresa }}
                                                </p>

                                                <p class="mt-1 flex max-w-64 items-center gap-1.5 truncate text-sm text-gray-500">
                                                    <span><x-icon name="mail" class="icono-sistema" /></span>
                                                    {{ $proveedor->correo ?: 'Sin correo registrado' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>


                                    {{-- CONTACTO --}}
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="text-sm font-bold text-gray-800">
                                                {{ $proveedor->nombre_contacto ?: 'Sin contacto' }}
                                            </p>

                                            @if ($proveedor->ciudad)
                                                <p class="mt-1 flex items-center gap-1.5 text-xs font-medium text-gray-400">
                                                    <span><x-icon name="location" class="icono-sistema" /></span>
                                                    {{ $proveedor->ciudad }}
                                                </p>
                                            @endif
                                        </div>
                                    </td>


                                    {{-- RFC --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($proveedor->rfc)
                                            <span class="rounded-lg bg-gray-100 px-2.5 py-1.5 font-mono text-xs font-bold uppercase text-gray-700">
                                                {{ $proveedor->rfc }}
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-400">
                                                Sin RFC
                                            </span>
                                        @endif
                                    </td>


                                    {{-- TELÉFONO --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($proveedor->telefono)
                                            <div class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2 text-sm font-bold text-indigo-700">
                                                <span><x-icon name="phone" class="icono-sistema" /></span>
                                                {{ $proveedor->telefono }}
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-400">
                                                Sin teléfono
                                            </span>
                                        @endif
                                    </td>


                                    {{-- ESTADO --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($proveedor->activo)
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


                                    {{-- ACCIONES --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">

                                            <a
                                                href="{{ route('proveedores.show', $proveedor) }}"
                                                class="rounded-lg bg-violet-50 px-3 py-2 text-xs font-bold text-violet-700 transition hover:-translate-y-0.5 hover:bg-violet-600 hover:text-white hover:shadow-md"
                                            >
                                                Ver
                                            </a>

                                            <a
                                                href="{{ route('proveedores.edit', $proveedor) }}"
                                                class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 transition hover:-translate-y-0.5 hover:bg-indigo-600 hover:text-white hover:shadow-md"
                                            >
                                                Editar
                                            </a>

                                            @php($protegido = $proveedor->compras_exists)

                                            @if ($protegido && !$proveedor->activo)

                                                <a href="{{ route('proveedores.edit', $proveedor) }}" class="rounded-xl bg-emerald-50 px-3 py-2 text-xs font-black text-emerald-700">Habilitar</a>

                                            @else

                                            <form
                                                action="{{ route('proveedores.destroy', $proveedor) }}"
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
                                    <td colspan="6" class="px-6 py-20 text-center">

                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-100 text-3xl">
                                            <x-icon name="truck" class="icono-sistema" />
                                        </div>

                                        <p class="mt-4 text-lg font-bold text-gray-900">
                                            No se encontraron proveedores
                                        </p>

                                        <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
                                            @if ($busqueda !== '')
                                                No encontramos coincidencias para "{{ $busqueda }}". Prueba con otro término.
                                            @else
                                                Todavía no hay proveedores registrados en el sistema.
                                            @endif
                                        </p>

                                        @if ($busqueda === '')
                                            <a
                                                href="{{ route('proveedores.create') }}"
                                                class="mt-5 inline-flex rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-700"
                                            >
                                                Registrar primer proveedor
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($proveedores->hasPages())
                    <div class="border-t border-gray-200 bg-gray-50/60 px-6 py-4 dark:bg-slate-900">
                        {{ $proveedores->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>