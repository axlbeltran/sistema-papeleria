<div class="space-y-6">

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-amber-50 to-white px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-lg">
                    <x-icon name="category" class="icono-sistema" />
                </div>

                <div>
                    <h2 class="font-black text-slate-900">
                        Información de la categoría
                    </h2>

                    <p class="text-xs text-slate-500">
                        Define el nombre y propósito de esta clasificación.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-6 p-6">
            <div>
                <label
                    for="nombre"
                    class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                >
                    Nombre
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre', $categoria->nombre ?? '') }}"
                    maxlength="100"
                    required
                    placeholder="Ej. Escritura, Papel, Cuadernos..."
                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700 shadow-sm transition focus:border-amber-400 focus:bg-white focus:ring-amber-400"
                >

                @error('nombre')
                    <p class="mt-2 text-xs font-bold text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label
                    for="descripcion"
                    class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                >
                    Descripción
                </label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="5"
                    maxlength="255"
                    placeholder="Describe qué tipo de productos pertenecen a esta categoría..."
                    class="block w-full resize-none rounded-xl border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700 shadow-sm transition focus:border-amber-400 focus:bg-white focus:ring-amber-400"
                >{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

                <div class="mt-2 flex justify-between">
                    <p class="text-xs text-slate-400">
                        Máximo 255 caracteres.
                    </p>
                </div>

                @error('descripcion')
                    <p class="mt-2 text-xs font-bold text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                    <x-icon name="check" class="icono-sistema" />
                </div>

                <div>
                    <h3 class="font-black text-slate-900">
                        Disponibilidad
                    </h3>

                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Las categorías activas pueden utilizarse al registrar o editar productos.
                    </p>
                </div>
            </div>

            <label
                for="activo"
                class="flex cursor-pointer items-center gap-3 rounded-2xl bg-slate-50 px-5 py-4 transition hover:bg-slate-100"
            >
                <span class="text-sm font-bold text-slate-700">
                    Categoría activa
                </span>

                <input
                    type="checkbox"
                    id="activo"
                    name="activo"
                    value="1"
                    @checked(old('activo', $categoria->activo ?? true))
                    class="h-5 w-5 rounded border-slate-300 text-amber-500 shadow-sm focus:ring-amber-400"
                >
            </label>
        </div>

        @error('activo')
            <p class="mt-2 text-xs font-bold text-red-600">
                {{ $message }}
            </p>
        @enderror
    </section>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
        <a
            href="{{ route('categorias.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
        >
            <x-icon name="close" class="icono-sistema" /> Cancelar
        </a>

        <button
            type="submit"
            class="group inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-amber-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
        >
            <span><x-icon name="check" class="icono-sistema" /></span>
            {{ $textoBoton }}
            <span class="transition-transform group-hover:translate-x-1">
                →
            </span>
        </button>
    </div>
</div>