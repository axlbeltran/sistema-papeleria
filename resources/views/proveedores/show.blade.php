<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 text-2xl shadow-lg shadow-violet-200">
                    <x-icon name="building" class="icono-sistema" />
                </div>

                <div>
                    <span class="rounded-full bg-violet-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-violet-700">
                        Ficha de proveedor
                    </span>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        {{ $proveedor->nombre_empresa }}
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Información comercial y datos de contacto.
                    </p>
                </div>
            </div>

            <div class="flex gap-2">
                <a
                    href="{{ route('proveedores.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50"
                >
                    ← Volver
                </a>

                <a
                    href="{{ route('proveedores.edit', $proveedor) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-500 to-indigo-600 px-5 py-2.5 text-sm font-black text-white shadow-lg shadow-violet-200 transition hover:-translate-y-0.5 hover:shadow-xl"
                >
                    <x-icon name="edit" class="icono-sistema" /> Editar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-5 sm:px-8">

            {{-- ENCABEZADO EMPRESARIAL --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-violet-600 via-indigo-600 to-blue-600 px-6 py-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl bg-white/20 text-4xl shadow-lg ring-1 ring-white/30">
                            <x-icon name="building" class="icono-sistema" />
                        </div>

                        <div class="flex-1">
                            <p class="text-xs font-black uppercase tracking-widest text-violet-100">
                                Proveedor comercial
                            </p>

                            <h2 class="mt-1 text-3xl font-black text-white">
                                {{ $proveedor->nombre_empresa }}
                            </h2>

                            <p class="mt-1 text-sm font-medium text-indigo-100">
                                {{ $proveedor->nombre_contacto ?: 'Sin contacto asignado' }}
                            </p>
                        </div>

                        @if ($proveedor->activo)
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-black text-white ring-1 ring-white/30">
                                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                                Proveedor activo
                            </span>
                        @else
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-black text-white ring-1 ring-white/30">
                                <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                Proveedor inactivo
                            </span>
                        @endif
                    </div>
                </div>
            </section>


            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- DATOS EMPRESARIALES --}}
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100">
                            <x-icon name="identification" class="icono-sistema" />
                        </div>

                        <div>
                            <h3 class="font-black text-slate-900">
                                Datos empresariales
                            </h3>

                            <p class="text-xs text-slate-500">
                                Identificación del proveedor.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl bg-violet-50 p-4">
                            <p class="text-[10px] font-black uppercase tracking-wider text-violet-400">
                                Empresa
                            </p>

                            <p class="mt-1 font-black text-violet-950">
                                {{ $proveedor->nombre_empresa }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                RFC
                            </p>

                            <p class="mt-1 font-mono font-bold uppercase text-slate-800">
                                {{ $proveedor->rfc ?: 'Sin RFC registrado' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Contacto comercial
                            </p>

                            <p class="mt-1 font-bold text-slate-800">
                                {{ $proveedor->nombre_contacto ?: 'Sin contacto registrado' }}
                            </p>
                        </div>
                    </div>
                </section>


                {{-- CONTACTO --}}
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100">
                            <x-icon name="phone" class="icono-sistema" />
                        </div>

                        <div>
                            <h3 class="font-black text-slate-900">
                                Contacto
                            </h3>

                            <p class="text-xs text-slate-500">
                                Canales de comunicación.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center gap-4 rounded-2xl bg-indigo-50 p-4">
                            <div class="text-xl"><x-icon name="phone" class="icono-sistema" /></div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-wider text-indigo-400">
                                    Teléfono
                                </p>

                                <p class="mt-1 font-bold text-indigo-950">
                                    {{ $proveedor->telefono ?: 'Sin teléfono registrado' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-2xl bg-blue-50 p-4">
                            <div class="text-xl"><x-icon name="mail" class="icono-sistema" /></div>

                            <div class="min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-wider text-blue-400">
                                    Correo electrónico
                                </p>

                                <p class="mt-1 break-all font-bold text-blue-950">
                                    {{ $proveedor->correo ?: 'Sin correo registrado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>


            {{-- UBICACIÓN --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-fuchsia-100">
                        <x-icon name="location" class="icono-sistema" />
                    </div>

                    <div>
                        <h3 class="font-black text-slate-900">
                            Ubicación
                        </h3>

                        <p class="text-xs text-slate-500">
                            Domicilio registrado del proveedor.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-2xl bg-fuchsia-50 p-5 md:col-span-3">
                        <p class="text-[10px] font-black uppercase tracking-wider text-fuchsia-400">
                            Dirección
                        </p>

                        <p class="mt-2 font-bold text-fuchsia-950">
                            {{ $proveedor->direccion ?: 'Sin dirección registrada' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Ciudad / Municipio
                        </p>

                        <p class="mt-2 font-bold text-slate-800">
                            {{ $proveedor->ciudad ?: 'Sin ciudad' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Estado
                        </p>

                        <p class="mt-2 font-bold text-slate-800">
                            {{ $proveedor->estado ?: 'Sin estado' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Código postal
                        </p>

                        <p class="mt-2 font-mono font-black text-slate-800">
                            {{ $proveedor->codigo_postal ?: 'Sin código postal' }}
                        </p>
                    </div>
                </div>
            </section>


            {{-- NOTAS --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100">
                        <x-icon name="document" class="icono-sistema" />
                    </div>

                    <div class="flex-1">
                        <p class="font-black text-slate-900">
                            Notas comerciales
                        </p>

                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                            {{ $proveedor->notas ?: 'No hay notas adicionales registradas para este proveedor.' }}
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>