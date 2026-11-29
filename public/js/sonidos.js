(() => {
    'use strict';

    if (window.PapeleriaSonidos) return;

    const key = 'papeleria.sonidos';

    let enabled = true;
    let ctx;
    let masterGain;
    let noiseBuffer;
    let last = -Infinity;

    try {
        enabled = localStorage.getItem(key) !== 'off';
    } catch (_) {}

    const sync = () => {
        document.querySelectorAll('[data-sonido-toggle]').forEach(b => {
            b.setAttribute('aria-pressed', String(enabled));

            b.title = enabled
                ? 'Silenciar sonidos'
                : 'Activar sonidos';

            const onEl = b.querySelector('[data-sonido-on]');
            const offEl = b.querySelector('[data-sonido-off]');

            if (onEl) {
                onEl.style.display = enabled ? '' : 'none';
            }

            if (offEl) {
                offEl.style.display = enabled ? 'none' : '';
            }
        });

        if (masterGain && ctx) {
            masterGain.gain.setTargetAtTime(
                enabled ? 0.85 : 0,
                ctx.currentTime,
                0.015
            );
        }
    };

    const createNoiseBuffer = context => {
        const length = Math.floor(context.sampleRate * 0.65);

        const buffer = context.createBuffer(
            1,
            length,
            context.sampleRate
        );

        const data = buffer.getChannelData(0);

        for (let i = 0; i < length; i++) {
            data[i] = Math.random() * 2 - 1;
        }

        return buffer;
    };

    const ensureGraph = () => {
        const AudioCtx =
            window.AudioContext ||
            window.webkitAudioContext;

        if (!AudioCtx) return false;

        if (!ctx) {
            ctx = new AudioCtx();

            masterGain = ctx.createGain();

            masterGain.gain.value = enabled ? 0.85 : 0;

            const compressor = ctx.createDynamicsCompressor();

            compressor.threshold.value = -12;
            compressor.knee.value = 15;
            compressor.ratio.value = 4;
            compressor.attack.value = 0.003;
            compressor.release.value = 0.15;

            masterGain.connect(compressor);
            compressor.connect(ctx.destination);

            noiseBuffer = createNoiseBuffer(ctx);
        }

        if (ctx.state === 'suspended') {
            ctx.resume().catch(() => {});
        }

        return true;
    };

    const unlock = () => {
        if (!enabled) return;

        try {
            ensureGraph();
        } catch (_) {}
    };

    const tone = ({
        startAt,
        freq,
        endFreq = null,
        duration = 0.12,
        attack = 0.008,
        peak = 0.45,
        type = 'sine',
        cutoff = 2400
    }) => {
        const osc = ctx.createOscillator();
        const filter = ctx.createBiquadFilter();
        const gain = ctx.createGain();

        osc.type = type;

        osc.frequency.setValueAtTime(
            Math.max(20, freq),
            startAt
        );

        if (endFreq && endFreq !== freq) {
            osc.frequency.exponentialRampToValueAtTime(
                Math.max(20, endFreq),
                startAt + duration
            );
        }

        filter.type = 'lowpass';

        filter.frequency.setValueAtTime(
            cutoff,
            startAt
        );

        filter.Q.value = 0.8;

        const attackEnd =
            startAt + Math.min(attack, duration * 0.25);

        const releaseStart =
            startAt + duration * 0.72;

        gain.gain.setValueAtTime(
            0.0001,
            startAt
        );

        gain.gain.linearRampToValueAtTime(
            peak,
            attackEnd
        );

        gain.gain.setValueAtTime(
            peak * 0.85,
            releaseStart
        );

        gain.gain.exponentialRampToValueAtTime(
            0.0001,
            startAt + duration
        );

        osc.connect(filter);
        filter.connect(gain);
        gain.connect(masterGain);

        osc.start(startAt);

        osc.stop(
            startAt + duration + 0.015
        );

        osc.onended = () => {
            osc.disconnect();
            filter.disconnect();
            gain.disconnect();
        };
    };

    const slide = ({
        startAt,
        startFreq = 350,
        endFreq = 1400,
        duration = 0.25,
        peak = 0.45,
        q = 2.2
    }) => {
        if (!noiseBuffer) return;

        const src = ctx.createBufferSource();
        const filter = ctx.createBiquadFilter();
        const gain = ctx.createGain();

        src.buffer = noiseBuffer;

        filter.type = 'bandpass';

        filter.frequency.setValueAtTime(
            startFreq,
            startAt
        );

        filter.frequency.exponentialRampToValueAtTime(
            Math.max(40, endFreq),
            startAt + duration
        );

        filter.Q.value = q;

        gain.gain.setValueAtTime(
            0.0001,
            startAt
        );

        gain.gain.linearRampToValueAtTime(
            peak,
            startAt + duration * 0.35
        );

        gain.gain.exponentialRampToValueAtTime(
            0.0001,
            startAt + duration
        );

        src.connect(filter);
        filter.connect(gain);
        gain.connect(masterGain);

        src.start(startAt);

        src.stop(
            startAt + duration + 0.02
        );

        src.onended = () => {
            src.disconnect();
            filter.disconnect();
            gain.disconnect();
        };
    };

    const play = (type = 'success', meta = {}) => {
        if (!enabled) return;

        try {
            if (!ensureGraph()) return;
        } catch (_) {
            return;
        }

        if (ctx.state !== 'running') return;

        const timestamp = performance.now();

        if (timestamp - last < 45) return;

        last = timestamp;

        const now = ctx.currentTime + 0.005;

        switch (type) {
            case 'theme': {
                const toDark = meta.mode === 'dark';

                slide({
                    startAt: now,
                    startFreq: toDark ? 1800 : 300,
                    endFreq: toDark ? 250 : 2100,
                    duration: 0.32,
                    peak: 0.60,
                    q: 1.8
                });

                tone({
                    startAt: now + 0.025,
                    freq: toDark ? 780 : 350,
                    endFreq: toDark ? 280 : 980,
                    duration: 0.28,
                    peak: 0.32,
                    type: 'sine',
                    cutoff: 2400
                });

                break;
            }

            case 'layout': {
                const toLeft = meta.position === 'left';

                slide({
                    startAt: now,
                    startFreq: toLeft ? 1600 : 400,
                    endFreq: toLeft ? 350 : 1800,
                    duration: 0.25,
                    peak: 0.50,
                    q: 2
                });

                tone({
                    startAt: now + 0.025,
                    freq: toLeft ? 700 : 400,
                    endFreq: toLeft ? 350 : 800,
                    duration: 0.19,
                    peak: 0.24,
                    type: 'sine'
                });

                break;
            }

            case 'nav':
                tone({
                    startAt: now,
                    freq: 620,
                    endFreq: 850,
                    duration: 0.10,
                    attack: 0.004,
                    peak: 0.38,
                    type: 'sine',
                    cutoff: 2400
                });

                break;

            case 'open':
                slide({
                    startAt: now,
                    startFreq: 450,
                    endFreq: 1800,
                    duration: 0.19,
                    peak: 0.35,
                    q: 2
                });

                tone({
                    startAt: now,
                    freq: 480,
                    endFreq: 850,
                    duration: 0.16,
                    peak: 0.40,
                    type: 'sine',
                    cutoff: 2600
                });

                break;

            case 'close':
                slide({
                    startAt: now,
                    startFreq: 1500,
                    endFreq: 250,
                    duration: 0.22,
                    peak: 0.42,
                    q: 2.2
                });

                tone({
                    startAt: now,
                    freq: 650,
                    endFreq: 280,
                    duration: 0.17,
                    peak: 0.28,
                    type: 'sine',
                    cutoff: 1800
                });

                break;

            case 'click':
                tone({
                    startAt: now,
                    freq: 900,
                    endFreq: 700,
                    duration: 0.065,
                    attack: 0.003,
                    peak: 0.22,
                    type: 'sine'
                });

                break;

            case 'scan':
                tone({
                    startAt: now,
                    freq: 1480,
                    duration: 0.13,
                    attack: 0.003,
                    peak: 0.55,
                    type: 'triangle',
                    cutoff: 3500
                });

                break;

            case 'success':
                tone({
                    startAt: now,
                    freq: 880,
                    duration: 0.14,
                    peak: 0.55,
                    type: 'triangle',
                    cutoff: 3000
                });

                tone({
                    startAt: now + 0.17,
                    freq: 1318.5,
                    duration: 0.18,
                    peak: 0.55,
                    type: 'triangle',
                    cutoff: 3200
                });

                break;

            case 'saved':
                [587.33, 783.99, 1046.5].forEach(
                    (hz, idx) => {
                        tone({
                            startAt: now + idx * 0.15,
                            freq: hz,
                            duration: idx === 2
                                ? 0.25
                                : 0.13,
                            peak: 0.50,
                            type: 'triangle',
                            cutoff: 2800
                        });
                    }
                );

                break;

            case 'warning':
            case 'lowStock':
                [0, 0.23, 0.46].forEach(delay => {
                    tone({
                        startAt: now + delay,
                        freq: 620,
                        duration: 0.17,
                        peak: 0.55,
                        type: 'triangle',
                        cutoff: 2200
                    });
                });

                break;

            case 'delete':
                tone({
                    startAt: now,
                    freq: 540,
                    endFreq: 180,
                    duration: 0.28,
                    peak: 0.50,
                    type: 'triangle',
                    cutoff: 1600
                });

                slide({
                    startAt: now,
                    startFreq: 1100,
                    endFreq: 180,
                    duration: 0.25,
                    peak: 0.35,
                    q: 2
                });

                break;

            case 'error':
                [0, 0.38].forEach(delay => {
                    tone({
                        startAt: now + delay,
                        freq: 420,
                        endFreq: 380,
                        duration: 0.27,
                        attack: 0.008,
                        peak: 0.70,
                        type: 'triangle',
                        cutoff: 2000
                    });
                });

                break;

            case 'notification':
                tone({
                    startAt: now,
                    freq: 1046.5,
                    duration: 0.12,
                    peak: 0.42,
                    type: 'sine'
                });

                tone({
                    startAt: now + 0.14,
                    freq: 1318.5,
                    duration: 0.20,
                    peak: 0.40,
                    type: 'sine'
                });

                break;

            case 'print':
                [440, 660, 880].forEach((hz, idx) => {
                    tone({
                        startAt: now + idx * 0.09,
                        freq: hz,
                        duration: 0.08,
                        peak: 0.35,
                        type: 'triangle'
                    });
                });

                break;

            default:
                break;
        }
    };

    const setEnabled = value => {
        enabled = Boolean(value);

        try {
            localStorage.setItem(
                key,
                enabled ? 'on' : 'off'
            );
        } catch (_) {}

        sync();

        if (enabled) unlock();
    };

    window.PapeleriaSonidos = {
        play,
        setEnabled,

        isEnabled() {
            return enabled;
        },

        setVolume(value) {
            const volume = Number(value);

            if (!Number.isFinite(volume)) return;

            if (masterGain && ctx && enabled) {
                masterGain.gain.setTargetAtTime(
                    Math.max(0, Math.min(1, volume)),
                    ctx.currentTime,
                    0.02
                );
            }
        }
    };

    document.addEventListener(
        'pointerdown',
        unlock,
        true
    );

    document.addEventListener(
        'keydown',
        unlock,
        true
    );

    document.addEventListener('click', e => {
        if (!(e.target instanceof Element)) return;

        const button = e.target.closest(
            '[data-sonido-toggle]'
        );

        if (!button) return;

        setEnabled(!enabled);

        if (enabled && ctx) {
            ctx.resume()
                .then(() => play('success'))
                .catch(() => {});
        }
    });

    window.addEventListener('storage', e => {
        if (e.key === key) {
            enabled = e.newValue !== 'off';
            sync();
        }
    });

    let ultimoOscuro =
        document.documentElement.classList.contains('dark');

    let ultimoTema =
        document.documentElement.dataset.appearance ||
        '';

    let ultimaPosicion =
        document.documentElement.dataset.navigation ||
        '';

    const comprobarTema = () => {
        const oscuro =
            document.documentElement.classList.contains('dark');

        const tema =
            document.documentElement.dataset.appearance ||
            '';

        if (
            oscuro === ultimoOscuro &&
            tema === ultimoTema
        ) return;

        ultimoOscuro = oscuro;
        ultimoTema = tema;

        play('theme', {
            mode: oscuro ? 'dark' : 'light'
        });
    };

    const comprobarNavegacion = () => {
        const posicion =
            document.documentElement.dataset.navigation ||
            '';

        if (posicion === ultimaPosicion) return;

        ultimaPosicion = posicion;

        play('layout', {
            position: posicion
        });
    };

    window.addEventListener(
        'appearance-changed',
        comprobarTema
    );

    window.addEventListener(
        'navigation-changed',
        comprobarNavegacion
    );

    const observerTema = new MutationObserver(() => {
        comprobarTema();
        comprobarNavegacion();
    });

    observerTema.observe(
        document.documentElement,
        {
            attributes: true,

            attributeFilter: [
                'class',
                'data-appearance',
                'data-navigation'
            ]
        }
    );

    let navegando = false;

    document.addEventListener('click', e => {
        const target = e.target;

        if (!(target instanceof Element)) return;

        if (
            target.closest('[data-sonido-toggle]') ||
            target.closest('[data-sin-sonido]') ||
            target.closest('[disabled]') ||
            target.closest('[aria-disabled="true"]')
        ) return;

        const sonidoPersonalizado = target.closest(
            '[data-sonido]'
        );

        if (sonidoPersonalizado) {
            play(
                sonidoPersonalizado.dataset.sonido
            );

            return;
        }

        if (
            target.closest('[data-consulta-abrir]') ||
            target.closest('[data-consulta-open]') ||
            target.closest('[data-modal-open]')
        ) {
            play('open');
            return;
        }

        if (
            target.closest('[data-consulta-cerrar]') ||
            target.closest('[data-consulta-close]') ||
            target.closest('[data-modal-close]') ||
            target.closest('[data-toast-close]')
        ) {
            play('close');
            return;
        }

        const enlace = target.closest('a[href]');

        if (!enlace || e.defaultPrevented) return;

        if (
            e.ctrlKey ||
            e.shiftKey ||
            e.altKey ||
            e.metaKey ||
            e.button !== 0 ||
            enlace.hasAttribute('download') ||
            (enlace.target && enlace.target !== '_self')
        ) return;

        const href = enlace.getAttribute('href');

        if (
            !href ||
            href.startsWith('#') ||
            href.startsWith('javascript:')
        ) return;

        let url;

        try {
            url = new URL(
                enlace.href,
                location.href
            );
        } catch (_) {
            return;
        }

        if (url.origin !== location.origin) return;

        if (url.href === location.href) return;

        if (
            url.pathname === location.pathname &&
            url.search === location.search &&
            url.hash
        ) return;

        const formulario =
            /\/(create|edit)\/?$/.test(url.pathname);

        const esModulo =
            /\/(dashboard|productos|categorias|clientes|proveedores|compras|ventas|caja|profile)(\/|$)/
                .test(url.pathname);

        if (!formulario && !esModulo) return;

        if (
            enlace.hasAttribute('wire:navigate') ||
            enlace.hasAttribute('wire:navigate.hover')
        ) {
            play(formulario ? 'open' : 'nav');
            return;
        }

        if (
            !enabled ||
            !ctx ||
            ctx.state !== 'running'
        ) return;

        e.preventDefault();

        if (navegando) return;

        navegando = true;

        play(formulario ? 'open' : 'nav');

        setTimeout(() => {
            window.location.assign(url.href);
        }, formulario ? 210 : 120);
    });

    document.addEventListener('close', e => {
        if (e.target instanceof HTMLDialogElement) {
            play('close');
        }
    }, true);

    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') return;

        const consulta = document.getElementById(
            'consulta-producto'
        );

        if (
            consulta &&
            !consulta.hidden &&
            consulta.getClientRects().length > 0 &&
            !consulta.classList.contains('hidden') &&
            !(consulta instanceof HTMLDialogElement)
        ) {
            play('close');
        }
    });

    window.addEventListener('beforeprint', () => {
        play('print');
    });

    const notificacionesProcesadas = new WeakSet();

    let sonidoPendiente = null;

    const revisarNotificaciones = () => {
        document.querySelectorAll('.app-toast').forEach(toast => {
            if (notificacionesProcesadas.has(toast)) {
                return;
            }

            notificacionesProcesadas.add(toast);

            if (toast.classList.contains('app-toast-error')) {
                sonidoPendiente = 'error';
            } else if (
                toast.classList.contains('app-toast-success') &&
                sonidoPendiente !== 'error'
            ) {
                const mensaje =
                    toast.textContent.toLowerCase();

                sonidoPendiente =
                    mensaje.includes('eliminado')
                        ? 'delete'
                        : 'saved';
            }
        });

        reproducirPendiente();
    };

    const reproducirPendiente = () => {
        if (!enabled) {
            sonidoPendiente = null;
            return;
        }

        if (
            !sonidoPendiente ||
            !ctx ||
            ctx.state !== 'running'
        ) return;

        const sonido = sonidoPendiente;

        sonidoPendiente = null;

        play(sonido);
    };

    const desbloquearPendientes = () => {
        if (!enabled) return;

        unlock();

        if (ctx) {
            ctx.resume()
                .then(reproducirPendiente)
                .catch(() => {});
        }
    };

    document.addEventListener(
        'pointerdown',
        desbloquearPendientes,
        true
    );

    document.addEventListener(
        'keydown',
        desbloquearPendientes,
        true
    );

    const observerNotificaciones =
        new MutationObserver(records => {
            const hayNotificaciones = records.some(record =>
                Array.from(record.addedNodes).some(node =>
                    node instanceof Element &&
                    (
                        node.matches('.app-toast') ||
                        node.querySelector('.app-toast')
                    )
                )
            );

            if (hayNotificaciones) {
                revisarNotificaciones();
            }
        });

    const iniciar = () => {
        sync();

        if (document.body) {
            observerNotificaciones.observe(
                document.body,
                {
                    childList: true,
                    subtree: true
                }
            );
        }

        revisarNotificaciones();
    };

    document.addEventListener('livewire:navigated', () => {
        navegando = false;

        sync();
        comprobarTema();
        comprobarNavegacion();
        revisarNotificaciones();
    });

    window.addEventListener('pageshow', () => {
        navegando = false;
        sync();
    });

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            iniciar,
            { once: true }
        );
    } else {
        iniciar();
    }
})();