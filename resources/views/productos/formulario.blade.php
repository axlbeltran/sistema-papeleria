<div
    x-data="{
        imagenPrevia: null,

        cargarImagen(evento) {
            const archivo = evento.target.files[0];

            if (!archivo) {
                this.imagenPrevia = null;
                return;
            }

            this.imagenPrevia = URL.createObjectURL(archivo);
        }
    }"
    class="space-y-6"
>
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- COLUMNA PRINCIPAL --}}
        <div class="space-y-6 xl:col-span-2">

            {{-- INFORMACIÓN BÁSICA --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-blue-50 to-white px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-lg">
                            <x-icon name="document" class="icono-sistema" />
                        </div>

                        <div>
                            <h2 class="font-black text-slate-900">
                                Información general
                            </h2>

                            <p class="text-xs text-slate-500">
                                Datos principales para identificar el producto.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                    {{-- Categoría --}}
                    <div>
                        <label
                            for="categoria_id"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                        >
                            Categoría
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <x-icon name="category" class="icono-sistema" />
                            </div>

                            <select
                                id="categoria_id"
                                name="categoria_id"
                                required
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                            >
                                <option value="">
                                    Selecciona una categoría
                                </option>

                                @foreach ($categorias as $categoria)
                                    <option
                                        value="{{ $categoria->id }}"
                                        @selected(old('categoria_id', $producto->categoria_id ?? '') == $categoria->id)
                                    >
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @error('categoria_id')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Código --}}
                    <div>
                        <label
                            for="codigo"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                        >
                            Código
                        </label>

                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 font-mono text-xs font-black text-slate-400">
                                <x-icon name="barcode" />
                            </span>

                            <input
                                type="text"
                                id="codigo"
                                name="codigo"
                                value="{{ old('codigo', $producto->codigo ?? '') }}"
                                maxlength="50"
                                required
                                placeholder="Escanea o escribe el código"
                                autocomplete="off"
                                x-on:keydown.enter.prevent="$el.form.querySelector('[name=nombre]')?.focus()"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-10 pr-4 font-mono text-sm font-bold text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                            >
                        </div>

                        <button type="button" class="mt-2 rounded-xl border border-blue-400 px-3 py-2 text-sm font-bold text-blue-600 dark:text-blue-300" onclick="generarCodigoPapeleria()">Generar código interno</button>
                        <script>
                        function generarCodigoPapeleria() {
                            const campo = document.getElementById('codigo');
                            if (campo.value.trim() && !confirm('¿Reemplazar el código actual? Las etiquetas anteriores dejarán de identificar este producto.')) return;
                            const bytes = crypto.getRandomValues(new Uint8Array(6));
                            campo.value = 'PAP-' + Array.from(bytes, b => b.toString(16).padStart(2, '0')).join('').toUpperCase();
                            campo.dispatchEvent(new Event('input', {bubbles: true}));
                            campo.form.querySelector('[name=nombre]')?.focus();
                        }
                        </script>

                        @error('codigo')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Nombre --}}
                    <div class="md:col-span-2">
                        <label
                            for="nombre"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                        >
                            Nombre del producto
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre', $producto->nombre ?? '') }}"
                            maxlength="150"
                            required
                            placeholder="Nombre comercial del artículo"
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                        >

                        @error('nombre')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Marca --}}
                    <div class="md:col-span-2">
                        <label
                            for="marca"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                        >
                            Marca
                        </label>

                        <input
                            type="text"
                            id="marca"
                            name="marca"
                            value="{{ old('marca', $producto->marca ?? '') }}"
                            maxlength="100"
                            placeholder="Ej. BIC, Scribe, Maped..."
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                        >

                        @error('marca')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </section>


            {{-- PRECIOS --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-emerald-50 to-white px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                            <x-icon name="dollar" class="icono-sistema" />
                        </div>

                        <div>
                            <h2 class="font-black text-slate-900">
                                Precios
                            </h2>

                            <p class="text-xs text-slate-500">
                                Define el costo y precio final de venta.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

                    <div>
                        <label
                            for="precio_compra"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                        >
                            Precio de compra
                        </label>

                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 font-black text-slate-400">
                                $
                            </span>

                            <input
                                type="number"
                                id="precio_compra"
                                name="precio_compra"
                                value="{{ old('precio_compra', $producto->precio_compra ?? '') }}"
                                min="0"
                                step="0.01"
                                required
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-8 pr-4 text-right text-lg font-black text-slate-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
                            >
                        </div>

                        @error('precio_compra')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label
                            for="precio_venta"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-emerald-600"
                        >
                            Precio de venta
                        </label>

                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 font-black text-emerald-500">
                                $
                            </span>

                            <input
                                type="number"
                                id="precio_venta"
                                name="precio_venta"
                                value="{{ old('precio_venta', $producto->precio_venta ?? '') }}"
                                min="0"
                                step="0.01"
                                required
                                class="block w-full rounded-xl border-emerald-200 bg-emerald-50 py-3 pl-8 pr-4 text-right text-lg font-black text-emerald-700 shadow-sm transition focus:border-emerald-400 focus:bg-white focus:ring-emerald-400"
                            >
                        </div>

                        @error('precio_venta')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </section>


            {{-- INVENTARIO --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-gradient-to-r from-amber-50 to-white px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-lg">
                            <x-icon name="chart" class="icono-sistema" />
                        </div>

                        <div>
                            <h2 class="font-black text-slate-900">
                                Control de inventario
                            </h2>

                            <p class="text-xs text-slate-500">
                                Define existencias actuales y nivel mínimo.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">
                    <div>
                        <label
                            for="existencias"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                        >
                            Existencias
                        </label>

                        <input
                            type="number"
                            id="existencias"
                            name="existencias"
                            value="{{ old('existencias', $producto->existencias ?? 0) }}"
                            min="0"
                            step="1"
                            required
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-center text-xl font-black text-blue-600 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                        >

                        @error('existencias')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label
                            for="stock_minimo"
                            class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500"
                        >
                            Stock mínimo
                        </label>

                        <input
                            type="number"
                            id="stock_minimo"
                            name="stock_minimo"
                            value="{{ old('stock_minimo', $producto->stock_minimo ?? 5) }}"
                            min="0"
                            step="1"
                            required
                            class="block w-full rounded-xl border-amber-200 bg-amber-50 px-4 py-3 text-center text-xl font-black text-amber-700 shadow-sm transition focus:border-amber-400 focus:bg-white focus:ring-amber-400"
                        >

                        @error('stock_minimo')
                            <p class="mt-2 text-xs font-bold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </section>


            {{-- DESCRIPCIÓN --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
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
                    maxlength="1000"
                    placeholder="Describe las características principales del producto..."
                    class="block w-full resize-none rounded-xl border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                >{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>

                @error('descripcion')
                    <p class="mt-2 text-xs font-bold text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </section>
        </div>


        {{-- COLUMNA DERECHA --}}
        <div class="space-y-6">

            {{-- IMAGEN --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-black text-slate-900">
                        Imagen del producto
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Vista previa antes de guardar.
                    </p>
                </div>

                <div class="p-5">
                    <div class="relative overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50">

                        <template x-if="imagenPrevia">
                            <img
                                :src="imagenPrevia"
                                alt="Vista previa"
                                class="h-64 w-full object-contain p-3"
                            >
                        </template>

                        <template x-if="!imagenPrevia">
                            <div>
                                @isset($producto)
                                    @if ($producto->imagen)
                                        <img
                                            src="{{ asset($producto->imagen) }}"
                                            alt="{{ $producto->nombre }}"
                                            class="h-64 w-full object-contain p-3"
                                        >
                                    @else
                                        <div class="flex h-64 flex-col items-center justify-center p-6 text-center">
                                            <div class="text-5xl"><x-icon name="image" class="icono-sistema" /></div>
                                            <p class="mt-3 text-sm font-black text-slate-700">
                                                Sin imagen
                                            </p>
                                        </div>
                                    @endif
                                @else
                                    <div class="flex h-64 flex-col items-center justify-center p-6 text-center">
                                        <div class="text-5xl"><x-icon name="image" class="icono-sistema" /></div>

                                        <p class="mt-3 text-sm font-black text-slate-700">
                                            Selecciona una imagen
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            La vista previa aparecerá aquí.
                                        </p>
                                    </div>
                                @endisset
                            </div>
                        </template>
                    </div>

                    <label
                        for="imagen"
                        class="mt-4 flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-blue-50 px-4 py-3 text-sm font-black text-blue-700 transition hover:bg-blue-100"
                    >
                        <x-icon name="camera" class="icono-sistema" /> Seleccionar imagen
                    </label>

                    <input
                        type="file"
                        id="imagen"
                        name="imagen"
                        accept=".jpg,.jpeg,.png,.webp"
                        x-on:change="cargarImagen($event)"
                        class="hidden"
                    >

                    <p class="mt-3 text-center text-[11px] leading-5 text-slate-400">
                        JPG, JPEG, PNG o WEBP.<br>
                        Máximo 2 MB.
                    </p>

                    @error('imagen')
                        <p class="mt-2 text-center text-xs font-bold text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </section>


            {{-- ESTADO --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                        <x-icon name="check" class="icono-sistema" />
                    </div>

                    <div class="flex-1">
                        <p class="font-black text-slate-900">
                            Disponibilidad
                        </p>

                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Los productos activos pueden utilizarse en nuevas compras y ventas.
                        </p>

                        <label
                            for="activo"
                            class="mt-4 flex cursor-pointer items-center justify-between rounded-xl bg-slate-50 p-4 transition hover:bg-slate-100"
                        >
                            <span class="text-sm font-bold text-slate-700">
                                Producto activo
                            </span>

                            <input
                                type="checkbox"
                                id="activo"
                                name="activo"
                                value="1"
                                @checked(old('activo', $producto->activo ?? true))
                                class="h-5 w-5 rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500"
                            >
                        </label>
                    </div>
                </div>

                @error('activo')
                    <p class="mt-2 text-xs font-bold text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </section>


            {{-- AYUDA --}}
            <section class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                <div class="flex gap-3">
                    <div class="text-xl">
                        <x-icon name="lightbulb" class="icono-sistema" />
                    </div>

                    <div>
                        <p class="text-sm font-black text-blue-800">
                            Control automático
                        </p>

                        <p class="mt-1 text-xs leading-5 text-blue-600">
                            El inventario también se actualiza automáticamente cuando registras compras y ventas.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>


    {{-- ACCIONES --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">

        <a
            href="{{ route('productos.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
        >
            <x-icon name="close" class="icono-sistema" /> Cancelar
        </a>

        <button
            type="submit"
            class="group inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-blue-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
        >
            <span><x-icon name="check" class="icono-sistema" /></span>

            {{ $textoBoton }}

            <span class="transition-transform group-hover:translate-x-1">
                →
            </span>
        </button>
    </div>
</div>