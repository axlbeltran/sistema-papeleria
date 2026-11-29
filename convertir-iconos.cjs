const fs = require('fs');
const path = require('path');

const raiz = path.join(__dirname, 'resources', 'views');

const respaldo = path.join(
    __dirname,
    'backups',
    'svg-' + new Date().toISOString().replace(/[:.]/g, '-')
);

const iconos = {
    '👨‍💼': 'briefcase',
    '🏷️': 'category',
    '🏷': 'category',
    '📦': 'package',
    '👤': 'user',
    '👥': 'users',
    '🚚': 'truck',
    '🛒': 'cart',
    '💳': 'card',
    '💰': 'dollar',
    '💵': 'money',
    '🧾': 'receipt',
    '📅': 'calendar',
    '📊': 'chart',
    '📈': 'trend',
    '⚠️': 'alert',
    '⚠': 'alert',
    '⛔': 'ban',
    '✏️': 'edit',
    '✏': 'edit',
    '🔎': 'search',
    '🔍': 'search',
    '📱': 'mobile',
    '☎️': 'phone',
    '☎': 'phone',
    '📞': 'phone',
    '✉️': 'mail',
    '✉': 'mail',
    '📍': 'location',
    '📝': 'document',
    '📑': 'clipboard',
    '🖼️': 'image',
    '🖼': 'image',
    '📷': 'camera',
    '🏢': 'building',
    '🏦': 'bank',
    '🖨️': 'printer',
    '🖨': 'printer',
    '💡': 'lightbulb',
    '🪪': 'identification',
    '👔': 'briefcase',
    '👋': 'hand',
    '🏠': 'home',
    '⚡': 'bolt',
    '⚙️': 'settings',
    '🚪': 'logout',
    '📚': 'document',
    '🗑️': 'trash',
    '🗑': 'trash',
    '👁️': 'eye',
    '➕': 'plus',
    '❌': 'close',
    '✕': 'close',
    '✖': 'close',
    '✓': 'check',
    '✔️': 'check',
    '✔': 'check',
    '✅': 'check-circle'
};

const escapar = texto =>
    texto.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

const patron = new RegExp(
    Object.keys(iconos)
        .sort((a, b) => b.length - a.length)
        .map(escapar)
        .join('|'),
    'gu'
);

const carpetas = [
    'categorias',
    'productos',
    'clientes',
    'proveedores',
    'compras',
    'ventas'
];

const archivos = [
    path.join(raiz, 'dashboard.blade.php')
];

for (const carpeta of carpetas) {
    const directorio = path.join(raiz, carpeta);

    if (!fs.existsSync(directorio)) {
        continue;
    }

    for (const archivo of fs.readdirSync(directorio)) {
        if (archivo.endsWith('.blade.php')) {
            archivos.push(path.join(directorio, archivo));
        }
    }
}

let totalArchivos = 0;
let totalIconos = 0;

for (const archivo of archivos) {
    if (!fs.existsSync(archivo)) {
        continue;
    }

    const original = fs.readFileSync(archivo, 'utf8');

    let cantidad = 0;

    let contenido = original.replace(
        /(['"]icono['"]\s*=>\s*)(['"])(.*?)\2/gu,
        (completo, inicio, comilla, valor) => {
            if (!iconos[valor]) {
                return completo;
            }

            cantidad++;

            return inicio + comilla +
                iconos[valor] + comilla;
        }
    );

    contenido = contenido.replace(
        /\{\{\s*(\$(?:estilosMetodo|datosMetodo)\[['"]icono['"]\])\s*\}\}/g,
        (completo, variable) =>
            `<x-icon :name="${variable}" class="icono-sistema" />`
    );

    contenido = contenido.replace(
        /(<script\b[\s\S]*?<\/script>|<style\b[\s\S]*?<\/style>|@php\b[\s\S]*?@endphp|\{\{--[\s\S]*?--\}\}|\{\{[\s\S]*?\}\}|<[^>]+>)|([^<]+)/giu,
        (completo, protegido, texto) => {
            if (protegido || !texto) {
                return completo;
            }

            return texto.replace(patron, emoji => {
                cantidad++;

                return `<x-icon name="${iconos[emoji]}" class="icono-sistema" />`;
            });
        }
    );

    if (contenido === original) {
        continue;
    }

    const relativo = path.relative(raiz, archivo);
    const destino = path.join(respaldo, relativo);

    fs.mkdirSync(path.dirname(destino), {
        recursive: true
    });

    fs.writeFileSync(destino, original, 'utf8');
    fs.writeFileSync(archivo, contenido, 'utf8');

    totalArchivos++;
    totalIconos += cantidad;

    console.log(
        `[OK] ${relativo}: ${cantidad} iconos`
    );
}

console.log('\nConversion terminada');
console.log(`Archivos modificados: ${totalArchivos}`);
console.log(`Iconos sustituidos: ${totalIconos}`);
console.log(`Respaldo: ${respaldo}`);