<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Registrar producto
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Captura los datos del nuevo producto.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white p-6 shadow-xl sm:rounded-lg">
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
    </div>
</x-app-layout>