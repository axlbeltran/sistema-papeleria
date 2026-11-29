<div class="space-y-6">

    {{-- INFORMACIÓN EMPRESARIAL --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-violet-50 via-indigo-50 to-white px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-xl">
                    <x-icon name="building" class="icono-sistema" />
                </div>

                <div>
                    <h2 class="font-black text-slate-900">
                        Información empresarial
                    </h2>

                    <p class="text-xs text-slate-500">
                        Datos principales y fiscales del proveedor.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
            <div>
                <label for="nombre_empresa" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                    Nombre de la empresa
                </label>

                <input
                    type="text"
                    id="nombre_empresa"
                    name="nombre_empresa"
                    value="{{ old('nombre_empresa', $proveedor->nombre_empresa ?? '') }}"
                    maxlength="150"
                    required
                    placeholder="Nombre o razón social"
                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-violet-400 focus:bg-white focus:ring-violet-400"
                >

                @error('nombre_empresa')
                    <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rfc" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                    RFC
                </label>

                <input
                    type="text"
                    id="rfc"
                    name="rfc"
                    value="{{ old('rfc', $proveedor->rfc ?? '') }}"
                    maxlength="13"
                    placeholder="RFC del proveedor"
                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm font-bold uppercase text-slate-700 shadow-sm transition focus:border-violet-400 focus:bg-white focus:ring-violet-400"
                >

                @error('rfc')
                    <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>


    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- CONTACTO COMERCIAL --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-white px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-lg">
                        <x-icon name="briefcase" class="icono-sistema" />
                    </div>

                    <div>
                        <h2 class="font-black text-slate-900">
                            Contacto comercial
                        </h2>

                        <p class="text-xs text-slate-500">
                            Persona responsable del proveedor.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <label for="nombre_contacto" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Nombre del contacto
                    </label>

                    <input
                        type="text"
                        id="nombre_contacto"
                        name="nombre_contacto"
                        value="{{ old('nombre_contacto', $proveedor->nombre_contacto ?? '') }}"
                        maxlength="150"
                        placeholder="Nombre del representante"
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-indigo-400 focus:bg-white focus:ring-indigo-400"
                    >

                    @error('nombre_contacto')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="telefono" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Teléfono
                    </label>

                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <x-icon name="phone" class="icono-sistema" />
                        </span>

                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            value="{{ old('telefono', $proveedor->telefono ?? '') }}"
                            maxlength="20"
                            placeholder="55 1234 5678"
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-indigo-400 focus:bg-white focus:ring-indigo-400"
                        >
                    </div>

                    @error('telefono')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="correo" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Correo electrónico
                    </label>

                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <x-icon name="mail" class="icono-sistema" />
                        </span>

                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            value="{{ old('correo', $proveedor->correo ?? '') }}"
                            maxlength="150"
                            placeholder="contacto@empresa.com"
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-indigo-400 focus:bg-white focus:ring-indigo-400"
                        >
                    </div>

                    @error('correo')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>


        {{-- UBICACIÓN --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-fuchsia-50 to-white px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-100 text-lg">
                        <x-icon name="location" class="icono-sistema" />
                    </div>

                    <div>
                        <h2 class="font-black text-slate-900">
                            Ubicación
                        </h2>

                        <p class="text-xs text-slate-500">
                            Domicilio registrado del proveedor.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="direccion" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Dirección
                    </label>

                    <input
                        type="text"
                        id="direccion"
                        name="direccion"
                        value="{{ old('direccion', $proveedor->direccion ?? '') }}"
                        maxlength="255"
                        placeholder="Calle, número, colonia..."
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-fuchsia-400 focus:bg-white focus:ring-fuchsia-400"
                    >

                    @error('direccion')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ciudad" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Ciudad / Municipio
                    </label>

                    <input
                        type="text"
                        id="ciudad"
                        name="ciudad"
                        value="{{ old('ciudad', $proveedor->ciudad ?? '') }}"
                        maxlength="100"
                        placeholder="Ej. Toluca"
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-fuchsia-400 focus:bg-white focus:ring-fuchsia-400"
                    >

                    @error('ciudad')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="estado" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Estado
                    </label>

                    <input
                        type="text"
                        id="estado"
                        name="estado"
                        value="{{ old('estado', $proveedor->estado ?? '') }}"
                        maxlength="100"
                        placeholder="Ej. Estado de México"
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-fuchsia-400 focus:bg-white focus:ring-fuchsia-400"
                    >

                    @error('estado')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="codigo_postal" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Código postal
                    </label>

                    <input
                        type="text"
                        id="codigo_postal"
                        name="codigo_postal"
                        value="{{ old('codigo_postal', $proveedor->codigo_postal ?? '') }}"
                        maxlength="5"
                        inputmode="numeric"
                        placeholder="00000"
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm font-bold text-slate-700 shadow-sm transition focus:border-fuchsia-400 focus:bg-white focus:ring-fuchsia-400"
                    >

                    @error('codigo_postal')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>
    </div>


    {{-- NOTAS Y ESTADO --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="mb-4 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100">
                    <x-icon name="document" class="icono-sistema" />
                </div>

                <div>
                    <h2 class="font-black text-slate-900">
                        Notas comerciales
                    </h2>

                    <p class="text-xs text-slate-500">
                        Observaciones, condiciones o información adicional.
                    </p>
                </div>
            </div>

            <textarea
                id="notas"
                name="notas"
                rows="5"
                maxlength="1000"
                placeholder="Condiciones de entrega, observaciones, horarios..."
                class="block w-full resize-none rounded-xl border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700 shadow-sm transition focus:border-amber-400 focus:bg-white focus:ring-amber-400"
            >{{ old('notas', $proveedor->notas ?? '') }}</textarea>

            @error('notas')
                <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
            @enderror
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                <x-icon name="check" class="icono-sistema" />
            </div>

            <h2 class="mt-4 font-black text-slate-900">
                Estado del proveedor
            </h2>

            <p class="mt-1 text-xs leading-5 text-slate-500">
                Los proveedores activos estarán disponibles al registrar compras.
            </p>

            <label
                for="activo"
                class="mt-5 flex cursor-pointer items-center justify-between rounded-2xl bg-slate-50 p-4 transition hover:bg-slate-100"
            >
                <span class="text-sm font-bold text-slate-700">
                    Proveedor activo
                </span>

                <input
                    type="checkbox"
                    id="activo"
                    name="activo"
                    value="1"
                    @checked(old('activo', $proveedor->activo ?? true))
                    class="h-5 w-5 rounded border-slate-300 text-violet-600 shadow-sm focus:ring-violet-500"
                >
            </label>

            @error('activo')
                <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
            @enderror
        </section>
    </div>


    {{-- ACCIONES --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
        <a
            href="{{ route('proveedores.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
        >
            <x-icon name="close" class="icono-sistema" /> Cancelar
        </a>

        <button
            type="submit"
            class="group inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-violet-500 to-indigo-600 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-violet-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
        >
            <span><x-icon name="check" class="icono-sistema" /></span>
            {{ $textoBoton }}
            <span class="transition-transform group-hover:translate-x-1">→</span>
        </button>
    </div>
</div>