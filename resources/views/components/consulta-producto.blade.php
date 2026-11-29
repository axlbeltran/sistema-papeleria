<dialog id="consulta-producto" class="w-[calc(100%-2rem)] max-w-lg rounded-2xl border border-slate-200 bg-white p-5 text-slate-900 shadow-xl backdrop:bg-black/60 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" data-url="{{ route('consulta.producto') }}">
    <div class="mb-4 flex items-center justify-between gap-3"><h2 class="flex items-center gap-2 text-lg font-bold"><x-icon name="barcode" /> Consulta rápida de producto</h2><button type="button" data-consulta-cerrar aria-label="Cerrar"><x-icon name="close" /></button></div>
    <form data-no-loading id="consulta-form" class="flex gap-2">
        <input id="consulta-codigo" aria-label="Código de producto" type="text" autocomplete="off" required maxlength="255" placeholder="Escanea o escribe el código" class="min-w-0 flex-1 rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-800">
        <button type="submit" class="rounded-xl bg-blue-600 px-3 text-white">Buscar</button>
    </form>
    <p id="consulta-estado" role="status" class="mt-3 text-sm"></p>
    <div id="consulta-resultado" hidden class="mt-4 space-y-3">
        <div class="flex items-center gap-4"><img id="consulta-imagen" hidden alt="Fotografía del producto" class="h-20 w-20 rounded-xl object-contain"><div><h3 id="consulta-nombre" class="text-xl font-bold"></h3><p id="consulta-detalle" class="text-sm text-slate-500 dark:text-slate-400"></p><p id="consulta-precio" class="text-2xl font-bold text-emerald-600 dark:text-emerald-400"></p></div></div>
        <div class="grid grid-cols-2 gap-3"><div class="rounded-xl border p-3 dark:border-slate-700">Existencias<p id="consulta-stock" class="text-xl font-bold"></p></div><div class="rounded-xl border p-3 dark:border-slate-700">Stock mínimo<p id="consulta-minimo" class="text-xl font-bold"></p></div></div>
    </div>
</dialog>
