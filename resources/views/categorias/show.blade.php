<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Detalle de categoría
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white p-6 shadow-xl sm:rounded-lg">
                <dl class="space-y-5">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">
                            Nombre
                        </dt>

                        <dd class="mt-1 text-lg text-gray-900">
                            {{ $categoria->nombre }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">
                            Descripción
                        </dt>

                        <dd class="mt-1 text-gray-900">
                            {{ $categoria->descripcion ?: 'Sin descripción' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">
                            Estado
                        </dt>

                        <dd class="mt-1">
                            {{ $categoria->activo ? 'Activa' : 'Inactiva' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-8 flex justify-end gap-3">
                    <a
                        href="{{ route('categorias.index') }}"
                        class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Regresar
                    </a>

                    <a
                        href="{{ route('categorias.edit', $categoria) }}"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>