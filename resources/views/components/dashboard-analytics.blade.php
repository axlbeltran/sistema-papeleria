<section id="dashboard-analytics" class="space-y-5">
    <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-violet-600"><x-icon name="chart" class="icono-sistema" /></div>
            <div><h2 class="text-xl font-black text-slate-900">Análisis comercial</h2><p class="text-sm text-slate-500">{{ $desde->format('d/m/Y') }} — {{ $hasta->format('d/m/Y') }} · MXN</p></div>
        </div>
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-3">
            <label class="text-xs font-bold text-slate-600">Periodo<select name="periodo" class="mt-1 block rounded-xl border-slate-200 bg-white text-sm" id="analytics-periodo">
                @foreach (['hoy'=>'Hoy','7'=>'7 días','15'=>'15 días','30'=>'30 días','mes'=>'Este mes','anio'=>'Este año','personalizado'=>'Personalizado'] as $key=>$label)
                    <option value="{{ $key }}" @selected($periodo === (string)$key)>{{ $label }}</option>
                @endforeach
            </select></label>
            <div id="analytics-fechas" class="flex flex-wrap gap-3" @if($periodo !== 'personalizado') hidden @endif>
                <label class="text-xs font-bold text-slate-600">Desde<input type="date" name="desde" value="{{ $desde->format('Y-m-d') }}" class="mt-1 block rounded-xl border-slate-200 text-sm"></label>
                <label class="text-xs font-bold text-slate-600">Hasta<input type="date" name="hasta" value="{{ $hasta->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="mt-1 block rounded-xl border-slate-200 text-sm"></label>
            </div>
            <button class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-violet-700">Aplicar filtros</button>
        </form>
        @if($errors->any())<p class="text-sm text-red-500">{{ $errors->first() }}</p>@endif
    </div>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Ingresos',$analytics['ingresos'],'dollar','text-emerald-600','bg-emerald-100'],['Compras',$analytics['compras'],'truck','text-blue-600','bg-blue-100'],['Ganancia bruta estimada',$analytics['ganancia'],'trend','text-violet-600','bg-violet-100'],['Ticket promedio',$analytics['ticket'],'receipt','text-amber-600','bg-amber-100']] as [$label,$value,$icon,$color,$bg])
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $bg }} {{ $color }}"><x-icon :name="$icon" class="icono-sistema" /></div>
                <p class="mt-4 text-sm font-bold text-slate-600">{{ $label }}</p><p class="mt-1 break-words text-2xl font-black {{ $color }}">${{ number_format($value,2) }}</p>
                @if($loop->first)<p class="mt-2 text-xs text-slate-500">{{ $analytics['cantidad'] }} ventas · {{ $analytics['crecimiento'] === null ? 'Sin base de comparación' : number_format($analytics['crecimiento'],1).'% vs. periodo anterior' }}</p>@endif
                @if($loop->index === 2)<p class="mt-2 text-xs text-slate-500">Costo actual, antes de gastos e impuestos sobre utilidad</p>@endif
            </div>
        @endforeach
    </div>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="min-w-0 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2"><h3 class="font-black text-slate-900">Rendimiento comercial</h3><p class="mb-4 text-xs text-slate-500">Ventas y compras completadas</p><div class="relative h-72"><canvas id="analytics-tendencia" role="img" aria-label="Gráfica de ventas y compras"></canvas></div></div>
        <div class="min-w-0 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><h3 class="font-black text-slate-900">Métodos de pago</h3><p class="mb-4 text-xs text-slate-500">Distribución por número de ventas</p><div class="relative h-64"><canvas id="analytics-pagos" role="img" aria-label="Distribución de métodos de pago"></canvas></div></div>
        <div class="min-w-0 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2"><h3 class="font-black text-slate-900">Ganancia bruta estimada</h3><p class="mb-4 text-xs text-slate-500">Evolución con el costo actual de los productos</p><div class="relative h-64"><canvas id="analytics-ganancia" role="img" aria-label="Evolución de ganancia estimada"></canvas></div></div>
        <div class="min-w-0 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><h3 class="font-black text-slate-900">Productos más vendidos</h3><p class="mb-4 text-xs text-slate-500">Unidades del periodo</p><div class="relative h-64"><canvas id="analytics-productos" role="img" aria-label="Productos más vendidos"></canvas></div></div>
    </div>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['clientes'=>'Mejores clientes','rentables'=>'Productos más rentables'] as $key=>$label)
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"><h3 class="mb-4 font-black text-slate-900">{{ $label }}</h3><div class="divide-y divide-slate-100">
                @forelse($analytics[$key] as $item)
                    <div class="flex items-center gap-3 py-3"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-100 font-black text-violet-600">{{ $loop->iteration }}</span><div class="min-w-0 flex-1"><p class="break-words text-sm font-bold text-slate-800">{{ $item->nombre }}</p><p class="text-xs text-slate-500">{{ $key === 'clientes' ? $item->cantidad.' ventas' : $item->unidades.' unidades' }}</p></div><span class="shrink-0 text-sm font-black text-emerald-600">${{ number_format($key === 'clientes' ? $item->importe : $item->ganancia,2) }}</span></div>
                @empty <p class="py-6 text-center text-sm text-slate-500">Sin movimientos en este periodo.</p> @endforelse
            </div></div>
        @endforeach
    </div>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        @foreach ([['Valor de venta del inventario','$'.number_format($analytics['inventarioVenta'],2)],['Clientes activos',number_format($analytics['clientesActivos'])],['Caja actual',$analytics['caja']?'Abierta':'Cerrada']] as [$label,$value])
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-bold text-slate-500">{{ $label }}</p><p class="mt-2 text-xl font-black text-slate-900">{{ $value }}</p><p class="mt-1 text-xs text-slate-500">Estado actual · sin filtro de fechas</p></div>
        @endforeach
    </div>
    <script type="application/json" id="analytics-data">@json($analytics, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
</section>
