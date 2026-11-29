
<div class="min-h-screen flex bg-slate-100 dark:bg-slate-950">

    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-100 dark:bg-slate-900">

        <img
            src="{{ asset('branding/login.png') }}"
            alt=""
            aria-hidden="true"
            onerror="this.style.display='none'"
            class="absolute inset-0 w-full h-full object-cover opacity-30 dark:opacity-40"
        >

        <div class="absolute inset-0 login-overlay"></div>

        <div class="relative z-10 flex flex-col justify-between w-full p-12 text-slate-900 dark:text-white">

            <div class="flex items-center gap-4">

                <img
                    src="{{ asset('branding/logo.svg') }}"
                    alt="Logo"
                    class="w-14 h-14 rounded-xl"
                >

                <div>
                    <h1 class="text-2xl font-bold">
                        Sistema Papelería
                    </h1>

                    <p class="text-sm text-slate-600 dark:text-slate-300">
                        Plataforma de gestión comercial
                    </p>
                </div>

            </div>

            <div class="max-w-xl">

                <div class="inline-flex items-center gap-2 px-4 py-2 mb-6 rounded-full bg-white/70 dark:bg-white/10 border border-slate-300 dark:border-white/20 text-sm">

                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 12l2 2 4-4m5-3v5c0 5-8 9-8 9s-8-4-8-9V7l8-4 8 4z"/>

                    </svg>

                    Plataforma segura

                </div>

                <h2 class="text-5xl font-bold leading-tight mb-6">
                    Tu negocio,<br>
                    bajo control.
                </h2>

                <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-300">
                    Administra tus productos, inventario,
                    compras y ventas desde una sola plataforma.
                </p>

                <div class="grid grid-cols-3 gap-4 mt-10">

                    <div class="rounded-2xl bg-white/70 dark:bg-white/10 border border-slate-200 dark:border-white/10 p-4 backdrop-blur-sm">

                        <svg class="w-7 h-7 mb-3 text-blue-600 dark:text-blue-300"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 7l9-4 9 4v10l-9 4-9-4V7zm0 0l9 4 9-4m-9 4v10"/>

                        </svg>

                        <p class="font-semibold">
                            Inventario
                        </p>

                    </div>

                    <div class="rounded-2xl bg-white/70 dark:bg-white/10 border border-slate-200 dark:border-white/10 p-4 backdrop-blur-sm">

                        <svg class="w-7 h-7 mb-3 text-emerald-600 dark:text-emerald-300"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 3h2l3 12h11l3-9H6M9 21h.01M19 21h.01"/>

                        </svg>

                        <p class="font-semibold">
                            Ventas
                        </p>

                    </div>

                    <div class="rounded-2xl bg-white/70 dark:bg-white/10 border border-slate-200 dark:border-white/10 p-4 backdrop-blur-sm">

                        <svg class="w-7 h-7 mb-3 text-violet-600 dark:text-violet-300"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-width="1.8"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M4 19V5m0 14h16M9 15v-4m5 4V7m5 8v-6"/>

                        </svg>

                        <p class="font-semibold">
                            Reportes
                        </p>

                    </div>

                </div>

            </div>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                Sistema de Gestión de Papelería
                &copy; {{ date('Y') }}
            </p>

        </div>

    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center px-5 py-10 sm:px-12">

        <div class="w-full max-w-md">

            <div class="flex justify-center mb-8">
                {{ $logo }}
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl p-6 sm:p-9">

                {{ $slot }}

            </div>

            <div class="mt-8 text-center">

                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Sistema de Gestión de Papelería
                </p>

                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Todos los derechos reservados
                    &copy; {{ date('Y') }}
                </p>

            </div>

        </div>

    </div>

</div>
