(() => {
const panel = document.getElementById('etiquetas-producto');
if (!panel) return;
const patterns = ["212222", "222122", "222221", "121223", "121322", "131222", "122213", "122312", "132212", "221213", "221312", "231212", "112232", "122132", "122231", "113222", "123122", "123221", "223211", "221132", "221231", "213212", "223112", "312131", "311222", "321122", "321221", "312212", "322112", "322211", "212123", "212321", "232121", "111323", "131123", "131321", "112313", "132113", "132311", "211313", "231113", "231311", "112133", "112331", "132131", "113123", "113321", "133121", "313121", "211331", "231131", "213113", "213311", "213131", "311123", "311321", "331121", "312113", "312311", "332111", "314111", "221411", "431111", "111224", "111422", "121124", "121421", "141122", "141221", "112214", "112412", "122114", "122411", "142112", "142211", "241211", "221114", "413111", "241112", "134111", "111242", "121142", "121241", "114212", "124112", "124211", "411212", "421112", "421211", "212141", "214121", "412121", "111143", "111341", "131141", "114113", "114311", "411113", "411311", "113141", "114131", "311141", "411131", "211412", "211214", "211232", "2331112"];
const error = document.getElementById('etiqueta-error');
const button = document.getElementById('etiqueta-imprimir');
const code = panel.dataset.codigo;
function label(doc) {
 const el = doc.createElement('div'); el.className='pap-label';
 const name = doc.createElement('div'); name.textContent=panel.dataset.nombre; el.append(name);
 const values = [104, ...Array.from(code,c=>c.charCodeAt(0)-32)];
 let sum=104; for(let i=1;i<values.length;i++) sum+=i*values[i];
 values.push(sum%103,106);
 const svg=doc.createElementNS('http://www.w3.org/2000/svg','svg');
 let x=10;
 for(const value of values){ let bar=true; for(const width of patterns[value]){const w=Number(width); if(bar){const r=doc.createElementNS(svg.namespaceURI,'rect');r.setAttribute('x',x);r.setAttribute('y',0);r.setAttribute('width',w);r.setAttribute('height',60);r.setAttribute('fill','black');svg.append(r);}x+=w;bar=!bar;}}
 svg.setAttribute('viewBox',`0 0 ${x+10} 60`);svg.setAttribute('width',`${(x+10)*0.33}mm`);svg.setAttribute('height','20mm');svg.style.display='block';svg.style.background='white';svg.style.margin='auto';el.append(svg);
 const text=doc.createElement('div');text.textContent=code;el.append(text);
 const price=doc.createElement('strong');price.textContent='$'+panel.dataset.precio+' MXN';el.append(price);
 el.style.cssText='background:white;color:black;text-align:center;padding:3mm;width:max-content;max-width:100%;font:12px Arial;break-inside:avoid;overflow-wrap:anywhere';return el;
}
if(!/^[\x20-\x7E]{2,50}$/.test(code)){error.textContent='Este código contiene caracteres no compatibles con Code 128 B.';button.disabled=true;return;}
document.getElementById('etiqueta-preview').append(label(document));
button.addEventListener('click',()=>{
 const n=Number(document.getElementById('etiqueta-cantidad').value);if(!Number.isInteger(n)||n<1||n>100){error.textContent='Indica entre 1 y 100 etiquetas.';return;}
 error.textContent='';const w=window.open('','_blank');if(!w){error.textContent='Permite ventanas emergentes o imprime desde el navegador de la computadora.';return;}
 w.document.title='Etiquetas';const style=w.document.createElement('style');style.textContent='@page{margin:8mm}body{display:flex;flex-wrap:wrap;gap:3mm;align-items:flex-start} .pap-label{border:1px dashed #aaa;box-sizing:border-box}';w.document.head.append(style);
 for(let i=0;i<n;i++)w.document.body.append(label(w.document));w.focus();w.print();
});
})();
