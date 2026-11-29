(() => {
    function prepararTablas() {
        const tablas = document.querySelectorAll(
            'main table:not(.sin-carrusel)'
        );

        tablas.forEach(tabla => {
            if (tabla.dataset.responsiveReady === 'true') {
                return;
            }

            if (tabla.querySelector('#cuerpo_productos')) {
                return;
            }

            const encabezados = Array.from(
                tabla.querySelectorAll('thead tr:last-child th')
            ).map(th => th.textContent.trim());

            if (!encabezados.length || !tabla.tBodies.length) {
                return;
            }

            tabla.dataset.responsiveReady = 'true';
            tabla.classList.add('tabla-responsiva');

            Array.from(tabla.tBodies).forEach(cuerpo => {
                Array.from(cuerpo.rows).forEach(fila => {
                    if (
                        fila.cells.length === 1 &&
                        fila.cells[0].colSpan > 1
                    ) {
                        fila.classList.add('tabla-vacia');
                        return;
                    }

                    Array.from(fila.cells).forEach((celda, i) => {
                        celda.dataset.label = encabezados[i] || '';
                    });
                });
            });

            const contenedor = document.createElement('div');
            contenedor.className = 'tabla-carrusel-contenedor';

            tabla.parentNode.insertBefore(contenedor, tabla);

            const controles = document.createElement('div');
            controles.className = 'tabla-carrusel-controles';

            controles.innerHTML = `
                <span class="tabla-carrusel-indicador"></span>

                <div class="tabla-carrusel-botones">
                    <button type="button"
                        data-direction="-1"
                        aria-label="Registro anterior">
                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                    </button>

                    <button type="button"
                        data-direction="1"
                        aria-label="Registro siguiente">
                        <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            `;

            contenedor.appendChild(controles);
            contenedor.appendChild(tabla);

            const cuerpo = tabla.tBodies[0];

            const filas = Array.from(cuerpo.rows).filter(
                fila => !fila.classList.contains('tabla-vacia')
            );

            const indicador = controles.querySelector(
                '.tabla-carrusel-indicador'
            );

            const anterior = controles.querySelector(
                '[data-direction="-1"]'
            );

            const siguiente = controles.querySelector(
                '[data-direction="1"]'
            );

            let actual = 0;

            function actualizar() {
                if (!filas.length) {
                    controles.hidden = true;
                    return;
                }

                const inicio = cuerpo.getBoundingClientRect().left;

                actual = filas.reduce((mejor, fila, i) => {
                    const distancia = Math.abs(
                        fila.getBoundingClientRect().left - inicio
                    );

                    const distanciaMejor = Math.abs(
                        filas[mejor].getBoundingClientRect().left - inicio
                    );

                    return distancia < distanciaMejor ? i : mejor;
                }, 0);

                indicador.textContent =
                    `Registro ${actual + 1} de ${filas.length}`;

                anterior.disabled = actual === 0;

                siguiente.disabled =
                    actual === filas.length - 1;
            }

            controles.querySelectorAll('button').forEach(boton => {
                boton.addEventListener('click', () => {
                    const direccion = Number(
                        boton.dataset.direction
                    );

                    const destino = Math.max(
                        0,
                        Math.min(
                            filas.length - 1,
                            actual + direccion
                        )
                    );

                    const desplazamiento =
                        filas[destino].getBoundingClientRect().left -
                        cuerpo.getBoundingClientRect().left;

                    cuerpo.scrollBy({
                        left: desplazamiento,
                        behavior: 'smooth'
                    });
                });
            });

            cuerpo.addEventListener('scroll', actualizar, {
                passive: true
            });

            window.addEventListener('resize', actualizar);

            actualizar();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            prepararTablas
        );
    } else {
        prepararTablas();
    }

    document.addEventListener(
        'livewire:navigated',
        prepararTablas
    );
})();