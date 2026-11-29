import Chart from 'chart.js/auto';

function iniciar() {
    const root = document.getElementById('dashboard-analytics');
    if (!root || root.dataset.ready) return;
    root.dataset.ready = '1';
    const data = JSON.parse(document.getElementById('analytics-data').textContent);
    const periodo = document.getElementById('analytics-periodo');
    const fechas = document.getElementById('analytics-fechas');
    const sincronizar = () => {
        const personalizado = periodo.value === 'personalizado';
        fechas.hidden = !personalizado;
        fechas.style.display = personalizado ? 'flex' : 'none';
        fechas.querySelectorAll('input').forEach(input => { input.disabled = !personalizado; input.required = personalizado; });
    };
    periodo.addEventListener('change', sincronizar);
    sincronizar();
    const moneda = new Intl.NumberFormat('es-MX', {style:'currency',currency:'MXN'});
    const charts = [];
    const colores = ['#10b981','#3b82f6','#8b5cf6','#f59e0b','#ec4899'];
    function crear(id, type, labels, datasets, dinero = true, horizontal = false) {
        const canvas = document.getElementById(id);
        if (!labels.length || (type === 'doughnut' && !datasets[0].data.some(Number))) {
            const p = document.createElement('p'); p.className = 'text-sm text-slate-500 text-center py-12'; p.textContent = 'Sin movimientos en este periodo.'; canvas.replaceWith(p); return;
        }
        const dark = document.documentElement.classList.contains('dark');
        const color = dark ? '#cbd5e1' : '#475569';
        const grid = dark ? '#334155' : '#e2e8f0';
        const options = {responsive:true, maintainAspectRatio:false, color, indexAxis:horizontal?'y':'x', animation:{duration:matchMedia('(prefers-reduced-motion: reduce)').matches?0:650}, plugins:{legend:{display:datasets.length>1||type==='doughnut',labels:{color,usePointStyle:true}},tooltip:{callbacks:{label:ctx=>`${ctx.dataset.label||ctx.label}: ${dinero?moneda.format(Number(ctx.raw)):Number(ctx.raw).toLocaleString('es-MX')}`}}}};
        if(type!=='doughnut') options.scales = {x:{ticks:{color,maxRotation:0,autoSkip:true},grid:{color:grid}},y:{beginAtZero:true,ticks:{color},grid:{color:grid}}};
        if(dinero && options.scales) options.scales.y.ticks.callback = v=>moneda.format(v);
        charts.push(new Chart(canvas,{type,data:{labels,datasets},options}));
    }
    const linea = (label, values, color) => ({label,data:values,borderColor:color,backgroundColor:color+'20',fill:true,tension:.32,pointRadius:2,borderWidth:2});
    crear('analytics-tendencia','line',data.tendencia.labels,[linea('Ventas',data.tendencia.ventas,colores[0]),linea('Compras',data.tendencia.compras,colores[1])]);
    crear('analytics-ganancia','line',data.tendencia.labels,[linea('Ganancia estimada',data.tendencia.ganancia,colores[2])]);
    crear('analytics-pagos','doughnut',data.pagos.map(p=>p.metodo_pago.charAt(0).toUpperCase()+p.metodo_pago.slice(1)),[{data:data.pagos.map(p=>Number(p.cantidad)),backgroundColor:data.pagos.map(p=>({efectivo:colores[0],tarjeta:colores[1],transferencia:colores[2]}[p.metodo_pago]||colores[3])),borderWidth:0,hoverOffset:5}],false);
    crear('analytics-productos','bar',data.productos.map(p=>p.nombre.length>25?p.nombre.slice(0,24)+'…':p.nombre),[{label:'Unidades',data:data.productos.map(p=>Number(p.unidades)),backgroundColor:colores[2],borderRadius:6}],false,true);
    new MutationObserver(()=>{
        const dark=document.documentElement.classList.contains('dark');
        const color=dark?'#cbd5e1':'#475569';
        charts.forEach(chart=>{chart.options.color=color;chart.options.plugins.legend.labels.color=color;Object.values(chart.options.scales||{}).forEach(axis=>{axis.ticks.color=color;axis.grid.color=dark?'#334155':'#e2e8f0';});chart.update('none');});
    }).observe(document.documentElement,{attributes:true,attributeFilter:['class']});
}
if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',iniciar); else iniciar();
