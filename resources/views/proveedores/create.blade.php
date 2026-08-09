<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Registrar proveedor
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Captura los datos del nuevo proveedor.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white p-6 shadow-xl sm:rounded-lg">
                <form
                    action="{{ route('proveedores.store') }}"
                    method="POST"
                >
                    @csrf

                    @include('proveedores.formulario', [
                        'textoBoton' => 'Registrar proveedor',
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>