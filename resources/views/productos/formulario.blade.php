<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div>
        <label for="categoria_id" class="block text-sm font-medium text-gray-700">
            Categoría
        </label>

        <select
            id="categoria_id"
            name="categoria_id"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
            <option value="">Selecciona una categoría</option>

            @foreach ($categorias as $categoria)
                <option
                    value="{{ $categoria->id }}"
                    @selected(old('categoria_id', $producto->categoria_id ?? '') == $categoria->id)
                >
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>

        @error('categoria_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="codigo" class="block text-sm font-medium text-gray-700">
            Código
        </label>

        <input
            type="text"
            id="codigo"
            name="codigo"
            value="{{ old('codigo', $producto->codigo ?? '') }}"
            maxlength="50"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('codigo')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nombre" class="block text-sm font-medium text-gray-700">
            Nombre
        </label>

        <input
            type="text"
            id="nombre"
            name="nombre"
            value="{{ old('nombre', $producto->nombre ?? '') }}"
            maxlength="150"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('nombre')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="marca" class="block text-sm font-medium text-gray-700">
            Marca
        </label>

        <input
            type="text"
            id="marca"
            name="marca"
            value="{{ old('marca', $producto->marca ?? '') }}"
            maxlength="100"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('marca')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="precio_compra" class="block text-sm font-medium text-gray-700">
            Precio de compra
        </label>

        <input
            type="number"
            id="precio_compra"
            name="precio_compra"
            value="{{ old('precio_compra', $producto->precio_compra ?? '') }}"
            min="0"
            step="0.01"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('precio_compra')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="precio_venta" class="block text-sm font-medium text-gray-700">
            Precio de venta
        </label>

        <input
            type="number"
            id="precio_venta"
            name="precio_venta"
            value="{{ old('precio_venta', $producto->precio_venta ?? '') }}"
            min="0"
            step="0.01"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('precio_venta')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="existencias" class="block text-sm font-medium text-gray-700">
            Existencias
        </label>

        <input
            type="number"
            id="existencias"
            name="existencias"
            value="{{ old('existencias', $producto->existencias ?? 0) }}"
            min="0"
            step="1"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('existencias')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock_minimo" class="block text-sm font-medium text-gray-700">
            Stock mínimo
        </label>

        <input
            type="number"
            id="stock_minimo"
            name="stock_minimo"
            value="{{ old('stock_minimo', $producto->stock_minimo ?? 5) }}"
            min="0"
            step="1"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('stock_minimo')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="descripcion" class="block text-sm font-medium text-gray-700">
            Descripción
        </label>

        <textarea
            id="descripcion"
            name="descripcion"
            rows="4"
            maxlength="1000"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>

        @error('descripcion')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="imagen" class="block text-sm font-medium text-gray-700">
            Imagen del producto
        </label>

        <input
            type="file"
            id="imagen"
            name="imagen"
            accept=".jpg,.jpeg,.png,.webp"
            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700"
        >

        <p class="mt-1 text-xs text-gray-500">
            Formatos permitidos: JPG, JPEG, PNG y WEBP. Máximo 2 MB.
        </p>

        @error('imagen')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @isset($producto)
            @if ($producto->imagen)
                <div class="mt-4">
                    <p class="mb-2 text-sm text-gray-600">
                        Imagen actual
                    </p>

                    <img
                        src="{{ asset('storage/' . $producto->imagen) }}"
                        alt="{{ $producto->nombre }}"
                        class="h-32 w-32 rounded-md object-cover"
                    >
                </div>
            @endif
        @endisset
    </div>

    <div class="md:col-span-2">
        <div class="flex items-center">
            <input
                type="checkbox"
                id="activo"
                name="activo"
                value="1"
                @checked(old('activo', $producto->activo ?? true))
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            >

            <label for="activo" class="ml-2 text-sm text-gray-700">
                Producto activo
            </label>
        </div>
    </div>
</div>

<div class="mt-8 flex justify-end gap-3">
    <a
        href="{{ route('productos.index') }}"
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