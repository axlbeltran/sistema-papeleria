<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-green-600 text-2xl shadow-lg shadow-emerald-200">
                    <x-icon name="receipt" class="icono-sistema" />
                </div>

                <div>
                    <div class="mb-1">
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-emerald-700">
                            Venta completada
                        </span>
                    </div>

                    <h1 class="text-3xl font-black tracking-tight text-slate-950">
                        Detalle de venta
                    </h1>

                    <p class="mt-1 text-sm font-medium text-slate-500">
                        Consulta la operación completa y genera el ticket de compra.
                    </p>
                </div>
            </div>

            <div class="no-imprimir flex flex-wrap gap-3">
                <a
                    href="{{ route('ventas.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition-all hover:-translate-y-0.5 hover:bg-slate-50 hover:shadow-md"
                >
                    ← Volver
                </a>

                <button
                    type="button"
                    onclick="imprimirTicket()"
                    class="group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 px-5 py-2.5 text-sm font-black text-white shadow-lg shadow-emerald-200 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl"
                >
                    <span class="text-lg transition-transform group-hover:scale-110">
                        <x-icon name="printer" class="icono-sistema" />
                    </span>
                    Imprimir ticket
                </button>
            </div>
        </div>
    </x-slot>

    {{-- ========================================== --}}
    {{-- VISTA NORMAL DEL SISTEMA                   --}}
    {{-- ========================================== --}}

    <div class="vista-sistema py-8">
        <div class="mx-auto max-w-[1600px] space-y-6 px-5 sm:px-8">

            @if (session('exito'))
                <div
                    x-data="{ visible: true }"
                    x-show="visible"
                    x-transition
                    class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 shadow-sm"
                >
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-lg">
                            <x-icon name="check" class="icono-sistema" />
                        </div>

                        <div>
                            <p class="text-sm font-black text-emerald-800">
                                Venta registrada correctamente
                            </p>

                            <p class="text-xs text-emerald-600">
                                {{ session('exito') }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="visible = false"
                        class="rounded-lg p-2 text-emerald-500 transition hover:bg-emerald-100"
                    >
                        <x-icon name="close" class="icono-sistema" />
                    </button>
                </div>
            @endif


            {{-- ENCABEZADO DE LA VENTA --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-emerald-500 via-green-600 to-teal-600 px-6 py-6 text-white">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-100">
                                Folio de venta
                            </p>

                            <p class="mt-2 font-mono text-2xl font-black">
                                {{ $venta->folio }}
                            </p>

                            <p class="mt-2 text-sm text-emerald-100">
                                {{ $venta->fecha_venta->format('d/m/Y') }}
                                ·
                                {{ $venta->fecha_venta->format('H:i') }} hrs
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="rounded-2xl bg-white/15 px-4 py-3 text-center backdrop-blur">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-100">
                                    Estado
                                </p>

                                <p class="mt-1 text-sm font-black">
                                    <x-icon name="check" class="icono-sistema" /> {{ ucfirst($venta->estado) }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-white px-5 py-3 text-right shadow-lg">
                                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Total
                                </p>

                                <p class="mt-1 text-2xl font-black text-emerald-600">
                                    ${{ number_format((float) $venta->total, 2) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- DATOS --}}
                <div class="grid grid-cols-1 divide-y divide-slate-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0 xl:grid-cols-4">
                    <div class="p-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-100">
                                <x-icon name="user" class="icono-sistema" />
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Cliente
                                </p>

                                <p class="mt-1 truncate text-sm font-black text-slate-800">
                                    {{ $venta->cliente?->nombre_completo ?? 'Público general' }}
                                </p>

                                @if ($venta->cliente?->correo)
                                    <p class="mt-0.5 truncate text-xs text-slate-400">
                                        {{ $venta->cliente->correo }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100">
                                <x-icon name="briefcase" class="icono-sistema" />
                            </div>

                            <div>
                                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    Registró
                                </p>

                                <p class="mt-1 text-sm font-black text-slate-800">
                                    {{ $venta->usuario->name }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-5">
                        @php
                            $metodoPago = strtolower((string) $venta->metodo_pago);

                            $datosMetodo = match ($metodoPago) {
                                'efectivo' => [
                                    'icono' => 'money',
                                    'clases' => 'bg-emerald-100 text-emerald-700',
                                ],
                                'tarjeta' => [
                                    'icono' => 'card',
                                    'clases' => 'bg-blue-100 text-blue-700',
                                ],
                                'transferencia' => [
                                    'icono' => 'bank',
                                    'clases' => 'bg-violet-100 text-violet-700',
                                ],
                                default => [
                                    'icono' => 'dollar',
                                    'clases' => 'bg-slate-100 text-slate-700',
                                ],
                            };
                        @endphp

                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Método de pago
                        </p>

                        <span class="mt-2 inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-black {{ $datosMetodo['clases'] }}">
                            <x-icon :name="$datosMetodo['icono']" class="icono-sistema" />
                            {{ ucfirst($venta->metodo_pago) }}
                        </span>
                    </div>

                    <div class="p-5">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                            Fecha y hora
                        </p>

                        <p class="mt-2 text-sm font-black text-slate-800">
                            {{ $venta->fecha_venta->format('d/m/Y') }}
                        </p>

                        <p class="mt-0.5 text-xs font-medium text-slate-400">
                            {{ $venta->fecha_venta->format('H:i') }} hrs
                        </p>
                    </div>
                </div>
            </section>


            {{-- PRODUCTOS --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-lg">
                            <x-icon name="package" class="icono-sistema" />
                        </div>

                        <div>
                            <h2 class="font-black text-slate-900">
                                Productos vendidos
                            </h2>

                            <p class="text-xs text-slate-500">
                                Artículos incluidos en esta operación.
                            </p>
                        </div>
                    </div>

                    <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-black text-blue-700">
                        {{ $venta->detalles->count() }}
                        {{ $venta->detalles->count() === 1 ? 'producto' : 'productos' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/80">
                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Producto
                                </th>

                                <th class="px-6 py-4 text-left text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Código
                                </th>

                                <th class="px-6 py-4 text-center text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Cantidad
                                </th>

                                <th class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Precio
                                </th>

                                <th class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider text-slate-400">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($venta->detalles as $detalle)
                                <tr class="group transition hover:bg-blue-50/40">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-lg transition-transform group-hover:scale-110">
                                                <x-icon name="package" class="icono-sistema" />
                                            </div>

                                            <div>
                                                <p class="font-black text-slate-800">
                                                    {{ $detalle->producto->nombre }}
                                                </p>

                                                <p class="mt-0.5 text-xs text-slate-400">
                                                    {{ $detalle->producto->marca ?: 'Sin marca' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="rounded-lg bg-slate-100 px-2.5 py-1.5 font-mono text-xs font-bold text-slate-600">
                                            {{ $detalle->producto->codigo }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-violet-50 px-2 text-sm font-black text-violet-700">
                                            {{ number_format($detalle->cantidad) }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-bold text-slate-600">
                                        ${{ number_format((float) $detalle->precio_unitario, 2) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-base font-black text-emerald-600">
                                        ${{ number_format((float) $detalle->subtotal, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>


            {{-- TOTALES --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                {{-- Notas --}}
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100">
                            <x-icon name="document" class="icono-sistema" />
                        </div>

                        <div>
                            <h3 class="font-black text-slate-900">
                                Notas de la venta
                            </h3>

                            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-500">
                                {{ $venta->notas ?: 'Esta venta no tiene notas adicionales.' }}
                            </p>
                        </div>
                    </div>
                </section>


                {{-- Resumen financiero --}}
                <section class="overflow-hidden rounded-3xl border border-emerald-200 bg-white shadow-lg shadow-emerald-100/50">
                    <div class="bg-gradient-to-r from-emerald-500 to-green-600 px-6 py-5 text-white">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-100">
                            Resumen financiero
                        </p>

                        <p class="mt-1 text-xl font-black">
                            Total de la operación
                        </p>
                    </div>

                    <div class="space-y-4 p-6">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-500">
                                Subtotal
                            </span>

                            <span class="font-black text-slate-800">
                                ${{ number_format((float) $venta->subtotal, 2) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-500">
                                Impuesto
                            </span>

                            <span class="font-black text-slate-800">
                                ${{ number_format((float) $venta->impuesto, 2) }}
                            </span>
                        </div>

                        <div class="border-t border-slate-100 pt-4">
                            <div class="flex items-end justify-between gap-3">
                                <span class="text-sm font-black uppercase tracking-wider text-emerald-700">
                                    Total
                                </span>

                                <span class="text-3xl font-black tracking-tight text-emerald-600">
                                    ${{ number_format((float) $venta->total, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-slate-50 p-4">
                            <div class="flex justify-between">
                                <span class="text-xs font-bold text-slate-500">
                                    Pago recibido
                                </span>

                                <span class="text-sm font-black text-slate-800">
                                    ${{ number_format((float) $venta->pago_recibido, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 p-4 text-white">
                            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                                Cambio entregado
                            </p>

                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-xl">
                                    <x-icon name="money" class="icono-sistema" />
                                </span>

                                <span class="text-2xl font-black text-emerald-400">
                                    ${{ number_format((float) $venta->cambio, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>


            {{-- ACCIONES INFERIORES --}}
            <section class="no-imprimir flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-black text-slate-800">
                        Venta {{ $venta->folio }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Puedes regresar al historial o imprimir el comprobante.
                    </p>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <a
                        href="{{ route('ventas.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50"
                    >
                        ← Historial
                    </a>

                    <button
                        type="button"
                        onclick="imprimirTicket()"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-6 py-3 text-sm font-black text-white shadow-lg shadow-emerald-100 transition-all hover:-translate-y-0.5 hover:bg-emerald-600 hover:shadow-xl"
                    >
                        <x-icon name="printer" class="icono-sistema" /> Imprimir ticket
                    </button>
                </div>
            </section>
        </div>
    </div>


    {{-- ========================================== --}}
    {{-- TICKET DE IMPRESIÓN                        --}}
    {{-- Se mantiene oculto hasta window.print()    --}}
    {{-- ========================================== --}}

    <div id="ticket-impresion" class="ticket-impresion">
        <div class="ticket-contenido">
            <div class="ticket-centrado">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" style="display:block;margin:0 auto 5px">
                    <path d="M3 9l2-5h14l2 5v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0V9zM5 14v7h14v-7M10 21v-6h4v6M3 9h18"/>
                </svg>
                <div class="ticket-logo">PAPELERÍA LA ESCONDIDITA</div>
                <div class="ticket-subtitulo">Artículos escolares y de oficina</div>
                <div class="ticket-titulo">TICKET DE VENTA</div>
                <div class="ticket-folio">{{ $venta->folio }}</div>
            </div>
            <div class="ticket-separador"></div>
            <div class="ticket-datos">
                <div class="ticket-linea-total"><strong>Fecha</strong><span>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</span></div>
                <div class="ticket-linea-total"><strong>Cliente</strong><span>{{ $venta->cliente?->nombre_completo ?? 'Público general' }}</span></div>
                <div class="ticket-linea-total"><strong>Atendió</strong><span>{{ $venta->usuario?->name ?? 'No disponible' }}</span></div>
                <div class="ticket-linea-total"><strong>Estado</strong><span>{{ ucfirst($venta->estado) }}</span></div>
            </div>
            <table class="ticket-tabla sin-carrusel">
                <thead><tr><th>PRODUCTO</th><th class="ticket-derecha">IMPORTE</th></tr></thead>
                <tbody>
                    @foreach ($venta->detalles as $detalle)
                        <tr>
                            <td><strong>{{ $detalle->producto->nombre }}</strong><div class="ticket-pequeno">{{ $detalle->cantidad }} × ${{ number_format((float) $detalle->precio_unitario, 2) }}</div><div class="ticket-pequeno">{{ $detalle->producto->codigo }}</div></td>
                            <td class="ticket-derecha">${{ number_format((float) $detalle->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="ticket-separador"></div>
            <div class="ticket-linea-total"><span>Artículos</span><span>{{ $venta->detalles->sum('cantidad') }}</span></div>
            <div class="ticket-linea-total"><span>Subtotal</span><span>${{ number_format((float) $venta->subtotal, 2) }}</span></div>
            <div class="ticket-linea-total"><span>Impuesto</span><span>${{ number_format((float) $venta->impuesto, 2) }}</span></div>
            <div class="ticket-linea-total ticket-total-principal"><span>TOTAL MXN</span><span>${{ number_format((float) $venta->total, 2) }}</span></div>
            <div class="ticket-linea-total"><span>Método de pago</span><span>{{ ucfirst($venta->metodo_pago) }}</span></div>
            <div class="ticket-linea-total"><span>Pago recibido</span><span>${{ number_format((float) $venta->pago_recibido, 2) }}</span></div>
            <div class="ticket-linea-total"><strong>Cambio</strong><strong>${{ number_format((float) $venta->cambio, 2) }}</strong></div>
            @if ($venta->notas)
                <div class="ticket-separador"></div>
                <div class="ticket-pequeno"><strong>Notas:</strong> {{ $venta->notas }}</div>
            @endif
            <div class="ticket-separador"></div>
            <div class="ticket-centrado ticket-final">
                <strong>¡Gracias por su compra!</strong>
                <div class="ticket-pequeno ticket-margen-superior">Esperamos su próxima visita.</div>
                <div class="ticket-pequeno">Conserve este comprobante.</div>
            </div>
        </div>
    </div>

    <script>
        function imprimirTicket() {
            if (navigator.userAgent.includes('PapeleriaAndroid/1.0')) {
                window.location.href = '/__android_print_ticket';
            } else {
                const ticket = document.getElementById('ticket-impresion');
                const frame = document.createElement('iframe');
                frame.style.cssText = 'position:fixed;width:0;height:0;border:0;right:0;bottom:0;';
                document.body.appendChild(frame);
                const doc = frame.contentDocument;
                const css = Array.from(document.querySelectorAll('style')).find(s => s.textContent.includes('.ticket-contenido')).textContent;
                doc.open();
                doc.write('<!doctype html><html><head><meta charset="utf-8"><title>Ticket de venta</title><style>' + css + '</style></head><body>' + ticket.outerHTML + '</body></html>');
                doc.close();
                frame.contentWindow.onafterprint = () => frame.remove();
                frame.contentWindow.focus();
                frame.contentWindow.print();
            }
        }
    </script>

    <style>
        .ticket-impresion {
            display: none;
        }

        @media print {
            @page {
                size: auto;
                margin: 2mm;
            }

            html,
            body {
                width: auto !important;
                min-width: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                color: #000000 !important;
            }

            body * {
                visibility: hidden !important;
            }

            #ticket-impresion,
            #ticket-impresion * {
                visibility: visible !important;
            }

            #ticket-impresion {
                display: block !important;
                position: static !important;
                top: 0 !important;
                left: 0 !important;
                width: 74mm !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                color: #000000 !important;
            }

            nav,
            header,
            footer,
            .vista-sistema,
            .no-imprimir {
                display: none !important;
            }
        }

        .ticket-contenido { width:100%; box-sizing:border-box; font-family:Arial,Helvetica,sans-serif; font-size:11px; line-height:1.2; color:#000; background:#fff; overflow-wrap:anywhere; font-variant-numeric:tabular-nums; }
        .ticket-centrado { text-align:center; }
        .ticket-logo { font-size:18px; font-weight:900; letter-spacing:1px; }
        .ticket-subtitulo { font-size:10px; }
        .ticket-titulo { margin-top:5px; font-size:12px; font-weight:800; letter-spacing:1px; }
        .ticket-folio { font-size:11px; font-weight:700; margin-top:3px; }
        .ticket-separador { margin:4px 0; border-top:1px dashed #000; }
        .ticket-tabla { width:100%; border-collapse:collapse; table-layout:fixed; margin-top:4px; }
        .ticket-tabla th { padding:5px 0; border-top:1px solid #000; border-bottom:1px solid #000; font-size:10px; text-align:left; }
        .ticket-tabla th:first-child { width:68%; }
        .ticket-tabla th:last-child { width:32%; }
        .ticket-tabla td { padding:3px 0; vertical-align:top; border-bottom:1px dotted #aaa; }
        .ticket-tabla tr { break-inside:avoid; }
        .ticket-derecha { text-align:right!important; }
        .ticket-pequeno { font-size:9px; font-weight:normal; }
        .ticket-linea-total { display:flex; justify-content:space-between; align-items:baseline; gap:8px; margin-bottom:2px; }
        .ticket-linea-total > :last-child { text-align:right; }
        .ticket-total-principal { margin:4px 0; padding:4px 0; border-top:2px solid #000; border-bottom:2px solid #000; font-size:17px; font-weight:900; break-inside:avoid; }
        .ticket-final { margin:4px 0 0; font-size:13px; }
        .ticket-margen-superior { margin-top:2px; }
    </style>
</x-app-layout>