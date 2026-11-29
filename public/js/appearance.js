(() => {
    const root = document.documentElement;
    const media = window.matchMedia('(prefers-color-scheme: dark)');
    const key = 'papeleria.apariencia';

    function obtener() {
        try {
            const valor = localStorage.getItem(key);

            return ['dark', 'light', 'system'].includes(valor)
                ? valor
                : 'dark';
        } catch {
            return 'dark';
        }
    }

    function aplicar(modo) {
        const oscuro =
            modo === 'dark' ||
            (modo === 'system' && media.matches);

        root.classList.toggle('dark', oscuro);
        root.dataset.appearance = modo;
        root.style.colorScheme = oscuro ? 'dark' : 'light';

        const meta = document.querySelector(
            'meta[name="theme-color"]'
        );

        if (meta) {
            meta.content = oscuro ? '#0f172a' : '#f8fafc';
        }

        window.dispatchEvent(
            new CustomEvent('appearance-changed', {
                detail: { modo, oscuro }
            })
        );
    }

    window.PapeleriaAppearance = {
        get: obtener,

        set(modo) {
            if (!['dark', 'light', 'system'].includes(modo)) {
                return;
            }

            try {
                localStorage.setItem(key, modo);
            } catch {}

            aplicar(modo);
        },

        toggle() {
            this.set(
                root.classList.contains('dark')
                    ? 'light'
                    : 'dark'
            );
        }
    };

    aplicar(obtener());

    media.addEventListener('change', () => {
        if (obtener() === 'system') {
            aplicar('system');
        }
    });

    window.addEventListener('storage', (event) => {
        if (event.key === key) {
            aplicar(obtener());
        }
    });
})();