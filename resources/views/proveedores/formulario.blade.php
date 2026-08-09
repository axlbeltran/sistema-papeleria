<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div>
        <label for="nombre_empresa" class="block text-sm font-medium text-gray-700">
            Nombre de la empresa
        </label>

        <input
            type="text"
            id="nombre_empresa"
            name="nombre_empresa"
            value="{{ old('nombre_empresa', $proveedor->nombre_empresa ?? '') }}"
            maxlength="150"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('nombre_empresa')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nombre_contacto" class="block text-sm font-medium text-gray-700">
            Nombre del contacto
        </label>

        <input
            type="text"
            id="nombre_contacto"
            name="nombre_contacto"
            value="{{ old('nombre_contacto', $proveedor->nombre_contacto ?? '') }}"
            maxlength="150"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('nombre_contacto')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="rfc" class="block text-sm font-medium text-gray-700">
            RFC
        </label>

        <input
            type="text"
            id="rfc"
            name="rfc"
            value="{{ old('rfc', $proveedor->rfc ?? '') }}"
            maxlength="13"
            class="mt-1 block w-full uppercase rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('rfc')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="telefono" class="block text-sm font-medium text-gray-700">
            Teléfono
        </label>

        <input
            type="text"
            id="telefono"
            name="telefono"
            value="{{ old('telefono', $proveedor->telefono ?? '') }}"
            maxlength="20"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('telefono')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="correo" class="block text-sm font-medium text-gray-700">
            Correo electrónico
        </label>

        <input
            type="email"
            id="correo"
            name="correo"
            value="{{ old('correo', $proveedor->correo ?? '') }}"
            maxlength="150"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('correo')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="codigo_postal" class="block text-sm font-medium text-gray-700">
            Código postal
        </label>

        <input
            type="text"
            id="codigo_postal"
            name="codigo_postal"
            value="{{ old('codigo_postal', $proveedor->codigo_postal ?? '') }}"
            maxlength="5"
            inputmode="numeric"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('codigo_postal')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="direccion" class="block text-sm font-medium text-gray-700">
            Dirección
        </label>

        <input
            type="text"
            id="direccion"
            name="direccion"
            value="{{ old('direccion', $proveedor->direccion ?? '') }}"
            maxlength="255"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('direccion')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="ciudad" class="block text-sm font-medium text-gray-700">
            Ciudad
        </label>

        <input
            type="text"
            id="ciudad"
            name="ciudad"
            value="{{ old('ciudad', $proveedor->ciudad ?? '') }}"
            maxlength="100"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('ciudad')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="estado" class="block text-sm font-medium text-gray-700">
            Estado
        </label>

        <input
            type="text"
            id="estado"
            name="estado"
            value="{{ old('estado', $proveedor->estado ?? '') }}"
            maxlength="100"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('estado')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="notas" class="block text-sm font-medium text-gray-700">
            Notas
        </label>

        <textarea
            id="notas"
            name="notas"
            rows="4"
            maxlength="1000"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('notas', $proveedor->notas ?? '') }}</textarea>

        @error('notas')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <div class="flex items-center">
            <input
                type="checkbox"
                id="activo"
                name="activo"
                value="1"
                @checked(old('activo', $proveedor->activo ?? true))
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            >

            <label for="activo" class="ml-2 text-sm text-gray-700">
                Proveedor activo
            </label>
        </div>
    </div>
</div>

<div class="mt-8 flex justify-end gap-3">
    <a
        href="{{ route('proveedores.index') }}"
        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
    >
        Cancelar
    </a>

    <button
        type="submit"
        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
    >
        {{ $textoBoton }}
    </button>
</div>