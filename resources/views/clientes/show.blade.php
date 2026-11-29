<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-2xl shadow-lg shadow-cyan-200">
                    <x-icon name="user" class="icono-sistema" />
                </div>

                <div>
                    <span class="rounded-full bg-cyan-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-cyan-700">
                        Perfil de cliente
                    </span>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        {{ $cliente->nombre_completo }}
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Información y datos de contacto.
                    </p>
                </div>
            </div>

            <div class="flex gap-2">
                <a
                    href="{{ route('clientes.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50"
                >
                    ← Volver
                </a>

                <a
                    href="{{ route('clientes.edit', $cliente) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-5 py-2.5 text-sm font-black text-white shadow-lg shadow-cyan-200 transition hover:-translate-y-0.5 hover:shadow-xl"
                >
                    <x-icon name="edit" class="icono-sistema" /> Editar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-5 sm:px-8">

            {{-- PERFIL --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-cyan-500 to-blue-600 px-6 py-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl bg-white/20 text-4xl shadow-lg ring-1 ring-white/30">
                            <x-icon name="user" class="icono-sistema" />
                        </div>

                        <div class="flex-1">
                            <p class="text-xs font-black uppercase tracking-widest text-cyan-100">
                                Cliente
                            </p>

                            <h2 class="mt-1 text-3xl font-black text-white">
                                {{ $cliente->nombre_completo }}
                            </h2>

                            @if ($cliente->correo)
                                <p class="mt-1 text-sm font-medium text-cyan-50">
                                    {{ $cliente->correo }}
                                </p>
                            @endif
                        </div>

                        @if ($cliente->activo)
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-black text-white ring-1 ring-white/30">
                                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                                Cliente activo
                            </span>
                        @else
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/20 px-4 py-2 text-xs font-black text-white ring-1 ring-white/30">
                                <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                Cliente inactivo
                            </span>
                        @endif
                    </div>
                </div>
            </section>


            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- IDENTIFICACIÓN --}}
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100">
                            <x-icon name="identification" class="icono-sistema" />
                        </div>

                        <div>
                            <h3 class="font-black text-slate-900">
                                Identificación
                            </h3>

                            <p class="text-xs text-slate-500">
                                Información general del cliente.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Nombre completo
                            </p>

                            <p class="mt-1 font-black text-slate-800">
                                {{ $cliente->nombre_completo }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                RFC
                            </p>

                            <p class="mt-1 font-mono font-bold uppercase text-slate-800">
                                {{ $cliente->rfc ?: 'Sin RFC registrado' }}
                            </p>
                        </div>
                    </div>
                </section>


                {{-- CONTACTO --}}
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100">
                            <x-icon name="mobile" class="icono-sistema" />
                        </div>

                        <div>
                            <h3 class="font-black text-slate-900">
                                Contacto
                            </h3>

                            <p class="text-xs text-slate-500">
                                Medios de comunicación registrados.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center gap-4 rounded-2xl bg-blue-50 p-4">
                            <div class="text-xl"><x-icon name="phone" class="icono-sistema" /></div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-wider text-blue-400">
                                    Teléfono
                                </p>

                                <p class="mt-1 font-bold text-blue-900">
                                    {{ $cliente->telefono ?: 'Sin teléfono registrado' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 rounded-2xl bg-cyan-50 p-4">
                            <div class="text-xl"><x-icon name="mail" class="icono-sistema" /></div>

                            <div class="min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-wider text-cyan-500">
                                    Correo electrónico
                                </p>

                                <p class="mt-1 break-all font-bold text-cyan-900">
                                    {{ $cliente->correo ?: 'Sin correo registrado' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>


            {{-- UBICACIÓN --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100">
                        <x-icon name="location" class="icono-sistema" />
                    </div>

                    <div>
                        <h3 class="font-black text-slate-900">
                            Ubicación
                        </h3>

                        <p class="text-xs text-slate-500">
                            Dirección registrada del cliente.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-2xl bg-violet-50 p-5 md:col-span-3">
                        <p class="text-[10px] font-black uppercase tracking-wider text-violet-400">
                            Dirección
                        </p>

                        <p class="mt-2 font-bold text-violet-900">
                            {{ $cliente->direccion ?: 'Sin dirección registrada' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Ciudad / Municipio
                        </p>

                        <p class="mt-2 font-bold text-slate-800">
                            {{ $cliente->ciudad ?: 'Sin ciudad' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Estado
                        </p>

                        <p class="mt-2 font-bold text-slate-800">
                            {{ $cliente->estado ?: 'Sin estado' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Código postal
                        </p>

                        <p class="mt-2 font-mono font-black text-slate-800">
                            {{ $cliente->codigo_postal ?: 'Sin código postal' }}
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
                            Notas
                        </p>

                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                            {{ $cliente->notas ?: 'No hay notas adicionales registradas para este cliente.' }}
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>