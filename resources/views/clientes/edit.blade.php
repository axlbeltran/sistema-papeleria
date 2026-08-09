<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Editar cliente
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Actualiza la información del cliente.
            </p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <form
                    action="{{ route('clientes.update', $cliente) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    @include('clientes.formulario', [
                        'textoBoton' => 'Guardar cambios',
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>