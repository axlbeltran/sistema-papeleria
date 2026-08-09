<div class="space-y-6">
    <div>
        <label for="nombre" class="block text-sm font-medium text-gray-700">
            Nombre
        </label>

        <input
            type="text"
            id="nombre"
            name="nombre"
            value="{{ old('nombre', $categoria->nombre ?? '') }}"
            maxlength="100"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('nombre')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="descripcion" class="block text-sm font-medium text-gray-700">
            Descripción
        </label>

        <textarea
            id="descripcion"
            name="descripcion"
            rows="4"
            maxlength="255"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

        @error('descripcion')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center">
        <input
            type="checkbox"
            id="activo"
            name="activo"
            value="1"
            @checked(old('activo', $categoria->activo ?? true))
            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
        >

        <label for="activo" class="ml-2 text-sm text-gray-700">
            Categoría activa
        </label>
    </div>

    <div class="flex justify-end gap-3">
        <a
            href="{{ route('categorias.index') }}"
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
</div>