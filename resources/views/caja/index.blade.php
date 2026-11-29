<x-app-layout>
<x-slot name="header"><div class="flex items-center justify-between gap-3"><div><p class="text-xs uppercase tracking-widest text-slate-500">Finanzas / Punto de venta</p><h2 class="text-2xl font-bold dark:text-white">Control de caja</h2></div><span class="rounded-full px-4 py-2 text-sm font-semibold {{ $caja ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">{{ $caja ? 'Caja abierta' : 'Caja cerrada' }}</span></div></x-slot>
<div class="max-w-7xl mx-auto p-4 space-y-6 text-slate-900 dark:text-slate-100">
@if($errors->any())<div class="text-red-500">{{ $errors->first() }}</div>@endif
<div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6">Ventas de hoy sin caja: ${{ number_format($sinCaja,2) }}</div>
@if(!$caja)
<form method="POST" action="{{ route('caja.abrir') }}" class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6 space-y-4">@csrf
<h3 class="font-bold text-lg">Abrir caja</h3>
<label class="block">Fondo inicial <input name="fondo" type="number" min="0" step="0.01" required value="{{ old('fondo',0) }}" class="block rounded-lg dark:bg-slate-800"></label>
<label class="block">Observaciones <textarea name="notas" class="block w-full rounded-lg dark:bg-slate-800"></textarea></label>
<button class="bg-blue-600 text-white rounded-lg px-5 py-2">Abrir caja</button>
</form>
@else
<div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6"><h3 class="font-bold text-lg">Caja abierta: {{ $caja->fecha }}</h3><p>Fondo inicial: ${{ number_format($caja->fondo,2) }}</p>
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-4">@foreach($resumen as $nombre=>$importe)<div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 p-5"><p>{{ $nombre === 'esperado' ? 'Efectivo esperado' : ucfirst($nombre) }}</p><p class="text-xl font-bold">${{ number_format($importe,2) }}</p></div>@endforeach</div></div>
<form method="POST" action="{{ route('caja.movimiento') }}" class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6 space-y-3">@csrf<h3 class="font-bold">Movimiento de efectivo</h3>
<select name="tipo" class="rounded-lg dark:bg-slate-800"><option value="ingreso">Ingreso</option><option value="retiro">Retiro / compra pagada desde caja</option></select>
<input name="importe" type="number" step="0.01" min="0.01" required placeholder="Importe" class="rounded-lg dark:bg-slate-800">
<input name="motivo" required maxlength="255" placeholder="Motivo" class="rounded-lg dark:bg-slate-800 w-full"><button class="bg-blue-600 text-white rounded-lg px-5 py-2">Registrar</button></form>
<div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6"><h3 class="font-bold">Movimientos</h3>@forelse($movimientos as $m)<p class="py-2 border-b dark:border-slate-700">{{ $m->tipo }} · ${{ number_format($m->importe,2) }} · {{ $m->motivo }}</p>@empty<p>Sin movimientos.</p>@endforelse</div>
<form method="POST" action="{{ route('caja.cerrar') }}" class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6 space-y-4" x-data="{ cantidades: {}, esperado: {{ (float)$resumen['esperado'] }}, formato(v){return new Intl.NumberFormat('es-MX',{style:'currency',currency:'MXN'}).format(v)}, get diferencia(){return Math.round((this.total-this.esperado)*100)/100}, get total(){ return Object.entries(this.cantidades).reduce((s,[d,c])=>s+Number(d.slice(1))*Number(c||0)/100,0) } }" onsubmit="return confirm('¿Cerrar definitivamente esta caja?')">@csrf
<h3 class="font-bold text-xl">Arqueo y cierre</h3><p class="text-sm text-slate-500">Cuenta las piezas físicas. El importe se calcula automáticamente.</p>
@foreach(['Billetes'=>[100000,50000,20000,10000,5000,2000],'Monedas'=>[2000,1000,500,200,100]] as $grupo=>$denominaciones)
<h4 class="font-semibold text-sm uppercase tracking-wider text-slate-500">{{ $grupo }}</h4>
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
@foreach($denominaciones as $d)
@php($clave = $grupo === 'Billetes' ? 'b'.$d : 'm'.$d)
<div class="rounded-xl border border-slate-200 dark:border-slate-700 p-3 bg-slate-50 dark:bg-slate-800">
<label for="{{ $clave }}" class="block text-lg font-bold">${{ number_format($d/100,0) }}</label>
<div class="flex items-center gap-1 mt-2"><button type="button" aria-label="Restar pieza" class="rounded-lg bg-slate-200 dark:bg-slate-700 px-3 py-2" @click="cantidades['{{ $clave }}']=Math.max(0,Number(cantidades['{{ $clave }}']||0)-1)">−</button><input id="{{ $clave }}" x-model.number="cantidades['{{ $clave }}']" x-init="cantidades['{{ $clave }}']=0" type="number" min="0" max="100000" step="1" required value="0" class="w-full min-w-0 rounded-lg text-center dark:bg-slate-900"><button type="button" aria-label="Sumar pieza" class="rounded-lg bg-slate-200 dark:bg-slate-700 px-3 py-2" @click="cantidades['{{ $clave }}']=Math.min(100000,Number(cantidades['{{ $clave }}']||0)+1)">+</button></div>
<p class="text-sm mt-2 text-slate-500" x-text="formato({{ $d }}/100*Number(cantidades['{{ $clave }}']||0))"></p></div>
@endforeach
</div>
@endforeach
@foreach(\App\Http\Controllers\CajaController::DEN as $d)
<input type="hidden" name="arqueo[{{ $d }}]" :value="Number(cantidades['b{{ $d }}']||0)+Number(cantidades['m{{ $d }}']||0)">
@endforeach
<div class="grid sm:grid-cols-3 gap-3"><div class="rounded-xl bg-slate-100 dark:bg-slate-800 p-4">Esperado<p class="text-2xl font-bold" x-text="formato(esperado)"></p></div><div class="rounded-xl bg-slate-100 dark:bg-slate-800 p-4">Contado<p class="text-2xl font-bold" x-text="formato(total)"></p></div><div class="rounded-xl bg-slate-100 dark:bg-slate-800 p-4"><span x-text="diferencia===0?'Caja cuadrada':diferencia<0?'Faltante':'Sobrante'"></span><p class="text-2xl font-bold" :class="diferencia===0?'text-emerald-500':diferencia<0?'text-red-500':'text-amber-500'" x-text="formato(Math.abs(diferencia))"></p></div></div>
<textarea name="notas" placeholder="Observaciones del cierre" class="w-full rounded-lg dark:bg-slate-800"></textarea><button class="bg-red-600 text-white rounded-lg px-5 py-2">Cerrar caja</button></form>
@endif
<div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-sm p-6"><h3 class="font-bold text-lg">Historial de cortes</h3>@forelse($historial as $h)<a class="block py-3 text-blue-500" href="{{ route('caja.show',$h->id) }}">{{ $h->fecha }} · Contado ${{ number_format($h->contado,2) }} · Ver corte</a>@empty<p>No hay cortes registrados.</p>@endforelse{{ $historial->links() }}</div>
</div></x-app-layout>
