(() => {
    'use strict';
    const pending = new Map();
    let timer;
    const show = (message) => {
        clearTimeout(timer);
        const bar = document.getElementById('app-loading');
        if (!bar) return;
        bar.querySelector('.app-loading-label').textContent = message;
        bar.hidden = false;
        // A cancelled navigation must not leave a permanent overlay.
        timer = setTimeout(() => { bar.hidden = true; }, 30000);
    };
    const reset = () => {
        clearTimeout(timer);
        const bar = document.getElementById('app-loading');
        if (bar) bar.hidden = true;
        for (const [form, state] of pending) {
            form.removeAttribute('aria-busy');
            if (state.button) {
                state.button.classList.remove('app-submit-busy');
                state.button.removeAttribute('aria-disabled');
                if (state.label !== null) state.button.innerHTML = state.label;
            }
        }
        pending.clear();
    };
    const isLivewire = (form) => Array.from(form.attributes).some(a => a.name.startsWith('wire:submit'));
    window.addEventListener('submit', event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented || isLivewire(form) || form.hasAttribute('data-no-loading')) return;
        if (pending.has(form)) { event.preventDefault(); return; }
        const button = event.submitter;
        const target = button?.getAttribute('formtarget') || form.target;
        if (target && target !== '_self') return;
        const action = new URL(button?.getAttribute('formaction') || form.action, location.href);
        if (action.origin !== location.origin) return;
        const method = (button?.getAttribute('formmethod') || form.method).toLowerCase();
        if (method === 'dialog') return;
        const upload = Array.from(form.querySelectorAll('input[type=file]')).some(input => input.files?.length);
        const message = upload ? 'Subiendo archivos...' : method === 'get' ? 'Buscando...' : 'Procesando...';
        const label = button instanceof HTMLButtonElement ? button.innerHTML : null;
        pending.set(form, {button, label});
        form.setAttribute('aria-busy', 'true');
        if (button) {
            button.classList.add('app-submit-busy');
            button.setAttribute('aria-disabled', 'true');
            // Keep the submitter enabled so its name/value is submitted normally.
            if (label !== null) button.textContent = message;
        }
        show(message);
    });
    window.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const anchor = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!anchor || anchor.hasAttribute('download') || anchor.hasAttribute('data-no-loading') || anchor.hasAttribute('wire:navigate') || (anchor.target && anchor.target !== '_self')) return;
        const url = new URL(anchor.href, location.href);
        if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)) return;
        if (url.pathname === location.pathname && url.search === location.search && url.hash) return;
        show('Cargando...');
    });
    document.addEventListener('livewire:navigating', () => show('Cargando...'));
    document.addEventListener('livewire:navigated', reset);
    window.addEventListener('pageshow', reset);
    document.addEventListener('click', event => {
        const close = event.target instanceof Element ? event.target.closest('[data-toast-close]') : null;
        if (close) close.closest('.app-toast')?.remove();
    });
})();
