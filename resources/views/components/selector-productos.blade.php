@props([
    'productos',
    'nombreCampo' => 'productos',
    'textoPrecio' => 'Precio unitario',
    'textoVacio' => 'Todavía no has agregado productos.',
    'tipoPrecio' => 'compra',
    'validarExistencias' => false,
])

@php
    $catalogo = $productos->map(fn ($p) => [
        'id' => $p->id,
        'codigo' => $p->codigo,
        'nombre' => $p->nombre,
        'precio' => (float) ($tipoPrecio === 'venta' ? $p->precio_venta : $p->precio_compra),
        'existencias' => (int) $p->existencias,
        'stock_minimo' => (int) $p->stock_minimo,
        'imagen' => $p->imagen ? asset($p->imagen) : null,
    ])->values();
    $anteriores = collect(old($nombreCampo, []))->values();
@endphp

<div id="selector-productos" class="space-y-5"
    data-productos="{{ $catalogo->toJson() }}"
    data-anteriores="{{ $anteriores->toJson() }}"
    data-campo="{{ $nombreCampo }}"
    data-tipo="{{ $tipoPrecio }}"
    data-validar="{{ $validarExistencias ? '1' : '0' }}">
    <section class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-900">
        <div class="mb-4 rounded-xl border border-emerald-200 p-3 dark:border-emerald-800">
            <label for="escanear_producto" class="mb-2 flex items-center gap-2 text-sm font-bold"><x-icon name="barcode" /> Lector de códigos</label>
            <input id="escanear_producto" type="text" autocomplete="off" placeholder="{{ $tipoPrecio === 'venta' ? 'Escanea para agregar una pieza' : 'Escanea para seleccionar el producto' }}" class="w-full rounded-xl border-slate-300 text-sm">
            <p id="estado_escaner" class="mt-2 text-xs text-slate-500" role="status"></p>
        </div>
        <label for="buscar_producto" class="mb-2 block text-sm font-semibold">Buscar producto</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400"><x-icon name="search" /></span>
            <input id="buscar_producto" type="search" autocomplete="off" placeholder="Escribe el nombre o escanea el código..." class="w-full rounded-xl border-slate-300 py-3 pl-11 pr-3 text-sm" aria-controls="resultados_productos" aria-expanded="false">
        </div>
        <div id="panel_resultados" class="mt-2 hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
            <p id="contador_productos" class="border-b border-slate-200 px-3 py-2 text-xs text-slate-500" aria-live="polite"></p>
            <div id="resultados_productos" class="max-h-72 space-y-1 overflow-y-auto p-2"></div>
        </div>
        <div id="producto_elegido" class="mt-3 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm font-semibold text-emerald-700" aria-live="polite"></div>
        <div class="mt-4 grid grid-cols-2 gap-3">
            <div><label for="cantidad_producto" class="mb-1 block text-xs font-semibold">Cantidad</label><input id="cantidad_producto" type="number" min="1" step="1" value="1" class="w-full rounded-xl border-slate-300"></div>
            <div><label for="precio_producto" class="mb-1 block text-xs font-semibold">{{ $textoPrecio }}</label><input id="precio_producto" type="number" min="0" step="0.01" class="w-full rounded-xl border-slate-300"></div>
        </div>
        <button id="boton_agregar_producto" type="button" class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-700"><x-icon name="plus" /> Agregar producto</button>
        <p id="error_selector_productos" class="mt-3 hidden text-sm text-red-600" role="alert"></p>
    </section>
    @foreach ([$nombreCampo, $nombreCampo.'.*.producto_id', $nombreCampo.'.*.cantidad', $nombreCampo.'.*.precio_unitario'] as $campo)
        @error($campo)<p class="rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $message }}</p>@enderror
    @endforeach
    <section class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800">
        <h3 class="mb-3 flex items-center gap-2 font-bold"><x-icon name="cart" /> Productos agregados</h3>
        <div id="cuerpo_productos" class="space-y-3"></div>
        <div id="mensaje_productos_vacios" class="py-8 text-center text-sm text-slate-500"><x-icon name="package" class="mx-auto mb-3 h-9 w-9" />{{ $textoVacio }}</div>
    </section>
    <div id="campos_productos"></div>
    <template id="icono_producto"><x-icon name="package" class="h-7 w-7" /></template>
    <template id="icono_mas"><x-icon name="plus" /></template>
    <template id="icono_menos"><svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/></svg></template>
    <template id="icono_eliminar"><x-icon name="trash" /></template>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('selector-productos');
    if (!root) return;
    const $ = id => root.querySelector('#' + id);
    const catalogo = JSON.parse(root.dataset.productos);
    const anteriores = JSON.parse(root.dataset.anteriores);
    const validar = root.dataset.validar === '1';
    const compra = root.dataset.tipo === 'compra';
    const buscar = $('buscar_producto'), panel = $('panel_resultados'), resultados = $('resultados_productos');
    const cantidad = $('cantidad_producto'), precio = $('precio_producto');
    const error = $('error_selector_productos');
    let elegido = null, lista = [], cursor = -1, visibles = [];
    const moneda = n => new Intl.NumberFormat('es-MX', {style:'currency',currency:'MXN'}).format(n);
    const normal = s => String(s ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
    const producto = id => catalogo.find(p => Number(p.id) === Number(id));
    const usado = p => lista.find(x => x.producto_id === Number(p.id))?.cantidad || 0;
    const disponible = p => Math.max(0, p.existencias - usado(p));
    const nodo = (tag, clase, texto) => { const e = document.createElement(tag); e.className = clase; if (texto !== undefined) e.textContent = texto; return e; };
    const icono = id => $(id).content.cloneNode(true);
    const mostrarError = texto => { error.textContent = texto; error.classList.toggle('hidden', !texto); if(texto) window.PapeleriaSonidos?.play(/existencias|disponibles|solo hay|solo quedan/i.test(texto) ? 'warning' : 'error'); };
    const ofrecer = (texto, maximo, aceptar) => {
        mostrarError(texto);
        if (maximo <= 0) return;
        const b = nodo('button','ml-2 rounded-lg border border-amber-500 px-3 py-1 font-semibold text-amber-700 dark:text-amber-300',`Usar ${maximo} piezas disponibles`);
        b.type = 'button'; b.addEventListener('click', aceptar); error.append(document.createTextNode(' '), b);
    };
    const foto = p => {
        const caja = nodo('div','flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100 text-blue-600 dark:bg-slate-700 dark:text-blue-300');
        const respaldo = () => caja.replaceChildren(icono('icono_producto'));
        respaldo();
        if (p.imagen) { const img = nodo('img','h-full w-full object-cover'); img.alt = ''; img.loading = 'lazy'; img.addEventListener('error', respaldo); caja.replaceChildren(img); img.src = p.imagen; }
        return caja;
    };
    const cerrar = () => { panel.classList.add('hidden'); buscar.setAttribute('aria-expanded','false'); cursor = -1; };
    const elegir = (p, conservarCantidad = false) => {
        if (validar && disponible(p) <= 0) return;
        elegido = p; buscar.value = p.nombre; precio.value = Number(p.precio).toFixed(2); if (!conservarCantidad) cantidad.value = '1';
        if (validar) cantidad.max = disponible(p); else cantidad.removeAttribute('max');
        $('producto_elegido').textContent = p.nombre + ' · ' + moneda(p.precio) + (validar ? ' · ' + disponible(p) + ' disponibles' : '');
        $('producto_elegido').classList.remove('hidden'); cerrar(); mostrarError('');
    };
    const limpiar = () => { elegido = null; precio.value = ''; cantidad.value = '1'; cantidad.removeAttribute('max'); $('producto_elegido').classList.add('hidden'); };
    const filtrar = () => {
        const q = normal(buscar.value);
        visibles = catalogo.filter(p => normal(p.nombre + ' ' + p.codigo).includes(q));
        resultados.replaceChildren(); cursor = -1;
        $('contador_productos').textContent = `${visibles.length} productos encontrados`;
        visibles.slice(0, 100).forEach(p => {
            const b = nodo('button','flex w-full items-center gap-3 rounded-xl p-2 text-left hover:bg-slate-100 focus:bg-slate-100 dark:hover:bg-slate-700 dark:focus:bg-slate-700 disabled:opacity-50');
            b.type = 'button'; b.disabled = validar && disponible(p) <= 0;
            const info = nodo('div','min-w-0 flex-1'); info.append(nodo('p','break-words text-sm font-semibold',p.nombre));
            const stock = validar ? disponible(p) : p.existencias;
            info.append(nodo('p',stock <= 0 ? 'text-xs text-red-600' : stock <= p.stock_minimo ? 'text-xs text-amber-600' : 'text-xs text-emerald-600',stock <= 0 ? 'Sin existencias disponibles' : `${stock} disponibles${stock <= p.stock_minimo ? ' · Stock bajo' : ''}`));
            b.append(foto(p),info,nodo('span','shrink-0 text-sm font-bold',moneda(p.precio))); b.addEventListener('click',()=>{elegir(p, compra);if(compra){const previo=lista.find(x=>x.producto_id===Number(p.id));if(previo)precio.value=previo.precio_unitario.toFixed(2);cantidad.focus();cantidad.select();}}); resultados.append(b);
        });
        if (!visibles.length) resultados.append(nodo('p','p-4 text-center text-sm text-slate-500','No se encontraron productos.'));
        if (visibles.length > 100) resultados.append(nodo('p','p-2 text-xs text-slate-500','Escribe más caracteres para reducir los resultados.'));
        panel.classList.remove('hidden'); buscar.setAttribute('aria-expanded','true');
    };
    const render = () => {
        if(error.querySelector('button')) mostrarError('');
        const cuerpo = $('cuerpo_productos'), campos = $('campos_productos'); cuerpo.replaceChildren(); campos.replaceChildren();
        $('mensaje_productos_vacios').classList.toggle('hidden',lista.length > 0);
        lista.forEach((x,i) => {
            const p = producto(x.producto_id); if (!p) return;
            const tarjeta = nodo('div','rounded-xl border border-slate-200 p-3 dark:border-slate-700');
            const cabecera = nodo('div','flex items-center gap-3'); const info = nodo('div','min-w-0 flex-1');
            info.append(nodo('p','break-words text-sm font-semibold',p.nombre),nodo('p','text-xs text-slate-500',moneda(x.precio_unitario)+' por unidad'));
            if (validar) {
                const restante = Math.max(0,p.existencias-x.cantidad);
                info.append(nodo('p','mt-1 text-xs text-slate-600 dark:text-slate-300',`Stock actual: ${p.existencias} · Solicitadas: ${x.cantidad}`),nodo('p',restante === 0 ? 'text-xs font-semibold text-amber-600 dark:text-amber-300' : 'text-xs font-semibold text-emerald-700 dark:text-emerald-300',`Stock restante: ${restante}`));
            }
            cabecera.append(foto(p),info); tarjeta.append(cabecera);
            const fila = nodo('div','mt-3 flex flex-wrap items-center gap-2');
            const boton = (id, label, fn, disabled=false) => { const b = nodo('button','flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-700 disabled:opacity-40'); b.type='button'; b.setAttribute('aria-label',label); b.title=label; b.disabled=disabled; b.append(icono(id)); b.addEventListener('click',fn); return b; };
            const editarCantidad = nodo('input','w-24 rounded-lg border-slate-300 text-center text-sm font-bold');
            editarCantidad.type='number'; editarCantidad.min='1'; editarCantidad.step='1'; editarCantidad.value=x.cantidad;
            editarCantidad.setAttribute('aria-label','Cantidad de '+p.nombre);
            if(validar) editarCantidad.max=p.existencias;
            editarCantidad.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();editarCantidad.blur();}});
            editarCantidad.addEventListener('change',()=>{const n=Number(editarCantidad.value);if(!Number.isSafeInteger(n)||n<1){editarCantidad.value=x.cantidad;mostrarError('Introduce una cantidad entera mayor que cero.');return;}if(validar&&n>p.existencias){editarCantidad.value=x.cantidad;ofrecer(`Solicitaste ${n} piezas de ${p.nombre}. Solo hay ${p.existencias}.`,p.existencias,()=>{if(lista.includes(x)){x.cantidad=p.existencias;mostrarError('');render();}});return;}mostrarError('');x.cantidad=n;render();});
            fila.append(boton('icono_menos','Disminuir cantidad',()=>{x.cantidad--;render();},x.cantidad<=1),editarCantidad,boton('icono_mas','Aumentar cantidad',()=>{if(!validar || x.cantidad<p.existencias){x.cantidad++;render();}},validar && x.cantidad>=p.existencias),nodo('span','ml-auto font-bold',moneda(x.cantidad*x.precio_unitario)),boton('icono_eliminar','Eliminar producto',()=>{lista.splice(i,1);render();}));
            tarjeta.append(fila); cuerpo.append(tarjeta);
            Object.entries(x).forEach(([k,v])=>{const input=document.createElement('input');input.type='hidden';input.name=`${root.dataset.campo}[${i}][${k}]`;input.value=k==='precio_unitario'?Number(v).toFixed(2):v;campos.append(input);});
        });
        if(elegido && validar) cantidad.max=disponible(elegido);
        if(!panel.classList.contains('hidden')) filtrar();
        const subtotal=lista.reduce((s,x)=>s+x.cantidad*Math.round(x.precio_unitario*100),0)/100;
        document.dispatchEvent(new CustomEvent('productos-actualizados',{detail:{productos:lista,subtotal}}));
    };
    const agregar = () => {
        mostrarError(''); const p=elegido, n=Number(cantidad.value), v=Number(precio.value);
        if(!p) return mostrarError('Selecciona un producto.');
        if(!Number.isSafeInteger(n)||n<1) return mostrarError('Introduce una cantidad entera mayor que cero.');
        if(precio.value.trim()===''||!Number.isFinite(v)||v<0) return mostrarError('Introduce un precio válido.');
        if(validar && n>disponible(p)) return ofrecer(`Solicitaste ${n} piezas de ${p.nombre}. Solo quedan ${disponible(p)} disponibles para agregar.`,disponible(p),()=>{if(elegido===p){cantidad.value=String(disponible(p));agregar();}});
        const existente=lista.find(x=>x.producto_id===Number(p.id)); const unitario=Number(v.toFixed(2));
        if(existente && existente.precio_unitario!==unitario) return mostrarError('Este producto ya tiene otro precio. Elimínalo y agrégalo nuevamente si deseas cambiarlo.');
        if(existente) existente.cantidad+=n; else lista.push({producto_id:Number(p.id),cantidad:n,precio_unitario:unitario});
        limpiar(); buscar.value=''; cerrar(); render(); window.PapeleriaSonidos?.play('success'); estado.textContent = 'Agregado: ' + p.nombre + ' · ' + n + ' piezas'; escaner.focus();
    };
    const escaner = $('escanear_producto');
    const estado = $('estado_escaner');
    escaner.addEventListener('keydown', e => {
        if (e.key !== 'Enter' || e.isComposing) return;
        e.preventDefault();
        const codigo = escaner.value.trim();
        escaner.value = '';
        estado.textContent = '';
        mostrarError('');
        if (!codigo) return;
        const coincidencias = catalogo.filter(p => String(p.codigo ?? '').trim().toLowerCase() === codigo.toLowerCase());
        if (coincidencias.length !== 1) return mostrarError('Código no disponible o ambiguo: ' + codigo);
        const p = coincidencias[0];
        if (validar && disponible(p) <= 0) return mostrarError('Sin existencias disponibles: ' + p.nombre);
        const existente = lista.find(x => x.producto_id === Number(p.id));
        elegir(p, compra);
        if (existente) precio.value = existente.precio_unitario.toFixed(2);
        if (compra) {
            window.PapeleriaSonidos?.play('success');
            estado.textContent = 'Seleccionado: ' + p.nombre + '. Indica la cantidad y el precio.';
            cantidad.focus(); cantidad.select();
            return;
        }
        agregar();
        if (!error.textContent) estado.textContent = 'Agregado: ' + p.nombre;
        cerrar();
        escaner.focus();
    });
    buscar.addEventListener('focus',()=>{if(!elegido)filtrar();});
    buscar.addEventListener('input',()=>{limpiar();mostrarError('');filtrar();});
    buscar.addEventListener('keydown',e=>{
        if(e.key==='Escape'){cerrar();return;}
        if(!['ArrowDown','ArrowUp','Enter'].includes(e.key))return;
        e.preventDefault();
        if(e.key==='Enter' && elegido){if(compra){cantidad.focus();cantidad.select();}else{agregar();}return;}
        if(panel.classList.contains('hidden'))filtrar();
        const botones=Array.from(resultados.querySelectorAll('button:not(:disabled)'));
        if(e.key==='Enter'){
            const exacto=catalogo.find(p=>normal(p.codigo)===normal(buscar.value)&&normal(buscar.value)!=='');
            if(exacto){if(validar&&disponible(exacto)<=0){mostrarError('No quedan existencias disponibles.');return;}elegir(exacto, compra); const previo=lista.find(x=>x.producto_id===Number(exacto.id)); if(previo) precio.value=previo.precio_unitario.toFixed(2); if(compra){cantidad.focus();cantidad.select();}else{agregar();}}
            else if(cursor>=0)botones[cursor]?.click();else if(botones.length===1)botones[0].click();
            return;
        }
        if(!botones.length)return;
        cursor=Math.max(0,Math.min(botones.length-1,cursor+(e.key==='ArrowDown'?1:-1)));
        botones.forEach((b,i)=>{b.classList.toggle('ring-2',i===cursor);b.classList.toggle('ring-blue-500',i===cursor);});botones[cursor].scrollIntoView({block:'nearest'});
    });
    document.addEventListener('click',e=>{if(!root.contains(e.target))cerrar();});
    cantidad.addEventListener('keydown', e => { if(e.key==='Enter' && !e.isComposing){e.preventDefault(); if(elegido){precio.focus();precio.select();}} });
    precio.addEventListener('keydown', e => { if(e.key==='Enter' && !e.isComposing){e.preventDefault();agregar();} });
    $('boton_agregar_producto').addEventListener('click',agregar);
    anteriores.forEach(x=>{const p=producto(x.producto_id),n=Number(x.cantidad),v=Number(x.precio_unitario);if(p&&Number.isSafeInteger(n)&&n>0&&Number.isFinite(v)&&v>=0&&!lista.some(y=>y.producto_id===Number(p.id)))lista.push({producto_id:Number(p.id),cantidad:n,precio_unitario:Number(v.toFixed(2))});});
    root.closest('form')?.addEventListener('submit', e=>{if(compra && elegido){e.preventDefault();mostrarError('Agrega el producto seleccionado antes de registrar la compra.');cantidad.focus();}},true);
    render();
    queueMicrotask(render);
    window.addEventListener('load',()=>{document.dispatchEvent(new CustomEvent('productos-actualizados',{detail:{productos:lista,subtotal:lista.reduce((s,x)=>s+x.cantidad*Math.round(x.precio_unitario*100),0)/100}}));},{once:true});
});
</script>
