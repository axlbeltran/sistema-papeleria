<x-guest-layout>

    <x-authentication-card>

        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-8">

            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">
                Bienvenido
            </h1>

            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                Ingresa tus credenciales para acceder al sistema.
            </p>

        </div>

        <x-validation-errors class="mb-4" />

        @session('status')

            <div class="mb-4 p-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm">
                {{ $value }}
            </div>

        @endsession

        <form method="POST" action="{{ route('login') }}" class="space-y-5">

            @csrf

            <div>

                <label for="email"
                       class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">

                    Correo electrónico

                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                        <svg class="w-5 h-5 text-slate-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 5h18v14H3V5zm0 1l9 7 9-7"/>

                        </svg>

                    </div>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="usuario@correo.com"
                        class="w-full pl-12 pr-4 py-3 rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>

            </div>

            <div x-data="{ mostrar: false }">

                <label for="password"
                       class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">

                    Contraseña

                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                        <svg class="w-5 h-5 text-slate-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M5 10h14v11H5V10zm3 0V7a4 4 0 118 0v3m-4 4v3"/>

                        </svg>

                    </div>

                    <input
                        id="password"
                        :type="mostrar ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Ingresa tu contraseña"
                        class="w-full pl-12 pr-12 py-3 rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:border-blue-500 focus:ring-blue-500"
                    >

                    <button
                        type="button"
                        @click="mostrar = !mostrar"
                        :aria-label="mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                        :aria-pressed="mostrar"
                        class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-blue-600">

                        <svg x-show="!mostrar"
                             class="w-5 h-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>

                            <circle cx="12" cy="12" r="3" stroke-width="1.8"/>

                        </svg>

                        <svg x-show="mostrar"
                             x-cloak
                             class="w-5 h-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 3l18 18M10 5a12 12 0 0112 7 16 16 0 01-3 4M6 6a16 16 0 00-4 6s4 7 10 7a11 11 0 005-1"/>

                        </svg>

                    </button>

                </div>

            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">

                <label for="remember_me"
                       class="flex items-center gap-2 cursor-pointer">

                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >

                    <span class="text-sm text-slate-600 dark:text-slate-300">
                        Recordarme
                    </span>

                </label>

                @if (Route::has('password.request'))

                    <a href="{{ route('password.request') }}"
                       class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">

                        ¿Olvidaste tu contraseña?

                    </a>

                @endif

            </div>

            <button
                type="submit"
                class="w-full flex items-center justify-center gap-3 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold py-3.5 rounded-xl shadow-lg transition duration-200">

                Iniciar sesión

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 12h14m-6-6l6 6-6 6"/>

                </svg>

            </button>

        </form>

        <div class="mt-7 pt-5 border-t border-slate-200 dark:border-slate-700">

            <div class="flex items-center justify-center gap-2 text-xs text-slate-500 dark:text-slate-400">

                <svg class="w-4 h-4 text-emerald-500"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 12l2 2 4-4m5-3v5c0 5-8 9-8 9s-8-4-8-9V7l8-4 8 4z"/>

                </svg>

                Conexión protegida mediante HTTPS

            </div>

        </div>

    </x-authentication-card>

</x-guest-layout>