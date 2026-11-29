<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-2xl shadow-lg shadow-amber-200">
                    <x-icon name="edit" class="icono-sistema" />
                </div>

                <div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-amber-700">
                        Edición
                    </span>

                    <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">
                        Editar categoría
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Actualiza la información de {{ $categoria->nombre }}.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('categorias.show', $categoria) }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50"
            >
                ← Volver a la categoría
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-5 sm:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                    <div class="flex gap-3">
                        <div><x-icon name="alert" class="icono-sistema" /></div>

                        <div>
                            <p class="text-sm font-black text-red-800">
                                Revisa la información
                            </p>

                            <ul class="mt-2 space-y-1 text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form
                action="{{ route('categorias.update', $categoria) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                @include('categorias.formulario', [
                    'textoBoton' => 'Guardar cambios',
                ])
            </form>
        </div>
    </div>
</x-app-layout>