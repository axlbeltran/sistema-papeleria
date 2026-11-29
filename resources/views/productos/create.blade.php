<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-2xl shadow-lg shadow-blue-200">
                    <x-icon name="package" class="icono-sistema" />
                </div>

                <div>
                    <div class="mb-1">
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-blue-700">
                            Catálogo
                        </span>
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-slate-950">
                        Registrar producto
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Agrega un nuevo artículo al catálogo e inventario.
                    </p>
                </div>
            </div>

            <a
                href="{{ route('productos.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-50 hover:shadow-md"
            >
                ← Volver a productos
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                    <div class="flex gap-3">
                        <div class="text-xl"><x-icon name="alert" class="icono-sistema" /></div>

                        <div>
                            <p class="text-sm font-black text-red-800">
                                Revisa la información del producto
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
                action="{{ route('productos.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                @include('productos.formulario', [
                    'textoBoton' => 'Registrar producto',
                ])
            </form>
        </div>
    </div>
</x-app-layout>