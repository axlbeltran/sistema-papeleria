(() => {
    const root = document.documentElement;
    const key = 'papeleria.navegacion';

    function obtener() {
        try {
            return localStorage.getItem(key) === 'top'
                ? 'top'
                : 'left';
        } catch {
            return 'left';
        }
    }

    function aplicar(posicion) {
        root.dataset.navigation = posicion;

        window.dispatchEvent(
            new CustomEvent('navigation-changed', {
                detail: { posicion }
            })
        );
    }

    window.PapeleriaNavigation = {
        get: obtener,

        set(posicion) {
            if (!['left', 'top'].includes(posicion)) {
                return;
            }

            try {
                localStorage.setItem(key, posicion);
            } catch {}

            aplicar(posicion);
        },

        toggle() {
            this.set(
                obtener() === 'left' ? 'top' : 'left'
            );
        }
    };

    aplicar(obtener());

    window.addEventListener('storage', (event) => {
        if (event.key === key) {
            aplicar(obtener());
        }
    });
})();