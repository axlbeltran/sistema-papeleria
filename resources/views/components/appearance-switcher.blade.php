<div
    x-data="{
        modo: window.PapeleriaAppearance.get(),
        cambiar(valor) {
            this.modo = valor;
            window.PapeleriaAppearance.set(valor);
        }
    }"
    @appearance-changed.window="modo = $event.detail.modo"
    class="appearance-switcher inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-100 p-1 dark:border-slate-700 dark:bg-slate-800"
>

    <button
        type="button"
        title="Modo claro"
        aria-label="Modo claro"
        :aria-pressed="modo === 'light'"
        @click="cambiar('light')"
        :class="modo === 'light'
            ? 'bg-white text-blue-600 shadow-sm dark:bg-slate-700'
            : 'text-slate-500 hover:text-blue-500'"
        class="rounded-lg p-2 transition"
    >

        <svg
            class="h-5 w-5"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            viewBox="0 0 24 24"
        >
            <circle cx="12" cy="12" r="4"/>
            <path
                stroke-linecap="round"
                d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"
            />
        </svg>

    </button>

    <button
        type="button"
        title="Modo oscuro"
        aria-label="Modo oscuro"
        :aria-pressed="modo === 'dark'"
        @click="cambiar('dark')"
        :class="modo === 'dark'
            ? 'bg-white text-blue-600 shadow-sm dark:bg-slate-700 dark:text-blue-400'
            : 'text-slate-500 hover:text-blue-500'"
        class="rounded-lg p-2 transition"
    >

        <svg
            class="h-5 w-5"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M20.9 13.35A9 9 0 0110.65 3.1 9 9 0 1020.9 13.35z"
            />
        </svg>

    </button>

    <button
        type="button"
        title="Modo automático"
        aria-label="Modo automático"
        :aria-pressed="modo === 'system'"
        @click="cambiar('system')"
        :class="modo === 'system'
            ? 'bg-white text-blue-600 shadow-sm dark:bg-slate-700 dark:text-blue-400'
            : 'text-slate-500 hover:text-blue-500'"
        class="rounded-lg p-2 transition"
    >

        <svg
            class="h-5 w-5"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            viewBox="0 0 24 24"
        >
            <rect x="3" y="4" width="18" height="13" rx="2"/>
            <path
                stroke-linecap="round"
                d="M12 17v4m-4 0h8"
            />
        </svg>

    </button>

</div>