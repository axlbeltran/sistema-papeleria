<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-2xl shadow-lg shadow-amber-200">
                    <x-icon name="category" class="icono-sistema" />
                </div>

                <div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-amber-700">
                        Ficha de categoría
                    </span>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        {{ $categoria->nombre }}
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Información completa de la clasificación.
                    </p>
                </div>
            </div>

            <div class="flex gap-2">
                <a
                    href="{{ route('categorias.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50"
                >
                    ← Volver
                </a>

                <a
                    href="{{ route('categorias.edit', $categoria) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-5 py-2.5 text-sm font-black text-white shadow-lg shadow-amber-200 transition hover:-translate-y-0.5 hover:shadow-xl"
                >
                    <x-icon name="edit" class="icono-sistema" /> Editar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-5 sm:px-8">

            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-amber-400 via-orange-500 to-orange-600 px-7 py-8 text-white">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white/20 text-4xl ring-1 ring-white/30">
                            <x-icon name="category" class="icono-sistema" />
                        </div>

                        <div class="flex-1">
                            <p class="text-xs font-black uppercase tracking-widest text-amber-100">
                                Categoría
                            </p>

                            <h2 class="mt-1 text-3xl font-black">
                                {{ $categoria->nombre }}
                            </h2>
                        </div>

                        @if ($categoria->activo)
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-black ring-1 ring-white/30">
                                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                                Activa
                            </span>
                        @else
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-black ring-1 ring-white/30">
                                <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                Inactiva
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-7">
                    <div class="rounded-2xl bg-amber-50 p-6">
                        <p class="text-[10px] font-black uppercase tracking-wider text-amber-500">
                            Descripción
                        </p>

                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-amber-950">
                            {{ $categoria->descripcion ?: 'Esta categoría no tiene una descripción registrada.' }}
                        </p>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                        Identificador
                    </p>

                    <p class="mt-2 font-mono text-xl font-black text-slate-800">
                        #{{ $categoria->id }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                        Estado
                    </p>

                    @if ($categoria->activo)
                        <p class="mt-2 text-xl font-black text-emerald-600">
                            <x-icon name="check" class="icono-sistema" /> Activa
                        </p>
                    @else
                        <p class="mt-2 text-xl font-black text-slate-500">
                            ○ Inactiva
                        </p>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-app-layout>