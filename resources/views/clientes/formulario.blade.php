<div class="space-y-6">

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- DATOS PERSONALES --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-cyan-50 to-white px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-lg">
                        <x-icon name="user" class="icono-sistema" />
                    </div>

                    <div>
                        <h2 class="font-black text-slate-900">
                            Información personal
                        </h2>

                        <p class="text-xs text-slate-500">
                            Datos principales del cliente.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <label for="nombre" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Nombre
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre', $cliente->nombre ?? '') }}"
                        maxlength="100"
                        required
                        placeholder="Nombre del cliente"
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-cyan-400 focus:bg-white focus:ring-cyan-400"
                    >

                    @error('nombre')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="apellidos" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                        Apellidos
                    </label>

                    <input
                        type="text"
                        id="apellidos"
                        name="apellidos"
                        value="{{ old('apellidos', $cliente->apellidos ?? '') }}"
                        maxlength="150"
                        placeholder="Apellidos del cliente"
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-cyan-400 focus:bg-white focus:ring-cyan-400"
                    >

                    @error('apellidos')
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
                        value="{{ old('rfc', $cliente->rfc ?? '') }}"
                        maxlength="13"
                        placeholder="RFC del cliente"
                        class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm font-bold uppercase text-slate-700 shadow-sm transition focus:border-cyan-400 focus:bg-white focus:ring-cyan-400"
                    >

                    @error('rfc')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>


        {{-- CONTACTO --}}
        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-gradient-to-r from-blue-50 to-white px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-lg">
                        <x-icon name="mobile" class="icono-sistema" />
                    </div>

                    <div>
                        <h2 class="font-black text-slate-900">
                            Información de contacto
                        </h2>

                        <p class="text-xs text-slate-500">
                            Medios para contactar al cliente.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 p-6">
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
                            value="{{ old('telefono', $cliente->telefono ?? '') }}"
                            maxlength="20"
                            placeholder="55 1234 5678"
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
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
                            value="{{ old('correo', $cliente->correo ?? '') }}"
                            maxlength="150"
                            placeholder="cliente@gmail.com"
                            class="block w-full rounded-xl border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-blue-400 focus:bg-white focus:ring-blue-400"
                        >
                    </div>

                    @error('correo')
                        <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-2xl border border-blue-100 bg-blue-50 p-4">
                    <div class="flex gap-3">
                        <span><x-icon name="lightbulb" class="icono-sistema" /></span>

                        <p class="text-xs leading-5 text-blue-700">
                            El correo y teléfono facilitan la identificación del cliente durante una venta.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>


    {{-- DIRECCIÓN --}}
    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-gradient-to-r from-violet-50 to-white px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-lg">
                    <x-icon name="location" class="icono-sistema" />
                </div>

                <div>
                    <h2 class="font-black text-slate-900">
                        Dirección
                    </h2>

                    <p class="text-xs text-slate-500">
                        Información de ubicación del cliente.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

            <div class="md:col-span-2">
                <label for="direccion" class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">
                    Calle y dirección
                </label>

                <input
                    type="text"
                    id="direccion"
                    name="direccion"
                    value="{{ old('direccion', $cliente->direccion ?? '') }}"
                    maxlength="255"
                    placeholder="Calle, número, colonia..."
                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-violet-400 focus:bg-white focus:ring-violet-400"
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
                    value="{{ old('ciudad', $cliente->ciudad ?? '') }}"
                    maxlength="100"
                    placeholder="Ej. Ecatepec"
                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-violet-400 focus:bg-white focus:ring-violet-400"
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
                    value="{{ old('estado', $cliente->estado ?? '') }}"
                    maxlength="100"
                    placeholder="Ej. Estado de México"
                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition focus:border-violet-400 focus:bg-white focus:ring-violet-400"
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
                    value="{{ old('codigo_postal', $cliente->codigo_postal ?? '') }}"
                    maxlength="5"
                    inputmode="numeric"
                    placeholder="00000"
                    class="block w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 font-mono text-sm font-bold text-slate-700 shadow-sm transition focus:border-violet-400 focus:bg-white focus:ring-violet-400"
                >

                @error('codigo_postal')
                    <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>


    {{-- NOTAS Y ESTADO --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <div class="mb-4 flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100">
                    <x-icon name="document" class="icono-sistema" />
                </div>

                <div>
                    <h2 class="font-black text-slate-900">
                        Notas
                    </h2>

                    <p class="text-xs text-slate-500">
                        Información adicional opcional.
                    </p>
                </div>
            </div>

            <textarea
                id="notas"
                name="notas"
                rows="5"
                maxlength="1000"
                placeholder="Observaciones sobre el cliente..."
                class="block w-full resize-none rounded-xl border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-700 shadow-sm transition focus:border-amber-400 focus:bg-white focus:ring-amber-400"
            >{{ old('notas', $cliente->notas ?? '') }}</textarea>

            @error('notas')
                <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
            @enderror
        </section>


        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl">
                <x-icon name="check" class="icono-sistema" />
            </div>

            <h2 class="mt-4 font-black text-slate-900">
                Estado del cliente
            </h2>

            <p class="mt-1 text-xs leading-5 text-slate-500">
                Define si el cliente se encuentra disponible para operaciones del sistema.
            </p>

            <label
                for="activo"
                class="mt-5 flex cursor-pointer items-center justify-between rounded-2xl bg-slate-50 p-4 transition hover:bg-slate-100"
            >
                <span class="text-sm font-bold text-slate-700">
                    Cliente activo
                </span>

                <input
                    type="checkbox"
                    id="activo"
                    name="activo"
                    value="1"
                    @checked(old('activo', $cliente->activo ?? true))
                    class="h-5 w-5 rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500"
                >
            </label>

            @error('activo')
                <p class="mt-2 text-xs font-bold text-red-600">{{ $message }}</p>
            @enderror
        </section>
    </div>


    {{-- BOTONES --}}
    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
        <a
            href="{{ route('clientes.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50"
        >
            <x-icon name="close" class="icono-sistema" /> Cancelar
        </a>

        <button
            type="submit"
            class="group inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-cyan-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
        >
            <span><x-icon name="check" class="icono-sistema" /></span>
            {{ $textoBoton }}
            <span class="transition-transform group-hover:translate-x-1">→</span>
        </button>
    </div>
</div>