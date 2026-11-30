<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-2xl shadow-lg shadow-amber-200">
                    <x-icon name="category" class="icono-sistema" />
                </div>

                <div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-amber-700">
                        Catálogo
                    </span>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Categorías
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Organiza y clasifica los productos de la papelería.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('categorias.create') }}"
                class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-5 py-3 text-sm font-black text-white shadow-lg shadow-amber-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
            >
                <span class="text-lg transition-transform group-hover:rotate-90">
                    ＋
                </span>
                Nueva categoría
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-[1400px] space-y-6 px-5 sm:px-8">

            @if (session('exito'))
                <div
                    x-data="{ visible: true }"
                    x-show="visible"
                    x-transition
                    class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 shadow-sm"
                >
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100">
                            <x-icon name="check" class="icono-sistema" />
                        </div>

                        <div>
                            <p class="text-sm font-black text-emerald-800">
                                Categorías actualizadas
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

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Total
                            </p>

                            <p class="mt-2 text-3xl font-black text-slate-900">
                                {{ number_format($categorias->total()) }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-amber-600">
                                Categorías
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-2xl">
                            <x-icon name="category" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Página
                            </p>

                            <p class="mt-2 text-3xl font-black text-orange-600">
                                {{ number_format($categorias->currentPage()) }}
                            </p>

                            <p class="mt-1 text-xs font-bold text-orange-600">
                                Vista actual
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-2xl">
                            <x-icon name="clipboard" class="icono-sistema" />
                        </div>
                    </div>
                </div>

                <a
                    href="{{ route('categorias.create') }}"
                    class="group rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 p-5 text-white shadow-lg shadow-amber-100 transition-all duration-200 hover:-translate-y-1 hover:shadow-xl"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-wider text-amber-100">
                                Acción rápida
                            </p>

                            <p class="mt-2 text-lg font-black">
                                Crear categoría
                            </p>

                            <p class="mt-1 text-xs text-amber-100">
                                Clasificar nuevos productos
                            </p>
                        </div>

                        <div class="text-3xl transition-transform group-hover:scale-110">
                            ＋
                        </div>
                    </div>
                </a>
            </section>

            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h2 class="text-base font-black text-slate-900">
                            Clasificación de productos
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Consulta y administra las categorías registradas.
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>

                        <span class="text-xs font-bold text-slate-500">
                            {{ number_format($categorias->total()) }} registros
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Categoría
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Descripción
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
                            @forelse ($categorias as $categoria)
                                <tr class="group transition-all duration-200 hover:bg-amber-50/50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-xl transition-transform group-hover:scale-110">
                                                <x-icon name="category" class="icono-sistema" />
                                            </div>

                                            <div>
                                                <p class="font-black text-slate-800">
                                                    {{ $categoria->nombre }}
                                                </p>

                                                <p class="mt-0.5 text-xs text-slate-400">
                                                    ID #{{ $categoria->id }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="max-w-xl text-sm leading-6 text-slate-600">
                                            {{ $categoria->descripcion ?: 'Sin descripción registrada.' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($categoria->activo)
                                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-black text-emerald-700">
                                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                                Activa
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-black text-slate-500">
                                                <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                                                Inactiva
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('categorias.show', $categoria) }}"
                                                class="rounded-xl bg-amber-50 px-3 py-2 text-xs font-black text-amber-700 transition hover:-translate-y-0.5 hover:bg-amber-100"
                                            >
                                                Ver
                                            </a>

                                            <a
                                                href="{{ route('categorias.edit', $categoria) }}"
                                                class="rounded-xl bg-indigo-50 px-3 py-2 text-xs font-black text-indigo-700 transition hover:-translate-y-0.5 hover:bg-indigo-100"
                                            >
                                                Editar
                                            </a>

                                            @php($protegido = $categoria->productos_exists)

                                            @if ($protegido && !$categoria->activo)

                                                <a href="{{ route('categorias.edit', $categoria) }}" class="rounded-xl bg-emerald-50 px-3 py-2 text-xs font-black text-emerald-700">Habilitar</a>

                                            @else

                                            <form
                                                action="{{ route('categorias.destroy', $categoria) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm(this.dataset.confirmacion);"
                                                data-confirmacion="{{ $protegido ? '¿Inhabilitar este registro? Se conservará su historial y sus relaciones.' : '¿Eliminar definitivamente este registro?' }}"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-xl bg-red-50 px-3 py-2 text-xs font-black text-red-600 transition hover:-translate-y-0.5 hover:bg-red-100"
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
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-100 text-3xl">
                                            <x-icon name="category" class="icono-sistema" />
                                        </div>

                                        <h3 class="mt-4 font-black text-slate-900">
                                            No hay categorías registradas
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            Crea una categoría para comenzar a organizar tus productos.
                                        </p>

                                        <a
                                            href="{{ route('categorias.create') }}"
                                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-black text-white shadow-md transition hover:-translate-y-0.5 hover:bg-amber-600"
                                        >
                                            ＋ Nueva categoría
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categorias->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-4">
                        {{ $categorias->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>