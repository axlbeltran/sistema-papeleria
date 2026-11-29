<x-guest-layout>

    <x-authentication-card>

        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div x-data="{ recovery: false }">

            <div class="flex justify-center mb-5">

                <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-blue-950 flex items-center justify-center">

                    <svg class="w-9 h-9 text-blue-600 dark:text-blue-400"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 12l2 2 4-4m5-3v5c0 5-8 9-8 9s-8-4-8-9V7l8-4 8 4z"/>

                    </svg>

                </div>

            </div>

            <h1 class="text-2xl font-bold text-center text-slate-900 dark:text-white">

                Verificación de seguridad

            </h1>

            <p x-show="!recovery"
               class="text-sm text-center text-slate-500 dark:text-slate-400 mt-3 mb-7">

                Introduce el código de seis dígitos generado
                por tu aplicación de autenticación.

            </p>

            <p x-show="recovery"
               x-cloak
               class="text-sm text-center text-slate-500 dark:text-slate-400 mt-3 mb-7">

                Introduce uno de tus códigos de recuperación
                para acceder a tu cuenta.

            </p>

            <x-validation-errors class="mb-4" />

            <form method="POST"
                  action="{{ route('two-factor.login') }}"
                  class="space-y-5">

                @csrf

                <div x-show="!recovery">

                    <label for="code"
                           class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">

                        Código de autenticación

                    </label>

                    <input
                        id="code"
                        name="code"
                        type="text"
                        inputmode="numeric"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        autocomplete="one-time-code"
                        placeholder="000000"
                        autofocus
                        x-ref="code"
                        :disabled="recovery"
                        :required="!recovery"
                        class="w-full text-center text-3xl font-bold tracking-widest py-4 rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>

                <div x-show="recovery" x-cloak>

                    <label for="recovery_code"
                           class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">

                        Código de recuperación

                    </label>

                    <input
                        id="recovery_code"
                        name="recovery_code"
                        type="text"
                        x-ref="recovery_code"
                        :disabled="!recovery"
                        :required="recovery"
                        autocomplete="one-time-code"
                        placeholder="Código de recuperación"
                        class="w-full py-3 px-4 rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>

                <button
                    type="submit"
                    class="w-full flex items-center justify-center gap-2 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-lg transition">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 12l4 4L19 6"/>

                    </svg>

                    Verificar y continuar

                </button>

                <div class="text-center">

                    <button
                        type="button"
                        x-show="!recovery"
                        @click="recovery = true; $nextTick(() => $refs.recovery_code.focus())"
                        class="text-sm text-blue-600 dark:text-blue-400 hover:underline">

                        Utilizar un código de recuperación

                    </button>

                    <button
                        type="button"
                        x-show="recovery"
                        x-cloak
                        @click="recovery = false; $nextTick(() => $refs.code.focus())"
                        class="text-sm text-blue-600 dark:text-blue-400 hover:underline">

                        Utilizar código de autenticación

                    </button>

                </div>

            </form>

            <div class="mt-7 p-4 rounded-xl bg-slate-100 dark:bg-slate-800">

                <div class="flex items-start gap-3">

                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 shrink-0"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <circle cx="12" cy="12" r="9" stroke-width="1.8"/>

                        <path stroke-width="1.8"
                              stroke-linecap="round"
                              d="M12 11v5m0-8h.01"/>

                    </svg>

                    <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-400">

                        La autenticación de dos factores protege
                        tu cuenta contra accesos no autorizados.
                        Nunca compartas tus códigos de seguridad.

                    </p>

                </div>

            </div>

        </div>

    </x-authentication-card>

</x-guest-layout>