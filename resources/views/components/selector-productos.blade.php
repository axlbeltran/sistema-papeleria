@props([
    'productos',
    'nombreCampo' => 'productos',
    'textoPrecio' => 'Precio unitario',
    'textoVacio' => 'Todavía no has agregado productos.',
    'tipoPrecio' => 'compra',
    'validarExistencias' => false,
])

@php
    $catalogoProductos = $productos->map(fn ($producto) => [
        'id' => $producto->id,
        'codigo' => $producto->codigo,
        'nombre' => $producto->nombre,
        'precio_compra' => (float) $producto->precio_compra,
        'precio_venta' => (float) $producto->precio_venta,
        'existencias' => (int) $producto->existencias,
    ])->values();

    $productosAnteriores = collect(old($nombreCampo, []))
        ->map(fn ($producto) => [
            'producto_id' => (int) ($producto['producto_id'] ?? 0),
            'cantidad' => (int) ($producto['cantidad'] ?? 1),
            'precio_unitario' => (float) ($producto['precio_unitario'] ?? 0),
        ])
        ->values();
@endphp

<div
    id="selector-productos"
    data-productos='@json($catalogoProductos)'
    data-productos-anteriores='@json($productosAnteriores)'
    data-nombre-campo="{{ $nombreCampo }}"
    data-tipo-precio="{{ $tipoPrecio }}"
    data-validar-existencias="{{ $validarExistencias ? '1' : '0' }}"
    class="space-y-6"
>
    <section class="rounded-xl border border-gray-200 bg-gray-50 p-5">
        <h3 class="text-lg font-semibold text-gray-900">
            Agregar producto
        </h3>

        <div class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <label
                    for="producto_seleccionado"
                    class="block text-sm font-medium text-gray-700"
                >
                    Producto
                </label>

                <select
                    id="producto_seleccionado"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">Selecciona un producto</option>

                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}">
                            {{ $producto->codigo }} — {{ $producto->nombre }}

                            @if ($validarExistencias)
                                — Stock: {{ $producto->existencias }}
                            @endif
                        </option>
                    @endforeach
                </select>

                <p
                    id="texto_existencias_producto"
                    class="mt-2 hidden text-sm text-gray-500"
                ></p>
            </div>

            <div class="lg:col-span-2">
                <label
                    for="cantidad_producto"
                    class="block text-sm font-medium text-gray-700"
                >
                    Cantidad
                </label>

                <input
                    type="number"
                    id="cantidad_producto"
                    min="1"
                    step="1"
                    value="1"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <div class="lg:col-span-3">
                <label
                    for="precio_producto"
                    class="block text-sm font-medium text-gray-700"
                >
                    {{ $textoPrecio }}
                </label>

                <input
                    type="number"
                    id="precio_producto"
                    min="0"
                    step="0.01"
                    value=""
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <div class="flex items-end lg:col-span-2">
                <button
                    type="button"
                    id="boton_agregar_producto"
                    class="w-full rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Agregar
                </button>
            </div>
        </div>

        <p
            id="error_selector_productos"
            class="mt-3 hidden text-sm font-medium text-red-600"
        ></p>
    </section>

    @error($nombreCampo)
        <div class="rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">
            {{ $message }}
        </div>
    @enderror

    @error($nombreCampo . '.*.producto_id')
        <div class="rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">
            {{ $message }}
        </div>
    @enderror

    @error($nombreCampo . '.*.cantidad')
        <div class="rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">
            {{ $message }}
        </div>
    @enderror

    @error($nombreCampo . '.*.precio_unitario')
        <div class="rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">
            {{ $message }}
        </div>
    @enderror

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="border-b border-gray-200 px-5 py-4">
            <h3 class="font-semibold text-gray-900">
                Productos agregados
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Producto
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Cantidad
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Precio
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Subtotal
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Acción
                        </th>
                    </tr>
                </thead>

                <tbody
                    id="cuerpo_productos"
                    class="divide-y divide-gray-200 bg-white"
                ></tbody>
            </table>
        </div>

        <div
            id="mensaje_productos_vacios"
            class="px-6 py-10 text-center text-gray-500"
        >
            {{ $textoVacio }}
        </div>
    </section>

    <div id="campos_productos"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const contenedor = document.getElementById('selector-productos');

        if (!contenedor) {
            return;
        }

        const catalogo = JSON.parse(contenedor.dataset.productos || '[]');
        const productosAnteriores = JSON.parse(
            contenedor.dataset.productosAnteriores || '[]'
        );

        const nombreCampo = contenedor.dataset.nombreCampo;
        const tipoPrecio = contenedor.dataset.tipoPrecio;
        const validarExistencias =
            contenedor.dataset.validarExistencias === '1';

        const selector = document.getElementById('producto_seleccionado');
        const campoCantidad = document.getElementById('cantidad_producto');
        const campoPrecio = document.getElementById('precio_producto');
        const botonAgregar = document.getElementById('boton_agregar_producto');
        const cuerpo = document.getElementById('cuerpo_productos');
        const camposOcultos = document.getElementById('campos_productos');
        const mensajeVacio = document.getElementById('mensaje_productos_vacios');
        const mensajeError = document.getElementById('error_selector_productos');
        const textoExistencias = document.getElementById(
            'texto_existencias_producto'
        );

        let seleccionados = [];

        const escaparHtml = (valor) => {
            const elemento = document.createElement('div');
            elemento.textContent = String(valor);

            return elemento.innerHTML;
        };

        const formatoMoneda = (valor) => {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
            }).format(valor);
        };

        const mostrarError = (mensaje) => {
            mensajeError.textContent = mensaje;
            mensajeError.classList.remove('hidden');
        };

        const limpiarError = () => {
            mensajeError.textContent = '';
            mensajeError.classList.add('hidden');
        };

        const obtenerProducto = (productoId) => {
            return catalogo.find(
                (producto) => Number(producto.id) === Number(productoId)
            );
        };

        const obtenerPrecioProducto = (producto) => {
            if (tipoPrecio === 'venta') {
                return Number(producto.precio_venta);
            }

            return Number(producto.precio_compra);
        };

        const actualizarTotalesGenerales = () => {
            const subtotal = seleccionados.reduce(
                (acumulado, producto) => {
                    return acumulado
                        + Number(producto.cantidad)
                        * Number(producto.precio_unitario);
                },
                0
            );

            document.dispatchEvent(new CustomEvent('productos-actualizados', {
                detail: {
                    productos: seleccionados,
                    subtotal: Number(subtotal.toFixed(2)),
                },
            }));
        };

        const renderizar = () => {
            cuerpo.innerHTML = '';
            camposOcultos.innerHTML = '';

            mensajeVacio.classList.toggle(
                'hidden',
                seleccionados.length > 0
            );

            seleccionados.forEach((seleccionado, indice) => {
                const producto = obtenerProducto(seleccionado.producto_id);

                if (!producto) {
                    return;
                }

                const subtotal = Number(seleccionado.cantidad)
                    * Number(seleccionado.precio_unitario);

                const fila = document.createElement('tr');

                fila.innerHTML = `
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-900">
                            ${escaparHtml(producto.nombre)}
                        </p>

                        <p class="text-sm text-gray-500">
                            ${escaparHtml(producto.codigo)}
                        </p>
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-right text-gray-700">
                        ${seleccionado.cantidad}
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-right text-gray-700">
                        ${formatoMoneda(seleccionado.precio_unitario)}
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-gray-900">
                        ${formatoMoneda(subtotal)}
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-right">
                        <button
                            type="button"
                            data-eliminar-indice="${indice}"
                            class="text-sm font-semibold text-red-600 hover:text-red-800"
                        >
                            Eliminar
                        </button>
                    </td>
                `;

                cuerpo.appendChild(fila);

                const campos = document.createElement('div');

                campos.innerHTML = `
                    <input
                        type="hidden"
                        name="${nombreCampo}[${indice}][producto_id]"
                        value="${seleccionado.producto_id}"
                    >

                    <input
                        type="hidden"
                        name="${nombreCampo}[${indice}][cantidad]"
                        value="${seleccionado.cantidad}"
                    >

                    <input
                        type="hidden"
                        name="${nombreCampo}[${indice}][precio_unitario]"
                        value="${Number(seleccionado.precio_unitario).toFixed(2)}"
                    >
                `;

                camposOcultos.appendChild(campos);
            });

            cuerpo.querySelectorAll('[data-eliminar-indice]')
                .forEach((boton) => {
                    boton.addEventListener('click', () => {
                        const indice = Number(
                            boton.dataset.eliminarIndice
                        );

                        seleccionados.splice(indice, 1);
                        renderizar();
                    });
                });

            actualizarTotalesGenerales();
        };

        selector.addEventListener('change', () => {
            const producto = obtenerProducto(selector.value);

            if (!producto) {
                campoPrecio.value = '';
                textoExistencias.textContent = '';
                textoExistencias.classList.add('hidden');

                return;
            }

            campoPrecio.value = obtenerPrecioProducto(producto).toFixed(2);

            if (validarExistencias) {
                textoExistencias.textContent =
                    `Existencias disponibles: ${producto.existencias}`;

                textoExistencias.classList.remove('hidden');
            }
        });

        botonAgregar.addEventListener('click', () => {
            limpiarError();

            const productoId = Number(selector.value);
            const cantidad = Number(campoCantidad.value);
            const precioUnitario = Number(campoPrecio.value);
            const producto = obtenerProducto(productoId);

            if (!productoId || !producto) {
                mostrarError('Selecciona un producto.');
                return;
            }

            if (!Number.isInteger(cantidad) || cantidad <= 0) {
                mostrarError(
                    'La cantidad debe ser un número entero mayor que cero.'
                );
                return;
            }

            if (
                validarExistencias
                && cantidad > Number(producto.existencias)
            ) {
                mostrarError(
                    `Solo hay ${producto.existencias} unidades disponibles.`
                );
                return;
            }

            if (!Number.isFinite(precioUnitario) || precioUnitario < 0) {
                mostrarError(
                    'El precio unitario debe ser un número válido.'
                );
                return;
            }

            const repetido = seleccionados.some(
                (productoSeleccionado) =>
                    Number(productoSeleccionado.producto_id) === productoId
            );

            if (repetido) {
                mostrarError(
                    'Este producto ya fue agregado.'
                );
                return;
            }

            seleccionados.push({
                producto_id: productoId,
                cantidad,
                precio_unitario: Number(precioUnitario.toFixed(2)),
            });

            selector.value = '';
            campoCantidad.value = '1';
            campoPrecio.value = '';
            textoExistencias.textContent = '';
            textoExistencias.classList.add('hidden');

            renderizar();
        });

        productosAnteriores.forEach((productoAnterior) => {
            if (obtenerProducto(productoAnterior.producto_id)) {
                seleccionados.push({
                    producto_id: Number(productoAnterior.producto_id),
                    cantidad: Number(productoAnterior.cantidad),
                    precio_unitario: Number(productoAnterior.precio_unitario),
                });
            }
        });

        renderizar();
    });
</script>