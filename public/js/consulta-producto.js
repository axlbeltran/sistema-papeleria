(() => {
    const modal = document.getElementById('consulta-producto');
    if (!modal) return;
    const el = id => document.getElementById('consulta-' + id);
    const input = el('codigo'), estado = el('estado'), resultado = el('resultado'), imagen = el('imagen');
    let controller;
    document.addEventListener('click', e => {
        if (e.target.closest('[data-consulta-abrir]')) {
            if (!modal.open) modal.showModal();
            input.focus(); input.select();
        }
        if (e.target.closest('[data-consulta-cerrar]')) modal.close();
    });
    modal.addEventListener('close', () => controller?.abort());
    imagen.addEventListener('error', () => { imagen.hidden = true; });
    el('form').addEventListener('submit', async e => {
        e.preventDefault();
        const codigo = input.value.trim();
        if (!codigo) return;
        controller?.abort();
        const actual = new AbortController(); controller = actual;
        resultado.hidden = true; estado.textContent = 'Consultando...';
        try {
            const url = new URL(modal.dataset.url, location.href);
            url.searchParams.set('codigo', codigo);
            const r = await fetch(url, {headers:{Accept:'application/json'}, cache:'no-store', signal:actual.signal});
            if (!r.ok) throw new Error(r.status === 404 ? 'Producto no encontrado o inactivo.' : 'No se pudo consultar el producto.');
            const d = await r.json();
            if (controller !== actual) return;
            el('nombre').textContent = d.nombre;
            el('detalle').textContent = [d.codigo,d.marca,d.categoria].filter(Boolean).join(' · ');
            el('precio').textContent = new Intl.NumberFormat('es-MX',{style:'currency',currency:'MXN'}).format(d.precio);
            el('stock').textContent = d.stock + ' piezas'; el('minimo').textContent = d.minimo + ' piezas';
            imagen.hidden = !d.imagen; if(d.imagen) imagen.src = d.imagen; else imagen.removeAttribute('src');
            resultado.hidden = false;
            window.PapeleriaSonidos?.play(d.stock <= d.minimo ? 'warning' : 'success');
            estado.textContent = d.stock <= 0 ? 'Agotado' : d.stock <= d.minimo ? 'Stock bajo' : 'Disponible para venta';
        } catch(err) { if (err.name !== 'AbortError' && controller === actual) { estado.textContent = err.message; window.PapeleriaSonidos?.play('error'); } }
        finally { if (controller === actual && modal.open) { input.focus(); input.select(); } }
    });
})();
